@extends('layouts.admin')

@section('title', 'Affiliate Dashboard')

@section('content')
    @component('partials.admin.page-header', [
        'title' => 'Affiliate Marketing Dashboard',
        'description' => 'Track affiliate partners, branded short links, verified clicks, actual conversions, commissions, and payouts.',
    ])
        @slot('actions')
            <a href="{{ route('admin.affiliate.index') }}" class="admin-btn admin-btn-primary">
                <i data-lucide="plus" class="h-4 w-4"></i> Manage Links
            </a>
        @endslot
    @endcomponent

    @include('admin.affiliate._nav')

    {{-- Date Filter --}}
    <form method="get" action="{{ route('admin.affiliate.dashboard') }}" class="mb-6 flex flex-wrap items-center gap-2 border border-slate-200 bg-white p-3">
        @foreach (['today' => 'Today', 'yesterday' => 'Yesterday', '7d' => '7 Days', '30d' => '30 Days', 'this_month' => 'This Month', 'last_month' => 'Last Month', 'all' => 'All Time'] as $k => $lbl)
            <a href="{{ route('admin.affiliate.dashboard', ['range' => $k]) }}"
               class="border px-3 py-1.5 text-xs font-semibold transition {{ $range === $k ? 'border-navy bg-navy text-white' : 'border-slate-200 bg-white text-navy hover:border-brand' }}">{{ $lbl }}</a>
        @endforeach
        <div class="ml-auto flex flex-wrap items-center gap-2">
            <input type="hidden" name="range" value="custom">
            <input type="date" name="from" value="{{ $from }}" class="field !w-auto !py-1 text-xs">
            <input type="date" name="to" value="{{ $to }}" class="field !w-auto !py-1 text-xs">
            <button type="submit" class="admin-btn admin-btn-outline admin-btn-sm">Apply</button>
        </div>
    </form>

    {{-- KPI Cards --}}
    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="admin-card border-t-[3px] border-t-navy p-5">
            <p class="text-[11px] font-bold uppercase text-slate-500">Partners / Active Links</p>
            <p class="mt-1 font-serif text-3xl font-bold text-navy">{{ $stats['partners'] }} <span class="text-lg font-normal text-slate-400">/ {{ $stats['active_links'] }}</span></p>
        </div>
        <div class="admin-card border-t-[3px] border-t-brand p-5">
            <p class="text-[11px] font-bold uppercase text-slate-500">Total / Unique Clicks</p>
            <p class="mt-1 font-serif text-3xl font-bold text-navy">{{ number_format($stats['total_clicks']) }} <span class="text-lg font-normal text-slate-500">/ {{ number_format($stats['unique_clicks']) }}</span></p>
        </div>
        <div class="admin-card border-t-[3px] border-t-sky-600 p-5">
            <p class="text-[11px] font-bold uppercase text-slate-500">Conversions (Rate)</p>
            <p class="mt-1 font-serif text-3xl font-bold text-navy">{{ number_format($stats['conversions']) }} <span class="text-sm font-semibold text-sky-700">({{ $stats['conversion_rate'] }}%)</span></p>
        </div>
        <div class="admin-card border-t-[3px] border-t-emerald-600 p-5">
            <p class="text-[11px] font-bold uppercase text-slate-500">Approved Commission</p>
            <p class="mt-1 font-serif text-3xl font-bold text-emerald-700">&#8377;{{ number_format($stats['approved_commission'], 2) }}</p>
            <p class="mt-0.5 text-[11px] text-slate-500">Confirmed earnings only</p>
        </div>
    </div>

    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="admin-card p-4">
            <p class="text-[11px] font-bold uppercase text-slate-500">Pending Commission</p>
            <p class="mt-1 text-xl font-bold text-amber-700">&#8377;{{ number_format($stats['pending_commission'], 2) }}</p>
        </div>
        <div class="admin-card p-4">
            <p class="text-[11px] font-bold uppercase text-slate-500">Rejected / Reversed</p>
            <p class="mt-1 text-xl font-bold text-rose-700">&#8377;{{ number_format($stats['rejected_commission'], 2) }}</p>
        </div>
        <div class="admin-card p-4">
            <p class="text-[11px] font-bold uppercase text-slate-500">Total Paid (Received)</p>
            <p class="mt-1 text-xl font-bold text-navy">&#8377;{{ number_format($stats['paid_commission'], 2) }}</p>
        </div>
        <div class="admin-card p-4">
            <p class="text-[11px] font-bold uppercase text-slate-500">Estimated (Pending + Approved)</p>
            <p class="mt-1 text-xl font-bold text-slate-700">&#8377;{{ number_format($stats['estimated_earnings'], 2) }}</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Daily Clicks Chart --}}
        <section class="admin-card p-5 lg:col-span-7">
            <h2 class="mb-4 text-sm font-bold uppercase tracking-wide text-navy">Daily Affiliate Clicks</h2>
            @if ($dailyClicks->isEmpty())
                <p class="py-10 text-center text-xs text-slate-500">No clicks recorded in this period.</p>
            @else
                <div class="grid gap-2">
                    @foreach ($dailyClicks as $d)
                        @php $w = max(2, (int) round(($d->total / $maxDaily) * 100)); @endphp
                        <div class="grid grid-cols-[5.5rem_1fr_3rem] items-center gap-3 text-xs">
                            <span class="font-mono text-slate-600">{{ \Illuminate\Support\Carbon::parse($d->day)->format('M d') }}</span>
                            <div class="h-4 bg-slate-100"><div class="h-full bg-brand" style="width: {{ $w }}%;"></div></div>
                            <span class="text-right font-bold text-navy">{{ $d->total }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Top Performing Partners --}}
        <section class="admin-card p-5 lg:col-span-5">
            <h2 class="mb-4 text-sm font-bold uppercase tracking-wide text-navy">Top Affiliate Partners</h2>
            <div class="divide-y divide-slate-100 text-xs">
                @forelse ($topPartners as $p)
                    <div class="flex items-center justify-between py-2.5">
                        <div>
                            <p class="font-bold text-navy">{{ $p->company_name }}</p>
                            <p class="text-[11px] text-slate-500">{{ $p->links_count }} links</p>
                        </div>
                        <span class="font-bold text-emerald-700">&#8377;{{ number_format((float) ($p->approved_commission ?? 0), 2) }}</span>
                    </div>
                @empty
                    <p class="py-6 text-center text-slate-500">No partners added yet.</p>
                @endforelse
            </div>
        </section>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        {{-- Top Performing Links --}}
        <section class="admin-card overflow-hidden lg:col-span-7">
            <div class="border-b border-slate-200 bg-slate-50 px-5 py-3">
                <h2 class="text-sm font-bold uppercase tracking-wide text-navy">Top Performing Links</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-xs">
                    <thead class="bg-paper uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-2.5 font-bold">Title / Code</th>
                            <th class="px-4 py-2.5 font-bold">Partner</th>
                            <th class="px-4 py-2.5 text-right font-bold">Clicks</th>
                            <th class="px-4 py-2.5 text-right font-bold">Stats</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($topLinks as $l)
                            <tr>
                                <td class="px-4 py-2.5">
                                    <p class="font-semibold text-navy">{{ $l->title }}</p>
                                    <p class="font-mono text-[11px] text-brand">/go/{{ $l->code }}</p>
                                </td>
                                <td class="px-4 py-2.5 text-slate-600">{{ $l->partner?->company_name ?? '—' }}</td>
                                <td class="px-4 py-2.5 text-right font-bold text-navy">{{ number_format($l->click_count) }}</td>
                                <td class="px-4 py-2.5 text-right"><a href="{{ route('admin.affiliate.show', $l) }}" class="font-semibold text-brand hover:underline">View &rarr;</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">No affiliate links yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Recent Audit Logs --}}
        <section class="admin-card p-5 lg:col-span-5">
            <h2 class="mb-3 text-sm font-bold uppercase tracking-wide text-navy">Recent Affiliate Activity</h2>
            <div class="divide-y divide-slate-100 text-xs">
                @forelse ($recentLogs as $log)
                    <div class="py-2.5">
                        <p class="font-medium text-navy">{{ $log->description }}</p>
                        <p class="text-[11px] text-slate-500">{{ $log->user?->name ?? 'System' }} · {{ $log->created_at?->diffForHumans() }}</p>
                    </div>
                @empty
                    <p class="py-6 text-center text-slate-500">No activity yet.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
