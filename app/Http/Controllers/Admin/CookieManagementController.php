<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CookieCategory;
use App\Models\CookieConsent;
use App\Models\CookieItem;
use App\Models\Setting;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CookieManagementController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('cookies.manage'), 403);

        $range = in_array($request->query('range'), ['today', '7d', '30d', 'all'], true) ? $request->query('range') : 'all';
        $base = CookieConsent::query()
            ->when($range === 'today', fn ($q) => $q->whereDate('consented_at', today()))
            ->when($range === '7d', fn ($q) => $q->where('consented_at', '>=', now()->subDays(7)))
            ->when($range === '30d', fn ($q) => $q->where('consented_at', '>=', now()->subDays(30)));

        $settings = Setting::query()
            ->whereIn('key', ['cookie_banner_enabled', 'cookie_policy_version', 'cookie_banner_text', 'cookie_expiry_days'])
            ->pluck('value', 'key');

        $stats = [
            'total' => (clone $base)->count(),
            'accepted_all' => (clone $base)->where('status', 'accepted_all')->count(),
            'essential_only' => (clone $base)->where('status', 'essential_only')->count(),
            'custom' => (clone $base)->where('status', 'custom')->count(),
            'analytics' => (clone $base)->where('analytics', true)->count(),
            'functional' => (clone $base)->where('functional', true)->count(),
            'advertising' => (clone $base)->where('advertising', true)->count(),
            'performance' => (clone $base)->where('performance', true)->count(),
        ];

        $recent = (clone $base)->latest('id')->paginate(20)->withQueryString();
        $categories = CookieCategory::query()->orderBy('display_order')->get();
        $cookieItems = CookieItem::query()->with('category')->orderBy('cookie_category_id')->orderBy('name')->get();

        return view('admin.cookies.index', [
            'range' => $range,
            'settings' => $settings,
            'stats' => $stats,
            'recent' => $recent,
            'categories' => $categories,
            'cookieItems' => $cookieItems,
        ]);
    }

    public function updateSettings(Request $request, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cookies.manage'), 403);

        $validated = $request->validate([
            'cookie_banner_enabled' => ['nullable', 'boolean'],
            'cookie_policy_version' => ['required', 'string', 'max:20'],
            'cookie_banner_text' => ['nullable', 'string', 'max:400'],
            'cookie_expiry_days' => ['nullable', 'integer', 'min:1', 'max:365'],
        ]);

        $pairs = [
            'cookie_banner_enabled' => $request->boolean('cookie_banner_enabled') ? '1' : '0',
            'cookie_policy_version' => trim($validated['cookie_policy_version']) ?: '1.0',
            'cookie_banner_text' => trim((string) ($validated['cookie_banner_text'] ?? '')),
            'cookie_expiry_days' => (string) ($validated['cookie_expiry_days'] ?? 180),
        ];

        foreach ($pairs as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => 'privacy'],
            );
        }

        Cache::forget(Setting::CACHE_KEY);
        $logger->log('cookies.settings_updated', 'Updated cookie consent banner settings.', null, [
            'policy_version' => $pairs['cookie_policy_version'],
            'enabled' => $pairs['cookie_banner_enabled'],
        ], $request->user());

        return back()->with('status', 'Cookie consent settings saved.');
    }

    public function storeCookie(Request $request, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cookies.manage'), 403);

        $validated = $request->validate([
            'cookie_category_id' => ['required', 'integer', 'exists:cookie_categories,id'],
            'name' => ['required', 'string', 'max:80'],
            'provider' => ['required', 'string', 'max:120'],
            'domain' => ['nullable', 'string', 'max:120'],
            'duration' => ['required', 'string', 'max:60'],
            'party_type' => ['required', 'in:first_party,third_party'],
            'purpose' => ['nullable', 'string', 'max:400'],
        ]);

        $item = CookieItem::query()->updateOrCreate(
            ['name' => trim($validated['name']), 'provider' => trim($validated['provider'])],
            [
                'cookie_category_id' => $validated['cookie_category_id'],
                'domain' => trim((string) ($validated['domain'] ?? '')) ?: 'Current host',
                'duration' => trim($validated['duration']),
                'party_type' => $validated['party_type'],
                'purpose' => trim((string) ($validated['purpose'] ?? '')),
                'is_active' => true,
            ],
        );

        $logger->log('cookies.item_saved', "Saved cookie catalog entry {$item->name}.", null, ['provider' => $item->provider], $request->user());

        return back()->with('status', "Cookie \"{$item->name}\" saved to catalog.");
    }

    public function toggleCookie(Request $request, CookieItem $item): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cookies.manage'), 403);
        $item->update(['is_active' => ! $item->is_active]);

        return back()->with('status', 'Cookie status updated.');
    }

    public function destroyCookie(Request $request, CookieItem $item): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cookies.manage'), 403);
        $item->delete();

        return back()->with('status', 'Cookie removed from catalog.');
    }

    public function export(Request $request): StreamedResponse
    {
        abort_unless($request->user()->hasPermission('cookies.manage'), 403);

        $fileName = 'gyanorbit-cookie-consents-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Visitor ID', 'Status', 'Analytics', 'Functional', 'Advertising', 'Performance', 'Policy Version', 'Consented At']);

            CookieConsent::query()->orderByDesc('id')->chunk(500, function ($rows) use ($handle): void {
                foreach ($rows as $row) {
                    fputcsv($handle, \App\Support\CsvSanitizer::row([
                        $row->visitor_id,
                        $row->status,
                        $row->analytics ? 'Yes' : 'No',
                        $row->functional ? 'Yes' : 'No',
                        $row->advertising ? 'Yes' : 'No',
                        $row->performance ? 'Yes' : 'No',
                        $row->policy_version,
                        $row->consented_at?->toDateTimeString() ?? '',
                    ]));
                }
            });

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
