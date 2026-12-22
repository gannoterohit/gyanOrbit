@extends('layouts.public')

@section('title', $author->name.' — GyanOrbit')

@section('content')
    <section class="mx-auto max-w-[1600px] px-4 py-8 sm:px-6 lg:px-10 xl:px-12">
        <nav class="mb-5 flex items-center gap-2 text-xs font-medium text-ink/60" aria-label="Breadcrumb">
            <a class="inline-flex items-center gap-1 hover:text-brand" href="{{ route('home') }}"><i data-lucide="home" class="h-3.5 w-3.5"></i>{{ __('site.home') }}</a>
            <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-ink/35"></i>
            <span class="text-ink/85">{{ $author->name }}</span>
        </nav>

        <div class="grid gap-8 lg:grid-cols-[1fr_22rem] lg:items-start">
            <div class="min-w-0">
                <header class="flex flex-col gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:p-8">
                    <span class="grid h-20 w-20 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-navy to-brand text-3xl font-bold text-white shadow">{{ strtoupper(substr($author->name, 0, 1)) }}</span>
                    <div>
                        <span class="rounded-full bg-brand/10 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wide text-brand">{{ __('site.by') }}</span>
                        <h1 class="mt-2 font-serif text-3xl font-bold text-navy sm:text-4xl">{{ $author->name }}</h1>
                        @if ($author->job_title)
                            <p class="mt-0.5 text-sm font-semibold text-ink/65">{{ $author->job_title }}</p>
                        @endif
                        @if ($author->bio)
                            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-ink/75">{{ $author->bio }}</p>
                        @endif
                    </div>
                </header>

                <div class="mt-8 mb-5 flex items-center gap-2.5 border-b border-navy/10 pb-3">
                    <span class="h-6 w-1.5 rounded-full bg-brand"></span>
                    <h2 class="font-serif text-2xl font-bold text-navy">{{ __('site.latest_articles') }}</h2>
                </div>

                @if ($items->isEmpty())
                    <p class="rounded-2xl border border-dashed border-navy/20 bg-white p-8 text-center text-sm text-ink/65">{{ __('site.no_articles') }}</p>
                @else
                    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($items as $item)
                            @php $tr = $item['translation']; $post = $item['post']; @endphp
                            <article class="card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                                <a href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}" class="relative block aspect-video overflow-hidden bg-navy">
                                    @if ($post->featuredMedia)
                                        <img class="h-full w-full object-cover" src="{{ $post->featuredMedia->url() }}" alt="{{ $tr->featured_image_alt ?: $tr->title }}" loading="lazy">
                                    @endif
                                    @if ($post->category)
                                        <span class="absolute left-3 top-3 rounded-full bg-brand px-2.5 py-0.5 text-[10px] font-bold uppercase text-white">{{ $post->category->displayName($currentLocale) }}</span>
                                    @endif
                                </a>
                                <div class="flex flex-1 flex-col p-4">
                                    <h3 class="font-serif text-xl font-bold leading-snug text-navy">
                                        <a class="hover:text-brand" href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}">{{ $tr->title }}</a>
                                    </h3>
                                    @if ($tr->excerpt)
                                        <p class="mt-2 line-clamp-2 text-xs text-ink/65">{{ $tr->excerpt }}</p>
                                    @endif
                                    <a class="mt-auto pt-3 text-xs font-semibold text-brand hover:text-navy" href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}">{{ __('site.read_article') }} &rarr;</a>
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
