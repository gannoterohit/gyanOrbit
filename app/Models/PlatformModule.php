<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'name', 'category', 'description', 'is_enabled', 'display_order', 'config'])]
class PlatformModule extends Model
{
    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'config' => 'array',
        ];
    }

    public static function enabled(string $slug, bool $default = true): bool
    {
        try {
            $val = static::query()->where('slug', $slug)->value('is_enabled');

            return $val === null ? $default : (bool) $val;
        } catch (\Throwable) {
            return $default;
        }
    }
}
