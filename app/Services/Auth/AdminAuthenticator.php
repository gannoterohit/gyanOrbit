<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthenticator
{
    public const OK = 'ok';

    public const INVALID = 'invalid';

    public const INACTIVE = 'inactive';

    public function attempt(string $email, string $password, bool $remember = false): string
    {
        $user = User::query()->where('email', $email)->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            return self::INVALID;
        }

        if ($user->status !== 'active') {
            return self::INACTIVE;
        }

        Auth::login($user, $remember);
        $user->forceFill(['last_login_at' => now()])->save();

        return self::OK;
    }
}
