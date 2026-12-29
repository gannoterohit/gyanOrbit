@php
    $hasSettings = \Illuminate\Support\Facades\Schema::hasTable('settings');
    $adsMasterOn = $hasSettings ? (\App\Models\Setting::value('ads_master_enabled', '1') !== '0') : true;
    $manualAdsEnabled = $hasSettings ? (\App\Models\Setting::value('adsense_manual_ads_enabled', '1') !== '0') : true;
    $globalTestMode = $hasSettings ? (\App\Models\Setting::value('adsense_test_mode', '0') === '1') : false;
    $rawPubId = $hasSettings ? trim((string) \App\Models\Setting::value('adsense_publisher_id', '')) : '';
    $validPubId = ($rawPubId !== '' && preg_match('/^(ca-)?pub-[0-9]{16}$/i', $rawPubId))
        ? (str_starts_with(strtolower($rawPubId), 'ca-') ? strtolower($rawPubId) : 'ca-'.strtolower($rawPubId))
        : '';
    $excludedGlobalRaw = $hasSettings ? \App\Models\Setting::value('adsense_excluded_pages', '[]') : '[]';
    $excludedGlobalPages = json_decode((string) $excludedGlobalRaw, true);
    if (! is_array($excludedGlobalPages)) {
        $excludedGlobalPages = [];
    }

    $isPreview = request()->boolean('ad_preview') && auth()->check() && auth()->user()->hasPermission('ads.manage');
    $currentCategoryId = isset($categoryId) ? (int) $categoryId : null;
    $currentPostId = isset($postId) ? (int) $postId : null;
    $pageType = match (true) {
        request()->routeIs('home') => 'home',
        request()->routeIs('category.*') => 'category',
        request()->routeIs('article.*') => 'article',
        request()->routeIs('page.*') => 'page',
        request()->routeIs('search') => 'search',
        request()->routeIs('author.*') => 'author',
        default => 'other',
    };

    $pageGloballyExcluded = in_array($pageType, $excludedGlobalPages, true);

    $adSlots = ($adsMasterOn && $manualAdsEnabled && ! $pageGloballyExcluded && \Illuminate\Support\Facades\Schema::hasTable('ad_slots'))
        ? \App\Models\AdSlot::query()
            ->where('placement', $placement)
            ->where('is_active', true)
            ->orderBy('priority')
            ->get()
            ->filter(function ($slot) use ($pageType, $currentCategoryId, $currentPostId, $isPreview, $globalTestMode, $validPubId) {
                if (! $slot->isWithinSchedule()) {
                    return false;
                }
                $hasAdsenseUnit = $slot->provider === 'adsense' && $validPubId !== '' && trim((string) $slot->ad_unit_id) !== '';
                $hasCode = trim((string) $slot->ad_code) !== '';
                if (! $isPreview && ! $globalTestMode && ! $slot->is_test_mode && ! $hasCode && ! $hasAdsenseUnit) {
                    return false;
                }
                if (is_array($slot->target_pages) && ! empty($slot->target_pages) && ! in_array($pageType, $slot->target_pages, true)) {
                    return false;
                }
                if ($currentCategoryId && is_array($slot->excluded_categories) && in_array($currentCategoryId, array_map('intval', $slot->excluded_categories), true)) {
                    return false;
                }
                if ($currentPostId && is_array($slot->excluded_posts) && in_array($currentPostId, array_map('intval', $slot->excluded_posts), true)) {
                    return false;
                }
                return true;
            })
        : collect();
@endphp

@if ($adSlots->isNotEmpty())
    @foreach ($adSlots as $adSlot)
        @php
            $visClass = $adSlot->visibilityClasses();
            $isSticky = $placement === 'mobile_sticky';
            $minH = max(0, (int) ($adSlot->min_height ?: 90));
            $showPreviewBox = $isPreview || $globalTestMode || $adSlot->is_test_mode;
            $hasCustomCode = trim((string) $adSlot->ad_code) !== '';
            $canRenderAdsenseUnit = ! $hasCustomCode && $adSlot->provider === 'adsense' && $validPubId !== '' && trim((string) $adSlot->ad_unit_id) !== '';
        @endphp

        @if ($isSticky)
            <div data-sticky-ad @if (! $showPreviewBox) data-consent-ad-box @endif class="{{ $visClass }} {{ ! $showPreviewBox ? 'hidden' : '' }} fixed inset-x-0 bottom-[calc(3.75rem+env(safe-area-inset-bottom))] z-40 border-t border-slate-200 bg-white px-3 py-1.5 shadow-lg lg:hidden" role="complementary" aria-label="{{ $adSlot->label ?: 'Advertisement' }}">
                <div class="relative mx-auto flex max-w-md items-center justify-center" style="min-height: {{ min($minH, 90) }}px;">
                    @if ($adSlot->is_dismissible)
                        <button type="button" onclick="this.closest('[data-sticky-ad]')?.remove()" aria-label="Close ad" class="absolute -top-3 right-0 grid h-6 w-6 place-items-center border border-slate-300 bg-white text-xs font-bold text-slate-700">&times;</button>
                    @endif
                    @if ($showPreviewBox)
                        <div class="flex h-full w-full items-center justify-center border border-dashed border-brand bg-amber-50 px-3 py-2 text-[11px] font-semibold text-[#B85100]">
                            AD PREVIEW: {{ $adSlot->name }} ({{ $minH }}px reserved)
                        </div>
                    @elseif ($canRenderAdsenseUnit)
                        <ins class="adsbygoogle"
                             data-consent-adsense-unit
                             style="display:block;width:100%"
                             data-ad-client="{{ $validPubId }}"
                             data-ad-slot="{{ trim((string) $adSlot->ad_unit_id) }}"
                             data-ad-format="{{ $adSlot->ad_format ?: 'auto' }}"
                             @if ($adSlot->is_responsive) data-full-width-responsive="true" @endif></ins>
                    @else
                        <template data-consent-ad-template>{!! $adSlot->ad_code !!}</template>
                    @endif
                </div>
            </div>
        @else
            <div @if (! $showPreviewBox) data-consent-ad-box @endif class="{{ $visClass }} {{ ! $showPreviewBox ? 'hidden' : '' }} my-6 overflow-hidden text-center" role="complementary" aria-label="{{ $adSlot->label ?: 'Advertisement' }}">
                <p class="mb-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500">{{ $adSlot->label ?: 'Advertisement' }}</p>
                <div class="mx-auto flex w-full items-center justify-center overflow-hidden bg-slate-50/60" style="min-height: {{ $minH }}px;">
                    @if ($showPreviewBox)
                        <div class="flex h-full w-full items-center justify-center border border-dashed border-brand bg-amber-50 px-4 py-6 text-xs font-semibold text-[#B85100]">
                            AD PREVIEW — {{ $adSlot->name }} · {{ \App\Models\AdSlot::PROVIDERS[$adSlot->provider] ?? $adSlot->provider }} · {{ $minH }}px min-height
                        </div>
                    @elseif ($canRenderAdsenseUnit)
                        <ins class="adsbygoogle"
                             data-consent-adsense-unit
                             style="display:block;width:100%"
                             data-ad-client="{{ $validPubId }}"
                             data-ad-slot="{{ trim((string) $adSlot->ad_unit_id) }}"
                             data-ad-format="{{ $adSlot->ad_format ?: 'auto' }}"
                             @if ($adSlot->is_responsive) data-full-width-responsive="true" @endif></ins>
                    @else
                        <template data-consent-ad-template>{!! $adSlot->ad_code !!}</template>
                    @endif
                </div>
            </div>
        @endif
    @endforeach
@endif
