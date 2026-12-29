@extends('layouts.public')

@section('title', $translation->seo_title ?: ($translation->title.' — GyanOrbit'))
@section('description', $translation->seo_description ?: ($translation->excerpt ?? ''))
@section('keywords', $translation->seo_keywords ?? '')
@if ($translation->no_index)
    @section('robots', 'noindex, follow')
@endif

@section('seo')
    @php
        $canonicalUrl = $translation->canonical_url ?: route('article.show', ['locale' => strtolower($currentLocale), 'slug' => $translation->slug]);
        $seoDesc = $translation->seo_description ?: ($translation->excerpt ?? '');
        $ogImage = $post->featuredMedia?->url();
        $articleSchema = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $translation->title,
            'description' => $seoDesc,
            'inLanguage' => config("gyanorbit.locales.{$currentLocale}.hreflang", $currentLocale),
            'mainEntityOfPage' => $canonicalUrl,
            'datePublished' => $translation->published_at?->toAtomString(),
            'dateModified' => $translation->updated_at?->toAtomString(),
            'image' => $ogImage,
            'author' => [
                '@type' => 'Person',
                'name' => $post->author?->name ?? 'GyanOrbit',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'GyanOrbit',
                'url' => url('/'),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset(\App\Models\Setting::value('site_logo_icon', 'images/brand/gyanorbit-icon-512.png') ?: 'images/brand/gyanorbit-icon-512.png'),
                ],
            ],
        ]);
        $breadcrumbItems = [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
        ];
        if ($post->category) {
            $breadcrumbItems[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $post->category->displayName($currentLocale), 'item' => route('category.show', $post->category->slug)];
            $breadcrumbItems[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $translation->title, 'item' => $canonicalUrl];
        } else {
            $breadcrumbItems[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $translation->title, 'item' => $canonicalUrl];
        }
        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $breadcrumbItems,
        ];

        // Auto-extract real FAQPage JSON-LD schema when article contains a FAQ section (zero fake schema)
        $faqEntities = [];
        $rawHtml = (string) ($translation->content ?? '');
        if (preg_match('/<h2[^>]*>[^<]*(?:Frequently Asked Questions|अक्सर पूछे जाने वाले सवाल|FAQ)[^<]*<\/h2>([\s\S]*?)(?:<h2|$)/iu', $rawHtml, $faqMatch)) {
            if (preg_match_all('/<h3[^>]*>(.*?)<\/h3>\s*<p[^>]*>(.*?)<\/p>/isu', $faqMatch[1], $qaMatches, PREG_SET_ORDER)) {
                foreach ($qaMatches as $qa) {
                    $qText = trim(html_entity_decode(strip_tags($qa[1]), ENT_QUOTES, 'UTF-8'));
                    $aText = trim(html_entity_decode(strip_tags($qa[2]), ENT_QUOTES, 'UTF-8'));
                    if ($qText !== '' && $aText !== '') {
                        $faqEntities[] = [
                            '@type' => 'Question',
                            'name' => $qText,
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => $aText,
                            ],
                        ];
                    }
                }
            }
        }
        $faqSchema = ! empty($faqEntities) ? [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqEntities,
        ] : null;
    @endphp
    @php
        $xDefaultTranslation = $availableTranslations->firstWhere('locale', 'en') ?? $translation;
        $xDefaultUrl = route('article.show', ['locale' => strtolower($xDefaultTranslation->locale), 'slug' => $xDefaultTranslation->slug]);
    @endphp
    <link rel="canonical" href="{{ $canonicalUrl }}">
    @foreach ($availableTranslations as $alt)
        <link rel="alternate" hreflang="{{ config("gyanorbit.locales.{$alt->locale}.hreflang", $alt->locale) }}" href="{{ route('article.show', ['locale' => strtolower($alt->locale), 'slug' => $alt->slug]) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $xDefaultUrl }}">
    <meta property="og:site_name" content="GyanOrbit">
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $translation->seo_title ?: $translation->title }}">
    <meta property="og:description" content="{{ $seoDesc }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    @if ($ogImage)
        <meta property="og:image" content="{{ $ogImage }}">
        <meta name="twitter:image" content="{{ $ogImage }}">
    @endif
    @if ($translation->published_at)
        <meta property="article:published_time" content="{{ $translation->published_at->toAtomString() }}">
    @endif
    @if ($translation->updated_at)
        <meta property="article:modified_time" content="{{ $translation->updated_at->toAtomString() }}">
    @endif
    @if ($post->category)
        <meta property="article:section" content="{{ $post->category->displayName($currentLocale) }}">
    @endif
    <meta name="twitter:card" content="{{ $ogImage ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $translation->seo_title ?: $translation->title }}">
    <meta name="twitter:description" content="{{ $seoDesc }}">
    <script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    @if ($faqSchema)
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    @endif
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

    <article class="go-container py-7">
        {{-- Breadcrumb --}}
        <nav class="mb-5 flex flex-wrap items-center gap-2 text-xs font-medium text-ink/60" aria-label="Breadcrumb">
            <a class="inline-flex items-center gap-1 hover:text-brand" href="{{ route('home') }}">
                <i data-lucide="home" class="h-3.5 w-3.5"></i>
                {{ __('site.home') }}
            </a>
            <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-ink/35"></i>
            @if ($post->category)
                <a class="hover:text-brand" href="{{ route('category.show', $post->category->slug) }}">{{ $post->category->displayName($currentLocale) }}</a>
                <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-ink/35"></i>
            @endif
            <span class="min-w-0 max-w-full truncate text-ink/85">{{ $translation->title }}</span>
        </nav>

        <div class="grid gap-8 lg:grid-cols-[1fr_22rem] lg:items-start">
            {{-- MAIN ARTICLE COLUMN --}}
            <div class="min-w-0">
                <div class="rounded-none border border-slate-200 bg-white p-4 shadow-sm sm:p-8 lg:p-10">
                    <header>
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($post->category)
                                <a href="{{ route('category.show', $post->category->slug) }}" class="rounded-none bg-brand px-3.5 py-1 text-[11px] font-bold uppercase tracking-wide text-white shadow-sm transition hover:bg-navy">{{ $post->category->displayName($currentLocale) }}</a>
                            @endif
                            @if ($translation->is_sponsored)
                                <span class="rounded-none bg-amber-500 px-3.5 py-1 text-[11px] font-bold uppercase tracking-wide text-white shadow-sm">Sponsored</span>
                            @endif

                            @if ($availableTranslations->count() > 1)
                                <div class="ml-auto flex flex-wrap items-center gap-1.5 text-xs">
                                    @foreach ($availableTranslations as $alt)
                                        <a href="{{ route('article.show', ['locale' => strtolower($alt->locale), 'slug' => $alt->slug]) }}"
                                           class="rounded-none px-2.5 py-0.5 font-semibold transition {{ $alt->locale === $currentLocale ? 'bg-navy text-white' : 'bg-paper text-navy hover:bg-brand hover:text-white' }}">
                                            {{ config("gyanorbit.locales.{$alt->locale}.native", $alt->locale) }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <h1 class="fluid-h1 mt-4 font-serif font-bold tracking-tight text-navy">{{ $translation->title }}</h1>

                        @if ($translation->excerpt)
                            <p class="mt-3 text-base leading-relaxed text-ink/70 sm:text-lg">{{ $translation->excerpt }}</p>
                        @endif

                        {{-- Author, Meta & Font Size Bar --}}
                        <div class="mt-5 flex flex-wrap items-center justify-between gap-4 border-y border-slate-200 py-3.5 text-xs">
                            <div class="flex flex-wrap items-center gap-4 text-ink/65">
                                <a href="{{ route('author.show', $post->author_id) }}" class="inline-flex items-center gap-2">
                                    @include('partials.avatar', ['user' => $post->author, 'class' => 'h-8 w-8 text-[11px]'])
                                    <span>
                                        <span class="block font-semibold text-navy hover:text-brand">{{ $post->author?->name ?? 'GyanOrbit' }}</span>
                                        <span class="block text-[10px] text-ink/50">Author</span>
                                    </span>
                                </a>
                                @if ($translation->published_at)
                                    <span class="inline-flex items-center gap-1.5">
                                        <i data-lucide="calendar" class="h-3.5 w-3.5 text-brand"></i>
                                        {{ $translation->published_at->format('M d, Y') }}
                                    </span>
                                @endif
                                @if ($translation->updated_at && $translation->published_at && $translation->updated_at->gt($translation->published_at->copy()->addMinutes(5)))
                                    <span class="inline-flex items-center gap-1.5">
                                        <i data-lucide="refresh-cw" class="h-3.5 w-3.5 text-brand"></i>
                                        {{ $translation->updated_at->format('M d, Y') }}
                                    </span>
                                @endif
                                <span class="inline-flex items-center gap-1.5">
                                    <i data-lucide="clock" class="h-3.5 w-3.5 text-brand"></i>
                                    {{ $readingMinutes }} min read
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" data-bookmark-btn
                                    data-bm-url="{{ url()->current() }}"
                                    data-bm-title="{{ $translation->title }}"
                                    data-bm-cat="{{ $post->category?->displayName($currentLocale) ?? '' }}"
                                    class="inline-flex min-h-[34px] items-center gap-1.5 border border-slate-200 bg-paper px-2.5 py-1 text-xs font-semibold text-navy transition hover:border-brand hover:text-brand">
                                    <i data-lucide="bookmark" class="h-3.5 w-3.5"></i>
                                    <span data-bm-label>Save</span>
                                </button>
                                <button type="button" data-listen-btn data-listen-lang="{{ $currentLocale === 'hi' ? 'hi-IN' : 'en-IN' }}"
                                    class="inline-flex min-h-[34px] items-center gap-1.5 border border-slate-200 bg-paper px-2.5 py-1 text-xs font-semibold text-navy transition hover:border-brand hover:text-brand">
                                    <i data-lucide="volume-2" class="h-3.5 w-3.5"></i>
                                    <span data-listen-label>Listen</span>
                                </button>
                                <div class="inline-flex items-center overflow-hidden border border-slate-200 bg-paper text-xs font-bold" role="group" aria-label="Reading theme">
                                    <button type="button" data-read-theme="light" class="bg-navy px-2 py-1 text-white" title="Light">L</button>
                                    <button type="button" data-read-theme="sepia" class="px-2 py-1 text-navy hover:bg-amber-50" title="Sepia">S</button>
                                    <button type="button" data-read-theme="dark" class="px-2 py-1 text-navy hover:bg-slate-200" title="Dark">D</button>
                                </div>
                                <div class="inline-flex items-center overflow-hidden rounded-none border border-slate-200 bg-paper text-xs font-bold" role="group" aria-label="Font size">
                                    <button type="button" data-font-size="sm" class="px-2.5 py-1 text-navy transition hover:bg-white">A-</button>
                                    <button type="button" data-font-size="md" class="bg-navy px-2.5 py-1 text-white transition">A</button>
                                    <button type="button" data-font-size="lg" class="px-2.5 py-1 text-navy transition hover:bg-white">A+</button>
                                </div>
                            </div>
                        </div>
                    </header>

                    @include('partials.public.ad-slot', ['placement' => 'article_below_title', 'categoryId' => $post->category_id, 'postId' => $post->id])

                    @if ($post->featuredMedia)
                        <figure class="mt-6">
                            <img class="max-h-[32rem] w-full rounded-none object-cover shadow-sm" src="{{ $post->featuredMedia->url() }}" alt="{{ $translation->featured_image_alt ?: $post->featuredMedia->alt_text ?: $translation->title }}" @if ($post->featuredMedia->width) width="{{ $post->featuredMedia->width }}" @endif @if ($post->featuredMedia->height) height="{{ $post->featuredMedia->height }}" @endif fetchpriority="high" decoding="async">
                        </figure>
                    @endif

                    {{-- Auto-generated Table of Contents --}}
                    <nav data-article-toc class="mt-6 hidden rounded-none border border-slate-200 bg-paper/80 p-5" aria-label="Table of Contents">
                        <div class="mb-3 flex items-center justify-between gap-2 border-b border-slate-200 pb-2">
                            <h2 class="flex items-center gap-2 font-serif text-lg font-bold text-navy">
                                <span class="h-4 w-1 rounded-full bg-brand"></span>
                                Table of Contents
                            </h2>
                            <i data-lucide="list" class="h-4 w-4 text-brand"></i>
                        </div>
                        <ol data-article-toc-list class="grid gap-1.5 sm:grid-cols-2"></ol>
                    </nav>

                    {{-- Article Rich Content with configurable paragraph-safe ad slot --}}
                    @php
                        $cleanContent = \App\Support\HtmlSanitizer::clean($translation->content ?? '');
                        $middleAdHtml = trim(view('partials.public.ad-slot', ['placement' => 'article_middle', 'categoryId' => $post->category_id, 'postId' => $post->id])->render());
                        if ($middleAdHtml !== '') {
                            $paraAfter = (int) \App\Models\Setting::value('adsense_paragraph_after', '0');
                            $parts = preg_split('/(<\/p>)/i', $cleanContent, -1, PREG_SPLIT_DELIM_CAPTURE);
                            if (is_array($parts)) {
                                $totalParagraphs = intdiv(count($parts), 2);
                                if ($paraAfter > 0 && $totalParagraphs > $paraAfter) {
                                    $insertAt = $paraAfter * 2;
                                    array_splice($parts, $insertAt, 0, [$middleAdHtml]);
                                    $cleanContent = implode('', $parts);
                                } elseif ($paraAfter === 0 && count($parts) >= 8) {
                                    $insertAfter = (int) floor(($totalParagraphs / 2)) * 2;
                                    array_splice($parts, $insertAfter, 0, [$middleAdHtml]);
                                    $cleanContent = implode('', $parts);
                                } else {
                                    $cleanContent .= $middleAdHtml;
                                }
                            } else {
                                $cleanContent .= $middleAdHtml;
                            }
                        }
                    @endphp
                    @if (! empty($translation->is_sponsored) || str_contains((string) $cleanContent, '/go/'))
                        <div class="mt-5 border-l-4 border-brand bg-paper px-4 py-3 text-xs leading-relaxed text-slate-700">
                            <strong class="text-navy">Disclosure:</strong>
                            {{ \App\Models\Setting::value('affiliate_disclosure_text', 'This article may contain affiliate links. If you purchase through these links, GyanOrbit may earn a commission at no additional cost to you.') }}
                        </div>
                    @endif

                    <div data-article-body class="prose-article mt-7">
                        {!! $cleanContent !!}
                    </div>

                    {{-- Quick Helpful Feedback Widget --}}
                    <div data-feedback-box data-feedback-url="{{ route('articles.feedback', $post) }}" class="mt-8 flex flex-wrap items-center justify-between gap-3 border border-slate-200 bg-paper p-4">
                        <p class="text-xs font-bold uppercase tracking-wide text-navy">Was this article helpful?</p>
                        <div class="flex items-center gap-2">
                            <button type="button" data-feedback-vote="yes" class="inline-flex items-center gap-1.5 border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-navy transition hover:border-emerald-600 hover:text-emerald-700">
                                <span>👍 Yes</span>
                                <span data-fb-yes class="text-slate-500">({{ (int) $post->helpful_yes }})</span>
                            </button>
                            <button type="button" data-feedback-vote="no" class="inline-flex items-center gap-1.5 border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-navy transition hover:border-red-600 hover:text-red-700">
                                <span>👎 No</span>
                                <span data-fb-no class="text-slate-500">({{ (int) $post->helpful_no }})</span>
                            </button>
                            <span data-fb-msg class="text-xs font-semibold text-emerald-700"></span>
                        </div>
                    </div>

                    {{-- Tags --}}
                    @php $activeTags = $post->tags->where('status', 'active'); @endphp
                    @if ($activeTags->isNotEmpty())
                        <div class="mt-8 flex flex-wrap items-center gap-2 border-t border-slate-200 pt-5">
                            <span class="text-xs font-semibold uppercase tracking-wide text-ink/55">{{ __('site.tags') }}:</span>
                            @foreach ($activeTags as $tag)
                                <a href="{{ route('tag.show', $tag->slug) }}" class="rounded-none bg-paper px-3 py-1 text-xs font-semibold text-navy transition hover:bg-brand hover:text-white">#{{ $tag->displayName($currentLocale) }}</a>
                            @endforeach
                        </div>
                    @endif

                    {{-- Share Bar --}}
                    @php $shareUrl = urlencode(url()->current()); $shareTitle = urlencode($translation->title); @endphp
                    <div class="mt-6 flex flex-wrap items-center gap-2 border-t border-slate-200 pt-5 text-xs">
                        <span class="mr-1 font-bold text-navy">Share this article:</span>
                        <a href="https://api.whatsapp.com/send?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener noreferrer" class="rounded-none bg-emerald-600 px-3.5 py-1.5 font-semibold text-white transition hover:opacity-90">WhatsApp</a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" class="rounded-none bg-blue-700 px-3.5 py-1.5 font-semibold text-white transition hover:opacity-90">Facebook</a>
                        <a href="https://twitter.com/intent/tweet?text={{ $shareTitle }}&url={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" class="rounded-none bg-navy px-3.5 py-1.5 font-semibold text-white transition hover:opacity-90">X / Twitter</a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" class="rounded-none bg-sky-700 px-3.5 py-1.5 font-semibold text-white transition hover:opacity-90">LinkedIn</a>
                        <a href="https://t.me/share/url?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener noreferrer" class="rounded-none bg-sky-500 px-3.5 py-1.5 font-semibold text-white transition hover:opacity-90">Telegram</a>
                        <a href="https://pinterest.com/pin/create/button/?url={{ $shareUrl }}&description={{ $shareTitle }}{{ $ogImage ? '&media='.urlencode($ogImage) : '' }}" target="_blank" rel="noopener noreferrer" class="rounded-none bg-red-700 px-3.5 py-1.5 font-semibold text-white transition hover:opacity-90">Pinterest</a>
                        <button type="button" data-copy-url="{{ url()->current() }}" class="rounded-none border border-slate-300 bg-white px-3.5 py-1.5 font-semibold text-navy transition hover:border-brand hover:text-brand">Copy Link</button>
                    </div>
                </div>

                @if ($post->author)
                    <section class="mt-6 flex flex-col gap-4 rounded-none border border-slate-200 bg-white p-6 shadow-sm sm:flex-row sm:items-center">
                        @include('partials.avatar', ['user' => $post->author, 'class' => 'h-14 w-14 text-xl'])
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wide text-brand">{{ __('site.by') }}</p>
                            <h2 class="font-serif text-2xl font-bold text-navy"><a href="{{ route('author.show', $post->author) }}" class="hover:text-brand">{{ $post->author->name }}</a></h2>
                            @if ($post->author->job_title)
                                <p class="text-xs font-semibold text-ink/60">{{ $post->author->job_title }}</p>
                            @endif
                            <p class="mt-1.5 text-sm leading-relaxed text-ink/75">{{ $post->author->bio ?: 'Contributor at GyanOrbit sharing practical guides and helpful insights.' }}</p>
                        </div>
                    </section>
                @endif

                @include('partials.public.ad-slot', ['placement' => 'article_bottom', 'categoryId' => $post->category_id, 'postId' => $post->id])

                {{-- Previous / Next Article Navigation --}}
                @if (! empty($prevArticle) || ! empty($nextArticle))
                    <nav class="mt-8 grid gap-4 sm:grid-cols-2" aria-label="Article navigation">
                        @if (! empty($prevArticle))
                            <a href="{{ route('article.show', ['locale' => strtolower($prevArticle->locale), 'slug' => $prevArticle->slug]) }}" class="group flex flex-col justify-between rounded-none border border-slate-200 bg-white p-5 transition hover:border-brand">
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.14em] text-slate-500 group-hover:text-brand">
                                    <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                                    Previous Article
                                </span>
                                <span class="mt-2 font-serif text-lg font-bold leading-snug text-navy group-hover:text-brand">{{ $prevArticle->title }}</span>
                            </a>
                        @else
                            <div class="hidden sm:block"></div>
                        @endif

                        @if (! empty($nextArticle))
                            <a href="{{ route('article.show', ['locale' => strtolower($nextArticle->locale), 'slug' => $nextArticle->slug]) }}" class="group flex flex-col justify-between rounded-none border border-slate-200 bg-white p-5 text-left transition hover:border-brand sm:text-right">
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.14em] text-slate-500 group-hover:text-brand sm:justify-end">
                                    Next Article
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                </span>
                                <span class="mt-2 font-serif text-lg font-bold leading-snug text-navy group-hover:text-brand">{{ $nextArticle->title }}</span>
                            </a>
                        @endif
                    </nav>
                @endif

                {{-- Related Articles Grid --}}
                @if ($related->isNotEmpty())
                    <section class="mt-8">
                        <div class="mb-4 flex items-center justify-between gap-3 border-b border-navy/10 pb-2.5">
                            <div class="flex items-center gap-2">
                                <span class="h-5 w-1.5 rounded-full bg-brand"></span>
                                <h2 class="font-serif text-2xl font-bold text-navy">{{ __('site.related_articles') }}</h2>
                            </div>
                            <a href="{{ route('search') }}" class="text-xs font-semibold text-brand hover:text-navy">View All &rarr;</a>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                            @foreach ($related as $item)
                                @php $rtr = $item['translation']; $rpost = $item['post']; @endphp
                                <a href="{{ route('article.show', ['locale' => strtolower($rtr->locale), 'slug' => $rtr->slug]) }}" class="card-lift flex flex-col overflow-hidden rounded-none border border-slate-200 bg-white shadow-sm">
                                    <div class="aspect-video overflow-hidden bg-navy">
                                        @if ($rpost->featuredMedia)
                                            <img class="h-full w-full object-cover" src="{{ $rpost->featuredMedia->url() }}" alt="{{ $rtr->featured_image_alt ?: $rtr->title }}" loading="lazy">
                                        @endif
                                    </div>
                                    <div class="p-3.5">
                                        <h3 class="line-clamp-2 font-serif text-base font-bold leading-snug text-navy">{{ $rtr->title }}</h3>
                                        @if ($rtr->published_at)
                                            <p class="mt-2 text-[11px] text-ink/50">{{ $rtr->published_at->format('M d, Y') }}</p>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Comments Section --}}
                @if ($post->allow_comments)
                    @php
                        $topComments = $post->comments()->where('status', 'approved')->whereNull('parent_id')->with(['replies' => fn ($q) => $q->where('status', 'approved')])->latest('id')->get();
                        $totalCommentCount = $topComments->count() + $topComments->sum(fn ($c) => $c->replies->count());
                        $visitorId = session('visitor_id', \Illuminate\Support\Str::uuid()->toString());
                        if (! session('visitor_id')) { session(['visitor_id' => $visitorId]); }
                        $allCommentIds = $topComments->pluck('id')->merge($topComments->flatMap(fn ($c) => $c->replies->pluck('id')));
                        $likedCommentIds = $allCommentIds->isNotEmpty()
                            ? \App\Models\CommentLike::query()->where('visitor_id', $visitorId)->whereIn('comment_id', $allCommentIds)->pluck('comment_id')->all()
                            : [];
                    @endphp
                    <section class="mt-8 rounded-none border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="mb-4 flex items-center gap-2 border-b border-slate-100 pb-3">
                            <span class="h-5 w-1.5 rounded-full bg-brand"></span>
                            <h2 class="font-serif text-2xl font-bold text-navy">Comments ({{ $totalCommentCount }})</h2>
                        </div>
                        @if (session('comment_status'))
                            <p class="mb-4 rounded-none border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm text-emerald-900">{{ session('comment_status') }}</p>
                        @endif
                        @if ($errors->has('name') || $errors->has('email') || $errors->has('body') || $errors->has('parent_id'))
                            <div class="mb-4 rounded-none border border-red-200 bg-red-50 px-4 py-2.5 text-sm text-red-900">
                                <ul class="list-disc pl-5 space-y-0.5">
                                    @foreach (['name', 'email', 'body', 'parent_id'] as $field)
                                        @error($field)<li>{{ $message }}</li>@enderror
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form method="post" action="{{ route('comments.store', $post) }}" class="grid gap-3 mb-6" id="comment-form">
                            @csrf
                            <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                            <input type="hidden" name="parent_id" id="comment-parent-id" value="{{ old('parent_id') }}">
                            <div class="grid gap-3 sm:grid-cols-2">
                                <input class="field" name="name" type="text" value="{{ old('name') }}" placeholder="Your name" required>
                                <input class="field" name="email" type="email" value="{{ old('email') }}" placeholder="Your email (not published)" required>
                            </div>
                            <textarea class="field" name="body" rows="3" placeholder="Write a comment or reply..." required>{{ old('body') }}</textarea>
                            <div class="flex justify-end gap-2">
                                <button type="button" id="comment-cancel-reply" class="hidden text-xs text-slate-500 hover:underline">Cancel reply</button>
                                <button class="rounded-none bg-brand px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-navy" type="submit">Post Comment</button>
                            </div>
                        </form>

                        @if ($topComments->isNotEmpty())
                            <div class="mt-6 grid gap-3 border-t border-slate-100 pt-5">
                                @foreach ($topComments as $comment)
                                    @php
                                        $isLiked = in_array($comment->id, $likedCommentIds, true);
                                    @endphp
                                    <div class="comment-wrapper rounded-none border border-slate-200 bg-paper p-4 text-sm" data-comment-id="{{ $comment->id }}">
                                        <div class="flex items-start gap-3 mb-2">
                                            <div class="flex flex-col gap-1">
                                                <p class="font-semibold text-navy">{{ $comment->name }} <span class="text-xs font-normal text-ink/50">· {{ $comment->created_at?->format('d M Y') }}</span></p>
                                                <div class="flex items-center gap-1.5">
                                                    <button type="button" data-comment-like="{{ $comment->id }}" data-like-url="{{ route('comments.like', $comment) }}" class="inline-flex items-center gap-1 rounded-none border px-2 py-0.5 text-[10px] font-semibold transition {{ $isLiked ? 'border-emerald-600 bg-emerald-50 text-emerald-700' : 'border-slate-200 bg-white text-navy hover:border-emerald-600 hover:text-emerald-700' }}">
                                                        <i data-lucide="thumbs-up" class="h-3 w-3"></i>
                                                        <span data-comment-like-count="{{ $comment->id }}">{{ (int) $comment->like_count }}</span>
                                                    </button>
                                                    <button type="button" data-comment-reply="{{ $comment->id }}" class="text-[10px] font-semibold text-brand hover:text-navy underline underline-offset-2">Reply</button>
                                                </div>
                                            </div>
                                        </div>
                                        <p class="mt-0.5 leading-relaxed text-ink/80">{{ $comment->body }}</p>

                                        {{-- Replies --}}
                                        @if ($comment->replies->isNotEmpty())
                                            <div class="mt-3 pl-6 border-l-2 border-slate-200 space-y-2">
                                                @foreach ($comment->replies as $reply)
                                                    @php $replyLiked = in_array($reply->id, $likedCommentIds, true); @endphp
                                                    <div class="rounded-none border border-slate-100 bg-white/50 p-3 text-xs">
                                                        <p class="font-semibold text-navy text-sm">{{ $reply->name }} <span class="text-[10px] font-normal text-ink/50">· {{ $reply->created_at?->format('d M Y') }}</span></p>
                                                        <p class="mt-0.5 leading-relaxed text-ink/70">{{ $reply->body }}</p>
                                                        <div class="flex items-center gap-1.5 mt-1.5">
                                                            <button type="button" data-comment-like="{{ $reply->id }}" data-like-url="{{ route('comments.like', $reply) }}" class="inline-flex items-center gap-1 rounded-none border px-2 py-0.5 text-[10px] font-semibold transition {{ $replyLiked ? 'border-emerald-600 bg-emerald-50 text-emerald-700' : 'border-slate-200 bg-white text-navy hover:border-emerald-600 hover:text-emerald-700' }}">
                                                                <i data-lucide="thumbs-up" class="h-3 w-3"></i>
                                                                <span data-comment-like-count="{{ $reply->id }}">{{ (int) $reply->like_count }}</span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </section>
                @endif
            </div>

            {{-- RIGHT STICKY SIDEBAR --}}
            <aside class="grid gap-6 lg:sticky lg:top-20">
                {{-- Search Widget --}}
                <section class="rounded-none border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="flex items-center gap-2 font-serif text-lg font-bold text-navy">
                        <i data-lucide="search" class="h-4 w-4 text-brand"></i>
                        Search Articles
                    </h2>
                    <form action="{{ route('search') }}" method="get" class="mt-3 flex gap-2">
                        <input class="field min-w-0 flex-1 !rounded-none !py-2 !text-sm" type="search" name="q" placeholder="{{ __('site.search_placeholder') }}...">
                        <button class="shrink-0 rounded-none bg-brand px-4 py-2 text-xs font-semibold text-white transition hover:bg-navy" type="submit">Search</button>
                    </form>
                </section>

                {{-- Popular Articles --}}
                @if ($popular->isNotEmpty())
                    <section class="overflow-hidden rounded-none border border-slate-200 bg-white shadow-sm">
                        <div class="flex items-center gap-2 bg-navy px-5 py-3 text-white">
                            <i data-lucide="star" class="h-4 w-4 text-brand"></i>
                            <h2 class="font-serif text-lg font-semibold">{{ __('site.popular_articles') }}</h2>
                        </div>
                        <div class="divide-y divide-slate-100">
                            @foreach ($popular as $index => $item)
                                @php $ptr = $item['translation']; $ppost = $item['post']; @endphp
                                <a href="{{ route('article.show', ['locale' => strtolower($ptr->locale), 'slug' => $ptr->slug]) }}" class="group flex items-center gap-3 p-3 transition hover:bg-paper">
                                    <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-brand text-[11px] font-bold text-white">{{ $index + 1 }}</span>
                                    @if ($ppost->featuredMedia)
                                        <img class="h-11 w-14 shrink-0 rounded-none object-cover" src="{{ $ppost->featuredMedia->url() }}" alt="{{ $ptr->featured_image_alt ?: $ptr->title }}" loading="lazy">
                                    @endif
                                    <p class="line-clamp-2 text-xs font-semibold leading-snug text-navy group-hover:text-brand">{{ $ptr->title }}</p>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Orange Newsletter Card --}}
                <section class="rounded-none bg-gradient-to-br from-brand to-brand-dark p-5 text-white shadow-card">
                    <h2 class="font-serif text-xl font-bold">Subscribe to Our Newsletter</h2>
                    <p class="mt-1 text-xs text-white/85">Get the latest articles and updates directly in your inbox.</p>
                    @if (session('newsletter_status'))
                        <p class="mt-3 border border-white/30 bg-white/15 px-3 py-2 text-xs font-medium text-white">{{ session('newsletter_status') }}</p>
                    @endif
                    <form action="{{ route('newsletter.subscribe') }}" method="post" class="mt-4 grid gap-2">
                        @csrf
                        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                        <input class="field !rounded-none !border-0 !py-2.5 !text-sm !text-ink" type="email" name="email" placeholder="Enter your email address" required>
                        <button class="w-full rounded-none bg-navy py-2.5 text-xs font-semibold text-white transition hover:bg-navy-deep" type="submit">Subscribe &rarr;</button>
                    </form>
                    <p class="mt-2 text-[11px] text-white/90">
                        No spam, unsubscribe anytime. See our
                        <a href="{{ route('page.show', 'privacy-policy') }}" class="underline hover:text-white">Privacy Policy</a>.
                    </p>
                </section>

                {{-- Categories Widget --}}
                @if ($categories->isNotEmpty())
                    <section class="rounded-none border border-slate-200 bg-white p-5 shadow-sm">
                        <h2 class="mb-3 flex items-center gap-2 font-serif text-lg font-bold text-navy">
                            <span class="h-4 w-1 rounded-full bg-brand"></span>
                            {{ __('site.categories') }}
                        </h2>
                        <div class="grid gap-2">
                            @foreach ($categories as $cat)
                                @php [$icon, $tone] = $categoryIcons[$cat->slug] ?? ['folder', 'text-brand bg-brand/10']; @endphp
                                <a href="{{ route('category.show', $cat->slug) }}" class="flex items-center gap-2.5 rounded-none border border-slate-100 bg-paper/60 px-3 py-2 text-xs font-semibold text-navy transition hover:border-brand hover:bg-white hover:text-brand">
                                    <span class="grid h-7 w-7 shrink-0 place-items-center rounded-none {{ $tone }}">
                                        <i data-lucide="{{ $icon }}" class="h-3.5 w-3.5"></i>
                                    </span>
                                    <span class="truncate">{{ $cat->displayName($currentLocale) }}</span>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                @include('partials.public.ad-slot', ['placement' => 'sidebar'])
            </aside>
        </div>
    </article>
    {{-- Mobile Quick Back & Scroll-Top Bar --}}
    <div class="go-container mt-6 flex items-center justify-between lg:hidden">
        <a href="{{ route('home') }}" class="inline-flex min-h-[44px] items-center gap-1.5 rounded-none bg-brand px-5 py-2.5 text-xs font-semibold text-white shadow-md">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
            Back to Blog
        </a>
        <button type="button" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })" class="grid h-11 w-11 place-items-center rounded-full bg-navy text-white shadow-md" aria-label="Scroll to top">
            <i data-lucide="arrow-up" class="h-4 w-4"></i>
        </button>
    </div>
@endsection
