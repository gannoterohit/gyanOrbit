@extends('layouts.admin')

@section('title', 'Edit category')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="font-serif text-4xl font-semibold text-navy">Edit category</h1>
            <p class="mt-1 font-mono text-xs text-ink/60">/{{ $category->slug }}</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-navy hover:border-brand hover:text-brand">Back to categories</a>
    </div>

    <form method="post" action="{{ route('admin.categories.update', $category) }}" class="mt-5 grid w-full gap-5 rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')

        <div class="grid gap-4 border-b border-slate-200 pb-5 sm:grid-cols-3">
            <div>
                <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60" for="slug">Base slug</label>
                <input class="field font-mono text-sm" id="slug" name="slug" type="text" value="{{ old('slug', $category->slug) }}" required>
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60" for="status">Status</label>
                <select class="field" id="status" name="status">
                    <option value="active" @selected(old('status', $category->status) === 'active')>Active</option>
                    <option value="inactive" @selected(old('status', $category->status) === 'inactive')>Inactive</option>
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60" for="display_order">Display order</label>
                <input class="field" id="display_order" name="display_order" type="number" min="0" value="{{ old('display_order', $category->display_order) }}">
            </div>
        </div>

        <div class="flex flex-wrap gap-2" role="tablist" aria-label="Category languages">
            @foreach ($locales as $code => $meta)
                @php
                    $isActive = $code === 'en';
                    $hasTr = $category->translations->firstWhere('locale', $code) !== null;
                @endphp
                <button
                    type="button"
                    role="tab"
                    aria-selected="{{ $isActive ? 'true' : 'false' }}"
                    data-lang-tab="{{ $code }}"
                    class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-sm font-semibold transition {{ $isActive ? 'bg-navy text-white shadow-sm' : 'border border-slate-300 bg-white text-navy hover:bg-paper' }}">
                    <span>{{ $meta['native'] }}</span>
                    <span class="h-1.5 w-1.5 rounded-full {{ $hasTr ? 'bg-emerald-400' : 'bg-amber-400' }}"></span>
                </button>
            @endforeach
        </div>

        @foreach ($locales as $code => $meta)
            @php $tr = $category->translations->firstWhere('locale', $code); @endphp
            <div data-lang-panel="{{ $code }}" class="{{ $code === 'en' ? '' : 'hidden' }} grid gap-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-semibold text-navy">Name ({{ $meta['label'] }}) @if($code === 'en')<span class="text-red-600">*</span>@endif</label>
                        <input class="field" name="translations[{{ $code }}][name]" type="text" value="{{ old("translations.{$code}.name", $tr?->name) }}" @required($code === 'en')>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold text-navy">Slug ({{ $code }})</label>
                        <input class="field font-mono text-sm" name="translations[{{ $code }}][slug]" type="text" value="{{ old("translations.{$code}.slug", $tr?->slug) }}">
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-semibold text-navy">Description ({{ $meta['label'] }})</label>
                    <textarea class="field" name="translations[{{ $code }}][description]" rows="2">{{ old("translations.{$code}.description", $tr?->description) }}</textarea>
                </div>
                <div class="grid gap-4 rounded-lg border border-slate-200 bg-paper p-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60">SEO title</label>
                        <input class="field" name="translations[{{ $code }}][seo_title]" type="text" value="{{ old("translations.{$code}.seo_title", $tr?->seo_title) }}">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60">SEO description</label>
                        <input class="field" name="translations[{{ $code }}][seo_description]" type="text" value="{{ old("translations.{$code}.seo_description", $tr?->seo_description) }}">
                    </div>
                </div>
            </div>
        @endforeach

        <div class="flex flex-wrap items-center gap-3 border-t border-slate-200 pt-4">
            <button class="rounded-full bg-brand px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-navy" type="submit">Save changes</button>
            <a href="{{ route('admin.categories.index') }}" class="rounded-full border border-slate-300 px-5 py-2.5 text-sm font-semibold text-navy hover:bg-paper">Cancel</a>
        </div>
    </form>
@endsection
