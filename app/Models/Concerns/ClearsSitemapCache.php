<?php

namespace App\Models\Concerns;

use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Cache;

trait ClearsSitemapCache
{
    public static function bootClearsSitemapCache(): void
    {
        $flush = static function (): void {
            Cache::forget(SeoController::SITEMAP_CACHE_KEY);
            Cache::forget('gyanorbit.llms.txt');
        };

        static::saved($flush);
        static::deleted($flush);

        if (method_exists(static::class, 'restored')) {
            static::restored($flush);
        }
    }
}
