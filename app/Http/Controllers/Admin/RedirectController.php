<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Redirect;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RedirectController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()->hasPermission('seo.manage'), 403);

        return view('admin.redirects.index', [
            'redirects' => Redirect::query()->latest('id')->paginate(25),
        ]);
    }

    public function store(Request $request, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('seo.manage'), 403);

        $validated = $request->validate([
            'source_path' => ['required', 'string', 'max:255'],
            'target_url' => [
                'required',
                'string',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $url = trim((string) $value);
                    $isRelative = str_starts_with($url, '/') && ! str_starts_with($url, '//');
                    $isHttp = filter_var($url, FILTER_VALIDATE_URL) !== false
                        && in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true);
                    if (! $isRelative && ! $isHttp) {
                        $fail('The target URL must be a relative path starting with / or a valid http/https URL.');
                    }
                },
            ],
            'status_code' => ['required', Rule::in([301, 302])],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $source = '/'.ltrim(trim($validated['source_path']), '/');

        if (Redirect::query()->where('source_path', $source)->exists()) {
            return back()->withInput()->withErrors(['source_path' => 'A redirect for this source path already exists.']);
        }

        $redirect = Redirect::query()->create([
            'source_path' => $source,
            'target_url' => trim($validated['target_url']),
            'status_code' => (int) $validated['status_code'],
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        $logger->log('redirect.created', "Created redirect {$source} -> {$redirect->target_url}", $redirect, [], $request->user());

        return redirect()
            ->route('admin.redirects.index')
            ->with('status', 'Redirect created.');
    }

    public function destroy(Request $request, Redirect $redirect, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('seo.manage'), 403);
        $source = $redirect->source_path;
        $redirect->delete();

        $logger->log('redirect.deleted', "Deleted redirect {$source}", null, [], $request->user());

        return redirect()
            ->route('admin.redirects.index')
            ->with('status', 'Redirect deleted.');
    }
}
