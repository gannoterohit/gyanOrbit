<?php

namespace App\Models;

use App\Models\Concerns\ClearsSitemapCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['parent_id', 'slug', 'image_path', 'status', 'display_order'])]
class Category extends Model
{
    use ClearsSitemapCache, SoftDeletes;

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('display_order')->orderBy('id');
    }

    public function translations(): HasMany
    {
        return $this->hasMany(CategoryTranslation::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function translation(string $locale): ?CategoryTranslation
    {
        return $this->translations->firstWhere('locale', $locale)
            ?? $this->translations->firstWhere('locale', 'en')
            ?? $this->translations->first();
    }

    public function displayName(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $this->translation($locale)?->name ?? $this->slug;
    }

    public function imageUrl(): ?string
    {
        $path = trim((string) $this->image_path);
        if ($path === '') {
            return null;
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset(ltrim($path, '/'));
    }

    public function fullHierarchyLabel(?string $locale = null): string
    {
        $parts = [$this->displayName($locale)];
        $parent = $this->parent;
        $depth = 0;
        while ($parent && $depth < 5) {
            array_unshift($parts, $parent->displayName($locale));
            $parent = $parent->parent;
            $depth++;
        }

        return implode(' › ', $parts);
    }
}
