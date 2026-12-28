@extends('layouts.admin')

@section('title', 'New article')

@push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
@endpush

@section('content')
    @php
        $activeLocale = old('active_tab', $locale ?? 'en');
    @endphp

    <form method="post" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data" class="w-full">
        @csrf

        {{-- Header --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <a href="{{ route('admin.articles.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-ink/55 transition hover:text-brand">
                    <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                    Back to articles
                </a>
                <h1 class="mt-1 font-serif text-3xl font-semibold text-navy">New article</h1>
            </div>
            <button class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-navy" type="submit">
                <i data-lucide="check" class="h-4 w-4"></i>
                Save article
            </button>
        </div>

        {{-- Step Progress Bar --}}
        <div class="mt-5 grid grid-cols-3 gap-2 sm:gap-3" role="navigation" aria-label="Article creation steps">
            <button type="button" data-step-btn="1" aria-current="step" class="flex items-center justify-center gap-2 rounded-lg border border-navy bg-navy px-3 py-2.5 text-xs font-semibold text-white shadow-sm transition sm:text-sm">
                <span data-step-badge class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-brand text-[11px] font-bold text-white">1</span>
                <span>Content</span>
            </button>
            <button type="button" data-step-btn="2" class="flex items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-xs font-semibold text-ink/70 transition hover:border-navy/30 sm:text-sm">
                <span data-step-badge class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-slate-200 text-[11px] font-bold text-slate-700">2</span>
                <span>SEO &amp; Cover</span>
            </button>
            <button type="button" data-step-btn="3" class="flex items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-xs font-semibold text-ink/70 transition hover:border-navy/30 sm:text-sm">
                <span data-step-badge class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-slate-200 text-[11px] font-bold text-slate-700">3</span>
                <span>Publish</span>
            </button>
        </div>

        {{-- STEP 1: Content & Languages --}}
        <div data-step-panel="1" class="mt-5 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-paper/70 px-3 pt-2.5 sm:px-5">
                <div class="flex flex-wrap items-center gap-1" role="tablist" aria-label="Article languages">
                    @foreach ($locales as $code => $meta)
                        @php $isActive = $activeLocale === $code; @endphp
                        <button
                            type="button"
                            role="tab"
                            aria-selected="{{ $isActive ? 'true' : 'false' }}"
                            data-lang-tab="{{ $code }}"
                            class="inline-flex items-center gap-1.5 rounded-t-xl border-x border-t px-3.5 py-2 text-xs font-semibold transition sm:text-sm {{ $isActive ? 'border-slate-200 bg-white text-navy shadow-[0_2px_0_#fff]' : 'border-transparent text-ink/60 hover:bg-white/60 hover:text-navy' }}">
                            <span>{{ $meta['native'] }}</span>
                            <span class="font-mono text-[10px] uppercase opacity-60">{{ $code }}</span>
                        </button>
                    @endforeach
                </div>
                <span class="hidden pb-2 text-xs text-ink/50 sm:inline">Fill any 1, 2, or all 3 tabs</span>
            </div>

            @foreach ($locales as $code => $meta)
                <div data-lang-panel="{{ $code }}" class="{{ $activeLocale === $code ? '' : 'hidden' }} grid gap-4 p-5 sm:p-6">
                    <div class="grid gap-4 sm:grid-cols-[1fr_16rem] sm:items-end">
                        <div>
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="title-{{ $code }}">Title ({{ $meta['label'] }})</label>
                            <input
                                class="field h-[46px] font-serif text-lg font-semibold text-navy"
                                id="title-{{ $code }}"
                                name="translations[{{ $code }}][title]"
                                type="text"
                                value="{{ old("translations.{$code}.title") }}"
                                placeholder="Write headline in {{ $meta['label'] }}...">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="slug-{{ $code }}">URL Slug <span class="font-normal lowercase text-ink/50">(auto)</span></label>
                            <input
                                class="field h-[46px] font-mono text-xs"
                                id="slug-{{ $code }}"
                                name="translations[{{ $code }}][slug]"
                                type="text"
                                value="{{ old("translations.{$code}.slug") }}"
                                placeholder="{{ $code === 'hi' ? 'roman-slug-for-seo' : 'auto-from-title' }}">
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/55" for="excerpt-{{ $code }}">Short summary</label>
                        <input
                            class="field"
                            id="excerpt-{{ $code }}"
                            name="translations[{{ $code }}][excerpt]"
                            type="text"
                            value="{{ old("translations.{$code}.excerpt") }}"
                            placeholder="1–2 sentences shown on article cards and search results">
                    </div>

                    <div class="rich-editor-wrap">
                        <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                            <label class="block text-xs font-semibold uppercase tracking-wide text-navy/70" for="content-{{ $code }}">Article Content ({{ $meta['label'] }})</label>
                            <span class="text-[11px] text-slate-500">Select <strong>Heading 2</strong> / <strong>Heading 3</strong> in the toolbar to auto-build Table of Contents</span>
                        </div>
                        <div class="grid gap-4 lg:grid-cols-[1fr_18rem] lg:items-start">
                            <div class="min-w-0">
                                <div data-rich-editor data-rich-target="#content-{{ $code }}" data-placeholder="Start writing your blog article in {{ $meta['label'] }}..."></div>
                                <textarea class="hidden" id="content-{{ $code }}" name="translations[{{ $code }}][content]">{{ old("translations.{$code}.content") }}</textarea>
                                <div class="flex flex-wrap items-center justify-between gap-2 border border-t-0 border-slate-200 bg-paper/70 px-3 py-1.5 text-[11px] font-medium text-ink/65" data-editor-stats>
                                    <span>Words: <strong class="text-navy" data-stat-words>0</strong></span>
                                    <span>Characters: <strong class="text-navy" data-stat-chars>0</strong></span>
                                    <span>Est. reading time: <strong class="text-navy" data-stat-read>1 min</strong></span>
                                </div>
                            </div>
                            {{-- Live Auto Table of Contents Preview --}}
                            <aside class="border border-slate-200 bg-paper/70 p-4 lg:sticky lg:top-20">
                                <div class="mb-2.5 flex items-center justify-between border-b border-slate-200 pb-2">
                                    <h3 class="text-xs font-bold uppercase tracking-wider text-navy">Live Table of Contents</h3>
                                    <span class="bg-navy px-1.5 py-0.5 text-[10px] font-bold text-white" data-live-toc-count>0</span>
                                </div>
                                <p class="text-[11px] leading-relaxed text-slate-500" data-live-toc-empty>
                                    Type at least 2 headings (<strong>Heading 2</strong> or <strong>Heading 3</strong>) in the editor. Your Table of Contents appears here automatically!
                                </p>
                                <ol class="space-y-1.5" data-live-toc-list></ol>
                                <p class="mt-3 border-t border-slate-200 pt-2 text-[10px] text-slate-500">
                                    <span class="inline-block h-2 w-2 rounded-full bg-brand"></span> H2 = Main ·
                                    <span class="inline-block h-2 w-2 rounded-full bg-slate-300"></span> H3 = Sub-heading
                                </p>
                            </aside>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="flex items-center justify-between border-t border-slate-200 bg-paper/50 px-5 py-3.5">
                <span class="text-xs text-ink/50">Step 1 of 3</span>
                <button type="button" data-step-next class="inline-flex items-center gap-1.5 rounded-full bg-navy px-5 py-2 text-sm font-semibold text-white transition hover:bg-brand">
                    Next: SEO &amp; Cover
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </button>
            </div>
        </div>

        {{-- STEP 2: SEO & Cover Image --}}
        <div data-step-panel="2" class="mt-5 hidden overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="grid gap-5 p-5 sm:p-6">
                <div class="grid gap-4 rounded-lg border border-slate-200 bg-paper/70 p-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="featured_image_file">Upload new cover image (JPG, PNG, WebP)</label>
                        <input class="field bg-white text-sm" id="featured_image_file" name="featured_image_file" type="file" accept="image/jpeg,image/png,image/webp,image/gif">
                        <p class="mt-1 text-[11px] text-ink/55">Upload directly here — no need to go to Media Library first.</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="featured_media_id">Or choose from Media Library</label>
                        <select class="field" id="featured_media_id" name="featured_media_id">
                            <option value="">No cover image</option>
                            @foreach ($mediaItems as $item)
                                <option value="{{ $item->id }}" @selected((int) old('featured_media_id') === $item->id)>{{ $item->original_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    @foreach ($locales as $code => $meta)
                        <div class="grid gap-3 rounded-lg border border-slate-200 bg-paper/40 p-4">
                            <p class="text-xs font-bold uppercase tracking-wide text-navy">{{ $meta['native'] }} ({{ $code }}) SEO</p>
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold text-ink/60">Image alt text</label>
                                <input class="field !py-1.5 text-xs" name="translations[{{ $code }}][featured_image_alt]" type="text" value="{{ old("translations.{$code}.featured_image_alt") }}" placeholder="Describe image">
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold text-ink/60">SEO title</label>
                                <input class="field !py-1.5 text-xs" name="translations[{{ $code }}][seo_title]" type="text" value="{{ old("translations.{$code}.seo_title") }}" placeholder="Defaults to title">
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold text-ink/60">Meta description</label>
                                <textarea class="field !py-1.5 text-xs" name="translations[{{ $code }}][seo_description]" rows="2" placeholder="140–160 chars">{{ old("translations.{$code}.seo_description") }}</textarea>
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold text-ink/60">Meta keywords</label>
                                <input class="field !py-1.5 text-xs" name="translations[{{ $code }}][seo_keywords]" type="text" value="{{ old("translations.{$code}.seo_keywords") }}" placeholder="keyword1, keyword2">
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold text-ink/60">Canonical URL</label>
                                <input class="field !py-1.5 text-xs" name="translations[{{ $code }}][canonical_url]" type="url" value="{{ old("translations.{$code}.canonical_url") }}" placeholder="Optional">
                            </div>
                            <label class="flex items-center gap-2 pt-1 text-xs font-medium text-navy">
                                <input type="hidden" name="translations[{{ $code }}][no_index]" value="0">
                                <input type="checkbox" name="translations[{{ $code }}][no_index]" value="1" @checked(old("translations.{$code}.no_index"))>
                                Noindex (hide from Google Search &amp; sitemap)
                            </label>
                            <label class="flex items-center gap-2 pt-1 text-xs font-medium text-navy mt-2">
                                <input type="hidden" name="translations[{{ $code }}][is_sponsored]" value="0">
                                <input type="checkbox" name="translations[{{ $code }}][is_sponsored]" value="1" @checked(old("translations.{$code}.is_sponsored"))>
                                Sponsored post
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-between border-t border-slate-200 bg-paper/50 px-5 py-3.5">
                <button type="button" data-step-prev class="inline-flex items-center gap-1.5 rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-navy hover:bg-paper">
                    <i data-lucide="arrow-left" class="h-4 w-4"></i>
                    Back
                </button>
                <span class="hidden text-xs text-ink/50 sm:inline">Step 2 of 3</span>
                <button type="button" data-step-next class="inline-flex items-center gap-1.5 rounded-full bg-navy px-5 py-2 text-sm font-semibold text-white transition hover:bg-brand">
                    Next: Publish
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </button>
            </div>
        </div>

        {{-- STEP 3: Publish Settings --}}
        <div data-step-panel="3" class="mt-5 hidden overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="grid gap-5 p-5 sm:p-6">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60" for="status">Status</label>
                        <select class="field" id="status" name="status">
                            <option value="draft" @selected(old('status', 'draft') === 'draft')>Draft</option>
                            @if (auth()->user()->hasPermission('articles.submit'))
                                <option value="in_review" @selected(old('status') === 'in_review')>Submit for review</option>
                            @endif
                            @if (auth()->user()->hasPermission('articles.publish'))
                                <option value="published" @selected(old('status') === 'published')>Published</option>
                                <option value="scheduled" @selected(old('status') === 'scheduled')>Scheduled</option>
                            @endif
                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60" for="category_id">Category</label>
                        <select class="field" id="category_id" name="category_id">
                            <option value="">Uncategorized</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((int) old('category_id') === $category->id)>{{ $category->displayName('en') }}</option>
                            @endforeach
                        </select>
                    </div>

                    @if (auth()->user()->hasPermission('articles.publish'))
                        <div>
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60" for="author_id">Author</label>
                            <select class="field" id="author_id" name="author_id">
                                @foreach ($authors as $author)
                                    <option value="{{ $author->id }}" @selected((int) old('author_id', auth()->id()) === $author->id)>{{ $author->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60" for="scheduled_at">Schedule date <span class="font-normal lowercase text-ink/40">(optional)</span></label>
                            <input class="field text-sm" id="scheduled_at" name="scheduled_at" type="datetime-local" value="{{ old('scheduled_at') }}">
                        </div>
                    @endif
                </div>

                <div class="flex flex-wrap gap-3 border-t border-slate-200 pt-4 text-sm text-navy">
                    @if (auth()->user()->hasPermission('articles.publish'))
                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-slate-300 bg-paper px-4 py-2 font-medium">
                            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured'))>
                            Featured article
                        </label>
                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-slate-300 bg-paper px-4 py-2 font-medium">
                            <input type="checkbox" name="is_editors_pick" value="1" @checked(old('is_editors_pick'))>
                            Editor's pick
                        </label>
                    @endif
                    <label class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-slate-300 bg-paper px-4 py-2 font-medium">
                        <input type="hidden" name="allow_comments" value="0">
                        <input type="checkbox" name="allow_comments" value="1" @checked(old('allow_comments', true))>
                        Allow comments
                    </label>
                </div>

                @if ($tags->isNotEmpty())
                    <div class="border-t border-slate-200 pt-4">
                        <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-ink/60">Tags</p>
                        <div class="flex flex-wrap gap-2 text-xs">
                            @foreach ($tags as $tag)
                                <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-slate-300 bg-paper px-3 py-1 font-medium text-navy hover:border-brand">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, old('tags', [])))>
                                    {{ $tag->displayName('en') }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="flex items-center justify-between border-t border-slate-200 bg-paper/50 px-5 py-3.5">
                <button type="button" data-step-prev class="inline-flex items-center gap-1.5 rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-navy hover:bg-paper">
                    <i data-lucide="arrow-left" class="h-4 w-4"></i>
                    Back
                </button>
                <button class="inline-flex items-center gap-2 rounded-full bg-brand px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-navy" type="submit">
                    <i data-lucide="check" class="h-4 w-4"></i>
                    Save article
                </button>
            </div>
        </div>
    </form>
@endsection
