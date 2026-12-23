<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['slug', 'name', 'description', 'is_essential', 'is_active', 'display_order'])]
class CookieCategory extends Model
{
    protected function casts(): array
    {
        return [
            'is_essential' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function cookies(): HasMany
    {
        return $this->hasMany(CookieItem::class);
    }
}
