<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class HandleRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('GET') || $request->is('admin*')) {
            return $next($request);
        }

        if (! Schema::hasTable('redirects')) {
            return $next($request);
        }

        $path = '/'.ltrim($request->path(), '/');

        $redirect = Redirect::query()
            ->where('source_path', $path)
            ->where('is_active', true)
            ->first();

        if ($redirect !== null) {
            $redirect->increment('hits');

            return redirect($redirect->target_url, $redirect->status_code);
        }

        return $next($request);
    }
}
