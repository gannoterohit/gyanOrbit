<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (
            $request->is('admin', 'admin/*', 'up', 'robots.txt')
            || $request->user() !== null
        ) {
            return $next($request);
        }

        if (! Schema::hasTable('settings')) {
            return $next($request);
        }

        if (Setting::value('maintenance_mode', '0') === '1') {
            $message = trim((string) Setting::value(
                'maintenance_message',
                'GyanOrbit is currently undergoing scheduled maintenance. Please check back shortly.'
            ));
            $siteName = trim((string) Setting::value('site_name', 'GyanOrbit')) ?: 'GyanOrbit';

            return response()->view('errors.maintenance', [
                'siteName' => $siteName,
                'message' => $message,
            ], 503, [
                'Retry-After' => '3600',
            ]);
        }

        return $next($request);
    }
}
