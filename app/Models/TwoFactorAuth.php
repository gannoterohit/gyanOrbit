<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'secret', 'is_enabled', 'recovery_codes'])]
class TwoFactorAuth extends Model
{
    protected $table = 'two_factor_auth';

    protected function casts(): array
    {
        return [
            'secret' => 'encrypted',
            'is_enabled' => 'boolean',
            'recovery_codes' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
