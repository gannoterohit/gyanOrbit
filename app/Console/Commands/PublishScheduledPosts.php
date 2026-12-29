<?php

namespace App\Console\Commands;

use App\Http\Controllers\SeoController;
use App\Models\PostTranslation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class PublishScheduledPosts extends Command
{
    protected $signature = 'posts:publish-scheduled';

    protected $description = 'Publish article translations whose scheduled time has arrived.';

    public function handle(): int
    {
        $due = PostTranslation::query()
            ->where('status', 'scheduled')
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now())
            ->get();

        $count = 0;
        foreach ($due as $translation) {
            $translation->update([
                'status' => 'published',
                'published_at' => now(),
                'scheduled_at' => null,
            ]);
            $count++;
        }

        if ($count > 0) {
            Cache::forget(SeoController::SITEMAP_CACHE_KEY);
            Cache::forget('gyanorbit.llms.txt');
        }

        $this->info("Published {$count} scheduled article(s).");

        return self::SUCCESS;
    }
}
