<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'date',
    'path',
    'views',
    'device_mobile',
    'device_desktop',
    'ref_search',
    'ref_social',
    'ref_direct',
    'ref_other',
])]
class DailyPageView extends Model
{
    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }
}
