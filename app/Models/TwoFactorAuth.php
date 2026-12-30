<?php

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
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

    /**
     * Safely read the decrypted 2FA secret without crashing if APP_KEY changed
     * (e.g. after git pull/deploy to a machine with a different .env APP_KEY).
     */
    public function safeSecret(): ?string
    {
        try {
            $value = $this->secret;

            return is_string($value) && $value !== '' ? $value : null;
        } catch (DecryptException) {
            return null;
        }
    }

    public function hasUnreadableSecret(): bool
    {
        $raw = $this->getRawOriginal('secret');

        return ! empty($raw) && $this->safeSecret() === null;
    }
}
