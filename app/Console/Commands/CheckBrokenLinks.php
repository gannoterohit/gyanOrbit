<?php

namespace App\Console\Commands;

use App\Models\BrokenLink;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class CheckBrokenLinks extends Command
{
    protected $signature = 'gyanorbit:check-broken-links {--limit=50 : Max links to check per run}';
    protected $description = 'Scan published content for broken outbound links and log them.';

    public function handle(): int
    {
        $limit = (int) $this->option('limit');
        $count = 0;

        // Extract outbound links from published article content (chunked for low memory)
        $outbound = [];
        Post::query()
            ->whereHas('translations', fn ($q) => $q->where('status', 'published'))
            ->with('translations')
            ->chunkById(100, function ($posts) use (&$outbound): void {
                foreach ($posts as $post) {
                    foreach ($post->translations as $tr) {
                        if ($tr->status !== 'published') {
                            continue;
                        }
                        preg_match_all('/<a\s+[^>]*href=["\']([^"\']+)["\']/i', $tr->content ?? '', $matches);
                        foreach ($matches[1] as $href) {
                            if (Str::startsWith($href, 'http') && ! Str::contains($href, config('app.url')) && $this->isPublicUrl($href)) {
                                $outbound[$href] = true;
                            }
                        }
                    }
                }
            });

        $checked = 0;
        foreach (array_keys($outbound) as $target) {
            if ($checked >= $limit) {
                break;
            }
            $checked++;
            $count++;

            try {
                $resp = Http::timeout(5)->head($target);
                if (in_array($resp->status(), [403, 405], true)) {
                    $resp = Http::timeout(5)->get($target);
                }
                if ($resp->status() >= 400) {
                    BrokenLink::query()->updateOrCreate(
                        ['target_url' => $target],
                        ['source_url' => 'content-scan', 'status_code' => (string) $resp->status(), 'checked_at' => now()->toDateTimeString()]
                    );
                    $this->warn("Broken: {$target} ({$resp->status()})");
                }
            } catch (\Throwable $e) {
                BrokenLink::query()->updateOrCreate(
                    ['target_url' => $target],
                    ['source_url' => 'content-scan', 'status_code' => 'error', 'checked_at' => now()->toDateTimeString()]
                );
                $this->warn("Error: {$target} (" . $e->getMessage() . ")");
            }
        }

        $this->info("Checked {$count} outbound link(s).");

        return self::SUCCESS;
    }

    private function isPublicUrl(string $url): bool
    {
        $parts = parse_url($url);
        if (! is_array($parts)) {
            return false;
        }
        $scheme = strtolower($parts['scheme'] ?? '');
        $host = strtolower($parts['host'] ?? '');
        if (! in_array($scheme, ['http', 'https'], true) || $host === '') {
            return false;
        }
        if ($host === 'localhost' || str_ends_with($host, '.local') || str_ends_with($host, '.internal')) {
            return false;
        }
        $ip = filter_var($host, FILTER_VALIDATE_IP) ? $host : gethostbyname($host);
        if (! filter_var($ip, FILTER_VALIDATE_IP)) {
            return false;
        }

        return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
    }
}
