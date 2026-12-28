<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\PostTranslation;
use App\Models\Setting;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $locale = app()->getLocale();

        $publishedPosts = fn () => Post::query()
            ->whereHas('translations', fn ($q) => $q->where('status', 'published'))
            ->with([
                'author',
                'category.translations',
                'featuredMedia',
                'translations' => fn ($q) => $q->where('status', 'published'),
            ]);

        $featured = $this->resolveCards($publishedPosts()->where('is_featured', true)->latest('id')->limit(3)->get(), $locale);
        $latest = $this->resolveCards($publishedPosts()->latest('id')->limit(6)->get(), $locale);
        $popular = $this->resolveCards($publishedPosts()->orderByDesc('views_count')->latest('id')->limit(5)->get(), $locale);
        $editorsPicks = $this->resolveCards($publishedPosts()->where('is_editors_pick', true)->latest('id')->limit(3)->get(), $locale);

        $categories = Category::query()
            ->where('status', 'active')
            ->with([
                'translations',
                'posts' => fn ($q) => $q
                    ->whereHas('translations', fn ($tq) => $tq->where('status', 'published'))
                    ->with([
                        'author',
                        'featuredMedia',
                        'translations' => fn ($tq) => $tq->where('status', 'published'),
                    ])
                    ->latest('id')
                    ->limit(3),
            ])
            ->withCount(['posts' => fn ($q) => $q->whereHas('translations', fn ($tq) => $tq->where('status', 'published'))])
            ->orderBy('display_order')
            ->get();

        $categorySpotlights = $categories
            ->filter(fn (Category $c) => $c->posts->isNotEmpty())
            ->take(5)
            ->map(function (Category $cat) use ($locale) {
                return [
                    'category' => $cat,
                    'items' => $this->resolveCards($cat->posts, $locale),
                ];
            })->values();

        $popularTags = Tag::query()
            ->where('status', 'active')
            ->with('translations')
            ->withCount(['posts' => fn ($q) => $q->whereHas('translations', fn ($tq) => $tq->where('status', 'published'))])
            ->orderByDesc('posts_count')
            ->limit(10)
            ->get();

        return view('home', [
            'siteName' => Setting::value('site_name', config('app.name')),
            'tagline' => Setting::value('site_tagline', config('gyanorbit.tagline')),
            'description' => Setting::value(
                'site_description',
                'GyanOrbit publishes original, useful articles for readers in India and around the world.'
            ),
            'featured' => $featured,
            'latest' => $latest,
            'popular' => $popular,
            'editorsPicks' => $editorsPicks,
            'categories' => $categories,
            'categorySpotlights' => $categorySpotlights,
            'popularTags' => $popularTags,
            'currentLocale' => $locale,
        ]);
    }

    public function search(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:120'],
        ]);

        $query = trim((string) ($validated['q'] ?? ''));
        $categorySlug = trim((string) ($validated['category'] ?? ''));
        $sort = $request->query('sort') === 'popular' ? 'popular' : 'latest';
        $locale = app()->getLocale();
        $like = '%'.addcslashes($query, '%_\\').'%';

        $posts = Post::query()
            ->whereHas('translations', function ($q) use ($query, $like) {
                $q->where('status', 'published');
                if ($query !== '') {
                    $q->where(function ($sq) use ($like) {
                        $sq->where('title', 'like', $like)
                            ->orWhere('excerpt', 'like', $like)
                            ->orWhere('content', 'like', $like);
                    });
                }
            })
            ->when($categorySlug !== '', fn ($q) => $q->whereHas('category', fn ($cq) => $cq->where('slug', $categorySlug)))
            ->with([
                'author',
                'category.translations',
                'featuredMedia',
                'translations' => fn ($q) => $q->where('status', 'published'),
            ])
            ->when($sort === 'popular', fn ($q) => $q->orderByDesc('views_count')->latest('id'), fn ($q) => $q->latest('id'))
            ->paginate(12)
            ->withQueryString();

        return view('search', [
            'query' => $query,
            'categorySlug' => $categorySlug,
            'sort' => $sort,
            'results' => $this->resolveCards($posts->getCollection(), $locale),
            'paginator' => $posts,
            'categories' => Category::query()->where('status', 'active')->with('translations')->orderBy('display_order')->get(),
            'currentLocale' => $locale,
        ]);
    }

    public function searchSuggest(Request $request): \Illuminate\Http\JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json(['items' => []]);
        }

        $locale = app()->getLocale();
        $like = '%'.addcslashes($q, '%_\\').'%';

        $posts = Post::query()
            ->whereHas('translations', function ($tq) use ($like) {
                $tq->where('status', 'published')
                    ->where(fn ($sq) => $sq->where('title', 'like', $like)->orWhere('excerpt', 'like', $like));
            })
            ->with(['category.translations', 'featuredMedia', 'translations' => fn ($tq) => $tq->where('status', 'published')])
            ->latest('id')
            ->limit(5)
            ->get();

        $items = $this->resolveCards($posts, $locale)->map(function (array $row) use ($locale) {
            $tr = $row['translation'];
            $post = $row['post'];

            return [
                'title' => $tr->title,
                'url' => route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]),
                'category' => $post->category?->displayName($locale),
                'image' => $post->featuredMedia?->url(),
            ];
        })->values();

        return response()->json(['items' => $items]);
    }

    /**
     * Resolve each post to the visitor's active locale if published,
     * otherwise fall back to whichever published locale the article has.
     *
     * @param  Collection<int, Post>  $posts
     * @return Collection<int, array{post: Post, translation: PostTranslation, is_fallback: bool}>
     */
    private function resolveCards(Collection $posts, string $locale): Collection
    {
        return $posts->map(function (Post $post) use ($locale) {
            $preferred = $post->translations->firstWhere('locale', $locale);
            $fallback = $post->translations->first();
            $translation = $preferred ?? $fallback;

            return [
                'post' => $post,
                'translation' => $translation,
                'is_fallback' => $preferred === null,
            ];
        })->filter(fn (array $item) => $item['translation'] !== null)->values();
    }
}
