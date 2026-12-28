@extends('layouts.admin')

@section('title', 'Preview: '.$translation->title)

@push('head')
    <link rel="stylesheet" href="{{ asset('css/app.min.css') }}?v={{ is_file(public_path('css/app.min.css')) ? filemtime(public_path('css/app.min.css')) : '1' }}">
@endpush

@section('content')
    @php
        $readingMinutes = \App\Support\ReadingTime::minutes($translation->content ?? '');
        $locales = config('gyanorbit.locales', []);
        $liveUrl = $translation->status === 'published'
            ? route('article.show', ['locale' => strtolower($locale), 'slug' => $translation->slug])
            : null;
    @endphp

    {{-- Clean Top Preview Toolbar --}}
    <div class="admin-card mb-6 flex flex-wrap items-center justify-between gap-3 p-3.5">
        <div class="flex flex-wrap items-center gap-2">
            <span class="border border-amber-300 bg-amber-50 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-amber-900">
                Admin Preview · {{ \App\Models\PostTranslation::STATUSES[$translation->status] ?? $translation->status }}
            </span>
            <div class="flex flex-wrap items-center gap-1 border-l border-slate-200 pl-2">
                @foreach ($locales as $code => $meta)
                    @php $hasTr = $post->translation($code) !== null; @endphp
                    @if ($hasTr)
                        <a href="{{ route('admin.articles.preview', ['article' => $post, 'locale' => $code]) }}"
                           class="border px-2.5 py-1 text-xs font-semibold transition {{ $locale === $code ? 'border-navy bg-navy text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-brand' }}">
                            {{ $meta['native'] ?? $code }}
                        </a>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($liveUrl)
                <a href="{{ $liveUrl }}" target="_blank" class="admin-btn admin-btn-outline admin-btn-sm">
                    <i data-lucide="external-link" class="h-3.5 w-3.5"></i> Open Live Page
                </a>
            @endif
            <a href="{{ route('admin.articles.edit', ['article' => $post, 'locale' => $locale]) }}" class="admin-btn admin-btn-primary admin-btn-sm">
                <i data-lucide="pencil" class="h-3.5 w-3.5"></i> Back to Editor
            </a>
        </div>
    </div>

    {{-- Exact Public-Style Editorial Article Preview --}}
    <article class="mx-auto max-w-4xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10 lg:p-12">
        <header>
            <div class="flex flex-wrap items-center gap-2">
                @if ($post->category)
                    <span class="bg-brand px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-white">{{ $post->category->displayName($locale) }}</span>
                @endif
                @if ($translation->is_sponsored)
                    <span class="bg-amber-500 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-white">Sponsored</span>
                @endif
            </div>

            <h1 class="mt-4 font-serif text-3xl font-bold leading-tight tracking-tight text-navy sm:text-4xl">{{ $translation->title }}</h1>

            @if ($translation->excerpt)
                <p class="mt-3 text-base leading-relaxed text-slate-600 sm:text-lg">{{ $translation->excerpt }}</p>
            @endif

            <div class="mt-5 flex flex-wrap items-center gap-4 border-y border-slate-200 py-3 text-xs text-slate-600">
                <span class="inline-flex items-center gap-2 font-semibold text-navy">
                    @include('partials.avatar', ['user' => $post->author, 'class' => 'h-7 w-7 text-[10px]'])
                    {{ $post->author?->name ?? 'GyanOrbit' }}
                </span>
                @if ($translation->published_at)
                    <span class="inline-flex items-center gap-1.5">
                        <i data-lucide="calendar" class="h-3.5 w-3.5 text-brand"></i>
                        {{ $translation->published_at->format('M d, Y') }}
                    </span>
                @endif
                <span class="inline-flex items-center gap-1.5">
                    <i data-lucide="clock" class="h-3.5 w-3.5 text-brand"></i>
                    {{ $readingMinutes }} min read
                </span>
            </div>
        </header>

        @if ($post->featuredMedia)
            <figure class="mt-6">
                <img class="max-h-[30rem] w-full object-cover shadow-sm" src="{{ $post->featuredMedia->url() }}" alt="{{ $translation->featured_image_alt ?: $post->featuredMedia->alt_text ?: $translation->title }}">
            </figure>
        @endif

        {{-- Auto-generated Table of Contents (matches live page) --}}
        <nav data-preview-toc class="mt-6 hidden border border-slate-200 bg-paper/80 p-5" aria-label="Table of Contents">
            <div class="mb-3 flex items-center justify-between gap-2 border-b border-slate-200 pb-2">
                <h2 class="flex items-center gap-2 font-serif text-lg font-bold text-navy">
                    <span class="h-4 w-1 bg-brand"></span>
                    Table of Contents
                </h2>
                <i data-lucide="list" class="h-4 w-4 text-brand"></i>
            </div>
            <ol data-preview-toc-list class="grid gap-1.5 sm:grid-cols-2"></ol>
        </nav>

        {{-- Styled Article Content using exact public .prose-article stylesheet --}}
        <div data-preview-body class="prose-article mt-7">
            {!! \App\Support\HtmlSanitizer::clean($translation->content ?? '') !!}
        </div>

        @if ($post->tags->isNotEmpty())
            <div class="mt-8 flex flex-wrap items-center gap-2 border-t border-slate-200 pt-5">
                <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tags:</span>
                @foreach ($post->tags as $tag)
                    <span class="bg-paper px-3 py-1 text-xs font-semibold text-navy">#{{ $tag->displayName($locale) }}</span>
                @endforeach
            </div>
        @endif
    </article>

    <script>
        (function () {
            const body = document.querySelector('[data-preview-body]');
            const box = document.querySelector('[data-preview-toc]');
            const list = document.querySelector('[data-preview-toc-list]');
            if (!body || !box || !list) return;
            const headings = body.querySelectorAll('h2, h3');
            if (headings.length < 2) return;
            headings.forEach((h, i) => {
                if (!h.id) h.id = `preview-section-${i + 1}`;
                const li = document.createElement('li');
                li.className = 'flex items-center gap-2.5';
                const badge = document.createElement('span');
                badge.textContent = String(i + 1);
                badge.className = h.tagName === 'H3'
                    ? 'grid h-5 w-5 shrink-0 place-items-center rounded-full bg-slate-200 text-[10px] font-bold text-navy'
                    : 'grid h-5 w-5 shrink-0 place-items-center rounded-full bg-brand text-[10px] font-bold text-white';
                const a = document.createElement('a');
                a.href = `#${h.id}`;
                a.textContent = h.textContent.trim();
                a.className = h.tagName === 'H3'
                    ? 'block text-xs text-slate-600 hover:text-brand'
                    : 'block text-sm font-medium text-navy hover:text-brand';
                li.appendChild(badge);
                li.appendChild(a);
                list.appendChild(li);
            });
            box.classList.remove('hidden');
        })();
    </script>
@endsection
