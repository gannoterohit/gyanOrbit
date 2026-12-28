@extends('layouts.admin')

@section('title', 'Edit Affiliate Link')

@section('content')
    @component('partials.admin.page-header', [
        'title' => 'Edit Affiliate Link',
        'description' => '/go/'.$link->code.' — update the destination URL anytime without breaking article links.',
    ])
        @slot('actions')
            <a href="{{ route('admin.affiliate.show', $link) }}" class="admin-btn admin-btn-outline">
                <i data-lucide="bar-chart-3" class="h-4 w-4"></i> View Stats
            </a>
            <a href="{{ route('admin.affiliate.index') }}" class="admin-btn admin-btn-outline">
                <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to Links
            </a>
        @endslot
    @endcomponent

    @include('admin.affiliate._nav')

    <form method="post" action="{{ route('admin.affiliate.update', $link) }}" enctype="multipart/form-data" class="grid w-full gap-6 lg:grid-cols-12 lg:items-start">
        @csrf
        @method('PUT')

        {{-- Left Column (8 cols) --}}
        <div class="min-w-0 space-y-6 lg:col-span-8">
            <section class="admin-card space-y-5 p-5 sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-3">
                    <h2 class="font-serif text-lg font-bold text-navy">Link Details</h2>
                    <span class="border border-slate-200 bg-paper px-2.5 py-1 font-mono text-xs text-brand">{{ $link->shortUrl() }}</span>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="admin-label" for="title">Link / Product Title *</label>
                        <input class="field" id="title" name="title" type="text" value="{{ old('title', $link->title) }}" required>
                    </div>
                    <div>
                        <label class="admin-label" for="affiliate_partner_id">Affiliate Partner</label>
                        <select class="field" id="affiliate_partner_id" name="affiliate_partner_id">
                            <option value="">— Select Partner —</option>
                            @foreach ($partners as $p)
                                <option value="{{ $p->id }}" @selected((int) old('affiliate_partner_id', $link->affiliate_partner_id) === $p->id)>{{ $p->company_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="admin-label" for="product_category">Category</label>
                        <input class="field" id="product_category" name="product_category" value="{{ old('product_category', $link->product_category) }}" placeholder="e.g. Laptops / Hosting">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="admin-label" for="destination_url">Original Affiliate URL (HTTP/HTTPS) *</label>
                        <input class="field font-mono text-xs" id="destination_url" name="destination_url" type="url" value="{{ old('destination_url', $link->destination_url) }}" required>
                    </div>
                    <div>
                        <label class="admin-label" for="product_image_file">Upload New Product Image</label>
                        <input class="field text-xs" id="product_image_file" name="product_image_file" type="file" accept="image/jpeg,image/png,image/webp">
                        <p class="mt-1 text-[11px] text-slate-500">Max 2 MB. Uploading replaces current image.</p>
                    </div>
                    <div>
                        <label class="admin-label" for="product_image">Or Product Image URL</label>
                        <input class="field font-mono text-xs" id="product_image" name="product_image" type="url" value="{{ old('product_image', $link->product_image) }}" placeholder="https://...">
                    </div>
                    @if ($link->product_image)
                        <div class="flex items-center gap-3 border border-slate-200 bg-paper p-2.5 sm:col-span-2">
                            <img src="{{ $link->product_image }}" alt="{{ $link->title }}" class="h-14 w-14 shrink-0 border border-slate-200 bg-white object-cover">
                            <p class="truncate text-xs text-slate-600">Current image: <span class="font-mono text-[11px]">{{ $link->product_image }}</span></p>
                        </div>
                    @endif
                </div>
            </section>

            <details class="admin-card group/opt" open>
                <summary class="flex cursor-pointer list-none items-center justify-between px-5 py-4 font-serif text-base font-bold text-navy hover:bg-slate-50">
                    <span>Product, Article &amp; Schedule</span>
                    <i data-lucide="chevron-down" class="h-4 w-4 text-slate-400 transition-transform group-open/opt:rotate-180"></i>
                </summary>
                <div class="grid gap-4 border-t border-slate-200 p-5 sm:grid-cols-2">
                    <div>
                        <label class="admin-label" for="product_name">Product Name</label>
                        <input class="field" id="product_name" name="product_name" value="{{ old('product_name', $link->product_name) }}">
                    </div>
                    <div>
                        <label class="admin-label" for="product_price">Product Price (&#8377;)</label>
                        <input class="field" id="product_price" name="product_price" type="number" step="0.01" min="0" value="{{ old('product_price', $link->product_price) }}">
                    </div>
                    <div>
                        <label class="admin-label" for="affiliate_campaign_id">Campaign</label>
                        <select class="field" id="affiliate_campaign_id" name="affiliate_campaign_id">
                            <option value="">— None —</option>
                            @foreach ($campaigns as $c)
                                <option value="{{ $c->id }}" @selected((int) old('affiliate_campaign_id', $link->affiliate_campaign_id) === $c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="admin-label" for="post_id">Related Blog Article</label>
                        <select class="field" id="post_id" name="post_id">
                            <option value="">— None —</option>
                            @foreach ($posts as $post)
                                @php $pTitle = $post->translations->firstWhere('locale', 'en')?->title ?? $post->translations->first()?->title ?? '#'.$post->id; @endphp
                                <option value="{{ $post->id }}" @selected((int) old('post_id', $link->post_id) === $post->id)>{{ \Illuminate\Support\Str::limit($pTitle, 55) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="admin-label" for="starts_at">Start Date</label>
                        <input class="field" id="starts_at" name="starts_at" type="date" value="{{ old('starts_at', $link->starts_at?->toDateString()) }}">
                    </div>
                    <div>
                        <label class="admin-label" for="expires_at">Expiry Date</label>
                        <input class="field" id="expires_at" name="expires_at" type="date" value="{{ old('expires_at', $link->expires_at?->toDateString()) }}">
                    </div>
                </div>
            </details>
        </div>

        {{-- Right Column (4 cols) --}}
        <aside class="min-w-0 space-y-5 lg:col-span-4 lg:sticky lg:top-20">
            <section class="admin-card border-t-[3px] border-t-brand p-5">
                <h2 class="mb-4 text-xs font-bold uppercase tracking-wider text-navy">Status &amp; Actions</h2>
                <label class="flex cursor-pointer items-center gap-2.5 border border-slate-200 bg-paper p-3 text-xs font-semibold text-navy">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="h-4 w-4 accent-brand" @checked(old('is_active', $link->is_active))>
                    <span>Active (Uncheck to deactivate)</span>
                </label>

                <div class="mt-5 grid gap-2.5 border-t border-slate-200 pt-4">
                    <button type="submit" class="admin-btn admin-btn-primary h-10 w-full">Save Changes</button>
                    <a href="{{ route('admin.affiliate.index') }}" class="admin-btn admin-btn-outline h-10 w-full">Cancel</a>
                </div>
            </section>
        </aside>
    </form>
@endsection
