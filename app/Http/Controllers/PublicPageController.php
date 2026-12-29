<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\AffiliateLink;
use App\Models\AffiliateClick;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function page(string $slug): View
    {
        $locale = app()->getLocale();

        $page = Page::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->with('translations')
            ->firstOrFail();

        $translation = $page->translation($locale);
        abort_if($translation === null, 404);

        return view('public.page', [
            'page' => $page,
            'translation' => $translation,
            'currentLocale' => $locale,
        ]);
    }

    public function category(Request $request, string $slug): View
    {
        $locale = app()->getLocale();
        $sort = $request->query('sort') === 'popular' ? 'popular' : 'latest';

        $category = Category::query()
            ->where('status', 'active')
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug)
                    ->orWhereHas('translations', fn ($tq) => $tq->where('slug', $slug));
            })
            ->with(['translations', 'parent.translations', 'children' => fn ($q) => $q->where('status', 'active')->with('translations')])
            ->firstOrFail();

        $catTr = $category->translation($locale);
        $categoryIds = collect([$category->id])->merge($category->children->pluck('id'))->all();

        $posts = Post::query()
            ->whereIn('category_id', $categoryIds)
            ->whereHas('translations', fn ($q) => $q->where('status', 'published'))
            ->with([
                'author',
                'category.translations',
                'featuredMedia',
                'translations' => fn ($q) => $q->where('status', 'published'),
            ])
            ->when($sort === 'popular', fn ($q) => $q->orderByDesc('views_count')->latest('id'), fn ($q) => $q->latest('id'))
            ->paginate(12)
            ->withQueryString();

        return view('public.listing', [
            'heading' => $category->displayName($locale),
            'description' => $catTr?->description,
            'coverImage' => $category->imageUrl(),
            'parentCategory' => $category->parent,
            'subcategories' => $category->children,
            'categoryId' => $category->id,
            'seoTitle' => $catTr?->seo_title ?: ($category->displayName($locale).' — GyanOrbit'),
            'seoDescription' => $catTr?->seo_description ?: ($catTr?->description ?? ''),
            'badgeLabel' => __('site.categories'),
            'sort' => $sort,
            'items' => $this->resolveCards($posts->getCollection(), $locale),
            'paginator' => $posts,
            'currentLocale' => $locale,
        ]);
    }

    public function tag(Request $request, string $slug): View
    {
        $locale = app()->getLocale();
        $sort = $request->query('sort') === 'popular' ? 'popular' : 'latest';

        $tag = Tag::query()
            ->where('slug', $slug)
            ->where('status', 'active')
            ->with('translations')
            ->firstOrFail();

        $posts = $tag->posts()
            ->whereHas('translations', fn ($q) => $q->where('status', 'published'))
            ->with([
                'author',
                'category.translations',
                'featuredMedia',
                'translations' => fn ($q) => $q->where('status', 'published'),
            ])
            ->when($sort === 'popular', fn ($q) => $q->orderByDesc('views_count')->latest('id'), fn ($q) => $q->latest('id'))
            ->paginate(12)
            ->withQueryString();

        return view('public.listing', [
            'heading' => '#'.$tag->displayName($locale),
            'description' => null,
            'seoTitle' => $tag->displayName($locale).' Articles — GyanOrbit',
            'seoDescription' => 'Browse articles tagged '.$tag->displayName($locale).' on GyanOrbit.',
            'badgeLabel' => __('site.tags'),
            'sort' => $sort,
            'items' => $this->resolveCards($posts->getCollection(), $locale),
            'paginator' => $posts,
            'currentLocale' => $locale,
        ]);
    }

    public function author(User $author): View
    {
        $locale = app()->getLocale();

        $posts = $author->posts()
            ->whereHas('translations', fn ($q) => $q->where('status', 'published'))
            ->with([
                'author',
                'category.translations',
                'featuredMedia',
                'translations' => fn ($q) => $q->where('status', 'published'),
            ])
            ->latest('id')
            ->paginate(12);

        return view('public.author', [
            'author' => $author,
            'items' => $this->resolveCards($posts->getCollection(), $locale),
            'paginator' => $posts,
            'currentLocale' => $locale,
        ]);
    }

    public function goAffiliate(Request $request, string $code, \App\Services\Affiliate\AffiliateTracker $tracker)
    {
        $link = AffiliateLink::query()->with('campaign')->where('code', $code)->first();

        if (! $link || ! $link->isAvailable() || ! $link->hasSafeDestination()) {
            return response()->view('public.affiliate-unavailable', [], 410, [
                'X-Robots-Tag' => 'noindex, nofollow',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
            ]);
        }

        $tracker->recordClick($request, $link);

        return redirect()->away($link->destination_url, 302, [
            'X-Robots-Tag' => 'noindex, nofollow',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    public function thankYou(Request $request): View
    {
        $type = $request->query('type', 'general');
        $message = match ($type) {
            'newsletter' => 'Thank you for subscribing to GyanOrbit! You will receive our weekly digest.',
            'contact' => 'Thank you! Your message has been sent to the GyanOrbit team.',
            default => 'Thank you for visiting GyanOrbit.',
        };

        return view('public.thank-you', [
            'type' => $type,
            'message' => $message,
            'currentLocale' => app()->getLocale(),
        ]);
    }

    /**
     * @param  Collection<int, Post>  $posts
     * @return Collection<int, array{post: Post, translation: \App\Models\PostTranslation, is_fallback: bool}>
     */
    private function resolveCards(Collection $posts, string $locale): Collection
    {
        return $posts->map(function (Post $post) use ($locale) {
            $preferred = $post->translations->firstWhere('locale', $locale);
            $translation = $preferred ?? $post->translations->first();

            return [
                'post' => $post,
                'translation' => $translation,
                'is_fallback' => $preferred === null,
            ];
        })->filter(fn (array $item) => $item['translation'] !== null)->values();
    }
}
