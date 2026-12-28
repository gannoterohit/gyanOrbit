@extends('layouts.admin')

@section('title', 'Edit article')

@push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
@endpush

@section('content')
    @php
        $assignedTagIds = old('tags', $post->tags->pluck('id')->all());
        $statusLabels = \App\Models\PostTranslation::STATUSES;
    @endphp

    <div class="w-full">
        {{-- Top Bar --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <a href="{{ route('admin.articles.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-ink/55 transition hover:text-brand">
                    <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                    Back to articles
                </a>
                <h1 class="mt-1 font-serif text-3xl font-semibold text-navy">Edit article</h1>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.articles.preview', ['article' => $post, 'locale' => $locale]) }}" class="inline-flex items-center gap-1.5 rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-navy transition hover:border-brand hover:text-brand">
                    <i data-lucide="eye" class="h-4 w-4"></i>
                    Preview
                </a>
                <button form="article-edit-form" class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-navy" type="submit">
                    <i data-lucide="check" class="h-4 w-4"></i>
                    Save {{ $locales[$locale]['label'] ?? $locale }}
                </button>
            </div>
        </div>

        @if ($translation?->status === 'rejected' && $translation->rejection_reason)
            <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
                <p class="font-semibold">Rejection feedback:</p>
                <p class="mt-1">{{ $translation->rejection_reason }}</p>
            </div>
        @endif

        {{-- Step Progress Bar --}}
        <div class="mt-5 grid grid-cols-3 gap-2 sm:gap-3" role="navigation" aria-label="Edit steps">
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
                <span>Publish &amp; Workflow</span>
            </button>
        </div>

        <form id="article-edit-form" method="post" action="{{ route('admin.articles.update', $post) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="locale" value="{{ $locale }}">

            {{-- STEP 1: Content & Language Tabs --}}
            <div data-step-panel="1" class="mt-5 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-paper/70 px-3 pt-2.5 sm:px-5">
                    <div class="flex flex-wrap items-center gap-1" role="tablist" aria-label="Language versions">
                        @foreach ($locales as $code => $meta)
                            @php $tr = $post->translation($code); $isActive = $locale === $code; @endphp
                            <a href="{{ route('admin.articles.edit', ['article' => $post, 'locale' => $code]) }}"
                               class="inline-flex items-center gap-1.5 rounded-t-xl border-x border-t px-3.5 py-2 text-xs font-semibold transition sm:text-sm {{ $isActive ? 'border-slate-200 bg-white text-navy shadow-[0_2px_0_#fff]' : 'border-transparent text-ink/60 hover:bg-white/60 hover:text-navy' }}">
                                <span>{{ $meta['native'] }}</span>
                                <span class="rounded-full px-2 py-0.5 text-[10px] {{ $tr ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $tr ? ($statusLabels[$tr->status] ?? $tr->status) : 'Missing' }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                    @if ($translation?->published_at)
                        <span class="hidden pb-2 text-xs text-ink/55 sm:inline">Published {{ $translation->published_at->format('d M Y') }}</span>
                    @endif
                </div>

                <div class="grid gap-4 p-5 sm:p-6">
                    <div class="grid gap-4 sm:grid-cols-[1fr_18rem] sm:items-end">
                        <div>
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="title">Title ({{ $locales[$locale]['label'] ?? $locale }})</label>
                            <input class="field h-[46px] font-serif text-lg font-semibold text-navy" id="title" name="title" type="text" value="{{ old('title', $translation?->title) }}" required>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="slug">URL Slug</label>
                            <input class="field h-[46px] font-mono text-xs" id="slug" name="slug" type="text" value="{{ old('slug', $translation?->slug) }}" placeholder="auto-generated-if-blank">
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="excerpt">Short summary / excerpt</label>
                        <input class="field" id="excerpt" name="excerpt" type="text" value="{{ old('excerpt', $translation?->excerpt) }}" placeholder="1–2 sentences shown on cards and search results">
                    </div>

                    <div class="rich-editor-wrap">
                        <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                            <label class="block text-xs font-semibold uppercase tracking-wide text-navy/70" for="content">Article Content</label>
                            <span class="text-[11px] text-slate-500">Select <strong>Heading 2</strong> / <strong>Heading 3</strong> in the toolbar to auto-build Table of Contents</span>
                        </div>
                        <div class="grid gap-4 lg:grid-cols-[1fr_18rem] lg:items-start">
                            <div class="min-w-0">
                                <div data-rich-editor data-rich-target="#content" data-placeholder="Write your article content..."></div>
                                <textarea class="hidden" id="content" name="content">{{ old('content', $translation?->content) }}</textarea>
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
                    <div class="grid gap-5 rounded-lg border border-slate-200 bg-paper/70 p-4 lg:grid-cols-[14rem_1fr_1fr] lg:items-center">
                        <div class="aspect-video overflow-hidden rounded-lg border border-slate-200 bg-white">
                            @if ($post->featuredMedia)
                                <img class="h-full w-full object-cover" src="{{ $post->featuredMedia->url() }}" alt="{{ $translation?->featured_image_alt ?: $translation?->title }}">
                            @else
                                <div class="flex h-full w-full items-center justify-center text-xs text-ink/45">No cover image</div>
                            @endif
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="featured_image_file">Upload new cover image</label>
                            <input class="field bg-white text-sm" id="featured_image_file" name="featured_image_file" type="file" accept="image/jpeg,image/png,image/webp,image/gif">
                            <p class="mt-1 text-[11px] text-ink/55">Replaces current cover (JPG, PNG, WebP, max 5 MB).</p>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="featured_media_id">Or choose from Media Library</label>
                            <select class="field" id="featured_media_id" name="featured_media_id">
                                <option value="">No cover image</option>
                                @foreach ($mediaItems as $item)
                                    <option value="{{ $item->id }}" @selected((int) old('featured_media_id', $post->featured_media_id) === $item->id)>{{ $item->original_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="featured_image_alt">Featured image alt text ({{ $locale }})</label>
                            <input class="field" id="featured_image_alt" name="featured_image_alt" type="text" value="{{ old('featured_image_alt', $translation?->featured_image_alt) }}">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="seo_title">SEO title ({{ $locale }})</label>
                            <input class="field" id="seo_title" name="seo_title" type="text" value="{{ old('seo_title', $translation?->seo_title) }}">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="seo_keywords">Meta keywords ({{ $locale }})</label>
                            <input class="field" id="seo_keywords" name="seo_keywords" type="text" value="{{ old('seo_keywords', $translation?->seo_keywords) }}" placeholder="keyword1, keyword2">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="canonical_url">Canonical URL <span class="font-normal lowercase text-ink/45">(optional)</span></label>
                            <input class="field" id="canonical_url" name="canonical_url" type="url" value="{{ old('canonical_url', $translation?->canonical_url) }}" placeholder="https://...">
                        </div>
                        <label class="flex items-center gap-2 pt-1 text-sm font-medium text-navy">
                            <input type="hidden" name="no_index" value="0">
                            <input type="checkbox" name="no_index" value="1" @checked(old('no_index', $translation?->no_index))>
                            Noindex — hide this language version from Google Search &amp; sitemap
                        </label>
                        <label class="flex items-center gap-2 pt-1 text-sm font-medium text-navy mt-3">
                            <input type="hidden" name="is_sponsored" value="0">
                            <input type="checkbox" name="is_sponsored" value="1" @checked(old('is_sponsored', $translation?->is_sponsored))>
                            Sponsored post (<code>rel="sponsored"</code> on outbound links, disclosed to readers)
                        </label>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="seo_description">SEO meta description ({{ $locale }})</label>
                        <textarea class="field" id="seo_description" name="seo_description" rows="2">{{ old('seo_description', $translation?->seo_description) }}</textarea>
                    </div>

                    {{-- Live Google Search Snippet Preview --}}
                    <div class="border border-slate-200 bg-white p-4">
                        <p class="mb-2 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">Live Google Search Preview</p>
                        <p data-seo-preview-url class="truncate text-xs text-emerald-800">{{ url('/'.strtolower($locale).'/'.($translation?->slug ?: 'your-article-slug')) }}</p>
                        <p data-seo-preview-title class="mt-0.5 truncate text-lg font-medium text-[#1a0dab]">{{ $translation?->seo_title ?: $translation?->title ?: 'Article Title — GyanOrbit' }}</p>
                        <p data-seo-preview-desc class="mt-0.5 line-clamp-2 text-xs leading-relaxed text-slate-600">{{ $translation?->seo_description ?: $translation?->excerpt ?: 'Write a clear SEO meta description to preview how your article appears in Google Search results.' }}</p>
                    </div>

                    {{-- Live In-Editor SEO Checklist --}}
                    <div class="border border-slate-200 bg-paper/70 p-4" data-seo-checklist>
                        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                            <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-navy">On-Page SEO Checklist</p>
                            <span data-seo-score class="border border-slate-300 bg-white px-2.5 py-0.5 text-[11px] font-bold text-navy">0 / 7 passed</span>
                        </div>
                        <ul class="grid gap-1.5 text-xs text-ink/75 sm:grid-cols-2">
                            <li data-seo-check="title" class="flex items-center gap-2"><span data-dot class="inline-block h-2 w-2 shrink-0 bg-slate-300"></span>Article title added</li>
                            <li data-seo-check="excerpt" class="flex items-center gap-2"><span data-dot class="inline-block h-2 w-2 shrink-0 bg-slate-300"></span>Short excerpt written</li>
                            <li data-seo-check="seo_title" class="flex items-center gap-2"><span data-dot class="inline-block h-2 w-2 shrink-0 bg-slate-300"></span>SEO title (30–65 chars)</li>
                            <li data-seo-check="seo_desc" class="flex items-center gap-2"><span data-dot class="inline-block h-2 w-2 shrink-0 bg-slate-300"></span>Meta description (70–165 chars)</li>
                            <li data-seo-check="alt" class="flex items-center gap-2"><span data-dot class="inline-block h-2 w-2 shrink-0 bg-slate-300"></span>Featured image alt text</li>
                            <li data-seo-check="words" class="flex items-center gap-2"><span data-dot class="inline-block h-2 w-2 shrink-0 bg-slate-300"></span>Content length ≥ 300 words</li>
                            <li data-seo-check="headings" class="flex items-center gap-2"><span data-dot class="inline-block h-2 w-2 shrink-0 bg-slate-300"></span>Uses H2/H3 subheadings</li>
                        </ul>
                    </div>
                </div>

                <div class="flex items-center justify-between border-t border-slate-200 bg-paper/50 px-5 py-3.5">
                    <button type="button" data-step-prev class="inline-flex items-center gap-1.5 rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-navy hover:bg-paper">
                        <i data-lucide="arrow-left" class="h-4 w-4"></i>
                        Back
                    </button>
                    <span class="hidden text-xs text-ink/50 sm:inline">Step 2 of 3</span>
                    <button type="button" data-step-next class="inline-flex items-center gap-1.5 rounded-full bg-navy px-5 py-2 text-sm font-semibold text-white transition hover:bg-brand">
                        Next: Publish &amp; Workflow
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </button>
                </div>
            </div>

            {{-- STEP 3: Category, Tags, Settings --}}
            <div data-step-panel="3" class="mt-5 hidden overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="grid gap-5 p-5 sm:p-6">
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="category_id">Category</label>
                            <select class="field" id="category_id" name="category_id">
                                <option value="">Uncategorized</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((int) old('category_id', $post->category_id) === $category->id)>{{ $category->displayName('en') }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex flex-wrap items-end gap-2 sm:col-span-1 lg:col-span-2">
                            @if (auth()->user()->hasPermission('articles.publish'))
                                <label class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-slate-200 bg-paper px-4 py-2.5 text-sm font-medium text-navy">
                                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $post->is_featured))>
                                    Featured article
                                </label>
                                <label class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-slate-200 bg-paper px-4 py-2.5 text-sm font-medium text-navy">
                                    <input type="checkbox" name="is_editors_pick" value="1" @checked(old('is_editors_pick', $post->is_editors_pick))>
                                    Editor's pick
                                </label>
                            @endif
                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-slate-200 bg-paper px-4 py-2.5 text-sm font-medium text-navy">
                                <input type="hidden" name="allow_comments" value="0">
                                <input type="checkbox" name="allow_comments" value="1" @checked(old('allow_comments', $post->allow_comments))>
                                Allow comments
                            </label>
                        </div>
                    </div>

                    @if ($tags->isNotEmpty())
                        <div class="border-t border-slate-200 pt-4">
                            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-navy/70">Tags</p>
                            <div class="flex flex-wrap gap-2 text-xs">
                                @foreach ($tags as $tag)
                                    <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-slate-200 bg-paper px-3 py-1.5 font-medium text-navy hover:border-brand">
                                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, $assignedTagIds))>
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
                        Save {{ $locales[$locale]['label'] ?? $locale }} version
                    </button>
                </div>
            </div>
        </form>

        {{-- Compact Workflow & Revisions Bar (Only visible on Step 3) --}}
        @if ($translation)
            <div data-step-panel="3" class="mt-5 hidden grid gap-4 lg:grid-cols-2">
                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-3">
                        <h2 class="text-sm font-bold uppercase tracking-wide text-navy">Editorial workflow</h2>
                        <span class="rounded-full bg-paper px-3 py-0.5 text-xs font-semibold text-navy">Status: {{ $statusLabels[$translation->status] ?? $translation->status }}</span>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-2">
                        @can('submit', $post)
                            @if (in_array($translation->status, ['draft', 'rejected'], true))
                                <form method="post" action="{{ route('admin.articles.submit', [$post, $translation]) }}">
                                    @csrf
                                    <button class="rounded-full border border-blue-300 bg-blue-50 px-4 py-2 text-xs font-semibold text-blue-900 hover:bg-blue-100" type="submit">Submit for review</button>
                                </form>
                            @endif
                        @endcan

                        @can('publish', $post)
                            <form method="post" action="{{ route('admin.articles.publish', [$post, $translation]) }}">
                                @csrf
                                <button class="rounded-full bg-emerald-700 px-5 py-2 text-xs font-semibold text-white hover:bg-emerald-800" type="submit">Publish now</button>
                            </form>
                        @endcan
                    </div>

                    @can('publish', $post)
                        <form method="post" action="{{ route('admin.articles.schedule', [$post, $translation]) }}" class="mt-4 flex flex-wrap items-end gap-2 border-t border-slate-200 pt-3">
                            @csrf
                            <div class="min-w-[13rem] flex-1">
                                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-ink/60" for="schedule_at">Schedule publish</label>
                                <input class="field !py-1.5 text-xs" id="schedule_at" name="scheduled_at" type="datetime-local" required>
                            </div>
                            <button class="rounded-full border border-purple-300 bg-purple-50 px-4 py-2 text-xs font-semibold text-purple-900 hover:bg-purple-100" type="submit">Schedule</button>
                        </form>
                    @endcan

                    @can('review', $post)
                        <form method="post" action="{{ route('admin.articles.reject', [$post, $translation]) }}" class="mt-3 flex flex-wrap items-end gap-2 border-t border-slate-200 pt-3">
                            @csrf
                            <div class="min-w-[13rem] flex-1">
                                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-ink/60" for="rejection_reason">Reject with feedback</label>
                                <input class="field !py-1.5 text-xs" id="rejection_reason" name="rejection_reason" type="text" placeholder="Explain what needs revision..." required>
                            </div>
                            <button class="rounded-full border border-red-200 bg-red-50 px-4 py-2 text-xs font-semibold text-red-800 hover:bg-red-100" type="submit">Reject</button>
                        </form>
                    @endcan
                </section>

                <details class="rounded-lg border border-slate-200 bg-white shadow-sm" open>
                    <summary class="flex cursor-pointer items-center justify-between px-5 py-4 text-sm font-bold uppercase tracking-wide text-navy">
                        <span>Revision history ({{ $translation->revisions->count() }})</span>
                        <i data-lucide="chevron-down" class="h-4 w-4 text-ink/45"></i>
                    </summary>
                    <div class="border-t border-slate-200 p-4">
                        @if ($translation->revisions->isEmpty())
                            <p class="text-xs text-ink/60">No revisions saved yet.</p>
                        @else
                            <ul class="grid max-h-48 gap-2 overflow-y-auto text-xs">
                                @foreach ($translation->revisions->take(8) as $revision)
                                    <li class="rounded-lg border border-slate-200 bg-paper p-2.5">
                                        <p class="font-semibold text-navy">{{ $revision->title }}</p>
                                        <p class="mt-0.5 text-ink/60">
                                            {{ $revision->user?->name ?? 'System' }} · {{ $revision->status }} · {{ $revision->created_at?->format('d M, H:i') }}
                                        </p>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </details>
            </div>
        @endif
    </div>
@endsection
