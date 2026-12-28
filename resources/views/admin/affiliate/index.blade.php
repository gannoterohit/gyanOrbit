@extends('layouts.admin')

@section('title', 'Affiliate Links')

@section('content')
    @include('partials.admin.page-header', [
        'title' => 'Affiliate Link Manager',
        'description' => 'Create branded /go/{code} links, edit destinations without breaking article URLs, and track clicks.',
    ])

    @include('admin.affiliate._nav')

    <details class="admin-card mb-6">
        <summary class="flex cursor-pointer items-center justify-between px-5 py-4 font-serif text-lg font-bold text-navy">
            <span class="inline-flex items-center gap-2"><i data-lucide="plus-circle" class="h-4 w-4 text-brand"></i> Create New Affiliate Link</span>
            <i data-lucide="chevron-down" class="h-4 w-4 text-slate-400"></i>
        </summary>
        <form method="post" action="{{ route('admin.affiliate.store') }}" class="grid gap-4 border-t border-slate-200 p-5 sm:grid-cols-3">
            @csrf
            <div>
                <label class="admin-label">Affiliate Partner</label>
                <select class="field" name="affiliate_partner_id">
                    <option value="">— Select Partner —</option>
                    @foreach ($partners as $p)
                        <option value="{{ $p->id }}">{{ $p->company_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="admin-label">Link Title *</label>
                <input class="field" name="title" required placeholder="e.g. HP Student Laptop">
            </div>
            <div>
                <label class="admin-label">Short Code * (/go/{code})</label>
                <input class="field font-mono" name="code" required placeholder="hp-student-laptop" maxlength="80">
            </div>
            <div class="sm:col-span-2">
                <label class="admin-label">Destination Affiliate URL (HTTP/HTTPS) *</label>
                <input class="field" name="destination_url" type="url" required placeholder="https://www.amazon.in/dp/...">
            </div>
            <div>
                <label class="admin-label">Campaign</label>
                <select class="field" name="affiliate_campaign_id">
                    <option value="">— None —</option>
                    @foreach ($campaigns as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="admin-label">Product Name</label>
                <input class="field" name="product_name" placeholder="Optional">
            </div>
            <div>
                <label class="admin-label">Product Price</label>
                <input class="field" name="product_price" type="number" step="0.01" min="0" placeholder="e.g. 42990">
            </div>
            <div>
                <label class="admin-label">Category</label>
                <input class="field" name="product_category" placeholder="e.g. Laptops / Hosting">
            </div>
            <div>
                <label class="admin-label">Related Blog Article</label>
                <select class="field" name="post_id">
                    <option value="">— None —</option>
                    @foreach ($posts as $post)
                        @php $pTitle = $post->translations->firstWhere('locale', 'en')?->title ?? $post->translations->first()?->title ?? '#'.$post->id; @endphp
                        <option value="{{ $post->id }}">{{ \Illuminate\Support\Str::limit($pTitle, 55) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="admin-label">Start Date</label>
                <input class="field" name="starts_at" type="date">
            </div>
            <div>
                <label class="admin-label">Expiry Date</label>
                <input class="field" name="expires_at" type="date">
            </div>
            <div class="sm:col-span-3 flex flex-wrap items-center justify-between gap-3">
                <label class="flex items-center gap-2 text-sm font-semibold text-navy">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" checked class="h-4 w-4 accent-brand"> Active immediately
                </label>
                <button class="admin-btn admin-btn-primary" type="submit">Create Affiliate Link</button>
            </div>
        </form>
    </details>

    {{-- Search & Filters --}}
    <form method="get" action="{{ route('admin.affiliate.index') }}" class="mb-4 grid gap-3 border border-slate-200 bg-white p-4 sm:grid-cols-5">
        <input class="field" name="search" value="{{ request('search') }}" placeholder="Search title, code, product...">
        <select class="field" name="partner_id">
            <option value="">All Partners</option>
            @foreach ($partners as $p)
                <option value="{{ $p->id }}" @selected((int) request('partner_id') === $p->id)>{{ $p->company_name }}</option>
            @endforeach
        </select>
        <select class="field" name="status">
            <option value="">All Status</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
        </select>
        <select class="field" name="sort">
            <option value="">Newest First</option>
            <option value="clicks" @selected(request('sort') === 'clicks')>Most Clicks</option>
            <option value="conversions" @selected(request('sort') === 'conversions')>Most Conversions</option>
            <option value="commission" @selected(request('sort') === 'commission')>Top Commission</option>
        </select>
        <button class="admin-btn admin-btn-navy" type="submit">Filter</button>
    </form>

    {{-- Links Table with Bulk Actions --}}
    <form method="post" action="{{ route('admin.affiliate.bulk') }}" class="admin-card overflow-hidden">
        @csrf
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-slate-50 px-4 py-2.5">
            <div class="flex items-center gap-2 text-xs">
                <select name="action" class="field !w-auto !py-1 text-xs">
                    <option value="activate">Activate Selected</option>
                    <option value="deactivate">Deactivate Selected</option>
                    <option value="delete">Delete Selected</option>
                </select>
                <button type="submit" class="admin-btn admin-btn-outline admin-btn-sm">Apply</button>
            </div>
            <span class="text-[11px] font-semibold text-slate-500">{{ $links->total() }} total links</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs">
                <thead class="bg-paper uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3"><input type="checkbox" onclick="document.querySelectorAll('[data-aff-cb]').forEach(c=>c.checked=this.checked)"></th>
                        <th class="px-4 py-3 font-bold">Title / Short Link</th>
                        <th class="px-4 py-3 font-bold">Partner</th>
                        <th class="px-4 py-3 text-right font-bold">Clicks (Unique)</th>
                        <th class="px-4 py-3 text-right font-bold">Conv.</th>
                        <th class="px-4 py-3 font-bold">Status</th>
                        <th class="px-4 py-3 text-right font-bold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($links as $link)
                        <tr>
                            <td class="px-4 py-3"><input type="checkbox" data-aff-cb name="ids[]" value="{{ $link->id }}"></td>
                            <td class="px-4 py-3">
                                <p class="font-bold text-navy">{{ $link->title }}</p>
                                <div class="mt-0.5 flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-[11px] text-brand">/go/{{ $link->code }}</span>
                                    <button type="button" onclick="navigator.clipboard?.writeText('{{ $link->shortUrl() }}'); this.textContent='Copied!'; setTimeout(()=>this.textContent='Copy',1200);" class="border border-slate-200 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600 hover:border-brand hover:text-brand">Copy</button>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $link->partner?->company_name ?? '—' }}</td>
                            <td class="px-4 py-3 text-right font-bold text-navy">{{ number_format($link->click_count) }} <span class="font-normal text-slate-500">({{ number_format($link->unique_click_count) }})</span></td>
                            <td class="px-4 py-3 text-right font-semibold text-emerald-700">{{ $link->conversions_count }}</td>
                            <td class="px-4 py-3">
                                @include('partials.admin.status-badge', ['status' => $link->isAvailable() ? 'active' : 'inactive'])
                                @if ($link->expires_at)
                                    <p class="mt-0.5 text-[10px] text-slate-500">Exp: {{ $link->expires_at->format('M d, Y') }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <a href="{{ route('admin.affiliate.show', $link) }}" class="font-semibold text-brand hover:underline">Analytics</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">No affiliate links found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </form>
    <div class="mt-4">{{ $links->links() }}</div>
@endsection
