@extends('layouts.admin')

@section('title', 'Affiliate Partners')

@section('content')
    @include('partials.admin.page-header', [
        'title' => 'Affiliate Partners',
        'description' => 'Manage Amazon Associates, Flipkart Affiliate, Hostinger, and other partner programs. Do not store passwords here.',
    ])

    @include('admin.affiliate._nav')

    <details class="admin-card mb-6" open>
        <summary class="flex cursor-pointer items-center justify-between px-5 py-4 font-serif text-lg font-bold text-navy">
            <span class="inline-flex items-center gap-2"><i data-lucide="building-2" class="h-4 w-4 text-brand"></i> Add Affiliate Partner</span>
            <i data-lucide="chevron-down" class="h-4 w-4 text-slate-400"></i>
        </summary>
        <form method="post" action="{{ route('admin.affiliate.partners.store') }}" class="grid gap-4 border-t border-slate-200 p-5 sm:grid-cols-3">
            @csrf
            <div>
                <label class="admin-label">Company Name *</label>
                <input class="field" name="company_name" required placeholder="e.g. Amazon Associates">
            </div>
            <div>
                <label class="admin-label">Network Name</label>
                <input class="field" name="network_name" placeholder="e.g. Direct / Impact / CJ">
            </div>
            <div>
                <label class="admin-label">Tracking / Affiliate ID</label>
                <input class="field font-mono" name="tracking_id" placeholder="e.g. gyanorbit-21">
            </div>
            <div>
                <label class="admin-label">Account ID</label>
                <input class="field font-mono" name="account_id" placeholder="Optional">
            </div>
            <div>
                <label class="admin-label">Dashboard URL</label>
                <input class="field" name="dashboard_url" type="url" placeholder="https://affiliate-program.amazon.in">
            </div>
            <div>
                <label class="admin-label">Logo URL</label>
                <input class="field" name="logo_url" type="url" placeholder="https://...">
            </div>
            <div>
                <label class="admin-label">Commission Type</label>
                <select class="field" name="commission_type">
                    <option value="percentage">Percentage (%)</option>
                    <option value="fixed">Fixed Amount</option>
                    <option value="tiered">Tiered / Category</option>
                </select>
            </div>
            <div>
                <label class="admin-label">Default Rate (%)</label>
                <input class="field" name="default_commission_rate" type="number" step="0.01" min="0" max="100" placeholder="e.g. 4.00">
            </div>
            <div>
                <label class="admin-label">Payment Threshold</label>
                <input class="field" name="payment_threshold" type="number" step="0.01" min="0" placeholder="e.g. 1000">
            </div>
            <div>
                <label class="admin-label">Payment Frequency</label>
                <input class="field" name="payment_frequency" placeholder="Monthly / Net-30 / Net-60">
            </div>
            <div>
                <label class="admin-label">Currency</label>
                <input class="field" name="currency" value="INR" maxlength="10" required>
            </div>
            <div>
                <label class="admin-label">Status</label>
                <select class="field" name="status">
                    <option value="active">Active</option>
                    <option value="pending">Pending Approval</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="sm:col-span-3">
                <label class="admin-label">Notes</label>
                <textarea class="field" name="notes" rows="2" placeholder="Approval rules, payment details notes (no passwords!)"></textarea>
            </div>
            <div class="sm:col-span-3">
                <button class="admin-btn admin-btn-primary" type="submit">Save Partner</button>
            </div>
        </form>
    </details>

    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs">
                <thead class="bg-paper uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-bold">Partner</th>
                        <th class="px-5 py-3 font-bold">Tracking ID</th>
                        <th class="px-5 py-3 font-bold text-right">Links</th>
                        <th class="px-5 py-3 font-bold text-right">Clicks</th>
                        <th class="px-5 py-3 font-bold text-right">Approved Comm.</th>
                        <th class="px-5 py-3 font-bold text-right">Paid</th>
                        <th class="px-5 py-3 font-bold">Status</th>
                        <th class="px-5 py-3 text-right font-bold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($partners as $p)
                        <tr>
                            <td class="px-5 py-3">
                                <p class="font-bold text-navy">{{ $p->company_name }}</p>
                                <p class="text-[11px] text-slate-500">{{ $p->network_name ?: 'Direct' }} · {{ ucfirst($p->commission_type) }}</p>
                            </td>
                            <td class="px-5 py-3 font-mono text-slate-600">{{ $p->tracking_id ?: '—' }}</td>
                            <td class="px-5 py-3 text-right font-semibold text-navy">{{ $p->links_count }}</td>
                            <td class="px-5 py-3 text-right text-slate-700">{{ $p->clicks_count }}</td>
                            <td class="px-5 py-3 text-right font-bold text-emerald-700">{{ $p->currency }} {{ number_format((float) ($p->approved_commission ?? 0), 2) }}</td>
                            <td class="px-5 py-3 text-right font-semibold text-navy">{{ $p->currency }} {{ number_format((float) ($p->paid_total ?? 0), 2) }}</td>
                            <td class="px-5 py-3">@include('partials.admin.status-badge', ['status' => $p->status])</td>
                            <td class="px-5 py-3 text-right">
                                <form method="post" action="{{ route('admin.affiliate.partners.destroy', $p) }}" onsubmit="return confirm('Delete this partner?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-700 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-5 py-8 text-center text-slate-500">No affiliate partners added yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $partners->links() }}</div>
@endsection
