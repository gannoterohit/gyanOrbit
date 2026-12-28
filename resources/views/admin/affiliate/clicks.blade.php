@extends('layouts.admin')

@section('title', 'Affiliate Click Analytics')

@section('content')
    @component('partials.admin.page-header', [
        'title' => 'Affiliate Click Analytics',
        'description' => 'Privacy-conscious click logs (no raw IP addresses stored). Bots and admin clicks are excluded.',
    ])
        @slot('actions')
            <a href="{{ route('admin.affiliate.clicks.export', ['range' => $range]) }}" class="admin-btn admin-btn-outline">Export CSV</a>
        @endslot
    @endcomponent

    @include('admin.affiliate._nav')

    <form method="get" class="mb-4 grid gap-3 border border-slate-200 bg-white p-4 sm:grid-cols-4">
        <select name="range" class="field">
            @foreach (['today' => 'Today', '7d' => 'Last 7 Days', '30d' => 'Last 30 Days', 'this_month' => 'This Month', 'all' => 'All Time'] as $k => $lbl)
                <option value="{{ $k }}" @selected($range === $k)>{{ $lbl }}</option>
            @endforeach
        </select>
        <select name="partner_id" class="field">
            <option value="">All Partners</option>
            @foreach ($partners as $p)
                <option value="{{ $p->id }}" @selected((int) request('partner_id') === $p->id)>{{ $p->company_name }}</option>
            @endforeach
        </select>
        <select name="link_id" class="field">
            <option value="">All Links</option>
            @foreach ($links as $l)
                <option value="{{ $l->id }}" @selected((int) request('link_id') === $l->id)>{{ $l->title }}</option>
            @endforeach
        </select>
        <button type="submit" class="admin-btn admin-btn-navy">Filter</button>
    </form>

    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs">
                <thead class="bg-paper uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-bold">Date / Time</th>
                        <th class="px-4 py-3 font-bold">Link</th>
                        <th class="px-4 py-3 font-bold">Partner</th>
                        <th class="px-4 py-3 font-bold">Unique</th>
                        <th class="px-4 py-3 font-bold">Device / OS</th>
                        <th class="px-4 py-3 font-bold">UTM</th>
                        <th class="px-4 py-3 font-bold">Referrer</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($clicks as $c)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-2.5 text-slate-600">{{ $c->clicked_at?->format('M d, Y H:i') }}</td>
                            <td class="px-4 py-2.5 font-mono text-brand">{{ $c->link?->code ?? '—' }}</td>
                            <td class="px-4 py-2.5 text-navy">{{ $c->partner?->company_name ?? '—' }}</td>
                            <td class="px-4 py-2.5">{{ $c->is_unique ? 'Yes' : 'Repeat' }}</td>
                            <td class="px-4 py-2.5 text-slate-600">{{ ucfirst($c->device_type ?? '—') }} · {{ $c->browser ?? '—' }} · {{ $c->os ?? '—' }}</td>
                            <td class="px-4 py-2.5 text-slate-500">{{ $c->utm_source ?? '—' }}</td>
                            <td class="max-w-xs truncate px-4 py-2.5 text-slate-500">{{ $c->referrer_url ?? 'Direct' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">No clicks recorded in this range.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $clicks->links() }}</div>
@endsection
