<div class="mb-6 flex flex-wrap gap-1 border-b border-slate-200 bg-white px-2 pt-2">
    @foreach ([
        ['admin.platform.modules', 'Modules', 'blocks'],
        ['admin.platform.content-types', 'Content Types', 'layers'],
        ['admin.platform.homepage', 'Homepage Builder', 'layout-template'],
        ['admin.platform.finance', 'Central Ledger', 'landmark'],
        ['admin.platform.leads', 'Leads & Sponsors', 'briefcase'],
        ['admin.platform.automations', 'Automations & Health', 'cpu'],
    ] as [$route, $label, $icon])
        @php $active = request()->routeIs($route); @endphp
        <a href="{{ route($route) }}"
           class="inline-flex items-center gap-1.5 border-b-2 px-3.5 py-2.5 text-xs font-semibold transition {{ $active ? 'border-brand text-navy' : 'border-transparent text-slate-600 hover:border-slate-300 hover:text-navy' }}">
            <i data-lucide="{{ $icon }}" class="h-3.5 w-3.5"></i>
            {{ $label }}
        </a>
    @endforeach
</div>
