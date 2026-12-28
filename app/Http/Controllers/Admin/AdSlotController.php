<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdSlot;
use App\Models\Category;
use App\Models\Setting;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdSlotController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);

        return view('admin.ads.index', [
            'slots' => AdSlot::query()->orderBy('placement')->orderBy('priority')->get(),
            'placements' => AdSlot::PLACEMENTS,
            'providers' => AdSlot::PROVIDERS,
            'devices' => AdSlot::DEVICES,
            'pages' => AdSlot::PAGES,
            'categories' => Category::query()->with('translations')->orderBy('display_order')->get(),
            'adsMasterOn' => Setting::value('ads_master_enabled', '1') !== '0',
        ]);
    }

    public function toggleMaster(Request $request, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);

        $current = Setting::value('ads_master_enabled', '1') !== '0';
        Setting::query()->updateOrCreate(
            ['key' => 'ads_master_enabled'],
            ['value' => $current ? '0' : '1', 'group' => 'seo']
        );
        Cache::forget(Setting::CACHE_KEY);

        $state = $current ? 'disabled' : 'enabled';
        $logger->log('ads.master_toggled', "Global ads {$state}", null, [], $request->user());

        return back()->with('status', "All website advertisements {$state}.");
    }

    public function store(Request $request, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);

        $data = $this->validatedPayload($request);
        $slot = AdSlot::query()->create($data);

        $logger->log('ad_slot.created', "Created ad slot {$slot->name}", $slot, [], $request->user());

        return back()->with('status', 'Advertisement slot created.');
    }

    public function update(Request $request, AdSlot $ad, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);

        $ad->update($this->validatedPayload($request));
        $logger->log('ad_slot.updated', "Updated ad slot {$ad->name}", $ad, [], $request->user());

        return back()->with('status', 'Advertisement slot updated.');
    }

    public function destroy(Request $request, AdSlot $ad, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);
        $name = $ad->name;
        $ad->delete();
        $logger->log('ad_slot.deleted', "Deleted ad slot {$name}", null, [], $request->user());

        return back()->with('status', 'Advertisement slot deleted.');
    }

    private function validatedPayload(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'placement' => ['required', Rule::in(array_keys(AdSlot::PLACEMENTS))],
            'provider' => ['nullable', Rule::in(array_keys(AdSlot::PROVIDERS))],
            'label' => ['nullable', 'string', 'max:40'],
            'device_visibility' => ['nullable', Rule::in(array_keys(AdSlot::DEVICES))],
            'min_height' => ['nullable', 'integer', 'min:0', 'max:600'],
            'target_pages' => ['nullable', 'array'],
            'target_pages.*' => [Rule::in(array_keys(AdSlot::PAGES))],
            'excluded_categories' => ['nullable', 'array'],
            'excluded_categories.*' => ['integer'],
            'excluded_posts_raw' => ['nullable', 'string', 'max:500'],
            'ad_code' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'is_dismissible' => ['nullable', 'boolean'],
            'is_test_mode' => ['nullable', 'boolean'],
            'priority' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $excludedPosts = [];
        if (! empty($validated['excluded_posts_raw'])) {
            $excludedPosts = array_values(array_unique(array_filter(array_map('intval', explode(',', $validated['excluded_posts_raw'])))));
        }

        return [
            'name' => trim($validated['name']),
            'placement' => $validated['placement'],
            'provider' => $validated['provider'] ?? 'adsense',
            'label' => trim((string) ($validated['label'] ?? 'Advertisement')) ?: 'Advertisement',
            'device_visibility' => $validated['device_visibility'] ?? 'all',
            'min_height' => (int) ($validated['min_height'] ?? 90),
            'target_pages' => ! empty($validated['target_pages']) ? array_values($validated['target_pages']) : null,
            'excluded_categories' => ! empty($validated['excluded_categories']) ? array_values(array_map('intval', $validated['excluded_categories'])) : null,
            'excluded_posts' => ! empty($excludedPosts) ? $excludedPosts : null,
            'ad_code' => $validated['ad_code'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'is_dismissible' => $request->boolean('is_dismissible'),
            'is_test_mode' => $request->boolean('is_test_mode'),
            'priority' => (int) ($validated['priority'] ?? 0),
        ];
    }
}
