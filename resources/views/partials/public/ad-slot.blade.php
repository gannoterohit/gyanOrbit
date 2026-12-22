@php
    $adSlots = \Illuminate\Support\Facades\Schema::hasTable('ad_slots')
        ? \App\Models\AdSlot::query()
            ->where('placement', $placement)
            ->where('is_active', true)
            ->whereNotNull('ad_code')
            ->where('ad_code', '!=', '')
            ->orderBy('priority')
            ->get()
        : collect();
@endphp
@if ($adSlots->isNotEmpty())
    <div class="my-6 overflow-hidden rounded-none text-center" aria-label="Advertisement">
        @foreach ($adSlots as $adSlot)
            <div>{!! $adSlot->ad_code !!}</div>
        @endforeach
    </div>
@endif
