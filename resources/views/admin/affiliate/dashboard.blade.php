@extends('layouts.admin')

@section('title', 'Affiliate Dashboard')

@section('content')
    @component('partials.admin.page-header', [
        'title' => 'Affiliate Marketing Dashboard',
        'description' => 'Simple 4-step system to manage partners, short links, clicks, sales, and payouts.',
    ])
        @slot('actions')
            <a href="{{ route('admin.affiliate.index') }}" class="admin-btn admin-btn-outline">
                <i data-lucide="link-2" class="h-4 w-4"></i> All Links
            </a>
            <a href="{{ route('admin.affiliate.create') }}" class="admin-btn admin-btn-primary">
                <i data-lucide="plus" class="h-4 w-4"></i> Add New Link
            </a>
        @endslot
    @endcomponent

    @include('admin.affiliate._nav')

    {{-- Clear 4-Step Visual Workflow (so anyone understands the system instantly) --}}
    <div class="mb-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('admin.affiliate.partners') }}" class="admin-card flex items-start gap-3 p-4 transition hover:border-brand">
            <span class="grid h-7 w-7 shrink-0 place-items-center bg-navy text-xs font-bold text-white">1</span>
            <div class="min-w-0">
                <p class="text-xs font-bold uppercase tracking-wide text-navy">Partners ({{ number_format($stats['partners']) }})</p>
                <p class="mt-0.5 text-[11px] text-slate-500">Add Amazon, Flipkart, Hostinger</p>
            </div>
        </a>
        <a href="{{ route('admin.affiliate.index') }}" class="admin-card flex items-start gap-3 p-4 transition hover:border-brand">
            <span class="grid h-7 w-7 shrink-0 place-items-center bg-brand text-xs font-bold text-white">2</span>
            <div class="min-w-0">
                <p class="text-xs font-bold uppercase tracking-wide text-navy">Links ({{ number_format($stats['active_links']) }})</p>
                <p class="mt-0.5 text-[11px] text-slate-500">Create short /go/... URLs</p>
            </div>
        </a>
        <a href="{{ route('admin.affiliate.conversions') }}" class="admin-card flex items-start gap-3 p-4 transition hover:border-brand">
            <span class="grid h-7 w-7 shrink-0 place-items-center bg-sky-600 text-xs font-bold text-white">3</span>
            <div class="min-w-0">
                <p class="text-xs font-bold uppercase tracking-wide text-navy">Sales ({{ number_format($stats['conversions']) }})</p>
                <p class="mt-0.5 text-[11px] text-slate-500">Track approved &amp; pending orders</p>
            </div>
        </a>
        <a href="{{ route('admin.affiliate.payouts') }}" class="admin-card flex items-start gap-3 p-4 transition hover:border-brand">
            <span class="grid h-7 w-7 shrink-0 place-items-center bg-emerald-600 text-xs font-bold text-white">4</span>
            <div class="min-w-0">
                <p class="text-xs font-bold uppercase tracking-wide text-navy">Payouts</p>
                <p class="mt-0.5 text-[11px] text-slate-500">Record bank payments received</p>
            </div>
        </a>
    </div>

    {{-- Simple Date Filter --}}
    <div class="admin-card mb-6 flex flex-col gap-3 p-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap items-center gap-1.5">
            @foreach (['today' => 'Today', '7d' => '7 Days', '30d' => '30 Days', 'this_month' => 'This Month', 'all' => 'All Time'] as $k => $lbl)
                <a href="{{ route('admin.affiliate.dashboard', ['range' => $k]) }}"
                   class="border px-3 py-1.5 text-xs font-semibold transition {{ $range === $k ? 'border-navy bg-navy text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-brand' }}">{{ $lbl }}</a>
            @endforeach
        </div>
        <form method="get" action="{{ route('admin.affiliate.dashboard') }}" class="flex flex-wrap items-center gap-2">
            <input type="hidden" name="range" value="custom">
            <input type="date" name="from" value="{{ $from }}" aria-label="From date" class="field !w-auto !py-1 text-xs">
            <span class="text-xs text-slate-400">–</span>
            <input type="date" name="to" value="{{ $to }}" aria-label="To date" class="field !w-auto !py-1 text-xs">
            <button type="submit" class="admin-btn admin-btn-outline admin-btn-sm">Apply</button>
        </form>
    </div>

    {{-- 4 Main Money & Traffic Numbers --}}
    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="admin-card border-t-[3px] border-t-brand p-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Clicks</p>
            <p class="mt-2 font-serif text-3xl font-bold text-navy">{{ number_format($stats['total_clicks']) }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ number_format($stats['unique_clicks']) }} unique visitors</p>
        </div>

        <div class="admin-card border-t-[3px] border-t-sky-600 p-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Sales (Conversions)</p>
            <p class="mt-2 font-serif text-3xl font-bold text-navy">{{ number_format($stats['conversions']) }}</p>
            <p class="mt-1 text-xs text-sky-700">{{ $stats['conversion_rate'] }}% conversion rate</p>
        </div>

        <div class="admin-card border-t-[3px] border-t-emerald-600 p-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Approved Commission</p>
            <p class="mt-2 font-serif text-3xl font-bold text-emerald-700">&#8377;{{ number_format($stats['approved_commission'], 2) }}</p>
            <p class="mt-1 text-xs text-slate-500">Pending: &#8377;{{ number_format($stats['pending_commission'], 2) }}</p>
        </div>

        <div class="admin-card border-t-[3px] border-t-navy p-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Paid (Received)</p>
            <p class="mt-2 font-serif text-3xl font-bold text-navy">&#8377;{{ number_format($stats['paid_commission'], 2) }}</p>
            <p class="mt-1 text-xs text-rose-700">Rejected: &#8377;{{ number_format($stats['rejected_commission'], 2) }}</p>
        </div>
    </div>

    {{-- Clean 2-Column Overview (No clutter!) --}}
    <div class="grid gap-6 lg:grid-cols-2 lg:items-start">
        {{-- Top Performing Links --}}
        <section class="admin-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 bg-paper px-5 py-3.5">
                <h2 class="text-xs font-bold uppercase tracking-wider text-navy">Top Performing Links</h2>
                <a href="{{ route('admin.affiliate.index') }}" class="text-xs font-semibold text-brand hover:underline">All Links &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-xs">
                    <thead class="border-b border-slate-100 bg-white uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-2.5 font-bold">Product / Link</th>
                            <th class="px-4 py-2.5 text-right font-bold">Clicks</th>
                            <th class="px-5 py-2.5 text-right font-bold">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($topLinks->take(6) as $l)
                            <tr>
                                <td class="px-5 py-3">
                                    <p class="font-semibold text-navy">{{ $l->title }}</p>
                                    <p class="font-mono text-[11px] text-brand">/go/{{ $l->code }} · <span class="font-sans text-slate-500">{{ $l->partner?->company_name ?? '—' }}</span></p>
                                </td>
                                <td class="px-4 py-3 text-right font-bold text-navy">{{ number_format($l->click_count) }}</td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ route('admin.affiliate.show', $l) }}" class="font-semibold text-brand hover:underline">Stats</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-8 text-center text-slate-500">No affiliate links yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Daily Click Trend --}}
        <section class="admin-card p-5">
            <div class="mb-4 flex items-center justify-between border-b border-slate-200 pb-3">
                <h2 class="text-xs font-bold uppercase tracking-wider text-navy">Daily Click Trend</h2>
                <span class="text-xs font-semibold text-slate-500">{{ number_format($stats['total_clicks']) }} total</span>
            </div>
            @if ($dailyClicks->isEmpty())
                <p class="py-10 text-center text-xs text-slate-500">No clicks recorded in this date range.</p>
            @else
                <div class="space-y-2.5">
                    @foreach ($dailyClicks->take(10) as $d)
                        @php $w = max(4, (int) round(($d->total / $maxDaily) * 100)); @endphp
                        <div class="flex items-center gap-3 text-xs">
                            <span class="w-14 shrink-0 font-mono text-slate-500">{{ \Illuminate\Support\Carbon::parse($d->day)->format('M d') }}</span>
                            <div class="h-4 flex-1 bg-slate-100">
                                <div class="h-full bg-brand" style="width: {{ $w }}%;"></div>
                            </div>
                            <span class="w-8 shrink-0 text-right font-bold text-navy">{{ $d->total }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
