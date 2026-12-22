@extends('layouts.admin')

@section('title', 'Advertisement Slots')

@section('content')
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="font-serif text-4xl font-semibold text-navy">Advertisement slots</h1>
            <p class="mt-1 text-sm text-ink/65">Manage Google AdSense or custom ad snippets. Inactive or empty slots render nothing publicly.</p>
        </div>
    </div>

    <details class="mt-6 rounded-2xl border border-navy/10 bg-white shadow-sm" open>
        <summary class="flex cursor-pointer items-center justify-between px-5 py-4 font-serif text-xl font-semibold text-navy">
            <span>+ Add new advertisement slot</span>
            <i data-lucide="chevron-down" class="h-4 w-4 text-ink/50"></i>
        </summary>
        <form method="post" action="{{ route('admin.ads.store') }}" class="grid gap-4 border-t border-navy/10 p-5">
            @csrf
            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60" for="name">Slot name</label>
                    <input class="field" id="name" name="name" type="text" placeholder="e.g. Article Top AdSense" required>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60" for="placement">Placement</label>
                    <select class="field" id="placement" name="placement">
                        @foreach ($placements as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60" for="priority">Priority</label>
                    <input class="field" id="priority" name="priority" type="number" min="0" value="0">
                </div>
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60" for="ad_code">AdSense / HTML code</label>
                <textarea class="field font-mono text-xs" id="ad_code" name="ad_code" rows="3" placeholder="Paste Google AdSense snippet here (optional)..."></textarea>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <label class="flex items-center gap-2 text-sm font-semibold text-navy">
                    <input type="checkbox" name="is_active" value="1">
                    Active (enable on website)
                </label>
                <button class="rounded-full bg-brand px-5 py-2 text-sm font-semibold text-white transition hover:bg-navy" type="submit">Create slot</button>
            </div>
        </form>
    </details>

    <section class="mt-6 grid gap-3">
        @forelse ($slots as $slot)
            <details class="rounded-2xl border border-navy/10 bg-white shadow-sm">
                <summary class="flex cursor-pointer flex-wrap items-center justify-between gap-3 px-5 py-4">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="font-semibold text-navy">{{ $slot->name }}</span>
                        <span class="rounded-full bg-paper px-2.5 py-0.5 text-xs font-medium text-ink/70">{{ $placements[$slot->placement] ?? $slot->placement }}</span>
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $slot->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $slot->is_active ? 'Active' : 'Inactive' }}</span>
                    </div>
                    <span class="text-xs font-semibold text-brand">Edit</span>
                </summary>
                <div class="grid gap-4 border-t border-navy/10 p-5">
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
                            <button class="rounded-full bg-navy px-5 py-1.5 text-xs font-semibold text-white transition hover:bg-brand" type="submit">Save changes</button>
                        </div>
                    </form>
                    <form method="post" action="{{ route('admin.ads.destroy', $slot) }}" onsubmit="return confirm('Delete this ad slot?');" class="border-t border-navy/10 pt-3 text-right">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-full border border-red-200 px-3.5 py-1 text-xs font-semibold text-red-700 hover:bg-red-50" type="submit">Delete slot</button>
                    </form>
                </div>
            </details>
        @empty
            <p class="rounded-2xl border border-dashed border-navy/20 bg-white p-6 text-center text-sm text-ink/65">No advertisement slots configured yet.</p>
        @endforelse
    </section>
@endsection
