@php
    $adsMasterOn = \Illuminate\Support\Facades\Schema::hasTable('settings')
        ? (\App\Models\Setting::value('ads_master_enabled', '1') !== '0')
        : true;
    $isPreview = request()->boolean('ad_preview') && auth()->check() && auth()->user()->hasPermission('ads.manage');
    $currentCategoryId = isset($categoryId) ? (int) $categoryId : null;
    $currentPostId = isset($postId) ? (int) $postId : null;
    $pageType = match (true) {
        request()->routeIs('home') => 'home',
        request()->routeIs('category.*') => 'category',
        request()->routeIs('article.*') => 'article',
        request()->routeIs('page.*') => 'page',
        default => 'other',
    };

    $adSlots = ($adsMasterOn && \Illuminate\Support\Facades\Schema::hasTable('ad_slots'))
        ? \App\Models\AdSlot::query()
            ->where('placement', $placement)
            ->where('is_active', true)
            ->orderBy('priority')
            ->get()
            ->filter(function ($slot) use ($pageType, $currentCategoryId, $currentPostId, $isPreview) {
                if (! $isPreview && ! $slot->is_test_mode && trim((string) $slot->ad_code) === '') {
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
            $visClass = match ($adSlot->device_visibility) {
                'desktop' => 'hidden lg:block',
                'mobile' => 'block lg:hidden',
                default => 'block',
            };
            $isSticky = $placement === 'mobile_sticky';
            $minH = max(0, (int) ($adSlot->min_height ?: 90));
        @endphp

        @if ($isSticky)
            <div data-sticky-ad class="{{ $visClass }} fixed inset-x-0 bottom-[calc(3.75rem+env(safe-area-inset-bottom))] z-40 border-t border-slate-200 bg-white px-3 py-1.5 shadow-lg lg:hidden" role="complementary" aria-label="{{ $adSlot->label ?: 'Advertisement' }}">
                <div class="relative mx-auto flex max-w-md items-center justify-center" style="min-height: {{ min($minH, 90) }}px;">
                    @if ($adSlot->is_dismissible)
                        <button type="button" onclick="this.closest('[data-sticky-ad]')?.remove()" aria-label="Close ad" class="absolute -top-3 right-0 grid h-6 w-6 place-items-center border border-slate-300 bg-white text-xs font-bold text-slate-700">&times;</button>
                    @endif
                    @if ($isPreview || $adSlot->is_test_mode)
                        <div class="flex h-full w-full items-center justify-center border border-dashed border-brand bg-amber-50 px-3 py-2 text-[11px] font-semibold text-[#B85100]">
                            AD PREVIEW: {{ $adSlot->name }} ({{ $minH }}px reserved)
                        </div>
                    @else
                        {!! $adSlot->ad_code !!}
                    @endif
                </div>
            </div>
        @else
            <div class="{{ $visClass }} my-6 overflow-hidden text-center" role="complementary" aria-label="{{ $adSlot->label ?: 'Advertisement' }}">
                <p class="mb-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500">{{ $adSlot->label ?: 'Advertisement' }}</p>
                <div class="mx-auto flex w-full items-center justify-center overflow-hidden bg-slate-50/60" style="min-height: {{ $minH }}px;">
                    @if ($isPreview || $adSlot->is_test_mode)
                        <div class="flex h-full w-full items-center justify-center border border-dashed border-brand bg-amber-50 px-4 py-6 text-xs font-semibold text-[#B85100]">
                            AD PREVIEW — {{ $adSlot->name }} · {{ \App\Models\AdSlot::PROVIDERS[$adSlot->provider] ?? $adSlot->provider }} · {{ $minH }}px min-height
                        </div>
                    @else
                        {!! $adSlot->ad_code !!}
                    @endif
                </div>
            </div>
        @endif
    @endforeach
@endif
