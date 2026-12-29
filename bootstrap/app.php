<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use App\Console\Commands\CheckBrokenLinks;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        if ($trustedProxies = env('TRUSTED_PROXIES')) {
            $middleware->trustProxies(at: $trustedProxies === '*' ? '*' : array_map('trim', explode(',', $trustedProxies)));
        }
        $middleware->prepend(\App\Http\Middleware\HandleRedirects::class);

        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
            \App\Http\Middleware\CheckMaintenanceMode::class,
            \App\Http\Middleware\TrackPageView::class,
        ]);

        $middleware->alias([
            'active' => \App\Http\Middleware\EnsureActiveAccount::class,
            'permission' => \App\Http\Middleware\EnsurePermission::class,
            '2fa' => \App\Http\Middleware\EnsureTwoFactorVerified::class,
        ]);

        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->redirectUsersTo(fn (Request $request) => route('admin.dashboard'));
    })
    ->withCommands([CheckBrokenLinks::class])
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
