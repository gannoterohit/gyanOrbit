<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'visitor_id',
    'status',
    'analytics',
    'functional',
    'advertising',
    'performance',
    'policy_version',
    'consented_at',
])]
class CookieConsent extends Model
{
    protected function casts(): array
    {
        return [
            'analytics' => 'boolean',
            'functional' => 'boolean',
            'advertising' => 'boolean',
            'performance' => 'boolean',
            'consented_at' => 'datetime',
        ];
    }
}
