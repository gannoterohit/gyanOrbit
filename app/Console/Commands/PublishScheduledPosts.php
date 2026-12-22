<?php

namespace App\Console\Commands;

use App\Models\PostTranslation;
use Illuminate\Console\Command;

class PublishScheduledPosts extends Command
{
    protected $signature = 'posts:publish-scheduled';

    protected $description = 'Publish article translations whose scheduled time has arrived.';

    public function handle(): int
    {
        $count = PostTranslation::query()
            ->where('status', 'scheduled')
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now())
            ->update([
                'status' => 'published',
                'published_at' => now(),
                'scheduled_at' => null,
            ]);

        $this->info("Published {$count} scheduled article(s).");

        return self::SUCCESS;
    }
}
