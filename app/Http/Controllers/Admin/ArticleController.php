<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Media;
use App\Models\Post;
use App\Models\PostTranslation;
use App\Models\Tag;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\Admin\MediaManager;
use App\Services\Admin\PostManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Post::class);

        $user = $request->user();
        $search = trim($request->string('q')->toString());
        $status = $request->string('status')->toString();
        $locale = $request->string('locale')->toString();
        $categoryId = $request->integer('category_id');
        $trashed = $request->boolean('trashed') && $user->hasPermission('articles.delete');
        $stale = $request->boolean('stale') && ! $trashed;
        $staleCutoff = now()->subMonths(6);
        $canSeeAll = $user->hasPermission('articles.review') || $user->hasPermission('articles.publish');
        $like = '%'.addcslashes($search, '%_\\').'%';

        $posts = Post::query()
            ->when($trashed, fn ($q) => $q->onlyTrashed())
            ->when($stale, fn ($q) => $q->whereHas('translations', fn ($tq) => $tq->where('status', 'published')->where('updated_at', '<', $staleCutoff)))
            ->when(! $canSeeAll, fn ($q) => $q->where('author_id', $user->id))
            ->when($categoryId > 0, fn ($q) => $q->where('category_id', $categoryId))
            ->when($status !== '' || $locale !== '' || $search !== '', function ($q) use ($status, $locale, $search, $like) {
                $q->whereHas('translations', function ($tq) use ($status, $locale, $search, $like) {
                    if ($locale !== '') {
                        $tq->where('locale', $locale);
                    }
                    if ($status !== '') {
                        $tq->where('status', $status);
                    }
                    if ($search !== '') {
                        $tq->where(function ($sq) use ($like) {
                            $sq->where('title', 'like', $like)
                                ->orWhere('slug', 'like', $like);
                        });
                    }
                });
            })
            ->with(['author', 'category.translations', 'translations', 'featuredMedia'])
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.articles.index', [
            'posts' => $posts,
            'categories' => Category::query()->with('translations')->orderBy('display_order')->get(),
            'locales' => config('gyanorbit.locales', []),
            'statuses' => PostTranslation::STATUSES,
            'filters' => [
                'q' => $search,
                'status' => $status,
                'locale' => $locale,
                'category_id' => $categoryId ?: null,
                'trashed' => $trashed,
                'stale' => $stale,
            ],
            'deletedCount' => $user->hasPermission('articles.delete') ? Post::onlyTrashed()->count() : 0,
            'staleCount' => Post::query()
                ->when(! $canSeeAll, fn ($q) => $q->where('author_id', $user->id))
                ->whereHas('translations', fn ($tq) => $tq->where('status', 'published')->where('updated_at', '<', $staleCutoff))
                ->count(),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Post::class);

        $locale = $this->resolveLocale($request->string('locale')->toString());

        return view('admin.articles.create', [
            'locale' => $locale,
            'locales' => config('gyanorbit.locales', []),
            'categories' => Category::query()->where('status', 'active')->with('translations')->orderBy('display_order')->get(),
            'tags' => Tag::query()->with('translations')->orderBy('slug')->get(),
            'mediaItems' => Media::query()->where('is_active', true)->latest('id')->limit(24)->get(),
            'authors' => $request->user()->hasPermission('articles.publish')
                ? User::query()->where('status', 'active')->orderBy('name')->get()
                : collect([$request->user()]),
        ]);
    }

    public function store(Request $request, PostManager $posts, MediaManager $mediaManager): RedirectResponse
    {
        $this->authorize('create', Post::class);

        $supportedLocales = array_keys(config('gyanorbit.locales', ['en' => []]));

        if ($request->has('translations') && is_array($request->input('translations'))) {
            $validated = $request->validate([
                'status' => ['nullable', Rule::in(array_keys(PostTranslation::STATUSES))],
                'scheduled_at' => ['nullable', 'date'],
                'category_id' => ['nullable', 'integer', 'exists:categories,id'],
                'author_id' => ['nullable', 'integer', 'exists:users,id'],
                'featured_media_id' => ['nullable', 'integer', 'exists:media,id'],
                'featured_image_file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
                'is_featured' => ['nullable', 'boolean'],
                'is_editors_pick' => ['nullable', 'boolean'],
                'allow_comments' => ['nullable', 'boolean'],
                'tags' => ['nullable', 'array'],
                'tags.*' => ['integer', 'distinct', 'exists:tags,id'],
                'translations' => ['required', 'array'],
                'translations.*.title' => ['nullable', 'string', 'max:200'],
                'translations.*.slug' => ['nullable', 'string', 'max:220'],
                'translations.*.excerpt' => ['nullable', 'string', 'max:600'],
                'translations.*.content' => ['nullable', 'string'],
                'translations.*.featured_image_alt' => ['nullable', 'string', 'max:255'],
                'translations.*.seo_title' => ['nullable', 'string', 'max:160'],
                'translations.*.seo_description' => ['nullable', 'string', 'max:320'],
                'translations.*.seo_keywords' => ['nullable', 'string', 'max:320'],
                'translations.*.canonical_url' => ['nullable', 'url', 'max:255'],
                'translations.*.no_index' => ['nullable', 'boolean'],
                'translations.*.is_sponsored' => ['nullable', 'boolean'],
            ]);

            if ($request->hasFile('featured_image_file')) {
                $uploaded = $mediaManager->upload($request->user(), $request->file('featured_image_file'));
                $validated['featured_media_id'] = $uploaded->id;
            }

            $filledTranslations = [];
            foreach ($supportedLocales as $code) {
                $row = $validated['translations'][$code] ?? null;
                if (is_array($row) && trim((string) ($row['title'] ?? '')) !== '') {
                    $filledTranslations[$code] = $row;
                }
            }

            if ($filledTranslations === []) {
                return back()
                    ->withInput()
                    ->withErrors(['translations' => 'Please enter a title in at least one language (English, Hindi, or Hinglish).']);
            }

            $post = $posts->createWithTranslations($request->user(), $validated, $filledTranslations);
            $redirectLocale = array_key_first($filledTranslations);

            return redirect()
                ->route('admin.articles.edit', ['article' => $post, 'locale' => $redirectLocale])
                ->with('status', 'Article created in '.count($filledTranslations).' language(s).');
        }

        $validated = $this->validateArticle($request);
        $post = $posts->create($request->user(), $validated);

        return redirect()
            ->route('admin.articles.edit', ['article' => $post, 'locale' => $validated['locale']])
            ->with('status', 'Article created.');
    }

    public function edit(Request $request, Post $article): View
    {
        $this->authorize('update', $article);

        $article->load(['translations.revisions.user', 'tags', 'featuredMedia', 'category.translations', 'author']);
        $locale = $this->resolveLocale($request->string('locale')->toString());

        return view('admin.articles.edit', [
            'post' => $article,
            'locale' => $locale,
            'translation' => $article->translation($locale),
            'locales' => config('gyanorbit.locales', []),
            'categories' => Category::query()->with('translations')->orderBy('display_order')->get(),
            'tags' => Tag::query()->with('translations')->orderBy('slug')->get(),
            'mediaItems' => Media::query()->where('is_active', true)->latest('id')->limit(24)->get(),
            'authors' => $request->user()->hasPermission('articles.publish')
                ? User::query()->where('status', 'active')->orderBy('name')->get()
                : collect([$article->author]),
        ]);
    }

    public function update(Request $request, Post $article, PostManager $posts, MediaManager $mediaManager): RedirectResponse
    {
        $this->authorize('update', $article);

        $validated = $this->validateArticle($request);

        if ($request->hasFile('featured_image_file')) {
            $uploaded = $mediaManager->upload($request->user(), $request->file('featured_image_file'));
            $validated['featured_media_id'] = $uploaded->id;
        }

        $translation = $posts->update($request->user(), $article, $validated);

        return redirect()
            ->route('admin.articles.edit', ['article' => $article, 'locale' => $translation->locale])
            ->with('status', 'Article saved.');
    }

    public function preview(Request $request, Post $article): View
    {
        $this->authorize('view', $article);

        $article->load(['translations', 'category.translations', 'author', 'tags.translations', 'featuredMedia']);
        $locale = $this->resolveLocale($request->string('locale')->toString());
        $translation = $article->translation($locale) ?? $article->primaryTranslation();

        abort_if($translation === null, 404);

        return view('admin.articles.preview', [
            'post' => $article,
            'translation' => $translation,
            'locale' => $translation->locale,
        ]);
    }

    public function submit(Request $request, Post $article, PostTranslation $translation, PostManager $posts): RedirectResponse
    {
        abort_unless($translation->post_id === $article->id, 404);
        $this->authorize('submit', $article);

        $requireApproval = \App\Models\Setting::value('require_admin_approval', '1') === '1';

        if (! $requireApproval) {
            $posts->publish($request->user(), $translation);

            return redirect()
                ->route('admin.articles.edit', ['article' => $article, 'locale' => $translation->locale])
                ->with('status', 'Article published directly (admin approval toggle is OFF).');
        }

        $posts->submitForReview($request->user(), $translation);

        $reviewerEmails = User::query()
            ->where('status', 'active')
            ->where('id', '!=', $request->user()->id)
            ->get()
            ->filter(fn (User $u) => $u->hasPermission('articles.review'))
            ->pluck('email')
            ->all();

        if ($reviewerEmails !== []) {
            try {
                $editUrl = route('admin.articles.edit', ['article' => $article, 'locale' => $translation->locale]);
                Mail::raw(
                    "{$request->user()->name} submitted \"{$translation->title}\" ({$translation->locale}) for editorial review.\n\nReview here: {$editUrl}",
                    function ($message) use ($reviewerEmails, $translation): void {
                        $message->to($reviewerEmails)
                            ->subject('[GyanOrbit Review] '.$translation->title);
                    },
                );
            } catch (Throwable) {
                // Keep editorial submission reliable even if SMTP fails temporarily.
            }
        }

        return redirect()
            ->route('admin.articles.edit', ['article' => $article, 'locale' => $translation->locale])
            ->with('status', 'Article submitted for review.');
    }

    public function toggleStatus(Request $request, Post $article, PostManager $posts, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('publish', $article);

        $isLive = $article->translations()->where('status', 'published')->exists();

        if ($isLive) {
            $article->translations()->where('status', 'published')->update(['status' => 'draft']);
            $label = 'unpublished (hidden from website)';
        } else {
            foreach ($article->translations()->get() as $translation) {
                if ($translation->status !== 'published') {
                    $posts->publish($request->user(), $translation);
                }
            }
            $label = 'published (live on website)';
        }

        \Illuminate\Support\Facades\Cache::forget(\App\Http\Controllers\SeoController::SITEMAP_CACHE_KEY);
        \Illuminate\Support\Facades\Cache::forget('gyanorbit.llms.txt');
        $logger->log('article.toggled', "Article #{$article->id} {$label}", $article, [], $request->user());

        return back()->with('status', "Article {$label}.");
    }

    public function publish(Request $request, Post $article, PostTranslation $translation, PostManager $posts): RedirectResponse
    {
        abort_unless($translation->post_id === $article->id, 404);
        $this->authorize('publish', $article);

        $posts->publish($request->user(), $translation);

        return redirect()
            ->route('admin.articles.edit', ['article' => $article, 'locale' => $translation->locale])
            ->with('status', 'Article published.');
    }

    public function schedule(Request $request, Post $article, PostTranslation $translation, PostManager $posts): RedirectResponse
    {
        abort_unless($translation->post_id === $article->id, 404);
        $this->authorize('publish', $article);

        $validated = $request->validate([
            'scheduled_at' => ['required', 'date', 'after:now'],
        ]);

        $posts->schedule($request->user(), $translation, Carbon::parse($validated['scheduled_at']));

        return redirect()
            ->route('admin.articles.edit', ['article' => $article, 'locale' => $translation->locale])
            ->with('status', 'Article scheduled.');
    }

    public function reject(Request $request, Post $article, PostTranslation $translation, PostManager $posts): RedirectResponse
    {
        abort_unless($translation->post_id === $article->id, 404);
        $this->authorize('review', $article);

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $posts->reject($request->user(), $translation, $validated['rejection_reason']);

        return redirect()
            ->route('admin.articles.edit', ['article' => $article, 'locale' => $translation->locale])
            ->with('status', 'Article rejected.');
    }

    public function duplicate(Request $request, Post $article, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('articles.create'), 403);

        $article->load(['translations', 'tags']);

        $copy = $article->replicate(['views_count', 'helpful_yes', 'helpful_no', 'is_featured', 'is_editors_pick']);
        $copy->author_id = $request->user()->id;
        $copy->views_count = 0;
        $copy->helpful_yes = 0;
        $copy->helpful_no = 0;
        $copy->is_featured = false;
        $copy->is_editors_pick = false;
        $copy->save();

        if ($article->tags->isNotEmpty()) {
            $copy->tags()->sync($article->tags->pluck('id')->all());
        }

        foreach ($article->translations as $tr) {
            $baseSlug = $tr->slug.'-copy';
            $slug = $baseSlug;
            $n = 2;
            while (PostTranslation::query()->where('locale', $tr->locale)->where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.$n++;
            }

            $copy->translations()->create([
                'locale' => $tr->locale,
                'title' => $tr->title.' (Copy)',
                'slug' => $slug,
                'excerpt' => $tr->excerpt,
                'content' => $tr->content,
                'featured_image_alt' => $tr->featured_image_alt,
                'seo_title' => $tr->seo_title,
                'seo_description' => $tr->seo_description,
                'seo_keywords' => $tr->seo_keywords,
                'canonical_url' => null,
                'no_index' => false,
                'status' => 'draft',
                'rejection_reason' => null,
                'reviewed_by' => null,
                'reviewed_at' => null,
                'published_at' => null,
                'scheduled_at' => null,
            ]);
        }

        $logger->log('article.duplicated', "Duplicated article #{$article->id} into #{$copy->id}", $copy, [], $request->user());

        return redirect()
            ->route('admin.articles.edit', $copy)
            ->with('status', 'Article duplicated as a draft. Update the title and slug before publishing.');
    }

    public function destroy(Request $request, Post $article, PostManager $posts): RedirectResponse
    {
        $this->authorize('delete', $article);
        $posts->delete($request->user(), $article);

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Article moved to trash.');
    }

    public function bulk(Request $request, PostManager $posts, \App\Services\ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', Rule::in(['publish', 'draft', 'trash'])],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:posts,id'],
        ]);

        $action = $validated['action'];
        $user = $request->user();
        $selected = Post::query()->whereIn('id', $validated['ids'])->with('translations')->get();
        $count = 0;

        foreach ($selected as $post) {
            if ($action === 'trash') {
                if (! $user->can('delete', $post)) {
                    continue;
                }
                $posts->delete($user, $post);
                $count++;
            } elseif ($action === 'publish') {
                if (! $user->can('publish', $post)) {
                    continue;
                }
                foreach ($post->translations as $translation) {
                    if ($translation->status !== 'published') {
                        $posts->publish($user, $translation);
                    }
                }
                $count++;
            } elseif ($action === 'draft') {
                if (! $user->can('publish', $post)) {
                    continue;
                }
                $post->translations()->where('status', 'published')->update(['status' => 'draft']);
                $count++;
            }
        }

        \Illuminate\Support\Facades\Cache::forget(\App\Http\Controllers\SeoController::SITEMAP_CACHE_KEY);
        \Illuminate\Support\Facades\Cache::forget('gyanorbit.llms.txt');
        $logger->log('articles.bulk', "Bulk action '{$action}' applied to {$count} article(s).", null, ['action' => $action, 'count' => $count], $user);

        return back()->with('status', "Bulk action '{$action}' applied to {$count} article(s).");
    }

    public function restore(Request $request, int $article, PostManager $posts): RedirectResponse
    {
        $post = Post::onlyTrashed()->findOrFail($article);
        $this->authorize('restore', $post);
        $posts->restore($request->user(), $post);

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Article restored.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateArticle(Request $request): array
    {
        $locales = array_keys(config('gyanorbit.locales', ['en' => []]));

        return $request->validate([
            'locale' => ['required', Rule::in($locales)],
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220'],
            'excerpt' => ['nullable', 'string', 'max:600'],
            'content' => ['nullable', 'string'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'author_id' => ['nullable', 'integer', 'exists:users,id'],
            'featured_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'featured_image_file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'featured_image_alt' => ['nullable', 'string', 'max:255'],
            'seo_title' => ['nullable', 'string', 'max:160'],
            'seo_description' => ['nullable', 'string', 'max:320'],
            'seo_keywords' => ['nullable', 'string', 'max:320'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'no_index' => ['nullable', 'boolean'],
            'is_sponsored' => ['nullable', 'boolean'],
            'status' => ['nullable', Rule::in(array_keys(PostTranslation::STATUSES))],
            'scheduled_at' => ['nullable', 'date'],
            'is_featured' => ['nullable', 'boolean'],
            'is_editors_pick' => ['nullable', 'boolean'],
            'allow_comments' => ['nullable', 'boolean'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'distinct', 'exists:tags,id'],
        ]);
    }

    private function resolveLocale(string $requested): string
    {
        $supported = array_keys(config('gyanorbit.locales', ['en' => []]));

        return in_array($requested, $supported, true) ? $requested : 'en';
    }
}
