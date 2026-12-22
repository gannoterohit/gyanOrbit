<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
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

    public function category(string $slug): View
    {
        $locale = app()->getLocale();

        $category = Category::query()
            ->where('status', 'active')
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug)
                    ->orWhereHas('translations', fn ($tq) => $tq->where('slug', $slug));
            })
            ->with('translations')
            ->firstOrFail();

        $posts = Post::query()
            ->where('category_id', $category->id)
            ->whereHas('translations', fn ($q) => $q->where('status', 'published'))
            ->with([
                'author',
                'category.translations',
                'featuredMedia',
                'translations' => fn ($q) => $q->where('status', 'published'),
            ])
            ->latest('id')
            ->paginate(12);

        return view('public.listing', [
            'heading' => $category->displayName($locale),
            'description' => $category->translation($locale)?->description,
            'items' => $this->resolveCards($posts->getCollection(), $locale),
            'paginator' => $posts,
            'currentLocale' => $locale,
        ]);
    }

    public function tag(string $slug): View
    {
        $locale = app()->getLocale();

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
            ->latest('id')
            ->paginate(12);

        return view('public.listing', [
            'heading' => '#'.$tag->displayName($locale),
            'description' => null,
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
