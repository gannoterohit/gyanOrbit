@extends('layouts.admin')

@section('title', 'Edit Ad Slot')

@section('content')
    @component('partials.admin.page-header', [
        'title' => 'Edit Ad Slot',
        'description' => $slot->name,
    ])
        @slot('actions')
            <a href="{{ route('admin.ads.index') }}" class="admin-btn admin-btn-outline">
                <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to Ads
            </a>
        @endslot
    @endcomponent

    <form method="post" action="{{ route('admin.ads.update', $slot) }}" enctype="multipart/form-data" class="grid w-full gap-6 lg:grid-cols-12 lg:items-start">
        @csrf
        @method('PUT')

        {{-- Left Main Column (8 cols) --}}
        <div class="min-w-0 space-y-6 lg:col-span-8">
            <section class="admin-card space-y-5 p-5 sm:p-6">
                <h2 class="border-b border-slate-200 pb-3 font-serif text-lg font-bold text-navy">Basic Details</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="admin-label" for="name">Slot Name *</label>
                        <input class="field" id="name" name="name" type="text" value="{{ old('name', $slot->name) }}" required>
                    </div>
                    <div>
                        <label class="admin-label" for="placement">Where to Show (Placement) *</label>
                        <select class="field" id="placement" name="placement">
                            @foreach ($placements as $key => $label)
                                <option value="{{ $key }}" @selected(old('placement', $slot->placement) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="admin-label" for="provider">Ad Provider *</label>
                        <select class="field" id="provider" name="provider">
                            @foreach ($providers as $key => $label)
                                <option value="{{ $key }}" @selected(old('provider', $slot->provider) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-4 border-t border-slate-200 pt-5 sm:grid-cols-3">
                    <div>
                        <label class="admin-label" for="ad_unit_id">AdSense Slot / Unit ID</label>
                        <input class="field font-mono text-xs" id="ad_unit_id" name="ad_unit_id" type="text" value="{{ old('ad_unit_id', $slot->ad_unit_id) }}" placeholder="e.g. 1234567890">
                    </div>
                    <div>
                        <label class="admin-label" for="ad_format">Ad Format</label>
                        <select class="field" id="ad_format" name="ad_format">
                            @foreach ($formats as $fk => $fl)
                                <option value="{{ $fk }}" @selected(old('ad_format', $slot->ad_format ?: 'auto') === $fk)>{{ $fl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end">
                        <label class="flex h-10 w-full cursor-pointer items-center gap-2 border border-slate-200 bg-paper px-3 text-xs font-semibold text-navy">
                            <input type="checkbox" name="is_responsive" value="1" class="h-4 w-4 accent-brand" @checked(old('is_responsive', $slot->is_responsive ?? true))>
                            <span>Full-Width Responsive</span>
                        </label>
                    </div>
                </div>

                <div class="border-t border-slate-200 pt-5">
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-sm font-bold text-navy">Direct Banner Upload <span class="font-normal text-slate-500">(No HTML needed)</span></h3>
                        <span data-size-hint class="border border-brand/30 bg-amber-50 px-2.5 py-1 text-[11px] font-bold text-[#B85100]">
                            Size: {{ $recommendedSizes[old('placement', $slot->placement)] ?? '728 × 90 px' }}
                        </span>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="admin-label" for="banner_image_file">Upload New Banner Image (JPG/PNG/WebP/GIF)</label>
                            <input class="field text-xs" id="banner_image_file" name="banner_image_file" type="file" accept="image/jpeg,image/png,image/webp,image/gif">
                            <p class="mt-1 text-[11px] text-slate-500">Max 2 MB. Uploading replaces the current banner code.</p>
                        </div>
                        <div>
                            <label class="admin-label" for="banner_link_url">Sponsor Click Link URL</label>
                            <input class="field font-mono text-xs" id="banner_link_url" name="banner_link_url" type="url" value="{{ old('banner_link_url') }}" placeholder="https://sponsor-site.com/offer">
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-200 pt-5">
                    <label class="admin-label" for="ad_code">Custom HTML / Ad Script <span class="font-normal text-slate-500">(optional if uploading banner or using AdSense Unit ID)</span></label>
                    <textarea class="field font-mono text-xs" id="ad_code" name="ad_code" rows="5" placeholder="Paste Google AdSense, GAM, or direct banner code here...">{{ old('ad_code', $slot->ad_code) }}</textarea>
                </div>
            </section>

            <details class="admin-card group/adv">
                <summary class="flex cursor-pointer list-none items-center justify-between px-5 py-4 font-serif text-base font-bold text-navy transition hover:bg-slate-50">
                    <span>Advanced Targeting &amp; Exclusions (Optional)</span>
                    <i data-lucide="chevron-down" class="h-4 w-4 text-slate-500 transition-transform group-open/adv:rotate-180"></i>
                </summary>
                <div class="grid gap-4 border-t border-slate-200 p-5 sm:grid-cols-2">
                    <div>
                        <label class="admin-label" for="label">Display Label</label>
                        <input class="field" id="label" name="label" value="{{ old('label', $slot->label) }}">
                    </div>
                    <div>
                        <label class="admin-label" for="device_visibility">Device Visibility</label>
                        <select class="field" id="device_visibility" name="device_visibility">
                            @foreach ($devices as $key => $label)
                                <option value="{{ $key }}" @selected(old('device_visibility', $slot->device_visibility) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="admin-label" for="min_height">Min Height (CLS px)</label>
                        <input class="field" id="min_height" name="min_height" type="number" min="0" max="600" value="{{ old('min_height', $slot->min_height) }}">
                    </div>
                    <div>
                        <label class="admin-label" for="priority">Priority</label>
                        <input class="field" id="priority" name="priority" type="number" min="0" value="{{ old('priority', $slot->priority) }}">
                    </div>
                    <div>
                        <label class="admin-label" for="starts_at">Start Date (Optional)</label>
                        <input class="field" id="starts_at" name="starts_at" type="date" value="{{ old('starts_at', $slot->starts_at?->toDateString()) }}">
                    </div>
                    <div>
                        <label class="admin-label" for="ends_at">End Date (Optional)</label>
                        <input class="field" id="ends_at" name="ends_at" type="date" value="{{ old('ends_at', $slot->ends_at?->toDateString()) }}">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="inline-flex cursor-pointer items-center gap-2 border border-slate-200 bg-paper px-3 py-2 text-xs font-semibold text-navy">
                            <input type="checkbox" name="show_tablet" value="1" class="h-4 w-4 accent-brand" @checked(old('show_tablet', $slot->show_tablet ?? true))>
                            <span>Show on Tablet Screens (md–lg)</span>
                        </label>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="admin-label">Target Pages <span class="font-normal lowercase text-slate-500">(empty = all pages)</span></label>
                        @php $selPages = old('target_pages', $slot->target_pages ?? []); @endphp
                        <div class="mt-2 grid gap-2 sm:grid-cols-2 md:grid-cols-4 text-xs font-medium text-navy">
                            @foreach ($pages as $pk => $pl)
                                <label class="inline-flex cursor-pointer items-center gap-2 border border-slate-200 bg-paper px-3 py-2">
                                    <input type="checkbox" name="target_pages[]" value="{{ $pk }}" class="h-4 w-4 accent-brand" @checked(is_array($selPages) && in_array($pk, $selPages, true))> {{ $pl }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="admin-label">Excluded Categories</label>
                        @php $selCats = array_map('intval', old('excluded_categories', $slot->excluded_categories ?? [])); @endphp
                        <div class="mt-2 grid gap-2 sm:grid-cols-2 md:grid-cols-3 text-xs font-medium text-navy">
                            @foreach ($categories as $cat)
                                <label class="inline-flex cursor-pointer items-center gap-2 border border-slate-200 bg-paper px-3 py-2">
                                    <input type="checkbox" name="excluded_categories[]" value="{{ $cat->id }}" class="h-4 w-4 accent-brand" @checked(in_array($cat->id, $selCats, true))> {{ $cat->displayName('en') }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="admin-label" for="excluded_posts_raw">Excluded Post IDs (comma separated)</label>
                        <input class="field font-mono text-xs" id="excluded_posts_raw" name="excluded_posts_raw" value="{{ old('excluded_posts_raw', is_array($slot->excluded_posts) ? implode(', ', $slot->excluded_posts) : '') }}" placeholder="e.g. 5, 12">
                    </div>
                </div>
            </details>
        </div>

        {{-- Right Sidebar Column (4 cols) --}}
        <aside class="min-w-0 space-y-5 lg:col-span-4 lg:sticky lg:top-20">
            <section class="admin-card border-t-[3px] border-t-brand p-5">
                <h2 class="mb-4 text-xs font-bold uppercase tracking-[0.14em] text-navy">Visibility &amp; Actions</h2>
                <div class="space-y-3 text-xs font-semibold text-navy">
                    <label class="flex cursor-pointer items-center gap-2.5 border border-slate-200 bg-paper p-3">
                        <input type="checkbox" name="is_active" value="1" class="h-4 w-4 accent-brand" @checked(old('is_active', $slot->is_active))>
                        <span>Active (Show on site)</span>
                    </label>
                    <label class="flex cursor-pointer items-center gap-2.5 border border-slate-200 bg-paper p-3">
                        <input type="checkbox" name="is_test_mode" value="1" class="h-4 w-4 accent-brand" @checked(old('is_test_mode', $slot->is_test_mode))>
                        <span>Test Mode (Preview Box)</span>
                    </label>
                    <label class="flex cursor-pointer items-center gap-2.5 border border-slate-200 bg-paper p-3">
                        <input type="checkbox" name="is_dismissible" value="1" class="h-4 w-4 accent-brand" @checked(old('is_dismissible', $slot->is_dismissible))>
                        <span>Dismissible × (Sticky Ad)</span>
                    </label>
                </div>

                <div class="mt-5 grid gap-2.5 border-t border-slate-200 pt-4">
                    <button type="submit" class="admin-btn admin-btn-primary h-10 w-full">Save Changes</button>
                    <a href="{{ route('admin.ads.index') }}" class="admin-btn admin-btn-outline h-10 w-full">Cancel</a>
                </div>
            </section>
        </aside>
    </form>
    <script>
        (function () {
            const sizes = @json($recommendedSizes);
            const sel = document.getElementById('placement');
            const hint = document.querySelector('[data-size-hint]');
            if (sel && hint) {
                const sync = () => { hint.textContent = 'Size: ' + (sizes[sel.value] || 'Responsive'); };
                sel.addEventListener('change', sync);
                sync();
            }
        })();
    </script>
@endsection
