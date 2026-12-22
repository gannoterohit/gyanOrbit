<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\PostTranslation;
use Illuminate\View\View;

class PublicArticleController extends Controller
{
    public function show(string $locale, string $slug): View
    {
        $canonicalLocale = $this->normalizeLocale($locale);
        abort_if($canonicalLocale === null, 404);

        $translation = PostTranslation::query()
            ->where('locale', $canonicalLocale)
            ->where('slug', $slug)
            ->where('status', 'published')
            ->with([
                'post.author',
                'post.category.translations',
                'post.tags.translations',
                'post.featuredMedia',
                'post.translations' => fn ($q) => $q->where('status', 'published'),
            ])
            ->firstOrFail();

        app()->setLocale($canonicalLocale);

        $post = $translation->post;
        $post->increment('views_count');

        $related = Post::query()
            ->where('id', '!=', $post->id)
            ->when($post->category_id, fn ($q) => $q->where('category_id', $post->category_id))
            ->whereHas('translations', fn ($q) => $q->where('status', 'published'))
            ->with([
                'author',
                'category.translations',
                'featuredMedia',
                'translations' => fn ($q) => $q->where('status', 'published'),
            ])
            ->latest('id')
            ->limit(4)
            ->get()
            ->map(fn (Post $item) => [
                'post' => $item,
                'translation' => $item->translations->firstWhere('locale', $canonicalLocale) ?? $item->translations->first(),
            ])
            ->filter(fn (array $row) => $row['translation'] !== null)
            ->values();

        if ($related->isEmpty()) {
            $related = Post::query()
                ->where('id', '!=', $post->id)
                ->whereHas('translations', fn ($q) => $q->where('status', 'published'))
                ->with([
                    'author',
                    'category.translations',
                    'featuredMedia',
                    'translations' => fn ($q) => $q->where('status', 'published'),
                ])
                ->latest('id')
                ->limit(4)
                ->get()
                ->map(fn (Post $item) => [
                    'post' => $item,
                    'translation' => $item->translations->firstWhere('locale', $canonicalLocale) ?? $item->translations->first(),
                ])
                ->filter(fn (array $row) => $row['translation'] !== null)
                ->values();
        }

        $popular = Post::query()
            ->whereHas('translations', fn ($q) => $q->where('status', 'published'))
            ->with([
                'featuredMedia',
                'translations' => fn ($q) => $q->where('status', 'published'),
            ])
            ->orderByDesc('views_count')
            ->limit(5)
            ->get()
            ->map(fn (Post $item) => [
                'post' => $item,
                'translation' => $item->translations->firstWhere('locale', $canonicalLocale) ?? $item->translations->first(),
            ])
            ->filter(fn (array $row) => $row['translation'] !== null)
            ->values();

        $categories = Category::query()
            ->where('status', 'active')
            ->with('translations')
            ->orderBy('display_order')
            ->get();

        $wordCount = str_word_count(strip_tags($translation->content ?? ''));
        $readingMinutes = max(1, (int) ceil($wordCount / 200));

        return view('public.article', [
            'post' => $post,
            'translation' => $translation,
            'availableTranslations' => $post->translations,
            'related' => $related,
            'popular' => $popular,
            'categories' => $categories,
            'readingMinutes' => $readingMinutes,
            'currentLocale' => $canonicalLocale,
        ]);
    }

    private function normalizeLocale(string $segment): ?string
    {
        return match (strtolower($segment)) {
            'en' => 'en',
            'hi' => 'hi',
            'hi-latn' => 'hi-Latn',
            default => null,
        };
    }
}
