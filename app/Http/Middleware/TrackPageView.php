<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class TrackPageView
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            if (! $this->shouldTrack($request, $response)) {
                return $response;
            }

            if (! Schema::hasTable('daily_page_views')) {
                return $response;
            }

            $path = '/'.ltrim($request->path(), '/');
            $path = substr($path === '/' ? '/' : rtrim($path, '/'), 0, 255);
            $today = now()->toDateString();

            // Deduplicate per browser session + path + day so F5 refreshes don't inflate counts
            if ($request->hasSession()) {
                $key = 'pv_'.sha1($today.'|'.$path);
                if ($request->session()->has($key)) {
                    return $response;
                }
                $request->session()->put($key, 1);
            }

            $isMobile = $this->isMobile($request->userAgent() ?? '');
            $refBucket = $this->classifyReferrer($request->headers->get('referer'), $request->getHost());

            $deviceCol = $isMobile ? 'device_mobile' : 'device_desktop';
            $refCol = 'ref_'.$refBucket;

            $existing = DB::table('daily_page_views')
                ->where('date', $today)
                ->where('path', $path)
                ->exists();

            if ($existing) {
                DB::table('daily_page_views')
                    ->where('date', $today)
                    ->where('path', $path)
                    ->incrementEach([
                        'views' => 1,
                        $deviceCol => 1,
                        $refCol => 1,
                    ], ['updated_at' => now()]);
            } else {
                DB::table('daily_page_views')->insertOrIgnore([
                    'date' => $today,
                    'path' => $path,
                    'views' => 1,
                    'device_mobile' => $isMobile ? 1 : 0,
                    'device_desktop' => $isMobile ? 0 : 1,
                    'ref_search' => $refBucket === 'search' ? 1 : 0,
                    'ref_social' => $refBucket === 'social' ? 1 : 0,
                    'ref_direct' => $refBucket === 'direct' ? 1 : 0,
                    'ref_other' => $refBucket === 'other' ? 1 : 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        } catch (Throwable) {
            // Never let analytics tracking break a public page response
        }

        return $response;
    }

    private function shouldTrack(Request $request, Response $response): bool
    {
        if ($request->method() !== 'GET' || $response->getStatusCode() !== 200) {
            return false;
        }

        if ($request->expectsJson() || $request->ajax() || $request->user() !== null) {
            return false;
        }

        if ($request->is('admin', 'admin/*', 'api/*', 'sitemap', 'sitemap.xml', 'feed.xml', 'robots.txt', 'up', 'storage/*', 'css/*', 'js/*', 'images/*')) {
            return false;
        }

        $ua = strtolower((string) $request->userAgent());
        if ($ua === '' || preg_match('/bot|crawl|spider|slurp|bingpreview|facebookexternalhit|whatsapp|headless|lighthouse|curl|wget/', $ua)) {
            return false;
        }

        $contentType = strtolower((string) $response->headers->get('Content-Type', ''));
        if ($contentType !== '' && ! str_contains($contentType, 'text/html')) {
            return false;
        }

        return true;
    }

    private function isMobile(string $ua): bool
    {
        return (bool) preg_match('/android|iphone|ipad|ipod|mobile|opera mini|iemobile/i', $ua);
    }

    private function classifyReferrer(?string $referer, string $host): string
    {
        $referer = trim((string) $referer);
        if ($referer === '') {
            return 'direct';
        }

        $refHost = strtolower((string) parse_url($referer, PHP_URL_HOST));
        if ($refHost === '' || $refHost === strtolower($host)) {
            return 'direct';
        }

        if (preg_match('/google\.|bing\.|yahoo\.|duckduckgo\.|yandex\.|baidu\.|ecosia\./', $refHost)) {
            return 'search';
        }

        if (preg_match('/facebook\.|fb\.|instagram\.|whatsapp\.|twitter\.|t\.co|x\.com|linkedin\.|pinterest\.|telegram\.|t\.me|youtube\.|reddit\./', $refHost)) {
            return 'social';
        }

        return 'other';
    }
}
