@extends('layouts.admin')

@section('title', 'Add New Affiliate Link')

@section('content')
    @component('partials.admin.page-header', [
        'title' => 'Add New Affiliate Link',
        'description' => 'Create a short branded /go/{code} link that tracks clicks and redirects safely.',
    ])
        @slot('actions')
            <a href="{{ route('admin.affiliate.index') }}" class="admin-btn admin-btn-outline">
                <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to Links
            </a>
        @endslot
    @endcomponent

    @include('admin.affiliate._nav')

    <form method="post" action="{{ route('admin.affiliate.store') }}" enctype="multipart/form-data" class="grid w-full gap-6 lg:grid-cols-12 lg:items-start">
        @csrf

        {{-- Left Column (8 cols) --}}
        <div class="min-w-0 space-y-6 lg:col-span-8">
            <section class="admin-card space-y-5 p-5 sm:p-6">
                <h2 class="border-b border-slate-200 pb-3 font-serif text-lg font-bold text-navy">Link Details</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="admin-label" for="title">Link / Product Title *</label>
                        <input class="field" id="title" name="title" type="text" value="{{ old('title') }}" required placeholder="e.g. HP 15s Student Laptop">
                    </div>
                    <div>
                        <label class="admin-label" for="code">Short Code * <span class="font-normal text-slate-500">(/go/{code})</span></label>
                        <input class="field font-mono" id="code" name="code" type="text" value="{{ old('code') }}" required placeholder="hp-student-laptop" maxlength="80">
                    </div>
                    <div>
                        <label class="admin-label" for="affiliate_partner_id">Affiliate Partner</label>
                        <select class="field" id="affiliate_partner_id" name="affiliate_partner_id">
                            <option value="">— Select Partner —</option>
                            @foreach ($partners as $p)
                                <option value="{{ $p->id }}" @selected((int) old('affiliate_partner_id') === $p->id)>{{ $p->company_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="admin-label" for="destination_url">Original Affiliate URL (Amazon / Flipkart / Hostinger) *</label>
                        <input class="field font-mono text-xs" id="destination_url" name="destination_url" type="url" value="{{ old('destination_url') }}" required placeholder="https://www.amazon.in/dp/PRODUCT123?tag=your-id">
                    </div>
                    <div>
                        <label class="admin-label" for="product_image_file">Upload Product Image (JPG/PNG/WebP)</label>
                        <input class="field text-xs" id="product_image_file" name="product_image_file" type="file" accept="image/jpeg,image/png,image/webp">
                        <p class="mt-1 text-[11px] text-slate-500">Max 2 MB. Recommended square/4:3 photo.</p>
                    </div>
                    <div>
                        <label class="admin-label" for="product_image">Or Paste Image URL (Optional)</label>
                        <input class="field font-mono text-xs" id="product_image" name="product_image" type="url" value="{{ old('product_image') }}" placeholder="https://...">
                    </div>
                </div>
            </section>

            <details class="admin-card group/opt">
                <summary class="flex cursor-pointer list-none items-center justify-between px-5 py-4 font-serif text-base font-bold text-navy hover:bg-slate-50">
                    <span>Product &amp; Campaign Details (Optional)</span>
                    <i data-lucide="chevron-down" class="h-4 w-4 text-slate-400 transition-transform group-open/opt:rotate-180"></i>
                </summary>
                <div class="grid gap-4 border-t border-slate-200 p-5 sm:grid-cols-2">
                    <div>
                        <label class="admin-label" for="product_name">Product Name</label>
                        <input class="field" id="product_name" name="product_name" value="{{ old('product_name') }}" placeholder="Optional">
                    </div>
                    <div>
                        <label class="admin-label" for="product_price">Product Price (&#8377;)</label>
                        <input class="field" id="product_price" name="product_price" type="number" step="0.01" min="0" value="{{ old('product_price') }}" placeholder="e.g. 42990">
                    </div>
                    <div>
                        <label class="admin-label" for="product_category">Category</label>
                        <input class="field" id="product_category" name="product_category" value="{{ old('product_category') }}" placeholder="e.g. Laptops / Hosting">
                    </div>
                    <div>
                        <label class="admin-label" for="affiliate_campaign_id">Campaign</label>
                        <select class="field" id="affiliate_campaign_id" name="affiliate_campaign_id">
                            <option value="">— None —</option>
                            @foreach ($campaigns as $c)
                                <option value="{{ $c->id }}" @selected((int) old('affiliate_campaign_id') === $c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="admin-label" for="post_id">Related Blog Article</label>
                        <select class="field" id="post_id" name="post_id">
                            <option value="">— None —</option>
                            @foreach ($posts as $post)
                                @php $pTitle = $post->translations->firstWhere('locale', 'en')?->title ?? $post->translations->first()?->title ?? '#'.$post->id; @endphp
                                <option value="{{ $post->id }}" @selected((int) old('post_id') === $post->id)>{{ \Illuminate\Support\Str::limit($pTitle, 65) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="admin-label" for="starts_at">Start Date</label>
                        <input class="field" id="starts_at" name="starts_at" type="date" value="{{ old('starts_at') }}">
                    </div>
                    <div>
                        <label class="admin-label" for="expires_at">Expiry Date</label>
                        <input class="field" id="expires_at" name="expires_at" type="date" value="{{ old('expires_at') }}">
                    </div>
                </div>
            </details>
        </div>

        {{-- Right Column (4 cols) --}}
        <aside class="min-w-0 space-y-5 lg:col-span-4 lg:sticky lg:top-20">
            <section class="admin-card border-t-[3px] border-t-brand p-5">
                <h2 class="mb-4 text-xs font-bold uppercase tracking-wider text-navy">Status &amp; Save</h2>
                <label class="flex cursor-pointer items-center gap-2.5 border border-slate-200 bg-paper p-3 text-xs font-semibold text-navy">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="h-4 w-4 accent-brand" @checked(old('is_active', true))>
                    <span>Active (Redirect enabled immediately)</span>
                </label>

                <div class="mt-5 grid gap-2.5 border-t border-slate-200 pt-4">
                    <button type="submit" class="admin-btn admin-btn-primary h-10 w-full">Create Affiliate Link</button>
                    <a href="{{ route('admin.affiliate.index') }}" class="admin-btn admin-btn-outline h-10 w-full">Cancel</a>
                </div>
            </section>
        </aside>
    </form>
@endsection
