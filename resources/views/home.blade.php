@extends('layouts.public')

@section('title', ($siteName ?? 'GyanOrbit').' — '.($tagline ?? 'Explore Knowledge. Discover More.'))
@section('description', $description ?? '')

@section('seo')
    <link rel="canonical" href="{{ url('/') }}">
    <meta property="og:site_name" content="{{ $siteName ?? 'GyanOrbit' }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $siteName ?? 'GyanOrbit' }} — {{ $tagline ?? '' }}">
    <meta property="og:description" content="{{ $description ?? '' }}">
    <meta property="og:url" content="{{ url('/') }}">
    <meta name="twitter:card" content="summary">
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $siteName ?? 'GyanOrbit',
        'url' => url('/'),
        'description' => $description ?? '',
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('content')
    @php
        $categoryIcons = [
            'technology-ai' => ['cpu', 'text-sky-600 bg-sky-50'],
            'education-career' => ['graduation-cap', 'text-navy bg-navy/10'],
            'finance-banking' => ['landmark', 'text-amber-600 bg-amber-50'],
            'internet-digital-guides' => ['globe', 'text-blue-600 bg-blue-50'],
            'lifestyle-general-knowledge' => ['heart', 'text-rose-500 bg-rose-50'],
        ];
    @endphp

    {{-- Editorial Hero Banner --}}
    <section class="hero-grid relative overflow-hidden bg-gradient-to-br from-navy-deep via-navy to-[#1D3B66] text-white">
        <div class="mx-auto grid w-full max-w-[1600px] gap-6 px-4 py-8 sm:px-6 sm:py-16 lg:grid-cols-12 lg:items-center lg:gap-8 lg:px-10 lg:py-20 xl:px-12">
            <div class="min-w-0 w-full lg:col-span-7">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-brand backdrop-blur sm:px-3.5 sm:text-xs">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand"></span>
                    {{ __('site.knowledge_platform') }}
                </span>
                <h1 class="mt-3 font-serif text-[1.85rem] font-bold leading-[1.1] tracking-tight sm:mt-4 sm:text-5xl xl:text-[3.5rem]">
                    @if ($tagline === 'Explore Knowledge. Discover More.')
                        <span class="block">Explore Knowledge.</span>
                        <span class="block text-brand">Discover More.</span>
                    @else
                        {{ $tagline }}
                    @endif
                </h1>
                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/80 sm:mt-4 sm:text-lg">
                    {{ $description }}
                </p>

                <form action="{{ route('search') }}" method="get" class="mt-5 flex w-full max-w-xl items-center overflow-hidden rounded-full bg-white p-1 shadow-xl sm:mt-7 sm:p-1.5">
                    <div class="relative min-w-0 flex-1">
                        <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink/45"></i>
                        <input class="field !rounded-full !border-0 !py-2.5 !pl-10 !pr-2 !text-sm !text-ink !shadow-none sm:!py-3 sm:!pl-11" type="search" name="q" placeholder="{{ __('site.search_placeholder') }}...">
                    </div>
                    <button class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-full bg-brand px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-navy sm:px-6 sm:py-3 sm:text-sm" type="submit">
                        <span>{{ __('site.search_button') }}</span>
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5 sm:h-4 sm:w-4"></i>
                    </button>
                </form>

                @if ($categories->isNotEmpty())
                    <div class="no-scrollbar mt-4 flex w-full max-w-full items-center gap-2 overflow-x-auto pb-1 sm:mt-5 sm:flex-wrap sm:overflow-visible">
                        @foreach ($categories->take(5) as $cat)
                            <a href="{{ route('category.show', $cat->slug) }}" class="shrink-0 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-medium text-white/90 transition hover:border-brand hover:bg-brand hover:text-white">
                                {{ $cat->displayName($currentLocale) }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            @if ($popular->isNotEmpty())
                <div class="hidden lg:col-span-5 lg:block">
                    <div class="rounded-3xl border border-white/15 bg-white/10 p-4 shadow-2xl backdrop-blur-md">
                        <div class="mb-3 flex items-center justify-between px-1">
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-[0.14em] text-brand">
                                <i data-lucide="flame" class="h-4 w-4"></i>
                                Trending Now
                            </span>
                            <a href="{{ route('search') }}" class="text-xs font-semibold text-white/70 transition hover:text-white">See all &rarr;</a>
                        </div>
                        <div class="grid gap-2.5">
                            @foreach ($popular->take(3) as $idx => $heroPick)
                                @php
                                    $heroTr = $heroPick['translation'];
                                    $heroPost = $heroPick['post'];
                                    $heroRead = max(1, (int) ceil(str_word_count(strip_tags($heroTr->content ?? '')) / 200));
                                @endphp
                                <a href="{{ route('article.show', ['locale' => strtolower($heroTr->locale), 'slug' => $heroTr->slug]) }}" class="group flex items-center gap-3 rounded-2xl border border-white/10 bg-navy-deep/55 p-2.5 transition hover:border-brand/60 hover:bg-navy-deep/80">
                                    <div class="h-16 w-24 shrink-0 overflow-hidden rounded-xl bg-white/10">
                                        @if ($heroPost->featuredMedia)
                                            <img class="h-full w-full object-cover transition duration-300 group-hover:scale-105" src="{{ $heroPost->featuredMedia->url() }}" alt="{{ $heroTr->featured_image_alt ?: $heroTr->title }}">
                                        @endif
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="line-clamp-2 font-serif text-sm font-semibold leading-snug text-white group-hover:text-brand">{{ $heroTr->title }}</p>
                                        <p class="mt-1 flex items-center gap-2 text-[11px] text-white/60">
                                            <span>#{{ $idx + 1 }}</span>
                                            <span>· {{ $heroRead }} min read</span>
                                        </p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Mobile App-Style 5-Icon Single-Row Category Strip --}}
    @if ($categories->isNotEmpty())
        <section class="relative z-10 mx-auto -mt-4 px-3 sm:hidden">
            <div class="grid grid-cols-5 gap-1.5">
                @foreach ($categories->take(5) as $category)
                    @php
                        $catTr = $category->translation($currentLocale);
                        $shortName = \Illuminate\Support\Str::limit(\Illuminate\Support\Str::before($catTr?->name ?? $category->slug, '&'), 11, '');
                        [$icon, $tone] = $categoryIcons[$category->slug] ?? ['folder', 'text-brand bg-brand/10'];
                    @endphp
                    <a href="{{ route('category.show', $category->slug) }}" class="flex flex-col items-center rounded-xl border border-slate-200 bg-white px-1 py-2.5 text-center shadow-sm active:scale-95">
                        <span class="grid h-8 w-8 place-items-center rounded-lg {{ $tone }}">
                            <i data-lucide="{{ $icon }}" class="h-4 w-4"></i>
                        </span>
                        <span class="mt-1.5 line-clamp-2 text-[10px] font-bold leading-tight text-navy">{{ trim($shortName) }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Overlapping 5-Category Quick Strip (Tablet/Desktop) --}}
    @if ($categories->isNotEmpty())
        <section class="relative z-10 mx-auto -mt-5 hidden max-w-[1600px] px-4 sm:-mt-7 sm:block sm:px-6 lg:px-10 xl:px-12">
            <div class="grid divide-y divide-slate-100 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-5 lg:divide-x">
                @foreach ($categories->take(5) as $category)
                    @php
                        $catTr = $category->translation($currentLocale);
                        [$icon, $tone] = $categoryIcons[$category->slug] ?? ['folder', 'text-brand bg-brand/10'];
                    @endphp
                    <a href="{{ route('category.show', $category->slug) }}" class="group flex flex-col items-center p-4 text-center transition hover:bg-paper/70 lg:p-5">
                        <span class="grid h-10 w-10 place-items-center rounded-xl {{ $tone }} transition group-hover:scale-110 lg:h-11 lg:w-11">
                            <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
                        </span>
                        <h3 class="mt-2.5 text-sm font-bold text-navy group-hover:text-brand">{{ $catTr?->name ?? $category->slug }}</h3>
                        <p class="mt-1 text-xs font-semibold text-brand">&rarr; {{ __('site.read_article') }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <div class="mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-10 xl:px-12">
        @include('partials.public.ad-slot', ['placement' => 'homepage_top'])
    </div>

    {{-- Main Magazine Grid + Sticky Sidebar --}}
    <div class="mx-auto grid max-w-[1600px] gap-8 px-4 pt-10 sm:px-6 lg:grid-cols-[1fr_22rem] lg:items-start lg:px-10 xl:px-12">
        {{-- LEFT MAIN CONTENT --}}
        <div class="min-w-0 grid gap-12">
            {{-- Featured Articles --}}
            @if ($featured->isNotEmpty())
                @php
                    $lead = $featured->first();
                    $sideFeatured = $featured->slice(1);
                    $leadTr = $lead['translation'];
                    $leadPost = $lead['post'];
                @endphp
                <section>
                    <div class="mb-5 flex items-center justify-between gap-4 border-b border-navy/10 pb-3">
                        <div class="flex items-center gap-2.5">
                            <span class="h-6 w-1.5 rounded-full bg-brand"></span>
                            <h2 class="font-serif text-3xl font-bold text-navy">{{ __('site.featured') }}</h2>
                        </div>
                        <a href="{{ route('search') }}" class="text-sm font-semibold text-brand hover:text-navy">View All &rarr;</a>
                    </div>

                    {{-- Mobile Dark Navy Featured Spotlight Card --}}
                    <a href="{{ route('article.show', ['locale' => strtolower($leadTr->locale), 'slug' => $leadTr->slug]) }}" class="relative flex items-center gap-3 overflow-hidden rounded-2xl bg-gradient-to-br from-navy-deep to-navy p-3 text-white shadow-md sm:hidden">
                        <div class="h-24 w-28 shrink-0 overflow-hidden rounded-xl bg-white/10">
                            @if ($leadPost->featuredMedia)
                                <img class="h-full w-full object-cover" src="{{ $leadPost->featuredMedia->url() }}" alt="{{ $leadTr->featured_image_alt ?: $leadTr->title }}">
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            @if ($leadPost->category)
                                <span class="inline-block rounded-full bg-brand px-2 py-0.5 text-[9px] font-bold uppercase tracking-wide text-white">{{ \Illuminate\Support\Str::before($leadPost->category->displayName($currentLocale), ' ') }}</span>
                            @endif
                            <h3 class="mt-1 line-clamp-3 font-serif text-sm font-bold leading-snug text-white">{{ $leadTr->title }}</h3>
                            <p class="mt-1 text-[10px] text-white/65">{{ $leadPost->author?->name ?? 'GyanOrbit' }} @if($leadTr->published_at) · {{ $leadTr->published_at->format('M d') }} @endif</p>
                        </div>
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-white text-navy">
                            <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                        </span>
                    </a>

                    <div class="hidden gap-5 sm:grid {{ $sideFeatured->isNotEmpty() ? 'xl:grid-cols-12' : '' }}">
                        <article class="card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm {{ $sideFeatured->isNotEmpty() ? 'xl:col-span-7' : '' }}">
                            <a href="{{ route('article.show', ['locale' => strtolower($leadTr->locale), 'slug' => $leadTr->slug]) }}" class="relative block aspect-[16/10] overflow-hidden bg-navy">
                                @if ($leadPost->featuredMedia)
                                    <img class="h-full w-full object-cover transition duration-300 hover:scale-105" src="{{ $leadPost->featuredMedia->url() }}" alt="{{ $leadTr->featured_image_alt ?: $leadTr->title }}" loading="lazy">
                                @endif
                                @if ($leadPost->category)
                                    <span class="absolute left-3.5 top-3.5 rounded-full bg-brand px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-white shadow">{{ $leadPost->category->displayName($currentLocale) }}</span>
                                @endif
                            </a>
                            <div class="flex flex-1 flex-col p-5 sm:p-6">
                                <h3 class="font-serif text-2xl font-bold leading-snug text-navy sm:text-3xl">
                                    <a class="hover:text-brand" href="{{ route('article.show', ['locale' => strtolower($leadTr->locale), 'slug' => $leadTr->slug]) }}">{{ $leadTr->title }}</a>
                                </h3>
                                @if ($leadTr->excerpt)
                                    <p class="mt-2.5 line-clamp-2 text-sm leading-6 text-ink/70">{{ $leadTr->excerpt }}</p>
                                @endif
                                <div class="mt-auto flex items-center justify-between gap-3 border-t border-slate-100 pt-4 mt-4 text-xs text-ink/55">
                                    <span class="inline-flex items-center gap-2 font-medium text-navy/80">
                                        <span class="grid h-6 w-6 place-items-center rounded-full bg-navy/10 text-[10px] font-bold text-navy">{{ strtoupper(substr($leadPost->author?->name ?? 'G', 0, 1)) }}</span>
                                        {{ $leadPost->author?->name ?? 'GyanOrbit' }}
                                        @if ($leadTr->published_at)
                                            <span>· {{ $leadTr->published_at->format('d M Y') }}</span>
                                        @endif
                                    </span>
                                    <a href="{{ route('article.show', ['locale' => strtolower($leadTr->locale), 'slug' => $leadTr->slug]) }}" class="grid h-8 w-8 place-items-center rounded-full bg-brand/10 text-brand transition hover:bg-brand hover:text-white" aria-label="{{ __('site.read_article') }}">
                                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                    </a>
                                </div>
                            </div>
                        </article>

                        @if ($sideFeatured->isNotEmpty())
                            <div class="grid gap-5 xl:col-span-5">
                                @foreach ($sideFeatured as $item)
                                    @php $tr = $item['translation']; $post = $item['post']; @endphp
                                    <article class="card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm sm:flex-row">
                                        <a href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}" class="relative block aspect-[16/10] shrink-0 overflow-hidden bg-navy sm:aspect-auto sm:h-40 sm:w-48">
                                            @if ($post->featuredMedia)
                                                <img class="h-full w-full object-cover transition duration-300 hover:scale-105" src="{{ $post->featuredMedia->url() }}" alt="{{ $tr->featured_image_alt ?: $tr->title }}" loading="lazy">
                                            @endif
                                            @if ($post->category)
                                                <span class="absolute left-2 top-2 rounded-full bg-brand px-2 py-0.5 text-[10px] font-bold uppercase text-white">{{ \Illuminate\Support\Str::before($post->category->displayName($currentLocale), ' ') }}</span>
                                            @endif
                                        </a>
                                        <div class="flex flex-1 flex-col justify-between p-4">
                                            <h3 class="line-clamp-3 font-serif text-lg font-bold leading-snug text-navy">
                                                <a class="hover:text-brand" href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}">{{ $tr->title }}</a>
                                            </h3>
                                            <p class="pt-2 text-xs text-ink/55">{{ $post->author?->name ?? 'GyanOrbit' }} @if($tr->published_at) · {{ $tr->published_at->format('d M') }} @endif</p>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </section>
            @endif

            {{-- Latest Articles --}}
            <section>
                <div class="mb-5 flex items-center justify-between gap-4 border-b border-navy/10 pb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="h-6 w-1.5 rounded-full bg-brand"></span>
                        <h2 class="font-serif text-3xl font-bold text-navy">{{ __('site.latest_articles') }}</h2>
                    </div>
                    <a href="{{ route('search') }}" class="text-sm font-semibold text-brand hover:text-navy">View All &rarr;</a>
                </div>

                @if ($latest->isEmpty())
                    <p class="rounded-2xl border border-dashed border-navy/20 bg-white p-8 text-center text-sm text-ink/65">{{ __('site.no_articles') }}</p>
                @else
                    {{-- Mobile Compact Horizontal News Rows --}}
                    <div class="grid gap-2.5 sm:hidden">
                        @foreach ($latest as $item)
                            @php $tr = $item['translation']; $post = $item['post']; @endphp
                            <a href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}" class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-2.5 shadow-sm active:bg-paper">
                                <div class="h-16 w-20 shrink-0 overflow-hidden rounded-xl bg-navy">
                                    @if ($post->featuredMedia)
                                        <img class="h-full w-full object-cover" src="{{ $post->featuredMedia->url() }}" alt="{{ $tr->featured_image_alt ?: $tr->title }}" loading="lazy">
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    @if ($post->category)
                                        <span class="inline-block rounded-full bg-brand/15 px-2 py-0.5 text-[9px] font-bold uppercase text-brand">{{ \Illuminate\Support\Str::before($post->category->displayName($currentLocale), ' ') }}</span>
                                    @endif
                                    <h3 class="mt-0.5 line-clamp-2 font-serif text-sm font-bold leading-snug text-navy">{{ $tr->title }}</h3>
                                    @if ($tr->published_at)
                                        <p class="mt-0.5 text-[10px] text-ink/50">{{ $tr->published_at->format('M d, Y') }}</p>
                                    @endif
                                </div>
                                <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full border border-slate-200 text-navy">
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                </span>
                            </a>
                        @endforeach
                    </div>

                    <div class="hidden gap-5 sm:grid sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($latest as $item)
                            @php $tr = $item['translation']; $post = $item['post']; @endphp
                            <article class="card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                                <a href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}" class="relative block aspect-video overflow-hidden bg-navy">
                                    @if ($post->featuredMedia)
                                        <img class="h-full w-full object-cover transition duration-300 hover:scale-105" src="{{ $post->featuredMedia->url() }}" alt="{{ $tr->featured_image_alt ?: $tr->title }}" loading="lazy">
                                    @endif
                                    @if ($post->category)
                                        <span class="absolute left-3 top-3 rounded-full bg-brand px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-white shadow">{{ $post->category->displayName($currentLocale) }}</span>
                                    @endif
                                </a>
                                <div class="flex flex-1 flex-col p-4">
                                    @if ($item['is_fallback'])
                                        <span class="mb-1.5 w-fit rounded-full bg-paper px-2 py-0.5 text-[10px] font-semibold text-navy">{{ config("gyanorbit.locales.{$tr->locale}.native", $tr->locale) }}</span>
                                    @endif
                                    <h3 class="font-serif text-xl font-bold leading-snug text-navy">
                                        <a class="hover:text-brand" href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}">{{ $tr->title }}</a>
                                    </h3>
                                    @if ($tr->excerpt)
                                        <p class="mt-2 line-clamp-2 text-xs leading-5 text-ink/65">{{ $tr->excerpt }}</p>
                                    @endif
                                    <div class="mt-auto flex items-center justify-between gap-2 border-t border-slate-100 pt-3 mt-3 text-[11px] text-ink/55">
                                        <span class="truncate">{{ $post->author?->name ?? 'GyanOrbit' }}</span>
                                        @if ($tr->published_at)
                                            <span class="shrink-0">{{ $tr->published_at->format('M d, Y') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        {{-- RIGHT STICKY SIDEBAR (Matches Featured + Latest height cleanly) --}}
        <aside class="grid gap-6 lg:sticky lg:top-20">
            {{-- Popular Articles Ranked Widget --}}
            @if ($popular->isNotEmpty())
                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center gap-2 bg-navy px-5 py-3.5 text-white">
                        <i data-lucide="star" class="h-4 w-4 text-brand"></i>
                        <h2 class="font-serif text-lg font-semibold">{{ __('site.popular_articles') }}</h2>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @foreach ($popular as $index => $item)
                            @php $tr = $item['translation']; $post = $item['post']; @endphp
                            <a href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}" class="group flex items-center gap-3 p-3.5 transition hover:bg-paper">
                                <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-brand text-[11px] font-bold text-white">{{ $index + 1 }}</span>
                                @if ($post->featuredMedia)
                                    <img class="h-12 w-16 shrink-0 rounded-lg object-cover" src="{{ $post->featuredMedia->url() }}" alt="{{ $tr->featured_image_alt ?: $tr->title }}" loading="lazy">
                                @endif
                                <p class="line-clamp-2 text-xs font-semibold leading-snug text-navy group-hover:text-brand">{{ $tr->title }}</p>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Orange Newsletter Card --}}
            <section class="rounded-2xl bg-gradient-to-br from-brand to-brand-dark p-6 text-white shadow-card">
                <div class="flex items-start gap-3">
                    <i data-lucide="send" class="mt-0.5 h-8 w-8 shrink-0 text-white/90"></i>
                    <div>
                        <h2 class="font-serif text-2xl font-bold leading-tight">Subscribe to Our Newsletter</h2>
                        <p class="mt-1.5 text-xs leading-relaxed text-white/85">Get the latest articles and updates delivered directly to your inbox.</p>
                    </div>
                </div>
                <form action="{{ route('newsletter.subscribe') }}" method="post" class="mt-5 grid gap-2.5">
                    @csrf
                    <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <input class="field !rounded-full !border-0 !py-2.5 !px-4 !text-sm !text-ink shadow-sm" type="email" name="email" placeholder="Enter your email address" required>
                    <button class="w-full rounded-full bg-navy py-2.5 text-sm font-semibold text-white transition hover:bg-navy-deep" type="submit">Subscribe &rarr;</button>
                </form>
                @if (session('newsletter_status'))
                    <p class="mt-3 text-xs font-medium text-white">{{ session('newsletter_status') }}</p>
                @endif
            </section>

            {{-- Popular Tags Cloud --}}
            @if (isset($popularTags) && $popularTags->isNotEmpty())
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="mb-3 flex items-center gap-2">
                        <i data-lucide="hash" class="h-4 w-4 text-brand"></i>
                        <h2 class="font-serif text-lg font-bold text-navy">Popular Topics</h2>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($popularTags as $tag)
                            <a href="{{ route('tag.show', $tag->slug) }}" class="rounded-full border border-slate-200 bg-paper px-3 py-1 text-xs font-semibold text-navy transition hover:border-brand hover:bg-brand hover:text-white">
                                #{{ $tag->displayName($currentLocale) }}
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- About GyanOrbit Card --}}
            <section class="overflow-hidden rounded-2xl bg-gradient-to-br from-navy-deep to-navy p-6 text-white shadow-sm">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-serif text-xl font-bold">About {{ $siteName ?? 'GyanOrbit' }}</h2>
                    <i data-lucide="lightbulb" class="h-6 w-6 text-brand"></i>
                </div>
                <p class="mt-2.5 text-xs leading-relaxed text-white/80">{{ $description }}</p>
                <a href="{{ route('page.show', 'about-us') }}" class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-brand px-4 py-2 text-xs font-semibold text-white transition hover:bg-white hover:text-navy">
                    Learn More &rarr;
                </a>
            </section>

            @include('partials.public.ad-slot', ['placement' => 'sidebar'])
        </aside>
    </div>

    <div class="mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-10 xl:px-12">
        @include('partials.public.ad-slot', ['placement' => 'homepage_between'])
    </div>

    {{-- Full-Width Editor's Picks With Thumbnails --}}
    @if ($editorsPicks->isNotEmpty())
        <section class="mx-auto max-w-[1600px] px-4 pt-12 sm:px-6 lg:px-10 xl:px-12">
            <div class="mb-5 flex items-center justify-between gap-4 border-b border-navy/10 pb-3">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="award" class="h-5 w-5 text-brand"></i>
                    <h2 class="font-serif text-3xl font-bold text-navy">{{ __('site.editors_picks') }}</h2>
                </div>
                <a href="{{ route('search') }}" class="text-sm font-semibold text-brand hover:text-navy">View All &rarr;</a>
            </div>
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($editorsPicks as $item)
                    @php $tr = $item['translation']; $post = $item['post']; @endphp
                    <a href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}" class="card-lift group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="h-24 w-28 shrink-0 overflow-hidden rounded-xl bg-navy">
                            @if ($post->featuredMedia)
                                <img class="h-full w-full object-cover transition duration-300 group-hover:scale-105" src="{{ $post->featuredMedia->url() }}" alt="{{ $tr->featured_image_alt ?: $tr->title }}" loading="lazy">
                            @endif
                        </div>
                        <div class="min-w-0">
                            @if ($post->category)
                                <span class="text-[10px] font-bold uppercase tracking-wide text-brand">{{ $post->category->displayName($currentLocale) }}</span>
                            @endif
                            <h3 class="mt-1 line-clamp-2 font-serif text-lg font-bold leading-snug text-navy group-hover:text-brand">{{ $tr->title }}</h3>
                            @if ($tr->published_at)
                                <p class="mt-1.5 text-[11px] text-ink/50">{{ $tr->published_at->format('M d, Y') }}</p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Editorial Trust Strip --}}
    <section class="mx-auto max-w-[1600px] px-4 pt-12 sm:px-6 lg:px-10 xl:px-12">
        <div class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:grid-cols-3">
            <div class="flex items-start gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand/10 text-brand">
                    <i data-lucide="book-open-check" class="h-5 w-5"></i>
                </span>
                <div>
                    <h3 class="text-sm font-bold text-navy">Original &amp; Practical Guides</h3>
                    <p class="mt-0.5 text-xs leading-relaxed text-ink/65">Actionable articles written clearly without fluff.</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-navy/10 text-navy">
                    <i data-lucide="languages" class="h-5 w-5"></i>
                </span>
                <div>
                    <h3 class="text-sm font-bold text-navy">English, हिन्दी &amp; Hinglish</h3>
                    <p class="mt-0.5 text-xs leading-relaxed text-ink/65">Switch languages anytime from the top bar.</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-emerald-100 text-emerald-700">
                    <i data-lucide="shield-check" class="h-5 w-5"></i>
                </span>
                <div>
                    <h3 class="text-sm font-bold text-navy">Reviewed Before Publishing</h3>
                    <p class="mt-0.5 text-xs leading-relaxed text-ink/65">Every guide goes through an editorial workflow.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Bottom Categories Grid (with descriptions & counts — hidden on mobile? No, kept as crisp 2-col) --}}
    @if ($categories->isNotEmpty())
        <section id="categories" class="mx-auto max-w-[1600px] px-4 pt-12 sm:px-6 lg:px-10 xl:px-12">
            <div class="mb-5 flex items-center justify-between gap-4 border-b border-navy/10 pb-3">
                <div class="flex items-center gap-2.5">
                    <span class="h-6 w-1.5 rounded-full bg-brand"></span>
                    <h2 class="font-serif text-3xl font-bold text-navy">{{ __('site.browse_categories') }}</h2>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-5">
                @foreach ($categories as $category)
                    @php
                        $catTr = $category->translation($currentLocale);
                        [$icon, $tone] = $categoryIcons[$category->slug] ?? ['folder', 'text-brand bg-brand/10'];
                    @endphp
                    <a href="{{ route('category.show', $category->slug) }}" class="card-lift flex flex-col items-start rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                        <div class="flex w-full items-center justify-between gap-2">
                            <span class="grid h-10 w-10 place-items-center rounded-xl {{ $tone }}">
                                <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
                            </span>
                            <span class="rounded-full bg-paper px-2.5 py-0.5 text-[10px] font-bold text-navy sm:text-[11px]">{{ $category->posts_count }} {{ \Illuminate\Support\Str::plural('article', $category->posts_count) }}</span>
                        </div>
                        <h3 class="mt-3 text-sm font-bold leading-snug text-navy">{{ $catTr?->name ?? $category->slug }}</h3>
                        @if ($catTr?->description)
                            <p class="mt-1 hidden line-clamp-2 text-xs leading-relaxed text-ink/60 sm:block">{{ $catTr->description }}</p>
                        @endif
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection
