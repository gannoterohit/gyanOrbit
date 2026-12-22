@extends('layouts.admin')

@section('title', 'Advertisement Slots')

@section('content')
    @include('partials.admin.page-header', [
        'title' => 'Advertisement Slots',
        'description' => 'Manage Google AdSense or custom ad snippets. Inactive or empty slots render nothing publicly.',
    ])

    <details class="admin-card mb-6" open>
        <summary class="flex cursor-pointer items-center justify-between px-5 py-4 font-serif text-lg font-bold text-navy">
            <span class="inline-flex items-center gap-2"><i data-lucide="plus-circle" class="h-4 w-4 text-brand"></i> Add new advertisement slot</span>
            <i data-lucide="chevron-down" class="h-4 w-4 text-slate-400"></i>
        </summary>
        <form method="post" action="{{ route('admin.ads.store') }}" class="grid gap-4 border-t border-slate-200 p-5">
            @csrf
            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="admin-label" for="name">Slot name</label>
                    <input class="field" id="name" name="name" type="text" placeholder="e.g. Article Top AdSense" required>
                </div>
                <div>
                    <label class="admin-label" for="placement">Placement</label>
                    <select class="field" id="placement" name="placement">
                        @foreach ($placements as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="admin-label" for="priority">Priority</label>
                    <input class="field" id="priority" name="priority" type="number" min="0" value="0">
                </div>
            </div>
            <div>
                <label class="admin-label" for="ad_code">AdSense / HTML code</label>
                <textarea class="field font-mono text-xs" id="ad_code" name="ad_code" rows="3" placeholder="Paste Google AdSense snippet here (optional)..."></textarea>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <label class="flex items-center gap-2 text-sm font-semibold text-navy">
                    <input type="checkbox" name="is_active" value="1">
                    Active (enable on website)
                </label>
                <button class="admin-btn admin-btn-primary" type="submit">Create slot</button>
            </div>
        </form>
    </details>

    <section class="grid gap-3">
        @forelse ($slots as $slot)
            <details class="admin-card">
                <summary class="flex cursor-pointer flex-wrap items-center justify-between gap-3 px-5 py-4">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="font-semibold text-navy">{{ $slot->name }}</span>
                        <span class="rounded border border-slate-200 bg-slate-50 px-2 py-0.5 text-xs font-medium text-slate-600">{{ $placements[$slot->placement] ?? $slot->placement }}</span>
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
                            <input class="field" name="priority" type="number" min="0" value="{{ $slot->priority }}">
                        </div>
                        <textarea class="field font-mono text-xs" name="ad_code" rows="3" placeholder="Empty slot — nothing shown on site">{{ $slot->ad_code }}</textarea>
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <label class="flex items-center gap-2 text-sm font-semibold text-navy">
                                <input type="checkbox" name="is_active" value="1" @checked($slot->is_active)>
                                Active
                            </label>
                            <button class="admin-btn admin-btn-navy admin-btn-sm" type="submit">Save changes</button>
                        </div>
                    </form>
                    <form method="post" action="{{ route('admin.ads.destroy', $slot) }}" data-confirm="Delete this advertisement slot?" class="border-t border-slate-100 pt-3 text-right">
                        @csrf
                        @method('DELETE')
                        <button class="admin-btn admin-btn-danger admin-btn-sm" type="submit">Delete slot</button>
                    </form>
                </div>
            </details>
        @empty
            <div class="admin-card">
                @include('partials.admin.empty-state', ['icon' => 'layout-template', 'title' => 'No advertisement slots yet', 'message' => 'Create a slot above when you are ready to display Google AdSense or custom banners.'])
            </div>
        @endforelse
    </section>
@endsection
