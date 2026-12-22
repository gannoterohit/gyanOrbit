<?php

namespace App\Models;

use App\Models\Concerns\ClearsSitemapCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['slug', 'status', 'show_in_footer', 'display_order'])]
class Page extends Model
{
    use ClearsSitemapCache;

    protected function casts(): array
    {
        return [
            'show_in_footer' => 'boolean',
        ];
    }

    public function translations(): HasMany
    {
        return $this->hasMany(PageTranslation::class);
    }

    public function translation(string $locale): ?PageTranslation
    {
        return $this->translations->firstWhere('locale', $locale)
            ?? $this->translations->firstWhere('locale', 'en')
            ?? $this->translations->first();
    }
}
