<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SeoController extends Controller
{
    public const SITEMAP_CACHE_KEY = 'gyanorbit.sitemap.xml';

    public function sitemap(): Response
    {
        $xml = Cache::remember(self::SITEMAP_CACHE_KEY, 3600, function (): string {
            $posts = Post::query()
                ->whereHas('translations', fn ($q) => $q->where('status', 'published')->where('no_index', false))
                ->with(['translations' => fn ($q) => $q->where('status', 'published')->where('no_index', false)])
                ->latest('updated_at')
                ->get();

            $categories = Category::query()
                ->where('status', 'active')
                ->orderBy('display_order')
                ->get();

            $pages = Page::query()
                ->where('status', 'published')
                ->orderBy('display_order')
                ->get();

            $authors = User::query()
                ->where('status', 'active')
                ->whereHas('posts.translations', fn ($q) => $q->where('status', 'published')->where('no_index', false))
                ->orderBy('id')
                ->get();

            return view('seo.sitemap', [
                'posts' => $posts,
                'categories' => $categories,
                'pages' => $pages,
                'authors' => $authors,
            ])->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function htmlSitemap(): View
    {
        $locale = app()->getLocale();

        $posts = Post::query()
            ->whereHas('translations', fn ($q) => $q->where('status', 'published')->where('no_index', false))
            ->with(['category.translations', 'translations' => fn ($q) => $q->where('status', 'published')->where('no_index', false)])
            ->latest('id')
            ->get();

        $categories = Category::query()
            ->where('status', 'active')
            ->with('translations')
            ->orderBy('display_order')
            ->get();

        $pages = Page::query()
            ->where('status', 'published')
            ->with('translations')
            ->orderBy('display_order')
            ->get();

        return view('public.sitemap', [
            'posts' => $posts,
            'categories' => $categories,
            'pages' => $pages,
            'currentLocale' => $locale,
        ]);
    }

    public function feed(): Response
    {
        $posts = Post::query()
            ->whereHas('translations', fn ($q) => $q->where('status', 'published')->where('no_index', false))
            ->with(['category.translations', 'translations' => fn ($q) => $q->where('status', 'published')->where('no_index', false)])
            ->latest('id')
            ->limit(25)
            ->get();

        $xml = view('seo.feed', [
            'siteName' => \App\Models\Setting::value('site_name', 'GyanOrbit'),
            'description' => \App\Models\Setting::value('site_description', 'Explore Knowledge. Discover More.'),
            'posts' => $posts,
        ])->render();

        return response($xml, 200, ['Content-Type' => 'application/rss+xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin/',
            'Disallow: /search',
            'Sitemap: '.url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
