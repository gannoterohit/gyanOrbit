<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Tag;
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

            $tags = Tag::query()
                ->where('status', 'active')
                ->whereHas('posts.translations', fn ($q) => $q->where('status', 'published')->where('no_index', false))
                ->orderBy('id')
                ->get();

            return view('seo.sitemap', [
                'posts' => $posts,
                'categories' => $categories,
                'pages' => $pages,
                'authors' => $authors,
                'tags' => $tags,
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

        $authors = User::query()
            ->where('status', 'active')
            ->whereHas('posts.translations', fn ($q) => $q->where('status', 'published')->where('no_index', false))
            ->orderBy('id')
            ->get();

        $tags = Tag::query()
            ->where('status', 'active')
            ->whereHas('posts.translations', fn ($q) => $q->where('status', 'published')->where('no_index', false))
            ->with('translations')
            ->orderBy('id')
            ->get();

        return view('public.sitemap', [
            'posts' => $posts,
            'categories' => $categories,
            'pages' => $pages,
            'authors' => $authors,
            'tags' => $tags,
            'currentLocale' => $locale,
        ]);
    }

    public function feed(): Response
    {
        $posts = Post::query()
            ->whereHas('translations', fn ($q) => $q->where('status', 'published')->where('no_index', false))
            ->with(['author', 'featuredMedia', 'category.translations', 'translations' => fn ($q) => $q->where('status', 'published')->where('no_index', false)])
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
            'Disallow: /go/',
            'Disallow: /thank-you',
            'Disallow: /api/',
            'Disallow: /cookie-consent',
            'Disallow: /locale',
            'Allow: /ads.txt',
            'Sitemap: '.url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function adsTxt(): Response
    {
        $raw = trim((string) \App\Models\Setting::value('adsense_ads_txt_content', ''));

        if ($raw === '') {
            return response("# ads.txt is not configured yet.\n", 200, [
                'Content-Type' => 'text/plain; charset=UTF-8',
                'Cache-Control' => 'public, max-age=300',
            ]);
        }

        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
        $seen = [];
        $clean = [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                $clean[] = $trimmed;
                continue;
            }
            $key = strtolower(preg_replace('/\s+/', ' ', $trimmed) ?? $trimmed);
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $clean[] = $trimmed;
        }

        return response(implode("\n", $clean)."\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function llms(): Response
    {
        $text = Cache::remember('gyanorbit.llms.txt', 3600, function (): string {
            $siteName = trim((string) \App\Models\Setting::value('site_name', 'GyanOrbit')) ?: 'GyanOrbit';
            $tagline = trim((string) \App\Models\Setting::value('site_tagline', 'Explore Knowledge. Discover More.')) ?: 'Explore Knowledge. Discover More.';
            $description = trim((string) \App\Models\Setting::value('site_description', 'Multilingual knowledge platform publishing practical guides in English, Hindi, and Hinglish.'));

            $lines = [
                "# {$siteName}",
                '',
                "> {$tagline} {$description}",
                '',
                '## Categories',
            ];

            $categories = Category::query()
                ->where('status', 'active')
                ->with('translations')
                ->orderBy('display_order')
                ->get();

            foreach ($categories as $cat) {
                $name = $cat->displayName('en');
                $desc = trim((string) ($cat->translation('en')?->description ?? ''));
                $lines[] = "- [{$name}](".route('category.show', $cat->slug).')'.($desc !== '' ? ": {$desc}" : '');
            }

            $lines[] = '';
            $lines[] = '## Trust & Policy Pages';

            $pages = Page::query()
                ->where('status', 'published')
                ->with('translations')
                ->orderBy('display_order')
                ->get();

            foreach ($pages as $page) {
                $title = $page->translation('en')?->title ?? $page->slug;
                $lines[] = "- [{$title}](".route('page.show', $page->slug).')';
            }

            $lines[] = '';
            $lines[] = '## Latest Published Articles';

            $posts = Post::query()
                ->whereHas('translations', fn ($q) => $q->where('status', 'published')->where('no_index', false))
                ->with(['translations' => fn ($q) => $q->where('status', 'published')->where('no_index', false)])
                ->latest('id')
                ->limit(30)
                ->get();

            foreach ($posts as $post) {
                $tr = $post->translations->firstWhere('locale', 'en') ?? $post->translations->first();
                if (! $tr) {
                    continue;
                }
                $url = route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]);
                $excerpt = trim((string) ($tr->excerpt ?? ''));
                $lines[] = "- [{$tr->title}]({$url})".($excerpt !== '' ? ": {$excerpt}" : '');
            }

            $lines[] = '';
            $lines[] = '## Feeds & Sitemaps';
            $lines[] = '- [XML Sitemap]('.route('seo.sitemap').')';
            $lines[] = '- [HTML Sitemap]('.route('seo.html-sitemap').')';
            $lines[] = '- [RSS Feed]('.route('seo.feed').')';

            return implode("\n", $lines)."\n";
        });

        return response($text, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
