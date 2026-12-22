@extends('layouts.public')

@section('title', $heading.' — GyanOrbit')
@section('description', $description ?? '')

@section('content')
    <section class="mx-auto max-w-[1600px] px-4 py-8 sm:px-6 lg:px-10 xl:px-12">
        <nav class="mb-5 flex items-center gap-2 text-xs font-medium text-ink/60" aria-label="Breadcrumb">
            <a class="inline-flex items-center gap-1 hover:text-brand" href="{{ route('home') }}"><i data-lucide="home" class="h-3.5 w-3.5"></i>{{ __('site.home') }}</a>
            <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-ink/35"></i>
            <span class="text-ink/85">{{ $heading }}</span>
        </nav>

        <div class="grid gap-8 lg:grid-cols-[1fr_22rem] lg:items-start">
            <div class="min-w-0">
                <header class="hero-grid overflow-hidden rounded-2xl bg-gradient-to-br from-navy-deep to-navy p-6 text-white shadow-sm sm:p-8">
                    <span class="inline-block rounded-full bg-brand px-3 py-0.5 text-[11px] font-bold uppercase tracking-wide text-white">{{ __('site.categories') }}</span>
                    <h1 class="mt-3 font-serif text-3xl font-bold sm:text-4xl">{{ $heading }}</h1>
                    @if ($description)
                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-white/80 sm:text-base">{{ $description }}</p>
                    @endif
                </header>

                @if ($items->isEmpty())
                    <div class="mt-6 rounded-2xl border border-dashed border-navy/20 bg-white p-10 text-center">
                        <i data-lucide="book-open" class="mx-auto h-10 w-10 text-navy/30"></i>
                        <p class="mt-3 text-sm font-medium text-ink/70">{{ __('site.no_articles') }}</p>
                    </div>
                @else
                    <div class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($items as $item)
                            @php $tr = $item['translation']; $post = $item['post']; @endphp
                            <article class="card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                                <a href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}" class="relative block aspect-video overflow-hidden bg-navy">
                                    @if ($post->featuredMedia)
                                        <img class="h-full w-full object-cover transition duration-300 hover:scale-105" src="{{ $post->featuredMedia->url() }}" alt="{{ $tr->featured_image_alt ?: $tr->title }}" loading="lazy">
                                    @endif
                                    @if ($item['is_fallback'])
                                        <span class="absolute left-3 top-3 rounded-full bg-white/95 px-2.5 py-0.5 text-[10px] font-semibold text-navy">{{ config("gyanorbit.locales.{$tr->locale}.native", $tr->locale) }}</span>
                                    @endif
                                </a>
                                <div class="flex flex-1 flex-col p-4">
                                    <h2 class="font-serif text-xl font-bold leading-snug text-navy">
                                        <a class="hover:text-brand" href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}">{{ $tr->title }}</a>
                                    </h2>
                                    @if ($tr->excerpt)
                                        <p class="mt-2 line-clamp-2 text-xs leading-5 text-ink/65">{{ $tr->excerpt }}</p>
                                    @endif
                                    <div class="mt-auto flex items-center justify-between gap-2 border-t border-slate-100 pt-3 mt-3 text-[11px] text-ink/55">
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
