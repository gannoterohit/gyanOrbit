@extends('layouts.admin')

@section('title', 'Affiliate Links')

@section('content')
    @component('partials.admin.page-header', [
        'title' => 'Affiliate Links',
        'description' => 'Create new /go/{code} links, edit URLs, activate/deactivate, or view click stats.',
    ])
        @slot('actions')
            <a href="{{ route('admin.affiliate.create') }}" class="admin-btn admin-btn-primary">
                <i data-lucide="plus" class="h-4 w-4"></i> Add New Link
            </a>
        @endslot
    @endcomponent

    @include('admin.affiliate._nav')

    {{-- Clean Search & Filter Bar --}}
    <form method="get" action="{{ route('admin.affiliate.index') }}" class="admin-card mb-5 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">
        <input class="field lg:col-span-2" name="search" value="{{ request('search') }}" placeholder="Search title, code, or product...">
        <select class="field" name="partner_id">
            <option value="">All Partners</option>
            @foreach ($partners as $p)
                <option value="{{ $p->id }}" @selected((int) request('partner_id') === $p->id)>{{ $p->company_name }}</option>
            @endforeach
        </select>
        <select class="field" name="status">
            <option value="">All Status</option>
            <option value="active" @selected(request('status') === 'active')>Active Only</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Inactive Only</option>
        </select>
        <button class="admin-btn admin-btn-navy w-full" type="submit">Filter</button>
    </form>

    {{-- Bulk Action Form (detached from row forms via HTML5 form="" attribute) --}}
    <form id="bulk-affiliate-form" method="post" action="{{ route('admin.affiliate.bulk') }}">
        @csrf
    </form>

    <div class="admin-card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-paper px-4 py-2.5">
            <div class="flex items-center gap-2 text-xs">
                <select name="action" form="bulk-affiliate-form" class="field !w-auto !py-1 text-xs">
                    <option value="activate">Activate Selected</option>
                    <option value="deactivate">Deactivate Selected</option>
                    <option value="delete">Delete Selected</option>
                </select>
                <button type="submit" form="bulk-affiliate-form" class="admin-btn admin-btn-outline admin-btn-sm">Apply</button>
            </div>
            <span class="text-xs font-semibold text-slate-500">{{ $links->total() }} link(s)</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs">
                <thead class="border-b border-slate-200 bg-white uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3"><input type="checkbox" aria-label="Select all" onclick="document.querySelectorAll('[data-aff-cb]').forEach(c=>c.checked=this.checked)"></th>
                        <th class="px-4 py-3 font-bold">Product / Short Link</th>
                        <th class="px-4 py-3 font-bold">Partner</th>
                        <th class="px-4 py-3 text-right font-bold">Clicks</th>
                        <th class="px-4 py-3 font-bold">Status</th>
                        <th class="px-4 py-3 text-right font-bold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($links as $link)
                        <tr class="hover:bg-paper/40">
                            <td class="px-4 py-3">
                                <input type="checkbox" data-aff-cb name="ids[]" value="{{ $link->id }}" form="bulk-affiliate-form">
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($link->product_image)
                                        <img src="{{ $link->product_image }}" alt="{{ $link->title }}" class="h-10 w-10 shrink-0 border border-slate-200 bg-white object-cover">
                                    @else
                                        <span class="grid h-10 w-10 shrink-0 place-items-center border border-slate-200 bg-paper text-slate-400">
                                            <i data-lucide="package" class="h-4 w-4"></i>
                                        </span>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-bold text-navy">{{ $link->title }}</p>
                                        <div class="mt-0.5 flex flex-wrap items-center gap-2">
                                            <span class="font-mono text-[11px] text-brand">/go/{{ $link->code }}</span>
                                            <button type="button" onclick="navigator.clipboard?.writeText('{{ $link->shortUrl() }}'); this.textContent='Copied!'; setTimeout(()=>this.textContent='Copy URL',1200);" class="border border-slate-200 bg-white px-1.5 py-0.5 text-[10px] font-semibold text-slate-600 hover:border-brand hover:text-brand">Copy URL</button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $link->partner?->company_name ?? '—' }}</td>
                            <td class="px-4 py-3 text-right font-bold text-navy">
                                {{ number_format($link->click_count) }}
                                <span class="block text-[10px] font-normal text-slate-500">{{ number_format($link->unique_click_count) }} unique</span>
                            </td>
                            <td class="px-4 py-3">
                                @include('partials.admin.status-badge', ['status' => $link->isAvailable() ? 'active' : 'inactive'])
                                @if ($link->expires_at)
                                    <p class="mt-0.5 text-[10px] text-slate-500">Exp: {{ $link->expires_at->format('M d, Y') }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.affiliate.edit', $link) }}" class="admin-btn admin-btn-sm admin-btn-outline">Edit</a>
                                    <form method="post" action="{{ route('admin.affiliate.toggle', $link) }}">
                                        @csrf
                                        <button type="submit" class="admin-btn admin-btn-sm {{ $link->is_active ? 'admin-btn-outline text-amber-700' : 'admin-btn-navy' }}">
                                            {{ $link->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.affiliate.show', $link) }}" class="admin-btn admin-btn-sm admin-btn-outline">Stats</a>
                                    <form method="post" action="{{ route('admin.affiliate.destroy', $link) }}" data-confirm="Delete link /go/{{ $link->code }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn admin-btn-sm admin-btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                                No affiliate links found. Click <strong>Add New Link</strong> above to create your first one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $links->links() }}</div>
@endsection
