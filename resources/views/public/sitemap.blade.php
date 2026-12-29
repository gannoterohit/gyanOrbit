@extends('layouts.public')

@section('title', 'Sitemap — GyanOrbit')
@section('description', 'Browse all published articles, categories, and information pages on GyanOrbit.')

@section('seo')
    <link rel="canonical" href="{{ route('seo.html-sitemap') }}">
    <meta property="og:site_name" content="GyanOrbit">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Sitemap — GyanOrbit">
    <meta property="og:description" content="Browse all published articles, categories, and information pages on GyanOrbit.">
    <meta property="og:url" content="{{ route('seo.html-sitemap') }}">
    <meta name="twitter:card" content="summary">
@endsection

@section('content')
    @php
        $categoryIcons = [
            'technology-ai' => 'cpu',
            'education-career' => 'graduation-cap',
            'finance-banking' => 'landmark',
            'internet-digital-guides' => 'globe',
            'lifestyle-general-knowledge' => 'heart',
        ];
        $groupedPosts = $posts->groupBy('category_id');
    @endphp

    {{-- Deep Navy Editorial Masthead --}}
    <section class="border-b-4 border-brand bg-navy-deep text-white">
        <div class="go-container py-10 sm:py-12">
            <nav class="mb-4 flex items-center gap-2 text-xs font-medium text-white/70" aria-label="Breadcrumb">
                <a class="inline-flex items-center gap-1 hover:text-brand" href="{{ route('home') }}"><i data-lucide="home" class="h-3.5 w-3.5"></i>{{ __('site.home') }}</a>
                <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-white/35"></i>
                <span class="text-white">Sitemap</span>
            </nav>

            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div class="max-w-2xl">
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-brand">Site Directory</p>
                    <h1 class="fluid-h1 mt-1.5 font-serif font-bold text-white">Explore Everything on GyanOrbit</h1>
                    <p class="mt-2 text-sm leading-relaxed text-white/80">Complete, organized directory of every published article, category, and information page.</p>
                </div>

                <div class="grid grid-cols-3 gap-3 sm:w-auto">
                    <div class="border border-white/15 bg-white/5 px-4 py-3 text-center">
                        <p class="font-serif text-2xl font-bold text-white">{{ $posts->count() }}</p>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/70">Articles</p>
                    </div>
                    <div class="border border-white/15 bg-white/5 px-4 py-3 text-center">
                        <p class="font-serif text-2xl font-bold text-white">{{ $categories->count() }}</p>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/70">Categories</p>
                    </div>
                    <div class="border border-white/15 bg-white/5 px-4 py-3 text-center">
                        <p class="font-serif text-2xl font-bold text-white">{{ $pages->count() }}</p>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/70">Pages</p>
                    </div>
                </div>
            </div>

            {{-- Quick Jump Pills --}}
            <div class="no-scrollbar mt-7 flex items-center gap-2 overflow-x-auto pb-1">
                @foreach ($categories as $category)
                    <a href="#cat-{{ $category->slug }}" class="inline-flex shrink-0 items-center gap-1.5 border border-white/20 bg-white/5 px-3 py-1.5 text-xs font-semibold text-white transition hover:border-brand hover:bg-brand">
                        <i data-lucide="{{ $categoryIcons[$category->slug] ?? 'folder' }}" class="h-3.5 w-3.5"></i>
                        <span>{{ \Illuminate\Support\Str::before($category->displayName($currentLocale), ' &') }}</span>
                    </a>
                @endforeach
                <a href="#info-pages" class="inline-flex shrink-0 items-center gap-1.5 border border-white/20 bg-white/5 px-3 py-1.5 text-xs font-semibold text-white transition hover:border-brand hover:bg-brand">
                    <i data-lucide="file-text" class="h-3.5 w-3.5"></i>
                    <span>Info Pages</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Category-Grouped Articles Grid --}}
    <section class="go-container py-10 sm:py-12">
        <div class="grid gap-6 md:grid-cols-2">
            @foreach ($categories as $category)
                @php
                    $catPosts = $groupedPosts->get($category->id, collect());
                @endphp
                <article id="cat-{{ $category->slug }}" class="flex flex-col border border-slate-200 bg-white">
                    <div class="flex items-center justify-between gap-3 border-b border-slate-200 bg-slate-50 px-5 py-4">
                        <div class="flex items-center gap-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center bg-navy text-brand">
                                <i data-lucide="{{ $categoryIcons[$category->slug] ?? 'folder' }}" class="h-4 w-4"></i>
                            </span>
                            <div>
                                <h2 class="font-serif text-xl font-bold leading-tight text-navy">
                                    <a href="{{ route('category.show', $category->slug) }}" class="hover:text-brand">{{ $category->displayName($currentLocale) }}</a>
                                </h2>
                                <p class="text-[11px] font-medium text-slate-500">{{ $catPosts->count() }} article(s)</p>
                            </div>
                        </div>
                        <a href="{{ route('category.show', $category->slug) }}" class="shrink-0 text-xs font-semibold text-[#B85100] hover:text-navy">View all &rarr;</a>
                    </div>

                    @if ($catPosts->isEmpty())
                        <p class="px-5 py-6 text-xs text-slate-500">No published articles in this category yet.</p>
                    @else
                        <ul class="divide-y divide-slate-100 px-5 py-2 text-sm">
                            @foreach ($catPosts as $post)
                                @php $tr = $post->translations->firstWhere('locale', $currentLocale) ?? $post->translations->first(); @endphp
                                @continue(! $tr)
                                <li class="py-3">
                                    <a href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}" class="group flex items-start justify-between gap-3">
                                        <span class="font-medium leading-snug text-navy transition group-hover:text-brand">{{ $tr->title }}</span>
                                        <i data-lucide="arrow-up-right" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400 transition group-hover:text-brand"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </article>
            @endforeach
        </div>

        {{-- Information & Legal Pages --}}
        <section id="info-pages" class="mt-10 border border-slate-200 bg-white p-6">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-3">
                <h2 class="font-serif text-2xl font-bold text-navy">Information &amp; Policy Pages</h2>
                <a href="{{ route('seo.sitemap') }}" class="inline-flex items-center gap-1.5 border border-slate-300 px-3 py-1.5 text-xs font-semibold text-navy transition hover:border-brand hover:text-brand">
                    <i data-lucide="code-2" class="h-3.5 w-3.5"></i>
                    XML Sitemap (For Search Engines)
                </a>
            </div>
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <a href="{{ route('home') }}" class="flex items-center justify-between border border-slate-200 bg-paper px-4 py-3 text-sm font-semibold text-navy transition hover:border-brand hover:text-brand">
                    <span>{{ __('site.home') }}</span>
                    <i data-lucide="arrow-right" class="h-4 w-4 text-brand"></i>
                </a>
                <a href="{{ route('search') }}" class="flex items-center justify-between border border-slate-200 bg-paper px-4 py-3 text-sm font-semibold text-navy transition hover:border-brand hover:text-brand">
                    <span>{{ __('site.search_heading') }}</span>
                    <i data-lucide="arrow-right" class="h-4 w-4 text-brand"></i>
                </a>
                @foreach ($pages as $page)
                    <a href="{{ route('page.show', $page->slug) }}" class="flex items-center justify-between border border-slate-200 bg-paper px-4 py-3 text-sm font-semibold text-navy transition hover:border-brand hover:text-brand">
                        <span>{{ $page->translation($currentLocale)?->title ?? $page->slug }}</span>
                        <i data-lucide="arrow-right" class="h-4 w-4 text-brand"></i>
                    </a>
                @endforeach
            </div>
        </section>

        @if ((! empty($authors) && $authors->isNotEmpty()) || (! empty($tags) && $tags->isNotEmpty()))
            <div class="mt-8 grid gap-6 md:grid-cols-2">
                @if (! empty($authors) && $authors->isNotEmpty())
                    <section class="border border-slate-200 bg-white p-6">
                        <h2 class="mb-4 border-b border-slate-200 pb-3 font-serif text-xl font-bold text-navy">Authors</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($authors as $author)
                                <a href="{{ route('author.show', $author) }}" class="border border-slate-200 bg-paper px-3 py-1.5 text-xs font-semibold text-navy transition hover:border-brand hover:text-brand">{{ $author->name }}</a>
                            @endforeach
                        </div>
                    </section>
                @endif
                @if (! empty($tags) && $tags->isNotEmpty())
                    <section class="border border-slate-200 bg-white p-6">
                        <h2 class="mb-4 border-b border-slate-200 pb-3 font-serif text-xl font-bold text-navy">Tags</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($tags as $tag)
                                <a href="{{ route('tag.show', $tag->slug) }}" class="border border-slate-200 bg-paper px-3 py-1.5 text-xs font-semibold text-navy transition hover:border-brand hover:text-brand">#{{ $tag->displayName($currentLocale) }}</a>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>
        @endif
    </section>
@endsection
