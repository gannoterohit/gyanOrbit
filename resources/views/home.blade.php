@extends('layouts.public')

@section('title', ($siteName ?? 'GyanOrbit').' — '.($tagline ?? 'Explore Knowledge. Discover More.'))
@section('description', $description ?? '')

@section('seo')
    @php
        $homeOgImage = asset(\App\Models\Setting::value('site_logo_icon', 'images/brand/gyanorbit-icon-512.png') ?: 'images/brand/gyanorbit-icon-512.png');
        $lcpLead = $featured->first() ?? $latest->first();
        $lcpPreloadUrl = $lcpLead ? $lcpLead['post']->featuredMedia?->url() : null;
        $socialSameAs = collect(['social_facebook', 'social_instagram', 'social_twitter', 'social_youtube', 'social_linkedin', 'social_telegram'])
            ->map(fn ($k) => trim((string) \App\Models\Setting::value($k, '')))
            ->filter(fn ($v) => $v !== '' && filter_var($v, FILTER_VALIDATE_URL))
            ->values()
            ->all();
        $orgSchema = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $siteName ?? 'GyanOrbit',
            'url' => url('/'),
            'logo' => $homeOgImage,
            'description' => $description ?? '',
            'sameAs' => ! empty($socialSameAs) ? $socialSameAs : null,
        ]);
        $webSiteSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $siteName ?? 'GyanOrbit',
            'url' => url('/'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => url('/search').'?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    @endphp
    <link rel="canonical" href="{{ url('/') }}">
    @if ($lcpPreloadUrl)
        <link rel="preload" as="image" href="{{ $lcpPreloadUrl }}" fetchpriority="high">
    @endif
    <meta property="og:site_name" content="{{ $siteName ?? 'GyanOrbit' }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $siteName ?? 'GyanOrbit' }} — {{ $tagline ?? '' }}">
    <meta property="og:description" content="{{ $description ?? '' }}">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ $homeOgImage }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:image" content="{{ $homeOgImage }}">
    <script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    <script type="application/ld+json">{!! json_encode($webSiteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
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
        $leadItem = $featured->first() ?? $latest->first();
        $topList = $popular->reject(fn ($item) => $leadItem && $item['post']->id === $leadItem['post']->id)->values()->take(4);
    @endphp

    {{-- BAND 1: Pure White Editorial Hero Spotlight --}}
    <section class="bg-white">
        <div class="go-container py-6 sm:py-8 lg:py-10">
            {{-- Minimal Masthead Tagline & Topic Bar --}}
            <div class="mb-5 flex flex-col gap-3 border-b border-slate-200 pb-4 xl:flex-row xl:items-end xl:justify-between xl:gap-6">
                <div class="min-w-0 shrink-0">
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#B85100]">{{ __('site.knowledge_platform') }}</p>
                    <h1 class="mt-1.5 font-serif text-3xl font-bold leading-tight tracking-tight text-navy sm:text-4xl xl:text-[2.5rem]">
                        {{ $currentLocale === 'hi' ? __('site.hero_tagline') : $tagline }}
                    </h1>
                </div>

                @if ($categories->isNotEmpty())
                    <div class="no-scrollbar flex min-w-0 items-center gap-2 overflow-x-auto pb-1 xl:justify-end">
                        @foreach ($categories as $cat)
                            @php
                                $shortCat = \Illuminate\Support\Str::before(\Illuminate\Support\Str::before($cat->displayName($currentLocale), ' &'), ' और ');
                            @endphp
                            <a href="{{ route('category.show', $cat->slug) }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-none border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-navy transition hover:border-brand hover:bg-brand hover:text-white">
                                <i data-lucide="{{ $categoryIcons[$cat->slug] ?? 'folder' }}" class="h-3.5 w-3.5"></i>
                                <span>{{ $shortCat }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Magazine Lead Story + Hairline Top Stories List --}}
            @if ($leadItem)
                @php
                    $leadTr = $leadItem['translation'];
                    $leadPost = $leadItem['post'];
                    $leadRead = \App\Support\ReadingTime::minutes($leadTr->content ?? '');
                @endphp
                <div class="grid gap-10 lg:grid-cols-12 lg:items-start">
                    {{-- Lead Article --}}
                    <article class="group min-w-0 lg:col-span-8">
                        <a href="{{ route('article.show', ['locale' => strtolower($leadTr->locale), 'slug' => $leadTr->slug]) }}" class="block overflow-hidden rounded-none bg-slate-100">
                            <div class="h-[240px] w-full overflow-hidden sm:h-[360px] lg:h-[420px]">
                                @if ($leadPost->featuredMedia)
                                    <img class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]" src="{{ $leadPost->featuredMedia->url() }}" alt="{{ $leadTr->featured_image_alt ?: $leadTr->title }}" width="960" height="540" fetchpriority="high" decoding="async">
                                @endif
                            </div>
                        </a>
                        <div class="mt-5">
                            <div class="flex flex-wrap items-center gap-3 text-xs">
                                @if ($leadPost->category)
                                    <a href="{{ route('category.show', $leadPost->category->slug) }}" class="font-bold uppercase tracking-[0.12em] text-[#B85100] hover:text-navy">{{ $leadPost->category->displayName($currentLocale) }}</a>
                                @endif
                                <span class="text-slate-400">•</span>
                                <span class="text-slate-600">{{ $leadRead }} min read</span>
                                @if ($leadTr->published_at)
                                    <span class="text-slate-400">•</span>
                                    <span class="text-slate-600">{{ $leadTr->published_at->format('M d, Y') }}</span>
                                @endif
                            </div>
                            <h2 class="mt-2.5 font-serif text-3xl font-bold leading-[1.15] tracking-tight text-navy transition group-hover:text-brand sm:text-4xl lg:text-[2.75rem]">
                                <a href="{{ route('article.show', ['locale' => strtolower($leadTr->locale), 'slug' => $leadTr->slug]) }}">{{ $leadTr->title }}</a>
                            </h2>
                            @if ($leadTr->excerpt)
                                <p class="mt-3 max-w-3xl text-base leading-relaxed text-slate-600 sm:text-lg">{{ $leadTr->excerpt }}</p>
                            @endif
                            <div class="mt-5 flex items-center gap-3 text-sm">
                                @include('partials.avatar', ['user' => $leadPost->author, 'class' => 'h-8 w-8 text-xs'])
                                <span class="font-semibold text-navy">{{ $leadPost->author?->name ?? 'GyanOrbit' }}</span>
                                <a href="{{ route('article.show', ['locale' => strtolower($leadTr->locale), 'slug' => $leadTr->slug]) }}" class="ml-auto inline-flex items-center gap-1.5 text-sm font-semibold text-[#B85100] transition hover:translate-x-0.5 hover:text-navy">
                                    {{ __('site.read_article') }}
                                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                </a>
                            </div>
                        </div>
                    </article>

                    {{-- Right Side: Clean Hairline Top Stories (No Box Soup!) --}}
                    <div class="min-w-0 lg:col-span-4 lg:border-l lg:border-slate-200 lg:pl-8">
                        <div class="mb-4 flex items-center justify-between">
                            <h2 class="flex items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-navy">
                                <span class="h-2 w-2 rounded-full bg-brand"></span>
                                {{ __('site.top_stories') }}
                            </h2>
                            <a href="{{ route('search') }}" class="text-xs font-semibold text-slate-600 transition hover:text-[#B85100]">{{ __('site.all') }} &rarr;</a>
                        </div>

                        <div class="divide-y divide-slate-200">
                            @foreach ($topList as $idx => $item)
                                @php
                                    $tr = $item['translation'];
                                    $post = $item['post'];
                                    $readMin = \App\Support\ReadingTime::minutes($tr->content ?? '');
                                @endphp
                                <article class="group py-5 first:pt-2">
                                    <a href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}" class="flex items-start gap-4">
                                        <span class="font-serif text-3xl font-bold leading-none text-slate-500 transition group-hover:text-[#B85100]">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                        <div class="min-w-0 flex-1">
                                            @if ($post->category)
                                                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#B85100]">{{ $post->category->displayName($currentLocale) }}</p>
                                            @endif
                                            <h3 class="mt-1 font-serif text-lg font-bold leading-snug text-navy transition group-hover:text-brand">{{ $tr->title }}</h3>
                                            <p class="mt-1.5 text-xs text-slate-600">{{ $readMin }} min read @if($tr->published_at) · {{ $tr->published_at->format('M d') }} @endif</p>
                                        </div>
                                        @if ($post->featuredMedia)
                                            <img class="h-16 w-20 shrink-0 rounded-none object-cover" src="{{ $post->featuredMedia->url() }}" alt="{{ $tr->featured_image_alt ?: $tr->title }}" width="80" height="64" loading="lazy" decoding="async">
                                        @endif
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <p class="rounded-none border border-dashed border-slate-300 bg-paper p-12 text-center text-sm text-slate-600">{{ __('site.no_articles') }}</p>
            @endif
        </div>
    </section>

    <div class="go-container">
        @include('partials.public.ad-slot', ['placement' => 'homepage_top'])
    </div>

    {{-- BAND 2: Soft Paper Surface — Latest Stories (Clean Borderless 3-Col Magazine Grid) --}}
    @if ($latest->isNotEmpty())
        <section class="border-y border-slate-200/80 bg-[#F5F6F8] py-12 sm:py-16">
            <div class="go-container">
                <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#B85100]">{{ __('site.fresh_from_desk') }}</p>
                        <h2 class="fluid-h2 mt-1 font-serif font-bold tracking-tight text-navy">{{ __('site.latest_articles') }}</h2>
                    </div>
                    <a href="{{ route('search') }}" class="inline-flex min-h-[40px] items-center gap-1.5 rounded-none border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-navy transition hover:border-brand hover:text-brand">
                        {{ __('site.explore_all_articles') }}
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </a>
                </div>

                <div class="article-grid">
                    @foreach ($latest as $item)
                        @php
                            $tr = $item['translation'];
                            $post = $item['post'];
                            $readMin = \App\Support\ReadingTime::minutes($tr->content ?? '');
                        @endphp
                        <article class="group flex flex-col">
                            <a href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}" class="block overflow-hidden rounded-none bg-slate-200">
                                <div class="aspect-[16/10] overflow-hidden">
                                    @if ($post->featuredMedia)
                                        <img class="h-full w-full object-cover transition duration-500 group-hover:scale-105" src="{{ $post->featuredMedia->url() }}" alt="{{ $tr->featured_image_alt ?: $tr->title }}" width="640" height="400" loading="lazy" decoding="async">
                                    @endif
                                </div>
                            </a>
                            <div class="mt-4 flex flex-1 flex-col">
                                <div class="flex flex-wrap items-center gap-2 text-[11px]">
                                    @if ($post->category)
                                        <a href="{{ route('category.show', $post->category->slug) }}" class="font-bold uppercase tracking-[0.12em] text-[#B85100] hover:text-navy">{{ $post->category->displayName($currentLocale) }}</a>
                                    @endif
                                    @if ($item['is_fallback'])
                                        <span class="rounded-none bg-white px-2 py-0.5 text-[10px] font-semibold text-navy">{{ config("gyanorbit.locales.{$tr->locale}.native", $tr->locale) }}</span>
                                    @endif
                                    <span class="text-slate-600">· {{ $readMin }} min read</span>
                                </div>
                                <h3 class="mt-2 font-serif text-xl font-bold leading-snug text-navy transition group-hover:text-brand sm:text-2xl">
                                    <a href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}">{{ $tr->title }}</a>
                                </h3>
                                @if ($tr->excerpt)
                                    <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-slate-600">{{ $tr->excerpt }}</p>
                                @endif
                                <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-3.5 text-xs text-slate-600">
                                    <div class="min-w-0 truncate">
                                        <span class="font-semibold text-navy/80">{{ $post->author?->name ?? 'GyanOrbit' }}</span>
                                        @if ($tr->published_at)
                                            <span class="mx-1 text-slate-300">·</span>
                                            <span>{{ $tr->published_at->format('M d, Y') }}</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}" aria-label="Read {{ $tr->title }}" class="grid h-7 w-7 shrink-0 place-items-center rounded-none border border-slate-200 text-navy transition group-hover:border-brand group-hover:bg-brand group-hover:text-white">
                                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- BAND 3: Deep Navy High-Contrast Band — Newsletter + Editor's Picks --}}
    <section id="newsletter" class="bg-navy-deep py-14 text-white sm:py-16">
        <div class="go-container">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-5">
                    <span class="inline-flex items-center gap-1.5 rounded-none bg-[#B85100] px-3 py-1 text-[11px] font-bold uppercase tracking-[0.14em] text-white">
                        <i data-lucide="mail" class="h-3.5 w-3.5"></i>
                        {{ __('site.weekly_digest') }}
                    </span>
                    <h2 class="fluid-h2 mt-4 font-serif font-bold leading-tight">{{ __('site.newsletter_heading') }}</h2>
                    <p class="mt-3 text-sm leading-relaxed text-white/85 sm:text-base">{{ __('site.newsletter_desc') }}</p>
                    <form action="{{ route('newsletter.subscribe') }}" method="post" class="mt-6 flex max-w-md flex-col gap-2.5 sm:flex-row">
                        @csrf
                        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                        <input class="flex-1 rounded-none border-0 bg-white px-4 py-3 text-sm text-navy placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-brand" type="email" name="email" placeholder="you@example.com" required>
                        <button class="shrink-0 rounded-none bg-[#B85100] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#994300]" type="submit">{{ __('site.subscribe') }}</button>
                    </form>
                    <p class="mt-2.5 text-[11px] text-white/85">
                        {{ __('site.newsletter_note') }}
                        <a href="{{ route('page.show', 'privacy-policy') }}" class="underline hover:text-white">{{ __('site.privacy_policy') }}</a>.
                    </p>
                    @if (session('newsletter_status'))
                        <p class="mt-3 text-xs font-medium text-emerald-300">{{ session('newsletter_status') }}</p>
                    @endif
                </div>

                @if ($editorsPicks->isNotEmpty())
                    <div class="lg:col-span-7 lg:border-l lg:border-white/10 lg:pl-10">
                        <p class="mb-4 text-[11px] font-bold uppercase tracking-[0.16em] text-brand">{{ __('site.editors_picks') }}</p>
                        <div class="divide-y divide-white/10">
                            @foreach ($editorsPicks as $item)
                                @php $tr = $item['translation']; $post = $item['post']; @endphp
                                <a href="{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}" class="group flex items-center gap-4 py-4 first:pt-0 last:pb-0">
                                    @if ($post->featuredMedia)
                                        <img class="h-16 w-24 shrink-0 rounded-none object-cover" src="{{ $post->featuredMedia->url() }}" alt="{{ $tr->featured_image_alt ?: $tr->title }}" width="96" height="64" loading="lazy" decoding="async">
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        @if ($post->category)
                                            <span class="text-[10px] font-bold uppercase tracking-[0.12em] text-brand">{{ $post->category->displayName($currentLocale) }}</span>
                                        @endif
                                        <h3 class="mt-0.5 font-serif text-lg font-bold leading-snug text-white transition group-hover:text-brand sm:text-xl">{{ $tr->title }}</h3>
                                    </div>
                                    <i data-lucide="arrow-up-right" class="h-5 w-5 shrink-0 text-white/40 transition group-hover:text-brand"></i>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <div class="go-container">
        @include('partials.public.ad-slot', ['placement' => 'homepage_between'])
    </div>

    {{-- BAND 4: Dynamic Category Spotlights (Real DB Articles by Topic) --}}
    @if (isset($categorySpotlights) && $categorySpotlights->isNotEmpty())
        <section class="bg-white py-14 sm:py-16">
            <div class="go-container space-y-14">
                @foreach ($categorySpotlights as $sIdx => $spotlight)
                    @php
                        $spotCat = $spotlight['category'];
                        $spotItems = $spotlight['items'];
                        $spotLead = $spotItems->first();
                        $spotRest = $spotItems->slice(1)->values();
                    @endphp
                    @if ($spotLead)
                        <div class="{{ $sIdx > 0 ? 'border-t border-slate-200 pt-12' : '' }}">
                            <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
                                <div>
                                    <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-[#B85100]">
                                        <i data-lucide="{{ $categoryIcons[$spotCat->slug] ?? 'folder' }}" class="h-3.5 w-3.5"></i>
                                        {{ __('site.topic_spotlight') }}
                                    </p>
                                    <h2 class="fluid-h2 mt-1 font-serif font-bold tracking-tight text-navy">{{ $spotCat->displayName($currentLocale) }}</h2>
                                </div>
                                <a href="{{ route('category.show', $spotCat->slug) }}" class="inline-flex min-h-[40px] items-center gap-1.5 rounded-none border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-navy transition hover:border-brand hover:text-brand">
                                    {{ __('site.view_all') }} {{ $spotCat->posts_count }}
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                </a>
                            </div>

                            <div class="grid gap-8 lg:grid-cols-12 lg:items-stretch">
                                @php
                                    $slTr = $spotLead['translation'];
                                    $slPost = $spotLead['post'];
                                    $slRead = \App\Support\ReadingTime::minutes($slTr->content ?? '');
                                @endphp
                                <article class="group min-w-0 lg:col-span-7 {{ $sIdx % 2 === 1 ? 'lg:order-2' : '' }}">
                                    <a href="{{ route('article.show', ['locale' => strtolower($slTr->locale), 'slug' => $slTr->slug]) }}" class="block overflow-hidden rounded-none bg-slate-100">
                                        <div class="article-image overflow-hidden">
                                            @if ($slPost->featuredMedia)
                                                <img class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]" src="{{ $slPost->featuredMedia->url() }}" alt="{{ $slTr->featured_image_alt ?: $slTr->title }}" width="720" height="405" loading="lazy" decoding="async">
                                            @endif
                                        </div>
                                    </a>
                                    <div class="mt-4">
                                        <div class="flex flex-wrap items-center gap-2 text-xs text-slate-600">
                                            <span class="font-bold uppercase tracking-[0.12em] text-[#B85100]">{{ $spotCat->displayName($currentLocale) }}</span>
                                            <span>·</span>
                                            <span>{{ $slRead }} min read</span>
                                            @if ($slTr->published_at)
                                                <span>·</span>
                                                <span>{{ $slTr->published_at->format('M d, Y') }}</span>
                                            @endif
                                        </div>
                                        <h3 class="mt-2 font-serif text-2xl font-bold leading-snug text-navy transition group-hover:text-brand sm:text-3xl">
                                            <a href="{{ route('article.show', ['locale' => strtolower($slTr->locale), 'slug' => $slTr->slug]) }}">{{ $slTr->title }}</a>
                                        </h3>
                                        @if ($slTr->excerpt)
                                            <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-600 sm:text-base">{{ $slTr->excerpt }}</p>
                                        @endif
                                        <a href="{{ route('article.show', ['locale' => strtolower($slTr->locale), 'slug' => $slTr->slug]) }}" class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-[#B85100] transition hover:text-navy">
                                            {{ __('site.read_article') }}
                                            <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                        </a>
                                    </div>
                                </article>

                                <div class="flex min-w-0 flex-col justify-between lg:col-span-5 {{ $sIdx % 2 === 1 ? 'lg:order-1' : '' }}">
                                    <div class="divide-y divide-slate-200 border-t border-slate-200 lg:border-t-0">
                                        @foreach ($spotRest as $srItem)
                                            @php
                                                $srTr = $srItem['translation'];
                                                $srPost = $srItem['post'];
                                                $srRead = \App\Support\ReadingTime::minutes($srTr->content ?? '');
                                            @endphp
                                            <article class="group py-5 first:pt-4 lg:first:pt-0">
                                                <a href="{{ route('article.show', ['locale' => strtolower($srTr->locale), 'slug' => $srTr->slug]) }}" class="flex items-start gap-4">
                                                    @if ($srPost->featuredMedia)
                                                        <img class="h-16 w-24 shrink-0 rounded-none object-cover sm:h-20 sm:w-28" src="{{ $srPost->featuredMedia->url() }}" alt="{{ $srTr->featured_image_alt ?: $srTr->title }}" width="112" height="80" loading="lazy" decoding="async">
                                                    @endif
                                                    <div class="min-w-0 flex-1">
                                                        <h3 class="font-serif text-lg font-bold leading-snug text-navy transition group-hover:text-brand">{{ $srTr->title }}</h3>
                                                        @if ($srTr->excerpt)
                                                            <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-slate-600">{{ $srTr->excerpt }}</p>
                                                        @endif
                                                        <p class="mt-2 text-[11px] text-slate-600">{{ $srRead }} min read @if($srTr->published_at) · {{ $srTr->published_at->format('M d, Y') }} @endif</p>
                                                    </div>
                                                </a>
                                            </article>
                                        @endforeach
                                    </div>
                                    <div class="mt-5 rounded-none border border-slate-200 border-l-4 border-l-brand bg-[#F5F6F8] p-5">
                                        <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-navy">{{ __('site.about_label') }} {{ $spotCat->displayName($currentLocale) }}</p>
                                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600">{{ $spotCat->translation($currentLocale)?->description ?: 'Curated, easy-to-follow articles and practical guides in this section.' }}</p>
                                        <a href="{{ route('category.show', $spotCat->slug) }}" class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-[#B85100] hover:text-navy">{{ __('site.browse_all_guides', ['count' => $spotCat->posts_count]) }} &rarr;</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </section>
    @endif

    {{-- BAND 5: Most Read Showcase (Featured Overlay Card + Ranked List) --}}
    @if ($popular->isNotEmpty())
        @php
            $popLead = $popular->first();
            $popRest = $popular->slice(1)->values();
            $plTr = $popLead['translation'];
            $plPost = $popLead['post'];
            $plRead = \App\Support\ReadingTime::minutes($plTr->content ?? '');
        @endphp
        <section class="border-y border-slate-200/80 bg-[#F5F6F8] py-14 sm:py-16">
            <div class="go-container">
                <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#B85100]">{{ __('site.reader_favorites') }}</p>
                        <h2 class="fluid-h2 mt-1 font-serif font-bold tracking-tight text-navy">{{ __('site.popular_articles') }}</h2>
                    </div>
                    <a href="{{ route('search', ['sort' => 'popular']) }}" class="text-xs font-semibold text-slate-600 transition hover:text-brand">{{ __('site.view_full_archive') }} &rarr;</a>
                </div>

                <div class="grid gap-6 lg:grid-cols-12 lg:items-stretch">
                    {{-- Left: Most Read Featured Overlay Card --}}
                    <article class="group relative flex min-h-[280px] flex-col justify-end overflow-hidden rounded-none bg-navy-deep sm:min-h-[340px] lg:col-span-7">
                        @if ($plPost->featuredMedia)
                            <img class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]" src="{{ $plPost->featuredMedia->url() }}" alt="{{ $plTr->featured_image_alt ?: $plTr->title }}" width="760" height="420" loading="lazy" decoding="async">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-navy-deep/95 via-navy-deep/65 to-navy-deep/15"></div>
                        <div class="relative z-10 flex flex-col justify-end p-6 sm:p-8">
                            <span class="mb-3 inline-flex w-fit items-center gap-1.5 rounded-none bg-[#B85100] px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.14em] text-white">
                                <i data-lucide="trending-up" class="h-3 w-3"></i>
                                {{ __('site.most_read') }}
                            </span>
                            <h3 class="max-w-xl font-serif text-2xl font-bold leading-snug text-white sm:text-3xl">
                                <a href="{{ route('article.show', ['locale' => strtolower($plTr->locale), 'slug' => $plTr->slug]) }}" class="hover:text-amber-300">{{ $plTr->title }}</a>
                            </h3>
                            @if ($plTr->excerpt)
                                <p class="mt-2.5 line-clamp-2 max-w-lg text-sm leading-relaxed text-white/85">{{ $plTr->excerpt }}</p>
                            @endif
                            <div class="mt-5 flex items-center justify-between gap-4 border-t border-white/15 pt-4 text-xs text-white/80">
                                <span>
                                    @if ($plTr->published_at) {{ $plTr->published_at->format('M d, Y') }} · @endif
                                    {{ $plRead }} min read
                                </span>
                                <a href="{{ route('article.show', ['locale' => strtolower($plTr->locale), 'slug' => $plTr->slug]) }}" aria-label="Read {{ $plTr->title }}" class="grid h-9 w-9 place-items-center rounded-none bg-white text-navy transition group-hover:bg-brand group-hover:text-white">
                                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                </a>
                            </div>
                        </div>
                    </article>

                    {{-- Right: Ranked Thumbnail List --}}
                    <div class="flex flex-col justify-between divide-y divide-slate-200 border border-slate-200 bg-white lg:col-span-5">
                        @foreach ($popRest as $pIdx => $pItem)
                            @php
                                $pTr = $pItem['translation'];
                                $pPost = $pItem['post'];
                                $pRead = \App\Support\ReadingTime::minutes($pTr->content ?? '');
                            @endphp
                            <article class="group flex flex-1 items-center gap-4 p-4 transition hover:bg-paper/70 sm:px-5">
                                <span class="w-7 shrink-0 font-serif text-2xl font-bold leading-none text-slate-500 transition group-hover:text-[#B85100]">{{ str_pad((string) ($pIdx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                <a href="{{ route('article.show', ['locale' => strtolower($pTr->locale), 'slug' => $pTr->slug]) }}" class="h-16 w-24 shrink-0 overflow-hidden rounded-none bg-slate-100">
                                    @if ($pPost->featuredMedia)
                                        <img class="h-full w-full object-cover transition duration-300 group-hover:scale-105" src="{{ $pPost->featuredMedia->url() }}" alt="{{ $pTr->featured_image_alt ?: $pTr->title }}" width="96" height="64" loading="lazy" decoding="async">
                                    @endif
                                </a>
                                <div class="min-w-0 flex-1">
                                    <h3 class="line-clamp-2 font-serif text-base font-bold leading-snug text-navy transition group-hover:text-brand">
                                        <a href="{{ route('article.show', ['locale' => strtolower($pTr->locale), 'slug' => $pTr->slug]) }}">{{ $pTr->title }}</a>
                                    </h3>
                                    <p class="mt-1 text-[11px] text-slate-600">
                                        @if ($pTr->published_at) {{ $pTr->published_at->format('M d, Y') }} · @endif
                                        {{ $pRead }} min read
                                    </p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- BAND 6: Pure White — Explore Categories & Popular Topics --}}
    @if ($categories->isNotEmpty())
        <section id="categories" class="bg-white py-14 sm:py-16">
            <div class="go-container">
                <div class="mb-8 flex flex-wrap items-end justify-between gap-4 border-b border-slate-200 pb-4">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#B85100]">{{ __('site.curated_sections') }}</p>
                        <h2 class="fluid-h2 mt-1 font-serif font-bold tracking-tight text-navy">{{ __('site.browse_categories') }}</h2>
                    </div>
                    @if (isset($popularTags) && $popularTags->isNotEmpty())
                        <div class="flex flex-wrap gap-2">
                            @foreach ($popularTags->take(8) as $tag)
                                <a href="{{ route('tag.show', $tag->slug) }}" class="rounded-none bg-slate-100 px-3 py-1 text-xs font-semibold text-navy transition hover:bg-brand hover:text-white">#{{ $tag->displayName($currentLocale) }}</a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    @foreach ($categories as $category)
                        @php
                            $catTr = $category->translation($currentLocale);
                            $catCover = $category->imageUrl();
                        @endphp
                        <a href="{{ route('category.show', $category->slug) }}" class="group flex flex-col justify-between overflow-hidden rounded-none border border-slate-200 bg-[#F9FAFB] transition hover:border-brand hover:bg-white hover:shadow-md">
                            @if ($catCover)
                                <div class="relative h-28 w-full overflow-hidden bg-slate-100">
                                    <img src="{{ $catCover }}" alt="{{ $catTr?->name ?? $category->slug }}" width="320" height="112" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy" decoding="async">
                                    <span class="absolute right-2 top-2 bg-navy/90 px-2 py-0.5 text-[10px] font-bold text-white">{{ $category->posts_count }}</span>
                                </div>
                            @endif
                            <div class="flex flex-1 flex-col justify-between p-5">
                                <div>
                                    @if (! $catCover)
                                        <div class="flex items-center justify-between">
                                            <span class="grid h-10 w-10 place-items-center rounded-none bg-white text-brand shadow-sm transition group-hover:bg-brand group-hover:text-white">
                                                <i data-lucide="{{ $categoryIcons[$category->slug] ?? 'folder' }}" class="h-5 w-5"></i>
                                            </span>
                                            <span class="text-xs font-bold text-slate-600">{{ $category->posts_count }}</span>
                                        </div>
                                    @endif
                                    <h3 class="{{ $catCover ? '' : 'mt-4' }} font-serif text-xl font-bold leading-snug text-navy group-hover:text-brand">{{ $catTr?->name ?? $category->slug }}</h3>
                                    @if ($catTr?->description)
                                        <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-600">{{ $catTr->description }}</p>
                                    @endif
                                </div>
                                <span class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-[#B85100]">{{ __('site.explore') }} &rarr;</span>
                            </div>
                        </a>
                    @endforeach
                </div>

                {{-- Editorial Trust Strip --}}
                <div class="mt-12 grid gap-4 border-t border-slate-200 pt-10 sm:grid-cols-3">
                    <div class="flex items-start gap-3.5 rounded-none border border-slate-200 bg-[#F9FAFB] p-5">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-none bg-brand/10 text-brand">
                            <i data-lucide="book-open" class="h-5 w-5"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-navy">{{ __('site.trust_1_title') }}</h3>
                            <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ __('site.trust_1_desc') }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3.5 rounded-none border border-slate-200 bg-[#F9FAFB] p-5">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-none bg-navy/10 text-navy">
                            <i data-lucide="languages" class="h-5 w-5"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-navy">{{ __('site.trust_2_title') }}</h3>
                            <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ __('site.trust_2_desc') }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3.5 rounded-none border border-slate-200 bg-[#F9FAFB] p-5">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-none bg-emerald-50 text-emerald-700">
                            <i data-lucide="shield-check" class="h-5 w-5"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-navy">{{ __('site.trust_3_title') }}</h3>
                            <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ __('site.trust_3_desc') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection
