@extends('layouts.admin')

@section('title', 'Content Types & Custom Fields')

@section('content')
    @include('partials.admin.page-header', [
        'title' => 'Content Types & Custom Fields',
        'description' => 'Create custom blog formats and add no-code fields (e.g. Product Review rating, pros/cons, price) without code changes.',
    ])

    {{-- Clean standalone page (no mixed cross-module tabs) --}}

    <details class="admin-card mb-6">
        <summary class="cursor-pointer px-5 py-3.5 font-serif text-base font-bold text-navy">+ Create New Content Type</summary>
        <form method="post" action="{{ route('admin.platform.content-types.store') }}" class="grid gap-3 border-t border-slate-200 p-5 sm:grid-cols-3">
            @csrf
            <div>
                <label class="admin-label">Name *</label>
                <input class="field" name="name" required placeholder="e.g. Tool Review">
            </div>
            <div>
                <label class="admin-label">Slug</label>
                <input class="field font-mono" name="slug" placeholder="auto-generated">
            </div>
            <div>
                <label class="admin-label">Description</label>
                <input class="field" name="description" placeholder="Short description">
            </div>
            <div class="sm:col-span-3">
                <button type="submit" class="admin-btn admin-btn-primary">Create Content Type</button>
            </div>
        </form>
    </details>

    <div class="grid gap-5">
        @foreach ($types as $type)
            <section class="admin-card overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-slate-50 px-5 py-3.5">
                    <div>
                        <h2 class="font-serif text-lg font-bold text-navy">{{ $type->name }} <span class="font-mono text-xs font-normal text-slate-500">({{ $type->slug }})</span></h2>
                        @if ($type->description)<p class="text-xs text-slate-600">{{ $type->description }}</p>@endif
                    </div>
                    <form method="post" action="{{ route('admin.platform.content-types.toggle', $type) }}">
                        @csrf
                        <button type="submit" class="admin-btn admin-btn-outline admin-btn-sm">{{ $type->is_active ? 'Active' : 'Inactive' }}</button>
                    </form>
                </div>

                <div class="p-5">
                    @if ($type->fields->isNotEmpty())
                        <div class="mb-4 flex flex-wrap gap-2">
                            @foreach ($type->fields as $f)
                                <div class="inline-flex items-center gap-2 border border-slate-200 bg-paper px-3 py-1.5 text-xs">
                                    <span class="font-bold text-navy">{{ $f->label }}</span>
                                    <span class="font-mono text-[10px] text-slate-500">{{ $f->field_type }}</span>
                                    <form method="post" action="{{ route('admin.platform.content-fields.destroy', $f) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-700 hover:font-bold" title="Remove field">&times;</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <form method="post" action="{{ route('admin.platform.content-fields.store', $type) }}" class="grid gap-2.5 sm:grid-cols-5">
                        @csrf
                        <input class="field text-xs" name="label" required placeholder="Field label (e.g. Price)">
                        <select class="field text-xs" name="field_type">
                            @foreach (['text','number','url','date','textarea','select','checkbox','image'] as $ft)
                                <option value="{{ $ft }}">{{ ucfirst($ft) }}</option>
                            @endforeach
                        </select>
                        <input class="field text-xs sm:col-span-2" name="options_raw" placeholder="Dropdown options (comma separated, optional)">
                        <button type="submit" class="admin-btn admin-btn-navy admin-btn-sm">+ Add Field</button>
                    </form>
                </div>
            </section>
        @endforeach
    </div>
@endsection
