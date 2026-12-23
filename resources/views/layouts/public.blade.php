@php
    $seoSettings = \Illuminate\Support\Facades\Schema::hasTable('settings')
        ? \App\Models\Setting::query()->whereIn('key', [
            'site_name', 'site_logo_icon', 'site_favicon', 'site_apple_icon', 'default_seo_title', 'default_seo_description', 'default_seo_keywords',
            'google_analytics_id', 'google_search_console_meta', 'adsense_publisher_id',
            'cookie_banner_enabled', 'cookie_policy_version', 'cookie_banner_text', 'cookie_expiry_days',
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
    $adsenseId = trim((string) ($seoSettings['adsense_publisher_id'] ?? ''));
    $cookieBannerEnabled = ($seoSettings['cookie_banner_enabled'] ?? '1') !== '0';
    $cookiePolicyVersion = trim((string) ($seoSettings['cookie_policy_version'] ?? '')) ?: '1.0';
    $cookieExpiryDays = max(1, min(365, (int) ($seoSettings['cookie_expiry_days'] ?? 180)));
    $validGaId = ($gaId !== '' && preg_match('/^G-[A-Z0-9]+$/i', $gaId)) ? $gaId : '';
    $validAdsenseId = ($adsenseId !== '' && preg_match('/^ca-pub-[0-9]+$/i', $adsenseId)) ? $adsenseId : '';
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
        };
    </script>
    @include('partials.assets')
    <link rel="stylesheet" href="{{ asset('css/app.min.css') }}?v={{ is_file(public_path('css/app.min.css')) ? filemtime(public_path('css/app.min.css')) : '1' }}">
</head>
<body class="min-h-screen bg-paper pb-16 font-sans text-ink antialiased lg:pb-0">
    @include('partials.public.header')
    <main>
        @yield('content')
    </main>
    @include('partials.public.footer')
    @include('partials.public.saved-drawer')
    @include('partials.public.cookie-consent')
    @include('partials.public.mobile-bottom-nav')
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
