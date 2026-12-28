@extends('layouts.admin')

@section('title', 'Affiliate Campaigns')

@section('content')
    @include('partials.admin.page-header', [
        'title' => 'Affiliate Campaigns',
        'description' => 'Group related affiliate links by seasonal sale, review guide, or partner promotion.',
    ])

    @include('admin.affiliate._nav')

    <details class="admin-card mb-6" open>
        <summary class="cursor-pointer px-5 py-3.5 font-serif text-base font-bold text-navy">Create Campaign</summary>
        <form method="post" action="{{ route('admin.affiliate.campaigns.store') }}" class="grid gap-4 border-t border-slate-200 p-5 sm:grid-cols-3">
            @csrf
            <div>
                <label class="admin-label">Campaign Name *</label>
                <input class="field" name="name" required placeholder="e.g. Amazon Great Indian Sale">
            </div>
            <div>
                <label class="admin-label">Partner</label>
                <select class="field" name="affiliate_partner_id">
                    <option value="">— Optional —</option>
                    @foreach ($partners as $p)<option value="{{ $p->id }}">{{ $p->company_name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="admin-label">Status</label>
                <select class="field" name="status">
                    <option value="active">Active</option>
                    <option value="paused">Paused</option>
                    <option value="ended">Ended</option>
                </select>
            </div>
            <div>
                <label class="admin-label">Start Date</label>
                <input class="field" name="starts_at" type="date">
            </div>
            <div>
                <label class="admin-label">End Date</label>
                <input class="field" name="ends_at" type="date">
            </div>
            <div>
                <label class="admin-label">Description</label>
                <input class="field" name="description">
            </div>
            <div class="sm:col-span-3">
                <button class="admin-btn admin-btn-primary" type="submit">Create Campaign</button>
            </div>
        </form>
    </details>

    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs">
                <thead class="bg-paper uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-bold">Campaign</th>
                        <th class="px-4 py-3 font-bold">Partner</th>
                        <th class="px-4 py-3 text-right font-bold">Links</th>
                        <th class="px-4 py-3 font-bold">Dates</th>
                        <th class="px-4 py-3 font-bold">Status</th>
                        <th class="px-4 py-3 text-right font-bold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($campaigns as $c)
                        <tr>
                            <td class="px-4 py-2.5">
                                <p class="font-bold text-navy">{{ $c->name }}</p>
                                <p class="font-mono text-[11px] text-slate-500">{{ $c->slug }}</p>
                            </td>
                            <td class="px-4 py-2.5 text-slate-600">{{ $c->partner?->company_name ?? '—' }}</td>
                            <td class="px-4 py-2.5 text-right font-bold text-navy">{{ $c->links_count }}</td>
                            <td class="px-4 py-2.5 text-slate-600">{{ $c->starts_at?->format('M d') ?? '—' }} – {{ $c->ends_at?->format('M d, Y') ?? '—' }}</td>
                            <td class="px-4 py-2.5">@include('partials.admin.status-badge', ['status' => $c->status])</td>
                            <td class="px-4 py-2.5 text-right">
                                <form method="post" action="{{ route('admin.affiliate.campaigns.destroy', $c) }}" onsubmit="return confirm('Delete campaign?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-700 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No campaigns created yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $campaigns->links() }}</div>
@endsection
