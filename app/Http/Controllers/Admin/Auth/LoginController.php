<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LoginRequest;
use App\Services\ActivityLogger;
use App\Services\Auth\AdminAuthenticator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('admin.auth.login');
    }

    public function store(
        LoginRequest $request,
        AdminAuthenticator $authenticator,
        ActivityLogger $activity,
    ): RedirectResponse {
        $request->ensureIsNotRateLimited();

        $result = $authenticator->attempt(
            $request->string('email')->toString(),
            $request->string('password')->toString(),
            $request->boolean('remember'),
        );

        if ($result === AdminAuthenticator::INACTIVE) {
            $request->hitRateLimiter();
            $activity->log('auth.login_inactive', 'Inactive account tried to sign in.', properties: [
                'email' => $request->string('email')->toString(),
            ]);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'This account is not active.']);
        }

        if ($result !== AdminAuthenticator::OK) {
            $request->hitRateLimiter();
            $activity->log('auth.login_failed', 'Failed admin sign-in.', properties: [
                'email' => $request->string('email')->toString(),
            ]);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'These credentials do not match our records.']);
        }

        $request->clearRateLimiter();
        $request->session()->regenerate();
        $request->session()->forget('2fa_verified.'.$request->user()->id);

        $activity->log('auth.login', 'Signed in to the admin panel.', user: $request->user());

        $tf = \App\Models\TwoFactorAuth::query()->where('user_id', $request->user()->id)->first();
        if ($tf && $tf->is_enabled) {
            $request->session()->put('2fa_user_id', $request->user()->id);
            return redirect()->route('admin.2fa.verify');
        }

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request, ActivityLogger $activity): RedirectResponse
    {
        $activity->log('auth.logout', 'Signed out of the admin panel.', user: $request->user());

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
