<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'cookie_category_id',
    'name',
    'provider',
    'domain',
    'duration',
    'party_type',
    'purpose',
    'is_active',
])]
class CookieItem extends Model
{
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(CookieCategory::class, 'cookie_category_id');
    }
}
