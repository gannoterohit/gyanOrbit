@extends('layouts.public')

@section('title', __('site.search_heading').' — GyanOrbit')
@section('robots', 'noindex, follow')

@section('content')
    <section class="go-container py-8">
        <nav class="mb-5 flex items-center gap-2 text-xs font-medium text-ink/60" aria-label="Breadcrumb">
            <a class="inline-flex items-center gap-1 hover:text-brand" href="{{ route('home') }}"><i data-lucide="home" class="h-3.5 w-3.5"></i>{{ __('site.home') }}</a>
            <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-ink/35"></i>
            <span class="text-ink/85">{{ __('site.search_heading') }}</span>
        </nav>

        <div class="grid gap-8 lg:grid-cols-[1fr_22rem] lg:items-start">
            <div class="min-w-0">
                <div class="flex flex-wrap items-end justify-between gap-4 rounded-none border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-brand">{{ __('site.latest') }}</p>
                        <h1 class="fluid-h1 mt-1 font-serif font-bold text-navy">{{ __('site.search_heading') }}</h1>
                        @if ($query !== '')
                            <p class="mt-1 text-sm text-ink/65">Results for "<strong class="text-navy">{{ $query }}</strong>"</p>
                        @endif
                    </div>
                    <form action="{{ route('search') }}" method="get" class="flex w-full flex-wrap gap-2 sm:w-auto sm:flex-nowrap">
                        <input class="field min-w-0 flex-1 !rounded-none sm:w-64" type="search" name="q" value="{{ $query }}" placeholder="{{ __('site.search_placeholder') }}...">
                        <select name="sort" onchange="this.form.submit()" aria-label="Sort results" class="rounded-none border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-navy focus:border-brand focus:outline-none">
                            <option value="latest" @selected(($sort ?? 'latest') === 'latest')>Newest</option>
                            <option value="popular" @selected(($sort ?? 'latest') === 'popular')>Most viewed</option>
                        </select>
                        <button class="shrink-0 rounded-none bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-navy" type="submit">{{ __('site.search_button') }}</button>
                    </form>
                </div>

                @if ($results->isEmpty())
                    <div class="mt-6 rounded-none border border-dashed border-navy/20 bg-white p-10 text-center">
                        <i data-lucide="search-x" class="mx-auto h-10 w-10 text-navy/30"></i>
                        <p class="mt-3 text-sm font-medium text-ink/70">{{ __('site.no_search_results') }}</p>
                    </div>
                @else
                    <div class="article-grid mt-6">
                        @foreach ($results as $item)
                            @php $tr = $item['translation']; $post = $item['post']; @endphp
                            <article class="card-lift flex flex-col overflow-hidden rounded-none border border-slate-200 bg-white shadow-sm">
                                <a href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}" class="relative block aspect-video overflow-hidden bg-navy">
                                    @if ($post->featuredMedia)
                                        <img class="h-full w-full object-cover transition duration-300 hover:scale-105" src="{{ $post->featuredMedia->url() }}" alt="{{ $tr->featured_image_alt ?: $tr->title }}" loading="lazy">
                                    @endif
                                    @if ($post->category)
                                        <span class="absolute left-3 top-3 rounded-none bg-brand px-2.5 py-0.5 text-[10px] font-bold uppercase text-white shadow">{{ $post->category->displayName($currentLocale) }}</span>
                                    @endif
                                </a>
                                <div class="flex flex-1 flex-col p-4">
                                    @if ($item['is_fallback'])
                                        <span class="mb-1.5 w-fit rounded-none bg-paper px-2 py-0.5 text-[10px] font-semibold text-navy">{{ config("gyanorbit.locales.{$tr->locale}.native", $tr->locale) }}</span>
                                    @endif
                                    <h2 class="font-serif text-xl font-bold leading-snug text-navy">
                                        <a class="hover:text-brand" href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}">{{ $tr->title }}</a>
                                    </h2>
                                    @if ($tr->excerpt)
                                        <p class="mt-2 line-clamp-2 text-xs leading-5 text-ink/65">{{ $tr->excerpt }}</p>
                                    @endif
                                    <div class="mt-auto flex items-center justify-between gap-2 border-t border-slate-100 pt-3 text-[11px] text-ink/55">
                                        <span>{{ $post->author?->name ?? 'GyanOrbit' }}</span>
                                        <a class="font-semibold text-brand hover:text-navy" href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}">{{ __('site.read_article') }} &rarr;</a>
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
