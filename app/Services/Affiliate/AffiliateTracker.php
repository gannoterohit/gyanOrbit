<?php

namespace App\Services\Affiliate;

use App\Models\AffiliateClick;
use App\Models\AffiliateLink;
use App\Models\PostTranslation;
use Illuminate\Http\Request;

class AffiliateTracker
{
    public function recordClick(Request $request, AffiliateLink $link): void
    {
        // Never count logged-in admin/staff preview clicks
        if ($request->user() !== null) {
            return;
        }

        $ua = (string) ($request->userAgent() ?? '');
        if ($this->isBot($ua)) {
            return;
        }

        $ip = (string) ($request->ip() ?? '');
        $visitorHash = hash('sha256', $ip.'|'.$ua.'|'.config('app.key'));

        // Duplicate click filter: same visitor + same link within last 60 seconds is skipped from unique count
        $alreadyClickedToday = AffiliateClick::query()
            ->where('affiliate_link_id', $link->id)
            ->where('visitor_hash', $visitorHash)
            ->where('clicked_at', '>=', now()->subHours(24))
            ->exists();

        $isUnique = ! $alreadyClickedToday;
        $referrer = trim((string) $request->headers->get('referer', ''));
        $postId = $this->resolvePostId($request, $link, $referrer);

        AffiliateClick::query()->create([
            'affiliate_link_id' => $link->id,
            'affiliate_partner_id' => $link->affiliate_partner_id,
            'post_id' => $postId,
            'visitor_hash' => $visitorHash,
            'ip_address' => null, // Privacy-conscious: store salted hash instead of raw IP
            'user_agent' => substr($ua, 0, 255),
            'referrer_url' => $referrer !== '' ? substr($referrer, 0, 500) : null,
            'campaign' => $link->campaign?->slug ?? ($request->query('campaign') ? substr((string) $request->query('campaign'), 0, 120) : null),
            'utm_source' => $request->query('utm_source') ? substr((string) $request->query('utm_source'), 0, 100) : null,
            'utm_medium' => $request->query('utm_medium') ? substr((string) $request->query('utm_medium'), 0, 100) : null,
            'utm_campaign' => $request->query('utm_campaign') ? substr((string) $request->query('utm_campaign'), 0, 120) : null,
            'device_type' => $this->parseDevice($ua),
            'browser' => $this->parseBrowser($ua),
            'os' => $this->parseOs($ua),
            'country' => $request->header('CF-IPCountry') ? substr((string) $request->header('CF-IPCountry'), 0, 10) : null,
            'is_unique' => $isUnique,
            'clicked_at' => now(),
        ]);

        if ($isUnique) {
            $link->incrementEach(['click_count' => 1, 'unique_click_count' => 1]);
        } else {
            $link->increment('click_count');
        }
    }

    private function isBot(string $ua): bool
    {
        if ($ua === '') {
            return true;
        }

        return (bool) preg_match('/bot|crawl|spider|slurp|facebookexternalhit|whatsapp|lighthouse|headless|curl|wget|pingdom|uptime/i', $ua);
    }

    private function resolvePostId(Request $request, AffiliateLink $link, string $referrer): ?int
    {
        $queryPost = (int) $request->query('post_id', 0);
        if ($queryPost > 0) {
            return $queryPost;
        }

        if ($referrer !== '') {
            $path = trim((string) parse_url($referrer, PHP_URL_PATH), '/');
            if (preg_match('#(?:^|/)(en|hi|hi-latn)/([^/?#]+)$#i', $path, $m)) {
                $postId = PostTranslation::query()
                    ->whereRaw('LOWER(locale) = ?', [strtolower($m[1])])
                    ->where('slug', $m[2])
                    ->value('post_id');
                if ($postId) {
                    return (int) $postId;
                }
            }
        }

        return $link->post_id;
    }

    private function parseDevice(string $ua): string
    {
        if (preg_match('/tablet|ipad/i', $ua)) {
            return 'tablet';
        }
        if (preg_match('/android|iphone|ipod|mobile|opera mini|iemobile/i', $ua)) {
            return 'mobile';
        }

        return 'desktop';
    }

    private function parseBrowser(string $ua): string
    {
        return match (true) {
            (bool) preg_match('/Edg/i', $ua) => 'Edge',
            (bool) preg_match('/OPR|Opera/i', $ua) => 'Opera',
            (bool) preg_match('/Chrome/i', $ua) => 'Chrome',
            (bool) preg_match('/Safari/i', $ua) => 'Safari',
            (bool) preg_match('/Firefox/i', $ua) => 'Firefox',
            default => 'Other',
        };
    }

    private function parseOs(string $ua): string
    {
        return match (true) {
            (bool) preg_match('/Windows/i', $ua) => 'Windows',
            (bool) preg_match('/Android/i', $ua) => 'Android',
            (bool) preg_match('/iPhone|iPad|iOS/i', $ua) => 'iOS',
            (bool) preg_match('/Macintosh|Mac OS/i', $ua) => 'macOS',
            (bool) preg_match('/Linux/i', $ua) => 'Linux',
            default => 'Other',
        };
    }
}
