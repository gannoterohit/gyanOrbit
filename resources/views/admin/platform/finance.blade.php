@extends('layouts.admin')

@section('title', 'Central Financial Ledger')

@section('content')
    @component('partials.admin.page-header', [
        'title' => 'Central Financial Ledger & Revenue Sources',
        'description' => 'One common ledger for AdSense, Affiliate, Sponsored, Leads, Donations, Expenses, and any custom revenue source.',
    ])
        @slot('actions')
            <a href="{{ route('admin.platform.finance.export') }}" class="admin-btn admin-btn-outline">Export CSV</a>
        @endslot
    @endcomponent

    {{-- Clean standalone page --}}

    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <div class="admin-card border-t-[3px] border-t-emerald-600 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-500">Received (Actual)</p>
            <p class="mt-1 text-xl font-bold text-emerald-700">&#8377;{{ number_format($summary['received'], 2) }}</p>
        </div>
        <div class="admin-card border-t-[3px] border-t-sky-600 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-500">Approved (Unpaid)</p>
            <p class="mt-1 text-xl font-bold text-sky-700">&#8377;{{ number_format($summary['approved'], 2) }}</p>
        </div>
        <div class="admin-card border-t-[3px] border-t-amber-500 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-500">Estimated / Pending</p>
            <p class="mt-1 text-xl font-bold text-amber-700">&#8377;{{ number_format($summary['pending_estimated'], 2) }}</p>
        </div>
        <div class="admin-card border-t-[3px] border-t-rose-600 p-4">
            <p class="text-[11px] font-bold uppercase text-slate-500">Expenses</p>
            <p class="mt-1 text-xl font-bold text-rose-700">&#8377;{{ number_format($summary['expenses'], 2) }}</p>
        </div>
        <div class="admin-card border-t-[3px] border-t-navy p-4">
            <p class="text-[11px] font-bold uppercase text-slate-500">Net Profit (Received)</p>
            <p class="mt-1 text-xl font-bold text-navy">&#8377;{{ number_format($summary['net_profit'], 2) }}</p>
        </div>
    </div>

    <div class="mb-6 grid gap-5 lg:grid-cols-2">
        <details class="admin-card" open>
            <summary class="cursor-pointer px-5 py-3.5 font-serif text-base font-bold text-navy">Record Income / Expense</summary>
            <form method="post" action="{{ route('admin.platform.transactions.store') }}" class="grid gap-3 border-t border-slate-200 p-5 sm:grid-cols-2">
                @csrf
                <div>
                    <label class="admin-label">Type *</label>
                    <select class="field" name="type"><option value="income">Income</option><option value="expense">Expense</option></select>
                </div>
                <div>
                    <label class="admin-label">Revenue Source</label>
                    <select class="field" name="revenue_source_id">
                        <option value="">— General —</option>
                        @foreach ($sources as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="admin-label">Transaction Ref *</label>
                    <input class="field font-mono" name="transaction_ref" required placeholder="TXN-2026-001">
                </div>
                <div>
                    <label class="admin-label">Date *</label>
                    <input class="field" name="transaction_date" type="date" value="{{ now()->toDateString() }}" required>
                </div>
                <div class="sm:col-span-2">
                    <label class="admin-label">Description *</label>
                    <input class="field" name="description" required placeholder="e.g. AdSense Dec Payout / Hosting Renewal">
                </div>
                <div>
                    <label class="admin-label">Gross Amount *</label>
                    <input class="field" name="gross_amount" type="number" step="0.01" min="0" required>
                </div>
                <div>
                    <label class="admin-label">Tax + Fee</label>
                    <div class="grid grid-cols-2 gap-2">
                        <input class="field" name="tax_amount" type="number" step="0.01" min="0" placeholder="Tax">
                        <input class="field" name="fee_amount" type="number" step="0.01" min="0" placeholder="Fee">
                    </div>
                </div>
                <div>
                    <label class="admin-label">Currency</label>
                    <input class="field" name="currency" value="INR" required>
                </div>
                <div>
                    <label class="admin-label">Status</label>
                    <select class="field" name="status">
                        @foreach (\App\Models\FinancialTransaction::STATUSES as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="admin-btn admin-btn-primary">Save Transaction</button>
                </div>
            </form>
        </details>

        <details class="admin-card" open>
            <summary class="cursor-pointer px-5 py-3.5 font-serif text-base font-bold text-navy">+ Add Custom Revenue Source</summary>
            <form method="post" action="{{ route('admin.platform.revenue-sources.store') }}" class="grid gap-3 border-t border-slate-200 p-5 sm:grid-cols-2">
                @csrf
                <div class="sm:col-span-2">
                    <label class="admin-label">Revenue Source Name *</label>
                    <input class="field" name="name" required placeholder="e.g. AI Tool Referral Revenue">
                </div>
                <div>
                    <label class="admin-label">Category</label>
                    <input class="field" name="category" value="custom" required>
                </div>
                <div>
                    <label class="admin-label">Tracking Method</label>
                    <select class="field" name="tracking_method">
                        <option value="manual">Manual</option>
                        <option value="csv">CSV Import</option>
                        <option value="api">API</option>
                        <option value="webhook">Webhook</option>
                    </select>
                </div>
                <div>
                    <label class="admin-label">Commission Type</label>
                    <select class="field" name="commission_type">
                        <option value="fixed">Fixed</option>
                        <option value="percentage">Percentage</option>
                        <option value="mixed">Mixed</option>
                    </select>
                </div>
                <div>
                    <label class="admin-label">Currency</label>
                    <input class="field" name="currency" value="INR" required>
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="admin-btn admin-btn-navy">Add Revenue Source</button>
                </div>
            </form>
        </details>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs">
                <thead class="bg-paper uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-bold">Date</th>
                        <th class="px-4 py-3 font-bold">Ref / Source</th>
                        <th class="px-4 py-3 font-bold">Description</th>
                        <th class="px-4 py-3 font-bold">Type</th>
                        <th class="px-4 py-3 text-right font-bold">Net Amount</th>
                        <th class="px-4 py-3 font-bold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transactions as $t)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-2.5 text-slate-600">{{ $t->transaction_date?->format('M d, Y') }}</td>
                            <td class="px-4 py-2.5">
                                <p class="font-mono font-semibold text-navy">{{ $t->transaction_ref }}</p>
                                <p class="text-[11px] text-slate-500">{{ $t->revenueSource?->name ?? 'General' }}</p>
                            </td>
                            <td class="px-4 py-2.5 text-slate-700">{{ $t->description }}</td>
                            <td class="px-4 py-2.5 uppercase text-[10px] font-bold {{ $t->type === 'income' ? 'text-emerald-700' : 'text-rose-700' }}">{{ $t->type }}</td>
                            <td class="px-4 py-2.5 text-right font-bold text-navy">{{ $t->currency }} {{ number_format((float) $t->net_amount, 2) }}</td>
                            <td class="px-4 py-2.5">
                                <form method="post" action="{{ route('admin.platform.transactions.status', $t) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="field !w-auto !py-1 text-[11px]">
                                        @foreach (\App\Models\FinancialTransaction::STATUSES as $k => $lbl)
                                            <option value="{{ $k }}" @selected($t->status === $k)>{{ $lbl }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No ledger transactions recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $transactions->links() }}</div>
@endsection
