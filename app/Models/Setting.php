<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

#[Fillable(['key', 'value', 'group'])]
class Setting extends Model
{
    public const CACHE_KEY = 'gyanorbit.settings.map';

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * @return array<string, string|null>
     */
    public static function allCached(): array
    {
        return Cache::remember(self::CACHE_KEY, 3600, function (): array {
            return static::query()->pluck('value', 'key')->all();
        });
    }

    public static function value(string $key, ?string $default = null): ?string
    {
        $map = static::allCached();
        $value = $map[$key] ?? null;

        return $value === null || $value === '' ? $default : $value;
    }
}
