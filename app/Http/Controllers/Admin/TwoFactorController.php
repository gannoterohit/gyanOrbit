<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TwoFactorAuth;
use App\Support\Totp;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class TwoFactorController extends Controller
{
    public function setup(Request $request): View|RedirectResponse
    {
        abort_unless($request->user(), 403);

        $user = $request->user();
        $tf = TwoFactorAuth::query()->where('user_id', $user->id)->first();

        if ($tf?->is_enabled) {
            return view('admin.2fa.setup', [
                'enabled' => true,
                'recoveryCount' => is_array($tf->recovery_codes) ? count($tf->recovery_codes) : 0,
            ]);
        }

        $secret = $tf?->secret ?: Totp::generateSecret();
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

        if (! Totp::verifyCode($tf->secret, $request->string('code'))) {
            return back()->withErrors(['code' => 'Invalid verification code.'])->withInput();
        }

        $recoveryCodes = null;
        if ($request->boolean('recovery_codes')) {
            $recoveryCodes = Totp::generateRecoveryCodes();
        }

        $tf->update([
            'secret' => $tf->secret,
            'is_enabled' => true,
            'recovery_codes' => $recoveryCodes,
        ]);

        // Keep the user who just enabled 2FA verified in their current session.
        $request->session()->put('2fa_verified.'.$user->id, true);

        $logger->log('2fa.enabled', 'Two-factor authentication enabled for user #'.$user->id, null, [], $user);

        if ($recoveryCodes) {
            return redirect()->route('admin.2fa.recovery', ['codes' => implode(' ', $recoveryCodes)])->with('status', 'Two-factor authentication enabled. Save your recovery codes.');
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

        $user = \App\Models\User::query()->findOrFail($userId);
        $tf = TwoFactorAuth::query()->where('user_id', $user->id)->first();

        $valid = false;
        if ($tf && $tf->is_enabled) {
            if ($request->filled('code') && Totp::verifyCode($tf->secret, $request->string('code'))) {
                $valid = true;
            } elseif ($request->filled('recovery_code') && $tf->recovery_codes) {
                $codes = (array) $tf->recovery_codes;
                $code = strtoupper(trim($request->string('recovery_code')));
                if (in_array($code, $codes, true)) {
                    $valid = true;
                    $codes = array_values(array_filter($codes, fn ($c) => $c !== $code));
                    $tf->update(['recovery_codes' => empty($codes) ? null : $codes]);
                }
            }
        }

        if (! $valid) {
            return back()->withErrors(['code' => 'Invalid verification code.']);
        }

        session()->forget('2fa_user_id');
        session()->put('2fa_verified.'.$userId, true);
        Auth::guard('web')->login($user, true);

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
        abort_if(! password_verify($request->string('password'), $user->password), 403, 'Invalid password.');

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
        $codes = $request->query('codes');
        abort_if(! $codes, 403);

        return view('admin.2fa.recovery', ['codes' => explode(' ', $codes)]);
    }
}
