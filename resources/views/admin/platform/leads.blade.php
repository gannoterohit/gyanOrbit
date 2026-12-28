@extends('layouts.admin')

@section('title', 'Leads, Sponsors & Guest Posts')

@section('content')
    @include('partials.admin.page-header', [
        'title' => 'Leads, Sponsors, Advertisers & Guest Posts',
        'description' => 'Manage sponsorship inquiries, direct advertisers, guest post submissions, and donation records in one place.',
    ])

    @include('admin.platform._nav')

    <details class="admin-card mb-6">
        <summary class="cursor-pointer px-5 py-3.5 font-serif text-base font-bold text-navy">+ Record New Lead / Inquiry</summary>
        <form method="post" action="{{ route('admin.platform.leads.store') }}" class="grid gap-3 border-t border-slate-200 p-5 sm:grid-cols-3">
            @csrf
            <div>
                <label class="admin-label">Type *</label>
                <select class="field" name="form_type">
                    @foreach (\App\Models\PlatformLead::FORM_TYPES as $k => $lbl)
                        <option value="{{ $k }}">{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="admin-label">Name *</label>
                <input class="field" name="name" required>
            </div>
            <div>
                <label class="admin-label">Email *</label>
                <input class="field" name="email" type="email" required>
            </div>
            <div>
                <label class="admin-label">Company / Brand</label>
                <input class="field" name="company">
            </div>
            <div>
                <label class="admin-label">Phone</label>
                <input class="field" name="phone">
            </div>
            <div>
                <label class="admin-label">Budget / Amount (INR)</label>
                <input class="field" name="amount" type="number" step="0.01" min="0">
            </div>
            <div class="sm:col-span-3">
                <label class="admin-label">Message / Notes</label>
                <textarea class="field" name="message" rows="2"></textarea>
            </div>
            <div class="sm:col-span-3">
                <button type="submit" class="admin-btn admin-btn-primary">Save Lead</button>
            </div>
        </form>
    </details>

    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs">
                <thead class="bg-paper uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-bold">Type</th>
                        <th class="px-4 py-3 font-bold">Name / Company</th>
                        <th class="px-4 py-3 font-bold">Email</th>
                        <th class="px-4 py-3 text-right font-bold">Budget</th>
                        <th class="px-4 py-3 font-bold">Status</th>
                        <th class="px-4 py-3 text-right font-bold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($leads as $l)
                        <tr>
                            <td class="px-4 py-2.5 font-semibold text-brand">{{ \App\Models\PlatformLead::FORM_TYPES[$l->form_type] ?? $l->form_type }}</td>
                            <td class="px-4 py-2.5"><p class="font-bold text-navy">{{ $l->name }}</p><p class="text-[11px] text-slate-500">{{ $l->company ?: '—' }}</p></td>
                            <td class="px-4 py-2.5 text-slate-600">{{ $l->email }}</td>
                            <td class="px-4 py-2.5 text-right font-semibold text-navy">{{ $l->amount ? '₹'.number_format((float) $l->amount, 2) : '—' }}</td>
                            <td class="px-4 py-2.5">
                                <form method="post" action="{{ route('admin.platform.leads.status', $l) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="field !w-auto !py-1 text-[11px]">
                                        @foreach (\App\Models\PlatformLead::STATUSES as $k => $lbl)
                                            <option value="{{ $k }}" @selected($l->status === $k)>{{ $lbl }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="px-4 py-2.5 text-right">
                                <form method="post" action="{{ route('admin.platform.leads.destroy', $l) }}" onsubmit="return confirm('Delete lead?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-700 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No leads recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $leads->links() }}</div>
@endsection
