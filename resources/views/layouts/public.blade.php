@php
    $seoSettings = \Illuminate\Support\Facades\Schema::hasTable('settings')
        ? \App\Models\Setting::query()->whereIn('key', [
            'site_name', 'site_logo_icon', 'site_favicon', 'site_apple_icon', 'default_seo_title', 'default_seo_description', 'default_seo_keywords',
            'google_analytics_id', 'google_search_console_meta',
            'ads_master_enabled', 'adsense_enabled', 'adsense_publisher_id', 'adsense_auto_ads_enabled', 'adsense_manual_ads_enabled',
            'adsense_verification_method', 'adsense_verification_meta', 'adsense_excluded_pages',
            'cookie_banner_enabled', 'cookie_policy_version', 'cookie_banner_text', 'cookie_expiry_days',
            'announcement_enabled', 'announcement_text', 'announcement_url',
            'onesignal_enabled', 'onesignal_app_id',
        ])->pluck('value', 'key')
        : collect();
    $rawFavicon = trim((string) ($seoSettings['site_favicon'] ?? '')) ?: 'images/brand/favicon.ico';
    $faviconAbs = public_path($rawFavicon);
    $faviconVer = is_file($faviconAbs) ? filemtime($faviconAbs) : time();
    $siteFavicon = asset($rawFavicon).'?v='.$faviconVer;
    $hasCustomFavicon = $rawFavicon !== 'images/brand/favicon.ico';
    $siteAppleIcon = asset(($seoSettings['site_apple_icon'] ?? '') ?: 'images/brand/favicon-180x180.png').'?v='.$faviconVer;
    $gaId = trim((string) ($seoSettings['google_analytics_id'] ?? ''));
    $gscMeta = trim((string) ($seoSettings['google_search_console_meta'] ?? ''));
    $adsMasterOn = ($seoSettings['ads_master_enabled'] ?? '1') !== '0';
    $adsenseEnabled = ($seoSettings['adsense_enabled'] ?? '0') === '1';
    $adsenseAutoAds = ($seoSettings['adsense_auto_ads_enabled'] ?? '0') === '1';
    $adsenseManualAds = ($seoSettings['adsense_manual_ads_enabled'] ?? '1') !== '0';
    $adsenseVerifyMethod = trim((string) ($seoSettings['adsense_verification_method'] ?? 'ads_txt'));
    $adsenseVerifyMeta = trim((string) ($seoSettings['adsense_verification_meta'] ?? ''));
    $adsenseExcludedPages = json_decode((string) ($seoSettings['adsense_excluded_pages'] ?? '[]'), true);
    if (! is_array($adsenseExcludedPages)) {
        $adsenseExcludedPages = [];
    }
    $currentPageType = match (true) {
        request()->routeIs('home') => 'home',
        request()->routeIs('category.*') => 'category',
        request()->routeIs('article.*') => 'article',
        request()->routeIs('page.*') => 'page',
        request()->routeIs('search') => 'search',
        request()->routeIs('author.*') => 'author',
        default => 'other',
    };
    $adsensePageExcluded = in_array($currentPageType, $adsenseExcludedPages, true);
    $adsenseId = trim((string) ($seoSettings['adsense_publisher_id'] ?? ''));
    $cookieBannerEnabled = ($seoSettings['cookie_banner_enabled'] ?? '1') !== '0';
    $cookiePolicyVersion = trim((string) ($seoSettings['cookie_policy_version'] ?? '')) ?: '1.0';
    $cookieExpiryDays = max(1, min(365, (int) ($seoSettings['cookie_expiry_days'] ?? 180)));
    $announcementEnabled = ($seoSettings['announcement_enabled'] ?? '0') === '1';
    $announcementText = trim((string) ($seoSettings['announcement_text'] ?? ''));
    $announcementUrl = trim((string) ($seoSettings['announcement_url'] ?? ''));
    $validGaId = ($gaId !== '' && preg_match('/^G-[A-Z0-9]+$/i', $gaId)) ? $gaId : '';
    $normalizedAdsenseId = ($adsenseId !== '' && preg_match('/^(ca-)?pub-[0-9]{16}$/i', $adsenseId))
        ? (str_starts_with(strtolower($adsenseId), 'ca-') ? strtolower($adsenseId) : 'ca-'.strtolower($adsenseId))
        : '';
    $validAdsenseId = ($adsMasterOn && $adsenseEnabled && ! $adsensePageExcluded && ($adsenseAutoAds || $adsenseManualAds)) ? $normalizedAdsenseId : '';
    $onesignalEnabled = ($seoSettings['onesignal_enabled'] ?? '0') === '1';
    $rawOneSignalId = trim((string) ($seoSettings['onesignal_app_id'] ?? ''));
    $validOneSignalId = ($onesignalEnabled && preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $rawOneSignalId)) ? $rawOneSignalId : '';
    $defaultTitle = ($seoSettings['default_seo_title'] ?? '') ?: ($seoSettings['site_name'] ?? 'GyanOrbit');
    $defaultDesc = ($seoSettings['default_seo_description'] ?? '') ?: 'Explore Knowledge. Discover More.';
    $defaultKeywords = trim((string) ($seoSettings['default_seo_keywords'] ?? ''));
    $defaultOgImage = asset(($seoSettings['site_logo_icon'] ?? '') ?: 'images/brand/gyanorbit-icon-512.png');
    $ogLocale = match (app()->getLocale()) {
        'hi', 'hi-Latn' => 'hi_IN',
        default => 'en_IN',
    };
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $defaultTitle)</title>
    @hasSection('robots')
        <meta name="robots" content="@yield('robots')">
    @endif
    <link rel="icon" href="{{ $siteFavicon }}">
    <link rel="shortcut icon" href="{{ $siteFavicon }}">
    @if (! $hasCustomFavicon)
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/brand/favicon-32x32.png') }}?v={{ $faviconVer }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/brand/favicon-16x16.png') }}?v={{ $faviconVer }}">
    @endif
    <link rel="apple-touch-icon" sizes="180x180" href="{{ $siteAppleIcon }}">
    <link rel="alternate" type="application/rss+xml" title="{{ $seoSettings['site_name'] ?? 'GyanOrbit' }} RSS Feed" href="{{ route('seo.feed') }}">
    <meta name="description" content="@yield('description', $defaultDesc)">
    @if (trim($__env->yieldContent('keywords')) !== '')
        <meta name="keywords" content="@yield('keywords')">
    @elseif ($defaultKeywords !== '')
        <meta name="keywords" content="{{ $defaultKeywords }}">
    @endif
    @if ($gscMeta !== '')
        <meta name="google-site-verification" content="{{ $gscMeta }}">
    @endif
    @if ($adsenseEnabled && $normalizedAdsenseId !== '')
        <meta name="google-adsense-account" content="{{ $adsenseVerifyMeta !== '' && $adsenseVerifyMethod === 'meta' ? $adsenseVerifyMeta : $normalizedAdsenseId }}">
    @elseif ($adsenseVerifyMethod === 'meta' && $adsenseVerifyMeta !== '')
        <meta name="google-adsense-account" content="{{ $adsenseVerifyMeta }}">
    @endif
    @php
        $bingMsvalidate = trim((string) ($seoSettings['bing_webmaster_id'] ?? ''));
    @endphp
    @if ($bingMsvalidate !== '')
        <meta name="msvalidate.01" content="{{ $bingMsvalidate }}">
    @endif
    <meta property="og:locale" content="{{ $ogLocale }}">
    @hasSection('seo')
        @yield('seo')
    @else
        <link rel="canonical" href="{{ url()->current() }}">
        <meta property="og:site_name" content="{{ $seoSettings['site_name'] ?? 'GyanOrbit' }}">
        <meta property="og:type" content="website">
        <meta property="og:title" content="@yield('title', $defaultTitle)">
        <meta property="og:description" content="@yield('description', $defaultDesc)">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ $defaultOgImage }}">
        <meta name="twitter:card" content="summary">
        <meta name="twitter:image" content="{{ $defaultOgImage }}">
    @endif
    {{-- Google Consent Mode v2: default ALL optional storage to denied BEFORE any tracking scripts --}}
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('consent', 'default', {
            analytics_storage: 'denied',
            ad_storage: 'denied',
            ad_user_data: 'denied',
            ad_personalization: 'denied',
            functionality_storage: 'denied',
            personalization_storage: 'denied',
            wait_for_update: 500
        });
        window.GyanOrbitCMPConfig = {
            enabled: @json($cookieBannerEnabled),
            version: @json($cookiePolicyVersion),
            expiryDays: @json($cookieExpiryDays),
            endpoint: @json(route('cookie.consent.store')),
            gaId: @json($validGaId),
            adsenseId: @json($validAdsenseId),
            adsenseAutoAds: @json($adsenseEnabled && $adsenseAutoAds && ! $adsensePageExcluded),
            adsenseManualAds: @json($adsenseEnabled && $adsenseManualAds && ! $adsensePageExcluded),
        };
    </script>
    @include('partials.assets')
    @php $appCssUrl = asset('css/app.min.css').'?v='.(is_file(public_path('css/app.min.css')) ? filemtime(public_path('css/app.min.css')) : '1'); @endphp
    <link rel="preload" as="style" href="{{ $appCssUrl }}" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ $appCssUrl }}"></noscript>
    <style>
        /* Global Hindi / Devanagari Typography Fix: prevents matra clipping & line overlap */
        html[lang="hi"] body {
            font-family: "Noto Sans Devanagari", "Source Sans 3", system-ui, sans-serif;
            line-height: 1.75;
        }
        html[lang="hi"] .font-serif,
        html[lang="hi"] h1,
        html[lang="hi"] h2,
        html[lang="hi"] h3,
        html[lang="hi"] h4 {
            font-family: "Noto Sans Devanagari", "Source Sans 3", system-ui, sans-serif;
            letter-spacing: 0 !important;
        }
        html[lang="hi"] .fluid-h1,
        html[lang="hi"] h1 {
            line-height: 1.42 !important;
        }
        html[lang="hi"] .fluid-h2,
        html[lang="hi"] h2 {
            line-height: 1.45 !important;
        }
        html[lang="hi"] .fluid-h3,
        html[lang="hi"] h3,
        html[lang="hi"] h4 {
            line-height: 1.5 !important;
        }
        html[lang="hi"] .leading-tight,
        html[lang="hi"] .leading-snug,
        html[lang="hi"] .leading-none {
            line-height: 1.5 !important;
        }
        html[lang="hi"] .line-clamp-2,
        html[lang="hi"] .line-clamp-3 {
            padding-top: 0.14em;
            padding-bottom: 0.14em;
            line-height: 1.55 !important;
        }
        html[lang="hi"] .prose-article {
            font-family: "Noto Sans Devanagari", "Source Sans 3", system-ui, sans-serif;
            line-height: 1.9;
        }
        html[lang="hi"] .prose-article p,
        html[lang="hi"] .prose-article li {
            line-height: 1.9;
        }
        html[lang="hi"] header a,
        html[lang="hi"] nav a {
            line-height: 1.5;
        }

        :root[data-theme="dark"],
        body.dark-mode {
            --color-bg: #0f172a;
            --color-surface: #1e293b;
            --color-text: #f1f5f9;
            --color-text-muted: #94a3b8;
            --color-border: #334155;
            --color-card: #1e293b;
        }
        body.dark-mode {
            background: #0f172a !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
        }
        /* Surfaces */
        body.dark-mode header,
        body.dark-mode .bg-white,
        body.dark-mode .bg-white\/95 { background: #1e293b !important; }
        body.dark-mode .bg-slate-50,
        body.dark-mode .bg-slate-100,
        body.dark-mode .bg-paper,
        body.dark-mode .bg-\[\#F5F6F8\],
        body.dark-mode .bg-\[\#F9FAFB\] { background: #162032 !important; }
        body.dark-mode .bg-navy { background: #0f172a !important; }
        body.dark-mode .bg-navy-deep { background: #020617 !important; }

        /* Headings & Main Text */
        body.dark-mode h1,
        body.dark-mode h2,
        body.dark-mode h3,
        body.dark-mode h4,
        body.dark-mode .text-navy,
        body.dark-mode .text-ink,
        body.dark-mode .text-slate-900,
        body.dark-mode .text-slate-800 { color: #f8fafc !important; }
        body.dark-mode .text-navy\/85,
        body.dark-mode .text-navy\/80,
        body.dark-mode .text-navy\/70,
        body.dark-mode .text-ink\/85,
        body.dark-mode .text-ink\/80 { color: #e2e8f0 !important; }
        body.dark-mode .text-ink\/75,
        body.dark-mode .text-ink\/70,
        body.dark-mode .text-ink\/65,
        body.dark-mode .text-ink\/60,
        body.dark-mode .text-slate-700,
        body.dark-mode .text-slate-600 { color: #cbd5e1 !important; }
        body.dark-mode .text-ink\/50,
        body.dark-mode .text-slate-500,
        body.dark-mode .text-slate-400 { color: #94a3b8 !important; }

        /* Keep white text crisp inside colored/dark buttons & badges */
        body.dark-mode .text-white { color: #ffffff !important; }
        body.dark-mode .text-white\/85,
        body.dark-mode .text-white\/80 { color: rgba(255, 255, 255, 0.88) !important; }

        /* Brand Orange Accent: brighten for dark backgrounds so contrast passes WCAG AA */
        body.dark-mode .text-\[\#B85100\],
        body.dark-mode .text-brand { color: #fb923c !important; }
        body.dark-mode .hover\:text-\[\#B85100\]:hover,
        body.dark-mode .hover\:text-brand:hover,
        body.dark-mode .group:hover .group-hover\:text-brand,
        body.dark-mode .group:hover .group-hover\:text-\[\#B85100\] { color: #fdba74 !important; }
        body.dark-mode .bg-brand.text-white,
        body.dark-mode .bg-\[\#B85100\].text-white { color: #ffffff !important; }

        /* Borders & Dividers */
        body.dark-mode .border-slate-300,
        body.dark-mode .border-slate-200,
        body.dark-mode .border-slate-200\/80,
        body.dark-mode .border-slate-100 { border-color: #334155 !important; }
        body.dark-mode .divide-slate-200 > *,
        body.dark-mode .divide-slate-100 > * { border-color: #334155 !important; }
        body.dark-mode .shadow-sm,
        body.dark-mode .shadow-card { box-shadow: 0 0 0 1px #334155 !important; }

        /* Form Inputs */
        body.dark-mode .field,
        body.dark-mode input[type="search"],
        body.dark-mode input[type="email"],
        body.dark-mode input[type="text"],
        body.dark-mode select,
        body.dark-mode textarea {
            background: #0f172a !important;
            color: #f8fafc !important;
            border-color: #475569 !important;
        }
        body.dark-mode input::placeholder,
        body.dark-mode textarea::placeholder { color: #94a3b8 !important; }

        /* Keep Newsletter white input readable inside dark footer/band */
        body.dark-mode #newsletter input[type="email"] {
            background: #1e293b !important;
            color: #f8fafc !important;
            border: 1px solid #475569 !important;
        }

        /* Article Body Typography */
        body.dark-mode .prose-article,
        body.dark-mode .prose-article p,
        body.dark-mode .prose-article li { color: #e2e8f0 !important; }
        body.dark-mode .prose-article h1,
        body.dark-mode .prose-article h2,
        body.dark-mode .prose-article h3,
        body.dark-mode .prose-article h4,
        body.dark-mode .prose-article strong { color: #f8fafc !important; }
        body.dark-mode .prose-article a { color: #60a5fa !important; }
        body.dark-mode .prose-article blockquote {
            background: #162032 !important;
            border-left-color: #fb923c !important;
            color: #e2e8f0 !important;
        }
        body.dark-mode .prose-article code {
            background: #0f172a !important;
            color: #fdba74 !important;
        }

        /* Theme Toggle Icon Swap */
        body.dark-mode [data-theme-icon-sun] { display: none !important; }
        body.dark-mode [data-theme-icon-moon] { display: block !important; }
        body:not(.dark-mode) [data-theme-icon-sun] { display: block !important; }
        body:not(.dark-mode) [data-theme-icon-moon] { display: none !important; }

        /* Keep header logo clearly visible on dark navbar */
        body.dark-mode header img {
            background: #ffffff;
            padding: 2px 6px;
        }
    </style>
    <style>
        /* Rating stars */
        .rating-stars { display: inline-flex; gap: 2px; color: #f59e0b; }
        .rating-stars .star { font-size: 1.1rem; line-height: 1; }
        .rating-stars .star.empty { color: #cbd5e1; }
        .rating-text { font-size: 0.875rem; font-weight: 600; color: #334155; margin-left: 6px; vertical-align: middle; }
        body.dark-mode .rating-text { color: #e2e8f0; }

        /* Product box */
        .product-box { display: flex; flex-direction: column; border: 1px solid #e2e8f0; border-radius: 0.5rem; padding: 1rem; background: #ffffff; transition: transform .2s, box-shadow .2s; }
        .product-box:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(0,0,0,0.08); border-color: #cbd5e1; }
        body.dark-mode .product-box { background: #1e293b; border-color: #334155; }
        .product-box .product-badge { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #b85100; background: #fdf4e7; padding: 2px 8px; border-radius: 9999px; width: fit-content; }
        .product-box h3 { font-size: 1.125rem; font-weight: 700; margin: 0.5rem 0 0.25rem; color: #0f172a; }
        body.dark-mode .product-box h3 { color: #f1f5f9; }
        .product-box .product-price { font-size: 1.25rem; font-weight: 800; color: #0f172a; margin: 0.25rem 0 0.75rem; }
        body.dark-mode .product-box .product-price { color: #f1f5f9; }
        .product-box .product-btn { display: inline-block; width: 100%; text-align: center; background: #b85100; color: #fff; padding: 0.5rem 1rem; border-radius: 0.375rem; font-weight: 600; text-decoration: none; font-size: 0.875rem; }
        .product-box .product-btn:hover { background: #994300; }
        body.dark-mode .product-box .product-btn { background: #b85100; }

        /* Comparison box */
        .comparison-box { border: 1px solid #e2e8f0; border-radius: 0.75rem; overflow: hidden; background: #ffffff; margin: 1rem 0; display: grid; grid-template-columns: 1fr 1fr 1fr; }
        body.dark-mode .comparison-box { background: #1e293b; border-color: #334155; }
        .comparison-col { border-right: 1px solid #e2e8f0; padding: 1rem; display: flex; flex-direction: column; }
        body.dark-mode .comparison-col { border-color: #334155; }
        .comparison-col:last-child { border-right: none; }
        .comparison-col.best { border-top: 4px solid #b85100; background: #fdf4e7; }
        body.dark-mode .comparison-col.best { background: #2d1b0e; }
        .comparison-col .col-label { font-size: 0.875rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; margin-bottom: 0.5rem; }
        .comparison-col.best .col-label { color: #b85100; }
        .comparison-col h3 { font-size: 1.125rem; font-weight: 800; color: #0f172a; margin: 0 0 0.5rem; }
        body.dark-mode .comparison-col h3 { color: #f1f5f9; }
        .comparison-col .col-price { font-size: 1.125rem; font-weight: 700; color: #b85100; margin-bottom: 0.75rem; }
        .comparison-col ul { list-style: none; padding: 0; margin: 0 0 1rem; flex: 1; }
        .comparison-col ul li { padding: 0.35rem 0; border-bottom: 1px solid #f1f5f9; font-size: 0.875rem; color: #334155; display: flex; align-items: center; gap: 0.5rem; }
        body.dark-mode .comparison-col ul li { border-color: #334155; color: #94a3b8; }
        .comparison-col .col-btn { margin-top: auto; display: block; text-align: center; background: #0f172a; color: #fff; padding: 0.5rem; border-radius: 0.375rem; font-weight: 600; text-decoration: none; font-size: 0.875rem; }
        .comparison-col .col-btn:hover { background: #1e293b; }
        body.dark-mode .comparison-col .col-btn { background: #f1f5f9; color: #0f172a; }
        body.dark-mode .comparison-col .col-btn:hover { background: #e2e8f0; }

        /* Print-Friendly Article Styles (Save as PDF / Print) */
        @media print {
            header,
            footer,
            aside,
            nav[aria-label="Mobile app navigation"],
            nav[aria-label="Breadcrumb"],
            [data-cookie-banner],
            [data-cookie-modal],
            [data-saved-drawer],
            [data-sticky-ad],
            [data-reading-progress],
            [data-feedback-box],
            [data-exit-intent],
            [role="complementary"],
            .reading-progress,
            button,
            form {
                display: none !important;
            }
            body,
            main,
            article {
                background: #ffffff !important;
                color: #000000 !important;
                padding: 0 !important;
                margin: 0 !important;
                border: 0 !important;
                box-shadow: none !important;
            }
            .go-container {
                width: 100% !important;
                max-width: 100% !important;
            }
            a {
                color: #000000 !important;
                text-decoration: underline !important;
            }
            .prose-article h2,
            .prose-article h3 {
                page-break-after: avoid;
            }
            .prose-article img {
                max-width: 100% !important;
                page-break-inside: avoid;
            }
        }
    </style>
    @if ($validOneSignalId !== '' && ! in_array(request()->getHost(), ['localhost', '127.0.0.1'], true))
        <script src="https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js" defer></script>
        <script>
            window.OneSignalDeferred = window.OneSignalDeferred || [];
            OneSignalDeferred.push(async function(OneSignal) {
                await OneSignal.init({
                    appId: @json($validOneSignalId),
                    safari_web_id: "web.onesignal.auto.092506a7-b452-4a06-a822-c1d343884087",
                    notifyButton: {
                        enable: true,
                    },
                });
                if (!OneSignal.User.PushSubscription.optedIn) {
                    setTimeout(function() {
                        OneSignal.Slidedown.promptPush();
                    }, 2500);
                }
            });
        </script>
    @endif
</head>
<body class="min-h-screen bg-paper pb-16 font-sans text-ink antialiased lg:pb-0">
    <div class="reading-progress" data-reading-progress aria-hidden="true"></div>
    @if ($announcementEnabled && $announcementText !== '')
        <div class="bg-navy-deep px-4 py-2 text-center text-xs font-medium text-white">
            <div class="go-container flex flex-wrap items-center justify-center gap-2">
                <span>{{ $announcementText }}</span>
                @if ($announcementUrl !== '' && preg_match('/^(https?:\/\/|\/)/i', $announcementUrl))
                    <a href="{{ $announcementUrl }}" class="font-bold text-brand underline hover:text-white">Learn more &rarr;</a>
                @endif
            </div>
        </div>
    @endif
    @include('partials.public.header')
    @include('partials.public.ad-slot', ['placement' => 'header_top'])
    @include('partials.public.ad-slot', ['placement' => 'below_nav'])
    <main>
        @yield('content')
    </main>
    @include('partials.public.ad-slot', ['placement' => 'before_footer'])
    @include('partials.public.footer')
    @include('partials.public.saved-drawer')
    @include('partials.public.cookie-consent')
    @include('partials.public.mobile-bottom-nav')
    @include('partials.public.ad-slot', ['placement' => 'mobile_sticky'])
    @include('partials.public.exit-intent')
    <script src="{{ asset('js/app.js') }}?v={{ is_file(public_path('js/app.js')) ? filemtime(public_path('js/app.js')) : '1' }}" defer></script>
</body>
</html>
