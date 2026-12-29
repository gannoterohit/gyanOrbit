@extends('layouts.public')

@section('title', $seoTitle ?? ($heading.' — GyanOrbit'))
@section('description', $seoDescription ?? ($description ?? ''))

@section('seo')
    @php
        $currentPage = $paginator->currentPage();
        $listingUrl = $currentPage > 1 ? url()->current().'?page='.$currentPage : url()->current();
        $prevPageUrl = $paginator->previousPageUrl();
        $nextPageUrl = $paginator->nextPageUrl();
        $listingTitle = $seoTitle ?? ($heading.' — GyanOrbit');
        $listingDesc = $seoDescription ?? ($description ?? '');
        $collectionSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $heading,
            'description' => $listingDesc,
            'url' => $listingUrl,
        ];
        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $heading, 'item' => $listingUrl],
            ],
        ];
    @endphp
    <link rel="canonical" href="{{ $listingUrl }}">
    @if ($prevPageUrl)<link rel="prev" href="{{ $prevPageUrl }}">@endif
    @if ($nextPageUrl)<link rel="next" href="{{ $nextPageUrl }}">@endif
    <meta property="og:site_name" content="GyanOrbit">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $listingTitle }}">
    <meta property="og:description" content="{{ $listingDesc }}">
    <meta property="og:url" content="{{ $listingUrl }}">
    <meta property="og:image" content="{{ asset(\App\Models\Setting::value('site_logo_icon', 'images/brand/gyanorbit-icon-512.png') ?: 'images/brand/gyanorbit-icon-512.png') }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:image" content="{{ asset(\App\Models\Setting::value('site_logo_icon', 'images/brand/gyanorbit-icon-512.png') ?: 'images/brand/gyanorbit-icon-512.png') }}">
    <meta name="twitter:title" content="{{ $listingTitle }}">
    <meta name="twitter:description" content="{{ $listingDesc }}">
    <script type="application/ld+json">{!! json_encode($collectionSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endsection

@section('content')
    <section class="go-container py-8">
        <nav class="mb-5 flex flex-wrap items-center gap-2 text-xs font-medium text-ink/60" aria-label="Breadcrumb">
            <a class="inline-flex items-center gap-1 hover:text-brand" href="{{ route('home') }}"><i data-lucide="home" class="h-3.5 w-3.5"></i>{{ __('site.home') }}</a>
            @if (! empty($parentCategory))
                <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-ink/35"></i>
                <a class="hover:text-brand" href="{{ route('category.show', $parentCategory->slug) }}">{{ $parentCategory->displayName($currentLocale ?? app()->getLocale()) }}</a>
            @endif
            <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-ink/35"></i>
            <span class="text-ink/85">{{ $heading }}</span>
        </nav>

        <div class="grid gap-8 lg:grid-cols-[1fr_22rem] lg:items-start">
            <div class="min-w-0">
                <header class="relative overflow-hidden rounded-none bg-gradient-to-br from-navy-deep to-navy p-6 text-white shadow-sm sm:p-8">
                    @if (! empty($coverImage))
                        <img src="{{ $coverImage }}" alt="{{ $heading }}" class="absolute inset-0 h-full w-full object-cover opacity-35" loading="eager">
                        <div class="absolute inset-0 bg-gradient-to-r from-navy-deep/95 via-navy-deep/80 to-navy-deep/55"></div>
                    @endif
                    <div class="relative z-10">
                        <span class="inline-block rounded-none bg-brand px-3 py-0.5 text-[11px] font-bold uppercase tracking-wide text-white">{{ $badgeLabel ?? __('site.categories') }}</span>
                        <h1 class="fluid-h1 mt-3 font-serif font-bold">{{ $heading }}</h1>
                        @if ($description)
                            <p class="mt-2 max-w-2xl text-sm text-white/85">{{ $description }}</p>
                        @endif
                    </div>
                </header>

                @if (! empty($subcategories) && $subcategories->isNotEmpty())
                    <div class="mt-4 flex flex-wrap items-center gap-2">
                        <span class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Subcategories:</span>
                        @foreach ($subcategories as $sub)
                            <a href="{{ route('category.show', $sub->slug) }}" class="border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-navy transition hover:border-brand hover:bg-brand hover:text-white">{{ $sub->displayName($currentLocale ?? app()->getLocale()) }}</a>
                        @endforeach
                    </div>
                @endif

                @include('partials.public.ad-slot', ['placement' => 'category_top', 'categoryId' => $categoryId ?? null])

                <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-3">
                    <p class="text-xs font-semibold text-slate-600">{{ $paginator->total() }} article(s)</p>
                    <form method="get" class="flex items-center gap-2">
                        <label for="listing-sort" class="text-xs font-semibold text-slate-500">Sort:</label>
                        <select id="listing-sort" name="sort" onchange="this.form.submit()" class="rounded-none border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-navy focus:border-brand focus:outline-none">
                            <option value="latest" @selected(($sort ?? 'latest') === 'latest')>Newest first</option>
                            <option value="popular" @selected(($sort ?? 'latest') === 'popular')>Most viewed</option>
                        </select>
                    </form>
                </div>

                @include('partials.public.ad-slot', ['placement' => 'category_between', 'categoryId' => $categoryId ?? null])

                @if ($items->isEmpty())
                    <div class="mt-6 rounded-none border border-dashed border-navy/20 bg-white p-10 text-center">
                        <i data-lucide="book-open" class="mx-auto h-10 w-10 text-navy/30"></i>
                        <p class="mt-3 text-sm font-medium text-ink/70">{{ __('site.no_articles') }}</p>
                    </div>
                @else
                    <div class="article-grid mt-6">
                        @foreach ($items as $item)
                            @php $tr = $item['translation']; $post = $item['post']; @endphp
                            <article class="card-lift flex flex-col overflow-hidden rounded-none border border-slate-200 bg-white shadow-sm">
                                <a href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}" class="relative block aspect-video overflow-hidden bg-navy">
                                    @if ($post->featuredMedia)
                                        <img class="h-full w-full object-cover transition duration-300 hover:scale-105" src="{{ $post->featuredMedia->url() }}" alt="{{ $tr->featured_image_alt ?: $tr->title }}" loading="lazy">
                                    @endif
                                    @if ($item['is_fallback'])
                                        <span class="absolute left-3 top-3 rounded-none bg-white/95 px-2.5 py-0.5 text-[10px] font-semibold text-navy">{{ config("gyanorbit.locales.{$tr->locale}.native", $tr->locale) }}</span>
                                    @endif
                                </a>
                                <div class="flex flex-1 flex-col p-4">
                                    <h2 class="font-serif text-xl font-bold leading-snug text-navy">
                                        <a class="hover:text-brand" href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}">{{ $tr->title }}</a>
                                    </h2>
                                    @if ($tr->excerpt)
                                        <p class="mt-2 line-clamp-2 text-xs leading-5 text-ink/65">{{ $tr->excerpt }}</p>
                                    @endif
                                    <div class="mt-auto flex items-center justify-between gap-2 border-t border-slate-100 pt-3 text-[11px] text-ink/55">
                                        <span>{{ $post->author?->name ?? 'GyanOrbit' }}</span>
                                        @if ($tr->published_at)
                                            <span>{{ $tr->published_at->format('M d, Y') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if ($paginator->hasPages())
                        <div class="mt-6">{{ $paginator->links() }}</div>
                    @endif
                @endif
            </div>

            @include('partials.public.sidebar')
        </div>
    </section>
@endsection
