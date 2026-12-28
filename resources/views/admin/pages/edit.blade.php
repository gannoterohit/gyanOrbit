@extends('layouts.admin')

@section('title', 'Edit page')

@push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
@endpush

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="font-serif text-4xl font-semibold text-navy">Edit page: {{ $page->translation('en')?->title ?? $page->slug }}</h1>
            <p class="mt-1 font-mono text-xs text-ink/60">/{{ $page->slug }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('page.show', $page->slug) }}" target="_blank" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-navy hover:border-brand hover:text-brand">View live</a>
            <a href="{{ route('admin.pages.index') }}" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-navy hover:border-brand hover:text-brand">Back to pages</a>
        </div>
    </div>

    <form method="post" action="{{ route('admin.pages.update', $page) }}" class="mt-5 grid w-full gap-5 rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')

        <div class="grid gap-4 border-b border-slate-200 pb-5 sm:grid-cols-3">
            <div>
                <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60" for="status">Status</label>
                <select class="field" id="status" name="status">
                    <option value="published" @selected(old('status', $page->status) === 'published')>Published</option>
                    <option value="draft" @selected(old('status', $page->status) === 'draft')>Draft</option>
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60" for="display_order">Display order</label>
                <input class="field" id="display_order" name="display_order" type="number" min="0" value="{{ old('display_order', $page->display_order) }}">
            </div>
            <label class="flex items-center gap-2 pt-5 text-sm font-semibold text-navy">
                <input type="checkbox" name="show_in_footer" value="1" @checked(old('show_in_footer', $page->show_in_footer))>
                Show in footer
            </label>
        </div>

        <div class="flex flex-wrap gap-2" role="tablist" aria-label="Page languages">
            @foreach ($locales as $code => $meta)
                @php
                    $isActive = $code === 'en';
                    $hasTr = $page->translations->firstWhere('locale', $code) !== null;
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
            @php $tr = $page->translations->firstWhere('locale', $code); @endphp
            <div data-lang-panel="{{ $code }}" class="{{ $code === 'en' ? '' : 'hidden' }} grid gap-4">
                <div>
                    <label class="mb-1 block text-sm font-semibold text-navy">Title ({{ $meta['label'] }}) @if($code === 'en')<span class="text-red-600">*</span>@endif</label>
                    <input class="field" name="translations[{{ $code }}][title]" type="text" value="{{ old("translations.{$code}.title", $tr?->title) }}" @required($code === 'en')>
                </div>
                <div class="rich-editor-wrap">
                    <label class="mb-1.5 block text-sm font-semibold text-navy" for="page-content-{{ $code }}">Content ({{ $meta['label'] }})</label>
                    <div data-rich-editor data-rich-target="#page-content-{{ $code }}" data-placeholder="Write page content in {{ $meta['label'] }}..."></div>
                    <textarea class="hidden" id="page-content-{{ $code }}" name="translations[{{ $code }}][content]">{{ old("translations.{$code}.content", $tr?->content) }}</textarea>
                    <div class="flex flex-wrap items-center justify-between gap-2 border border-t-0 border-slate-200 bg-paper/70 px-3 py-1.5 text-[11px] font-medium text-ink/65" data-editor-stats>
                        <span>Words: <strong class="text-navy" data-stat-words>0</strong></span>
                        <span>Characters: <strong class="text-navy" data-stat-chars>0</strong></span>
                        <span>Est. reading time: <strong class="text-navy" data-stat-read>1 min</strong></span>
                    </div>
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
            <button class="rounded-full bg-brand px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-navy" type="submit">Save page</button>
            <a href="{{ route('admin.pages.index') }}" class="rounded-full border border-slate-300 px-5 py-2.5 text-sm font-semibold text-navy hover:bg-paper">Cancel</a>
        </div>
    </form>
@endsection
