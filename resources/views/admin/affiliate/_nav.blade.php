<div class="mb-6 flex flex-wrap gap-1 border-b border-slate-200 bg-white px-2 pt-2">
    @foreach ([
        ['admin.affiliate.dashboard', 'Dashboard', 'layout-dashboard'],
        ['admin.affiliate.partners', 'Partners', 'building-2'],
        ['admin.affiliate.index', 'Links', 'link-2'],
        ['admin.affiliate.clicks', 'Clicks', 'mouse-pointer-click'],
        ['admin.affiliate.conversions', 'Conversions', 'badge-indian-rupee'],
        ['admin.affiliate.payouts', 'Payouts', 'wallet'],
        ['admin.affiliate.campaigns', 'Campaigns', 'flag'],
        ['admin.affiliate.settings', 'Settings', 'settings'],
    ] as [$route, $label, $icon])
        @php $active = request()->routeIs($route) || ($route === 'admin.affiliate.index' && request()->routeIs('admin.affiliate.show')); @endphp
        <a href="{{ route($route) }}"
           class="inline-flex items-center gap-1.5 border-b-2 px-3.5 py-2.5 text-xs font-semibold transition {{ $active ? 'border-brand text-navy' : 'border-transparent text-slate-600 hover:border-slate-300 hover:text-navy' }}">
            <i data-lucide="{{ $icon }}" class="h-3.5 w-3.5"></i>
            {{ $label }}
        </a>
    @endforeach
</div>
