@php
    $tabs = [
        ['route' => 'admin.ads.dashboard', 'match' => 'admin.ads.dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard'],
        ['route' => 'admin.ads.index', 'match' => ['admin.ads.index', 'admin.ads.create', 'admin.ads.edit'], 'label' => 'Ad Units & Slots', 'icon' => 'layout-template'],
        ['route' => 'admin.ads.settings', 'match' => 'admin.ads.settings*', 'label' => 'Settings & Auto Ads', 'icon' => 'settings'],
        ['route' => 'admin.ads.ads-txt', 'match' => 'admin.ads.ads-txt*', 'label' => 'Ads.txt', 'icon' => 'file-text'],
        ['route' => 'admin.ads.reports', 'match' => 'admin.ads.reports', 'label' => 'Reports', 'icon' => 'bar-chart-3'],
    ];
@endphp
<nav class="mb-6 flex flex-wrap gap-1 border-b border-slate-200 bg-white px-2 pt-2" aria-label="AdSense Navigation">
    @foreach ($tabs as $tab)
        @php
            $patterns = is_array($tab['match']) ? $tab['match'] : [$tab['match']];
            $active = request()->routeIs(...$patterns);
        @endphp
        <a href="{{ route($tab['route']) }}"
           class="inline-flex items-center gap-2 border-b-2 px-3.5 py-2.5 text-xs font-bold uppercase tracking-wide transition {{ $active ? 'border-brand bg-paper/70 text-navy' : 'border-transparent text-slate-500 hover:text-navy' }}">
            <i data-lucide="{{ $tab['icon'] }}" class="h-3.5 w-3.5 {{ $active ? 'text-brand' : 'text-slate-400' }}"></i>
            <span>{{ $tab['label'] }}</span>
        </a>
    @endforeach
</nav>
