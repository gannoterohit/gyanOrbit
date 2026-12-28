@extends('layouts.admin')

@section('title', 'Affiliate Payouts')

@section('content')
    @component('partials.admin.page-header', [
        'title' => 'Payout Management (Money Received)',
        'description' => 'Record actual payments received by GyanOrbit from affiliate partners. Total Paid: ₹'.number_format($totalPaid, 2),
    ])
        @slot('actions')
            <a href="{{ route('admin.affiliate.payouts.export') }}" class="admin-btn admin-btn-outline">Export CSV</a>
        @endslot
    @endcomponent

    @include('admin.affiliate._nav')

    <details class="admin-card mb-6" open>
        <summary class="cursor-pointer px-5 py-3.5 font-serif text-base font-bold text-navy">Record New Payout</summary>
        <form method="post" action="{{ route('admin.affiliate.payouts.store') }}" class="grid gap-4 border-t border-slate-200 p-5 sm:grid-cols-3">
            @csrf
            <div>
                <label class="admin-label">Partner *</label>
                <select class="field" name="affiliate_partner_id" required>
                    <option value="">— Select Partner —</option>
                    @foreach ($partners as $p)<option value="{{ $p->id }}">{{ $p->company_name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="admin-label">Amount *</label>
                <input class="field" name="amount" type="number" step="0.01" min="0.01" required>
            </div>
            <div>
                <label class="admin-label">Currency</label>
                <input class="field" name="currency" value="INR" required>
            </div>
            <div>
                <label class="admin-label">Payment Date</label>
                <input class="field" name="paid_at" type="date" value="{{ now()->toDateString() }}">
            </div>
            <div>
                <label class="admin-label">Method</label>
                <input class="field" name="payment_method" placeholder="NEFT / Bank Transfer / UPI / PayPal">
            </div>
            <div>
                <label class="admin-label">Status</label>
                <select class="field" name="status">
                    @foreach (\App\Models\AffiliatePayout::STATUSES as $k => $lbl)
                        <option value="{{ $k }}">{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="admin-label">Payout Ref</label>
                <input class="field font-mono" name="payout_ref">
            </div>
            <div>
                <label class="admin-label">Transaction ID</label>
                <input class="field font-mono" name="transaction_id">
            </div>
            <div>
                <label class="admin-label">Notes</label>
                <input class="field" name="notes">
            </div>
            <div class="sm:col-span-3">
                <button class="admin-btn admin-btn-primary" type="submit">Save Payout</button>
            </div>
        </form>
    </details>

    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs">
                <thead class="bg-paper uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-bold">Date</th>
                        <th class="px-4 py-3 font-bold">Partner</th>
                        <th class="px-4 py-3 font-bold">Ref / Txn ID</th>
                        <th class="px-4 py-3 text-right font-bold">Amount</th>
                        <th class="px-4 py-3 font-bold">Method</th>
                        <th class="px-4 py-3 font-bold">Status</th>
                        <th class="px-4 py-3 text-right font-bold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($payouts as $p)
                        <tr>
                            <td class="px-4 py-2.5 text-slate-600">{{ $p->paid_at?->format('M d, Y') ?? '—' }}</td>
                            <td class="px-4 py-2.5 font-semibold text-navy">{{ $p->partner?->company_name ?? '—' }}</td>
                            <td class="px-4 py-2.5 font-mono text-slate-600">{{ $p->payout_ref ?: ($p->transaction_id ?: '—') }}</td>
                            <td class="px-4 py-2.5 text-right font-bold text-emerald-700">{{ $p->currency }} {{ number_format((float) $p->amount, 2) }}</td>
                            <td class="px-4 py-2.5 text-slate-600">{{ $p->payment_method ?: '—' }}</td>
                            <td class="px-4 py-2.5">@include('partials.admin.status-badge', ['status' => $p->status])</td>
                            <td class="px-4 py-2.5 text-right">
                                <form method="post" action="{{ route('admin.affiliate.payouts.destroy', $p) }}" onsubmit="return confirm('Delete payout?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-700 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">No payouts recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $payouts->links() }}</div>
@endsection
