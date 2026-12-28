<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdSlot;
use App\Models\Category;
use App\Models\Setting;
use App\Services\ActivityLogger;
use App\Services\Admin\MediaManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdSlotController extends Controller
{
    public function dashboard(Request $request): View
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);

        $slots = AdSlot::query()->get();
        $publisherId = trim((string) Setting::value('adsense_publisher_id', ''));
        $validPub = (bool) preg_match('/^ca-pub-[0-9]{16}$/i', $publisherId);
        $adsenseEnabled = Setting::value('adsense_enabled', '0') === '1';
        $autoAdsEnabled = Setting::value('adsense_auto_ads_enabled', '0') === '1';
        $manualAdsEnabled = Setting::value('adsense_manual_ads_enabled', '1') !== '0';
        $adsMasterOn = Setting::value('ads_master_enabled', '1') !== '0';
        $adsTxtRaw = trim((string) Setting::value('adsense_ads_txt_content', ''));
        $adsTxtHasGoogle = $adsTxtRaw !== '' && str_contains(strtolower($adsTxtRaw), 'google.com');
        $lastUpdated = Setting::query()
            ->whereIn('key', [
                'ads_master_enabled',
                'adsense_enabled',
                'adsense_publisher_id',
                'adsense_auto_ads_enabled',
                'adsense_manual_ads_enabled',
                'adsense_ads_txt_content',
                'adsense_verification_method',
            ])
            ->max('updated_at');

        $statusLabel = 'Disabled';
        $statusTone = 'slate';
        if ($adsenseEnabled && $validPub) {
            $statusLabel = 'Configured (Pending Google Review)';
            $statusTone = 'amber';
        } elseif ($adsenseEnabled && ! $validPub) {
            $statusLabel = 'Incomplete (Publisher ID Missing)';
            $statusTone = 'rose';
        }

        return view('admin.ads.dashboard', [
            'statusLabel' => $statusLabel,
            'statusTone' => $statusTone,
            'adsMasterOn' => $adsMasterOn,
            'adsenseEnabled' => $adsenseEnabled,
            'publisherId' => $publisherId,
            'validPub' => $validPub,
            'autoAdsEnabled' => $autoAdsEnabled,
            'manualAdsEnabled' => $manualAdsEnabled,
            'testMode' => Setting::value('adsense_test_mode', '0') === '1',
            'totalSlots' => $slots->count(),
            'enabledSlots' => $slots->where('is_active', true)->count(),
            'disabledSlots' => $slots->where('is_active', false)->count(),
            'testSlots' => $slots->where('is_test_mode', true)->count(),
            'adsTxtConfigured' => $adsTxtRaw !== '',
            'adsTxtHasGoogle' => $adsTxtHasGoogle,
            'adsTxtLines' => $adsTxtRaw === '' ? 0 : count(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $adsTxtRaw) ?: []), fn ($l) => $l !== '' && ! str_starts_with($l, '#'))),
            'verificationMethod' => Setting::value('adsense_verification_method', 'ads_txt'),
            'lastUpdated' => $lastUpdated,
        ]);
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);

        return view('admin.ads.index', [
            'slots' => AdSlot::query()->orderBy('placement')->orderBy('priority')->get(),
            'placements' => AdSlot::PLACEMENTS,
            'providers' => AdSlot::PROVIDERS,
            'devices' => AdSlot::DEVICES,
            'pages' => AdSlot::PAGES,
            'formats' => AdSlot::AD_FORMATS,
            'categories' => Category::query()->with('translations')->orderBy('display_order')->get(),
            'adsMasterOn' => Setting::value('ads_master_enabled', '1') !== '0',
        ]);
    }

    public function settings(Request $request): View
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);

        $excludedRaw = Setting::value('adsense_excluded_pages', '[]');
        $excludedPages = json_decode((string) $excludedRaw, true);
        if (! is_array($excludedPages)) {
            $excludedPages = [];
        }

        return view('admin.ads.settings', [
            'adsMasterOn' => Setting::value('ads_master_enabled', '1') !== '0',
            'adsenseEnabled' => Setting::value('adsense_enabled', '0') === '1',
            'publisherId' => Setting::value('adsense_publisher_id', ''),
            'autoAdsEnabled' => Setting::value('adsense_auto_ads_enabled', '0') === '1',
            'manualAdsEnabled' => Setting::value('adsense_manual_ads_enabled', '1') !== '0',
            'testMode' => Setting::value('adsense_test_mode', '0') === '1',
            'paragraphAfter' => (int) Setting::value('adsense_paragraph_after', '0'),
            'verificationMethod' => Setting::value('adsense_verification_method', 'ads_txt'),
            'verificationMeta' => Setting::value('adsense_verification_meta', ''),
            'excludedPages' => $excludedPages,
            'pages' => AdSlot::PAGES,
        ]);
    }

    public function updateSettings(Request $request, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);

        $validated = $request->validate([
            'adsense_publisher_id' => ['nullable', 'string', 'max:40', 'regex:/^(ca-)?pub-[0-9]{16}$/i'],
            'adsense_paragraph_after' => ['nullable', 'integer', Rule::in([0, 2, 3, 4, 5])],
            'adsense_verification_method' => ['required', Rule::in(['ads_txt', 'meta', 'script'])],
            'adsense_verification_meta' => ['nullable', 'string', 'max:120'],
            'adsense_excluded_pages' => ['nullable', 'array'],
            'adsense_excluded_pages.*' => [Rule::in(array_keys(AdSlot::PAGES))],
        ], [
            'adsense_publisher_id.regex' => 'Publisher ID must look like pub-1234567890123456 or ca-pub-1234567890123456.',
        ]);

        $rawPub = strtolower(trim((string) ($validated['adsense_publisher_id'] ?? '')));
        $normalizedPub = '';
        if ($rawPub !== '') {
            $normalizedPub = str_starts_with($rawPub, 'ca-') ? $rawPub : 'ca-'.$rawPub;
        }

        $pairs = [
            'ads_master_enabled' => $request->boolean('ads_master_enabled') ? '1' : '0',
            'adsense_enabled' => $request->boolean('adsense_enabled') ? '1' : '0',
            'adsense_publisher_id' => $normalizedPub,
            'adsense_auto_ads_enabled' => $request->boolean('adsense_auto_ads_enabled') ? '1' : '0',
            'adsense_manual_ads_enabled' => $request->boolean('adsense_manual_ads_enabled') ? '1' : '0',
            'adsense_test_mode' => $request->boolean('adsense_test_mode') ? '1' : '0',
            'adsense_paragraph_after' => (string) ((int) ($validated['adsense_paragraph_after'] ?? 0)),
            'adsense_verification_method' => $validated['adsense_verification_method'],
            'adsense_verification_meta' => trim((string) ($validated['adsense_verification_meta'] ?? '')),
            'adsense_excluded_pages' => json_encode(array_values($validated['adsense_excluded_pages'] ?? [])),
        ];

        foreach ($pairs as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => 'adsense']
            );
        }
        Cache::forget(Setting::CACHE_KEY);

        $logger->log('adsense.settings_updated', 'Updated Google AdSense configuration', null, [
            'adsense_enabled' => $pairs['adsense_enabled'],
            'auto_ads' => $pairs['adsense_auto_ads_enabled'],
            'manual_ads' => $pairs['adsense_manual_ads_enabled'],
            'publisher_id_set' => $normalizedPub !== '',
        ], $request->user());

        return back()->with('status', 'Google AdSense settings saved.');
    }

    public function adsTxt(Request $request): View
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);

        $content = (string) Setting::value('adsense_ads_txt_content', '');
        $publisherId = trim((string) Setting::value('adsense_publisher_id', ''));
        $barePub = str_starts_with(strtolower($publisherId), 'ca-') ? substr($publisherId, 3) : $publisherId;

        return view('admin.ads.ads-txt', [
            'content' => $content,
            'publisherId' => $barePub,
            'liveUrl' => url('/ads.txt'),
        ]);
    }

    public function updateAdsTxt(Request $request, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);

        $validated = $request->validate([
            'adsense_ads_txt_content' => ['nullable', 'string', 'max:20000'],
        ]);

        $raw = (string) ($validated['adsense_ads_txt_content'] ?? '');
        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
        $seen = [];
        $clean = [];
        $duplicatesRemoved = 0;

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                $clean[] = $trimmed;
                continue;
            }
            $key = strtolower(preg_replace('/\s+/', ' ', $trimmed) ?? $trimmed);
            if (isset($seen[$key])) {
                $duplicatesRemoved++;
                continue;
            }
            $seen[$key] = true;
            $clean[] = $trimmed;
        }

        $final = trim(implode("\n", $clean));

        Setting::query()->updateOrCreate(
            ['key' => 'adsense_ads_txt_content'],
            ['value' => $final, 'group' => 'adsense']
        );
        Cache::forget(Setting::CACHE_KEY);

        $logger->log('adsense.ads_txt_updated', 'Updated ads.txt entries', null, [
            'duplicates_removed' => $duplicatesRemoved,
        ], $request->user());

        $msg = 'ads.txt saved and published at /ads.txt.';
        if ($duplicatesRemoved > 0) {
            $msg .= " ({$duplicatesRemoved} duplicate line(s) automatically removed.)";
        }

        return back()->with('status', $msg);
    }

    public function reports(Request $request): View
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);

        $publisherId = trim((string) Setting::value('adsense_publisher_id', ''));
        $validPub = (bool) preg_match('/^ca-pub-[0-9]{16}$/i', $publisherId);

        return view('admin.ads.reports', [
            'publisherId' => $publisherId,
            'validPub' => $validPub,
            'adsenseEnabled' => Setting::value('adsense_enabled', '0') === '1',
        ]);
    }

    public function toggleMaster(Request $request, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);

        $current = Setting::value('ads_master_enabled', '1') !== '0';
        Setting::query()->updateOrCreate(
            ['key' => 'ads_master_enabled'],
            ['value' => $current ? '0' : '1', 'group' => 'adsense']
        );
        Cache::forget(Setting::CACHE_KEY);

        $state = $current ? 'disabled' : 'enabled';
        $logger->log('ads.master_toggled', "Global ads {$state}", null, [], $request->user());

        return back()->with('status', "All website advertisements {$state}.");
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);

        return view('admin.ads.create', [
            'placements' => AdSlot::PLACEMENTS,
            'recommendedSizes' => AdSlot::RECOMMENDED_SIZES,
            'providers' => AdSlot::PROVIDERS,
            'formats' => AdSlot::AD_FORMATS,
            'devices' => AdSlot::DEVICES,
            'pages' => AdSlot::PAGES,
            'categories' => Category::query()->with('translations')->orderBy('display_order')->get(),
        ]);
    }

    public function store(Request $request, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);

        $data = $this->validatedPayload($request);
        $slot = AdSlot::query()->create($data);

        $logger->log('ad_slot.created', "Created ad slot {$slot->name}", $slot, [], $request->user());

        return redirect()->route('admin.ads.index')->with('status', 'Advertisement slot created.');
    }

    public function edit(Request $request, AdSlot $ad): View
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);

        return view('admin.ads.edit', [
            'slot' => $ad,
            'placements' => AdSlot::PLACEMENTS,
            'recommendedSizes' => AdSlot::RECOMMENDED_SIZES,
            'providers' => AdSlot::PROVIDERS,
            'formats' => AdSlot::AD_FORMATS,
            'devices' => AdSlot::DEVICES,
            'pages' => AdSlot::PAGES,
            'categories' => Category::query()->with('translations')->orderBy('display_order')->get(),
        ]);
    }

    public function update(Request $request, AdSlot $ad, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('ads.manage'), 403);

        $ad->update($this->validatedPayload($request));
        $logger->log('ad_slot.updated', "Updated ad slot {$ad->name}", $ad, [], $request->user());

        return redirect()->route('admin.ads.index')->with('status', 'Advertisement slot updated.');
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
            'ad_unit_id' => ['nullable', 'string', 'max:80'],
            'ad_format' => ['nullable', Rule::in(array_keys(AdSlot::AD_FORMATS))],
            'is_responsive' => ['nullable', 'boolean'],
            'label' => ['nullable', 'string', 'max:40'],
            'device_visibility' => ['nullable', Rule::in(array_keys(AdSlot::DEVICES))],
            'show_tablet' => ['nullable', 'boolean'],
            'min_height' => ['nullable', 'integer', 'min:0', 'max:600'],
            'target_pages' => ['nullable', 'array'],
            'target_pages.*' => [Rule::in(array_keys(AdSlot::PAGES))],
            'excluded_categories' => ['nullable', 'array'],
            'excluded_categories.*' => ['integer'],
            'excluded_posts_raw' => ['nullable', 'string', 'max:500'],
            'ad_code' => ['nullable', 'string'],
            'banner_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048'],
            'banner_link_url' => ['nullable', 'url:http,https', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
            'is_dismissible' => ['nullable', 'boolean'],
            'is_test_mode' => ['nullable', 'boolean'],
            'priority' => ['nullable', 'integer', 'min:0', 'max:999'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        $excludedPosts = [];
        if (! empty($validated['excluded_posts_raw'])) {
            $excludedPosts = array_values(array_unique(array_filter(array_map('intval', explode(',', $validated['excluded_posts_raw'])))));
        }

        $adCode = $validated['ad_code'] ?? null;
        if ($request->hasFile('banner_image_file')) {
            $path = MediaManager::storeOptimizedImage($request->file('banner_image_file'), 'media/banners', 1200, 78);
            $imgUrl = e(asset('storage/'.$path));
            $alt = e(trim($validated['name']));
            $targetUrl = trim((string) ($validated['banner_link_url'] ?? ''));
            $imgTag = '<img src="'.$imgUrl.'" alt="'.$alt.'" style="width:100%;height:auto;display:block;max-height:260px;object-fit:cover;">';
            $adCode = $targetUrl !== ''
                ? '<a href="'.e($targetUrl).'" target="_blank" rel="sponsored nofollow" style="display:block;width:100%;max-width:960px;margin:0 auto;">'.$imgTag.'</a>'
                : '<div style="width:100%;max-width:960px;margin:0 auto;">'.$imgTag.'</div>';
        }

        return [
            'name' => trim($validated['name']),
            'placement' => $validated['placement'],
            'provider' => $validated['provider'] ?? 'adsense',
            'ad_unit_id' => trim((string) ($validated['ad_unit_id'] ?? '')) ?: null,
            'ad_format' => $validated['ad_format'] ?? 'auto',
            'is_responsive' => $request->has('is_responsive') ? $request->boolean('is_responsive') : true,
            'label' => trim((string) ($validated['label'] ?? 'Advertisement')) ?: 'Advertisement',
            'device_visibility' => $validated['device_visibility'] ?? 'all',
            'show_tablet' => $request->has('show_tablet') ? $request->boolean('show_tablet') : true,
            'min_height' => (int) ($validated['min_height'] ?? 90),
            'target_pages' => ! empty($validated['target_pages']) ? array_values($validated['target_pages']) : null,
            'excluded_categories' => ! empty($validated['excluded_categories']) ? array_values(array_map('intval', $validated['excluded_categories'])) : null,
            'excluded_posts' => ! empty($excludedPosts) ? $excludedPosts : null,
            'ad_code' => $adCode,
            'is_active' => $request->boolean('is_active'),
            'is_dismissible' => $request->boolean('is_dismissible'),
            'is_test_mode' => $request->boolean('is_test_mode'),
            'priority' => (int) ($validated['priority'] ?? 0),
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
        ];
    }
}
