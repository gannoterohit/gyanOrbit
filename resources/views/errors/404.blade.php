@extends('layouts.public')

@section('title', 'Page Not Found — GyanOrbit')
@section('robots', 'noindex, nofollow')
@section('seo')
    <meta property="og:site_name" content="GyanOrbit">
    <meta property="og:title" content="Page Not Found — GyanOrbit">
@endsection

@php
    $popularFallback = collect();
    if (\Illuminate\Support\Facades\Schema::hasTable('posts') && \Illuminate\Support\Facades\Schema::hasTable('post_translations')) {
        $locale = app()->getLocale();
        $popularFallback = \App\Models\Post::query()
            ->whereHas('translations', fn ($q) => $q->where('status', 'published'))
            ->with(['category.translations', 'featuredMedia', 'translations' => fn ($q) => $q->where('status', 'published')])
            ->orderByDesc('views_count')
            ->latest('id')
            ->limit(3)
            ->get()
            ->map(fn ($p) => [
                'post' => $p,
                'translation' => $p->translations->firstWhere('locale', $locale) ?? $p->translations->first(),
            ])
            ->filter(fn ($row) => $row['translation'] !== null)
            ->values();
    }
@endphp

@section('content')
    <section class="go-container py-16 sm:py-20">
        <div class="mx-auto max-w-2xl text-center">
            <span class="inline-block bg-brand/10 px-4 py-1 text-xs font-bold uppercase tracking-widest text-[#B85100]">Error 404</span>
            <h1 class="mt-4 font-serif text-4xl font-bold text-navy sm:text-5xl">Page not found</h1>
            <p class="mt-3 text-base text-ink/70">The article or page you are looking for may have been moved, renamed, or unpublished. Try searching below:</p>

            {{-- Live Search Box --}}
            <form action="{{ route('search') }}" method="get" role="search" class="relative mx-auto mt-7 max-w-lg" data-live-search data-suggest-url="{{ route('search.suggest') }}">
                <div class="flex items-stretch border border-slate-300 bg-white shadow-sm">
                    <input type="search" name="q" autocomplete="off" placeholder="{{ __('site.search_placeholder') }}..." class="min-w-0 flex-1 border-0 bg-transparent px-4 py-3 text-sm text-navy focus:outline-none">
                    <button type="submit" class="bg-brand px-5 py-3 text-sm font-semibold text-white transition hover:bg-navy">{{ __('site.search_button') }}</button>
                </div>
                <div data-live-search-results class="absolute left-0 right-0 top-full z-40 mt-1 hidden border border-slate-200 bg-white text-left shadow-xl"></div>
            </form>

            <div class="mt-5">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#B85100] hover:text-navy">
                    &larr; {{ __('site.back_home') }}
                </a>
            </div>
        </div>

        @if ($popularFallback->isNotEmpty())
            <div class="mx-auto mt-14 max-w-4xl border-t border-slate-200 pt-10">
                <h2 class="mb-5 text-center font-serif text-2xl font-bold text-navy">{{ __('site.popular_articles') }}</h2>
                <div class="grid gap-5 sm:grid-cols-3">
                    @foreach ($popularFallback as $item)
                        @php $tr = $item['translation']; $p = $item['post']; @endphp
                        <a href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}" class="group border border-slate-200 bg-white p-3 transition hover:border-brand">
                            @if ($p->featuredMedia)
                                <img src="{{ $p->featuredMedia->url() }}" alt="{{ $tr->title }}" class="aspect-[16/10] w-full object-cover" loading="lazy">
                            @endif
                            <p class="mt-3 line-clamp-2 font-serif text-base font-bold text-navy transition group-hover:text-brand">{{ $tr->title }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
