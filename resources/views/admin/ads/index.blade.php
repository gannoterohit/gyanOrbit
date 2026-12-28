@extends('layouts.admin')

@section('title', 'Advertising Manager')

@section('content')
    @component('partials.admin.page-header', [
        'title' => 'Advertising Manager (AdSense & Direct Ads)',
        'description' => 'Configure responsive, CLS-safe ad placements across desktop, tablet, and mobile with test mode, labels, and exclusions.',
    ])
        @slot('actions')
            <a href="{{ url('/?ad_preview=1') }}" target="_blank" class="admin-btn admin-btn-outline">
                <i data-lucide="eye" class="h-4 w-4"></i> Preview Layout
            </a>
            <form method="post" action="{{ route('admin.ads.toggle-master') }}">
                @csrf
                <button type="submit" class="admin-btn {{ $adsMasterOn ? 'admin-btn-navy' : 'admin-btn-primary' }}">
                    {{ $adsMasterOn ? 'Ads Master: ON (Disable All)' : 'Ads Master: OFF (Enable)' }}
                </button>
            </form>
        @endslot
    @endcomponent

    <details class="admin-card mb-6" open>
        <summary class="flex cursor-pointer items-center justify-between px-5 py-4 font-serif text-lg font-bold text-navy">
            <span class="inline-flex items-center gap-2"><i data-lucide="plus-circle" class="h-4 w-4 text-brand"></i> Add Advertisement Slot</span>
            <i data-lucide="chevron-down" class="h-4 w-4 text-slate-400"></i>
        </summary>
        <form method="post" action="{{ route('admin.ads.store') }}" class="grid gap-4 border-t border-slate-200 p-5">
            @csrf
            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="admin-label">Slot Name *</label>
                    <input class="field" name="name" type="text" placeholder="e.g. Article Middle AdSense" required>
                </div>
                <div>
                    <label class="admin-label">Placement *</label>
                    <select class="field" name="placement">
                        @foreach ($placements as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="admin-label">Provider *</label>
                    <select class="field" name="provider">
                        @foreach ($providers as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="admin-label">Label</label>
                    <input class="field" name="label" value="Advertisement" placeholder="Advertisement / Sponsored">
                </div>
                <div>
                    <label class="admin-label">Device Visibility</label>
                    <select class="field" name="device_visibility">
                        @foreach ($devices as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="admin-label">Min Height (CLS px)</label>
                        <input class="field" name="min_height" type="number" min="0" max="600" value="90">
                    </div>
                    <div>
                        <label class="admin-label">Priority</label>
                        <input class="field" name="priority" type="number" min="0" value="0">
                    </div>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="admin-label">Target Pages (leave empty = all)</label>
                    <div class="flex flex-wrap gap-3 pt-1 text-xs font-medium text-navy">
                        @foreach ($pages as $pk => $pl)
                            <label class="inline-flex items-center gap-1.5">
                                <input type="checkbox" name="target_pages[]" value="{{ $pk }}" class="h-4 w-4 accent-brand"> {{ $pl }}
                            </label>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="admin-label">Excluded Post IDs (comma separated)</label>
                    <input class="field font-mono text-xs" name="excluded_posts_raw" placeholder="e.g. 5, 12">
                </div>
            </div>

            @if ($categories->isNotEmpty())
                <div>
                    <label class="admin-label">Exclude Categories</label>
                    <div class="flex flex-wrap gap-3 pt-1 text-xs font-medium text-navy">
                        @foreach ($categories as $cat)
                            <label class="inline-flex items-center gap-1.5">
                                <input type="checkbox" name="excluded_categories[]" value="{{ $cat->id }}" class="h-4 w-4 accent-brand">
                                {{ $cat->displayName('en') }}
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            <div>
                <label class="admin-label">AdSense / GAM / Direct Banner HTML Code</label>
                <textarea class="field font-mono text-xs" name="ad_code" rows="3" placeholder="Paste Google AdSense, GAM, or banner HTML snippet..."></textarea>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap gap-4 text-xs font-semibold text-navy">
                    <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_active" value="1" class="h-4 w-4 accent-brand"> Active</label>
                    <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_test_mode" value="1" class="h-4 w-4 accent-brand"> Test Mode (Preview Box)</label>
                    <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_dismissible" value="1" class="h-4 w-4 accent-brand"> Dismissible (Sticky Ad)</label>
                </div>
                <button class="admin-btn admin-btn-primary" type="submit">Create Slot</button>
            </div>
        </form>
    </details>

    <section class="grid gap-3">
        @forelse ($slots as $slot)
            <details class="admin-card">
                <summary class="flex cursor-pointer flex-wrap items-center justify-between gap-3 px-5 py-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-semibold text-navy">{{ $slot->name }}</span>
                        <span class="border border-slate-200 bg-slate-50 px-2 py-0.5 text-[11px] font-medium text-slate-600">{{ $placements[$slot->placement] ?? $slot->placement }}</span>
                        <span class="border border-slate-200 bg-white px-2 py-0.5 text-[10px] font-bold uppercase text-slate-600">{{ $providers[$slot->provider] ?? $slot->provider }}</span>
                        <span class="text-[11px] text-slate-500">{{ $slot->min_height }}px · {{ $devices[$slot->device_visibility] ?? $slot->device_visibility }}</span>
                        @if ($slot->is_test_mode)
                            <span class="bg-amber-100 px-2 py-0.5 text-[10px] font-bold uppercase text-amber-800">Test Mode</span>
                        @endif
                        @include('partials.admin.status-badge', ['status' => $slot->is_active ? 'active' : 'inactive'])
                    </div>
                    <span class="text-xs font-semibold text-brand">Edit</span>
                </summary>
                <div class="grid gap-4 border-t border-slate-200 p-5">
                    <form method="post" action="{{ route('admin.ads.update', $slot) }}" class="grid gap-4">
                        @csrf
                        @method('PUT')
                        <div class="grid gap-4 sm:grid-cols-3">
                            <input class="field" name="name" type="text" value="{{ $slot->name }}" required>
                            <select class="field" name="placement">
                                @foreach ($placements as $key => $label)
                                    <option value="{{ $key }}" @selected($slot->placement === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <select class="field" name="provider">
                                @foreach ($providers as $key => $label)
                                    <option value="{{ $key }}" @selected($slot->provider === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <input class="field" name="label" value="{{ $slot->label }}" placeholder="Advertisement">
                            <select class="field" name="device_visibility">
                                @foreach ($devices as $key => $label)
                                    <option value="{{ $key }}" @selected($slot->device_visibility === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <div class="grid grid-cols-2 gap-2">
                                <input class="field" name="min_height" type="number" min="0" max="600" value="{{ $slot->min_height }}">
                                <input class="field" name="priority" type="number" min="0" value="{{ $slot->priority }}">
                            </div>
                        </div>
                        <textarea class="field font-mono text-xs" name="ad_code" rows="3" placeholder="Empty slot — nothing shown on site">{{ $slot->ad_code }}</textarea>
                        <input class="field font-mono text-xs" name="excluded_posts_raw" value="{{ is_array($slot->excluded_posts) ? implode(', ', $slot->excluded_posts) : '' }}" placeholder="Excluded post IDs (comma separated)">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap gap-4 text-xs font-semibold text-navy">
                                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_active" value="1" @checked($slot->is_active)> Active</label>
                                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_test_mode" value="1" @checked($slot->is_test_mode)> Test Mode</label>
                                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_dismissible" value="1" @checked($slot->is_dismissible)> Dismissible</label>
                            </div>
                            <button class="admin-btn admin-btn-navy admin-btn-sm" type="submit">Save Changes</button>
                        </div>
                    </form>
                    <form method="post" action="{{ route('admin.ads.destroy', $slot) }}" data-confirm="Delete this advertisement slot?" class="border-t border-slate-100 pt-3 text-right">
                        @csrf
                        @method('DELETE')
                        <button class="admin-btn admin-btn-danger admin-btn-sm" type="submit">Delete Slot</button>
                    </form>
                </div>
            </details>
        @empty
            <div class="admin-card">
                @include('partials.admin.empty-state', ['icon' => 'layout-template', 'title' => 'No advertisement slots yet', 'message' => 'Create a slot above when you are ready to display Google AdSense, GAM, or direct advertiser banners.'])
            </div>
        @endforelse
    </section>
@endsection
