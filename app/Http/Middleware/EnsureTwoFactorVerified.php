<?php

namespace App\Http\Middleware;

use App\Models\TwoFactorAuth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        // Allow verification & logout routes without looping.
        if ($request->routeIs('admin.2fa.verify', 'admin.2fa.verify.submit', 'admin.logout')) {
            return $next($request);
        }

        $tf = TwoFactorAuth::query()->where('user_id', $user->id)->first();

        if ($tf && $tf->is_enabled && ! $request->session()->get('2fa_verified.'.$user->id, false)) {
            $request->session()->put('2fa_user_id', $user->id);

            return redirect()->route('admin.2fa.verify');
        }

        return $next($request);
    }
}
