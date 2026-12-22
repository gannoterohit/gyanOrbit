<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'placement', 'ad_code', 'is_active', 'priority'])]
class AdSlot extends Model
{
    public const PLACEMENTS = [
        'homepage_top' => 'Homepage Top',
        'homepage_between' => 'Homepage Between Sections',
        'article_below_title' => 'Article Below Title',
        'article_middle' => 'Article Middle',
        'article_bottom' => 'Article Bottom',
        'sidebar' => 'Sidebar',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
