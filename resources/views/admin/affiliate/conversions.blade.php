@extends('layouts.admin')

@section('title', 'Conversions & Commissions')

@section('content')
    @include('partials.admin.page-header', [
        'title' => 'Conversions & Commission Management',
        'description' => 'Track verified sales and commissions via manual entry or CSV report import (duplicate transaction IDs are automatically skipped).',
    ])

    @include('admin.affiliate._nav')

    <div class="mb-6 grid gap-4 sm:grid-cols-4">
        <div class="admin-card border-t-[3px] border-t-amber-500 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-500">Pending</p>
            <p class="mt-1 text-2xl font-bold text-amber-700">&#8377;{{ number_format($totals['pending'], 2) }}</p>
        </div>
        <div class="admin-card border-t-[3px] border-t-emerald-600 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-500">Approved</p>
            <p class="mt-1 text-2xl font-bold text-emerald-700">&#8377;{{ number_format($totals['approved'], 2) }}</p>
        </div>
        <div class="admin-card border-t-[3px] border-t-rose-600 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-500">Rejected / Reversed</p>
            <p class="mt-1 text-2xl font-bold text-rose-700">&#8377;{{ number_format($totals['rejected'], 2) }}</p>
        </div>
        <div class="admin-card border-t-[3px] border-t-navy p-4">
            <p class="text-[11px] font-bold uppercase text-slate-500">Approved Order Value</p>
            <p class="mt-1 text-2xl font-bold text-navy">&#8377;{{ number_format($totals['order_value'], 2) }}</p>
        </div>
    </div>

    <div class="mb-6 grid gap-5 lg:grid-cols-2">
        {{-- Manual Entry --}}
        <details class="admin-card" open>
            <summary class="cursor-pointer px-5 py-3.5 font-serif text-base font-bold text-navy">Add Manual Conversion</summary>
            <form method="post" action="{{ route('admin.affiliate.conversions.store') }}" class="grid gap-3 border-t border-slate-200 p-5 sm:grid-cols-2">
                @csrf
                <div>
                    <label class="admin-label">Partner</label>
                    <select class="field" name="affiliate_partner_id">
                        <option value="">— Optional —</option>
                        @foreach ($partners as $p)<option value="{{ $p->id }}">{{ $p->company_name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="admin-label">Affiliate Link</label>
                    <select class="field" name="affiliate_link_id">
                        <option value="">— Optional —</option>
                        @foreach ($links as $l)<option value="{{ $l->id }}">{{ $l->title }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="admin-label">Transaction / Order ID *</label>
                    <input class="field font-mono" name="transaction_ref" required placeholder="e.g. AMZ-12345">
                </div>
                <div>
                    <label class="admin-label">Product Name</label>
                    <input class="field" name="product_name">
                </div>
                <div>
                    <label class="admin-label">Order Amount *</label>
                    <input class="field" name="order_amount" type="number" step="0.01" min="0" required>
                </div>
                <div>
                    <label class="admin-label">Commission Amount *</label>
                    <input class="field" name="commission_amount" type="number" step="0.01" min="0" required>
                </div>
                <div>
                    <label class="admin-label">Currency</label>
                    <input class="field" name="currency" value="INR" required>
                </div>
                <div>
                    <label class="admin-label">Status</label>
                    <select class="field" name="status">
                        @foreach (\App\Models\AffiliateConversion::STATUSES as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="admin-label">Transaction Date *</label>
                    <input class="field" name="transaction_date" type="date" value="{{ now()->toDateString() }}" required>
                </div>
                <div class="sm:col-span-2">
                    <button class="admin-btn admin-btn-primary" type="submit">Record Conversion</button>
                </div>
            </form>
        </details>

        {{-- CSV Import --}}
        <details class="admin-card" open>
            <summary class="cursor-pointer px-5 py-3.5 font-serif text-base font-bold text-navy">Import Conversions CSV</summary>
            <form method="post" action="{{ route('admin.affiliate.conversions.import') }}" enctype="multipart/form-data" class="grid gap-3 border-t border-slate-200 p-5">
                @csrf
                <p class="text-xs text-slate-600">CSV headers: <code>transaction_ref,product_name,order_amount,commission_amount,currency,status,transaction_date</code></p>
                <div>
                    <label class="admin-label">Default Partner</label>
                    <select class="field" name="affiliate_partner_id">
                        <option value="">— Optional —</option>
                        @foreach ($partners as $p)<option value="{{ $p->id }}">{{ $p->company_name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="admin-label">CSV File *</label>
                    <input class="field bg-white" type="file" name="csv_file" accept=".csv,text/csv" required>
                </div>
                <button class="admin-btn admin-btn-navy" type="submit">Import CSV</button>
            </form>
        </details>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs">
                <thead class="bg-paper uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-bold">Date</th>
                        <th class="px-4 py-3 font-bold">Transaction Ref</th>
                        <th class="px-4 py-3 font-bold">Partner / Link</th>
                        <th class="px-4 py-3 text-right font-bold">Order</th>
                        <th class="px-4 py-3 text-right font-bold">Commission</th>
                        <th class="px-4 py-3 font-bold">Source</th>
                        <th class="px-4 py-3 font-bold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($conversions as $c)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-2.5 text-slate-600">{{ $c->transaction_date?->format('M d, Y') }}</td>
                            <td class="px-4 py-2.5 font-mono font-semibold text-navy">{{ $c->transaction_ref }}</td>
                            <td class="px-4 py-2.5">
                                <p class="font-medium text-navy">{{ $c->partner?->company_name ?? '—' }}</p>
                                <p class="text-[11px] text-slate-500">{{ $c->product_name ?: ($c->link?->title ?? '—') }}</p>
                            </td>
                            <td class="px-4 py-2.5 text-right text-slate-700">{{ $c->currency }} {{ number_format((float) $c->order_amount, 2) }}</td>
                            <td class="px-4 py-2.5 text-right font-bold text-emerald-700">{{ $c->currency }} {{ number_format((float) $c->commission_amount, 2) }}</td>
                            <td class="px-4 py-2.5 uppercase text-[10px] font-bold text-slate-500">{{ $c->source }}</td>
                            <td class="px-4 py-2.5">
                                <form method="post" action="{{ route('admin.affiliate.conversions.status', $c) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="field !w-auto !py-1 text-[11px]">
                                        @foreach (\App\Models\AffiliateConversion::STATUSES as $k => $lbl)
                                            <option value="{{ $k }}" @selected($c->status === $k)>{{ $lbl }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">No conversions recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $conversions->links() }}</div>
@endsection
