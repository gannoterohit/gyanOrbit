<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TwoFactorAuth;
use App\Services\ActivityLogger;
use App\Support\Totp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class TwoFactorController extends Controller
{
    public function setup(Request $request): View|RedirectResponse
    {
        abort_unless($request->user(), 403);

        $user = $request->user();
        $tf = TwoFactorAuth::query()->where('user_id', $user->id)->first();

        // Recover gracefully if stored secret cannot be decrypted (e.g. APP_KEY changed after pull).
        // Use query builder update to bypass Eloquent's originalIsEquivalent() decryption of the corrupt value.
        if ($tf && $tf->hasUnreadableSecret()) {
            \Illuminate\Support\Facades\DB::table('two_factor_auth')
                ->where('id', $tf->id)
                ->update([
                    'secret' => \Illuminate\Support\Facades\Crypt::encryptString(Totp::generateSecret()),
                    'is_enabled' => false,
                    'recovery_codes' => null,
                    'updated_at' => now(),
                ]);
            $tf->refresh();
        }

        if ($tf?->is_enabled) {
            return view('admin.2fa.setup', [
                'enabled' => true,
                'recoveryCount' => is_array($tf->recovery_codes) ? count($tf->recovery_codes) : 0,
            ]);
        }

        $secret = $tf?->safeSecret() ?: Totp::generateSecret();
        if (! $tf) {
            TwoFactorAuth::query()->create([
                'user_id' => $user->id,
                'secret' => $secret,
                'is_enabled' => false,
                'recovery_codes' => null,
            ]);
        } elseif (! $tf->secret) {
            $tf->update(['secret' => $secret]);
        }

        $uri = Totp::provisioningUri($secret, $user->email);

        return view('admin.2fa.setup', [
            'enabled' => false,
            'secret' => $secret,
            'uri' => $uri,
        ]);
    }

    public function enable(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'size:6', 'digits:6'],
            'recovery_codes' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();
        $tf = TwoFactorAuth::query()->where('user_id', $user->id)->first();
        abort_if(! $tf, 404);
        abort_if($tf->is_enabled, 400, 'Two-factor authentication is already enabled.');

        $secret = $tf->safeSecret();
        if (! $secret || ! Totp::verifyCode($secret, $request->string('code'))) {
            return back()->withErrors(['code' => 'Invalid verification code.'])->withInput();
        }

        $plainRecoveryCodes = null;
        $hashedRecoveryCodes = null;
        if ($request->boolean('recovery_codes')) {
            $plainRecoveryCodes = Totp::generateRecoveryCodes();
            $hashedRecoveryCodes = array_map(fn (string $code) => Hash::make($code), $plainRecoveryCodes);
        }

        $tf->update([
            'secret' => $secret,
            'is_enabled' => true,
            'recovery_codes' => $hashedRecoveryCodes,
        ]);

        // Keep the user who just enabled 2FA verified in their current session.
        $request->session()->put('2fa_verified.'.$user->id, true);

        $logger->log('2fa.enabled', 'Two-factor authentication enabled for user #'.$user->id, null, [], $user);

        if ($plainRecoveryCodes) {
            return redirect()
                ->route('admin.2fa.recovery')
                ->with('recovery_codes', $plainRecoveryCodes)
                ->with('status', 'Two-factor authentication enabled. Save your recovery codes.');
        }

        return redirect()->route('admin.dashboard')->with('status', 'Two-factor authentication enabled.');
    }

    public function verifyForm(Request $request): View
    {
        abort_unless(session('2fa_user_id'), 403);
        return view('admin.2fa.verify');
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['nullable', 'string', 'size:6', 'digits:6'],
            'recovery_code' => ['nullable', 'string'],
        ]);

        $userId = session('2fa_user_id');
        abort_if(! $userId, 403);

        $throttleKey = '2fa-verify:'.$userId.':'.$request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors(['code' => "Too many attempts. Please try again in {$seconds} seconds."]);
        }

        $user = \App\Models\User::query()->findOrFail($userId);
        $tf = TwoFactorAuth::query()->where('user_id', $user->id)->first();

        $valid = false;
        if ($tf && $tf->is_enabled) {
            $secret = $tf->safeSecret();
            if ($request->filled('code') && ! $secret) {
                return back()->withErrors(['code' => 'Stored 2FA key cannot be decrypted (APP_KEY changed). Use a recovery code or re-setup 2FA.']);
            }
            if ($request->filled('code') && $secret && Totp::verifyCode($secret, $request->string('code'))) {
                $valid = true;
            } elseif ($request->filled('recovery_code') && $tf->recovery_codes) {
                $codes = (array) $tf->recovery_codes;
                $submitted = strtoupper(trim($request->string('recovery_code')));
                foreach ($codes as $idx => $stored) {
                    $matched = str_starts_with((string) $stored, '$2y$')
                        ? Hash::check($submitted, (string) $stored)
                        : hash_equals(strtoupper((string) $stored), $submitted);
                    if ($matched) {
                        $valid = true;
                        unset($codes[$idx]);
                        $tf->update(['recovery_codes' => empty($codes) ? null : array_values($codes)]);
                        break;
                    }
                }
            }
        }

        if (! $valid) {
            RateLimiter::hit($throttleKey, 300);
            return back()->withErrors(['code' => 'Invalid verification code.']);
        }

        RateLimiter::clear($throttleKey);
        $remember = (bool) session()->pull('2fa_remember', false);
        session()->forget('2fa_user_id');
        session()->put('2fa_verified.'.$userId, true);
        Auth::guard('web')->login($user, $remember);

        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect()->intended(route('admin.dashboard'))->with('status', 'Welcome back.');
    }

    public function disable(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $user = $request->user();
        if (! Hash::check($request->string('password')->toString(), $user->password)) {
            return back()->withErrors(['password' => 'Invalid password.']);
        }

        $tf = TwoFactorAuth::query()->where('user_id', $user->id)->first();
        if ($tf) {
            $tf->update(['is_enabled' => false, 'secret' => null, 'recovery_codes' => null]);
        }
        $request->session()->forget('2fa_verified.'.$user->id);

        $logger->log('2fa.disabled', 'Two-factor authentication disabled for user #'.$user->id, null, [], $user);

        return redirect()->route('admin.dashboard')->with('status', 'Two-factor authentication disabled.');
    }

    public function recovery(Request $request): View
    {
        $codes = $request->session()->get('recovery_codes');
        abort_if(! is_array($codes) || empty($codes), 403);

        return view('admin.2fa.recovery', ['codes' => $codes]);
    }
}
