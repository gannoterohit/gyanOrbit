@php
    $locales = config('gyanorbit.locales');
    $current = app()->getLocale();
    $headerSettings = \Illuminate\Support\Facades\Schema::hasTable('settings')
        ? \App\Models\Setting::allCached()
        : [];
    $headerBrand = ($headerSettings['site_name'] ?? '') ?: 'GyanOrbit';
    $headerLogo = asset(($headerSettings['site_logo'] ?? '') ?: 'images/brand/gyanorbit-logo-720x180.png');
@endphp
<header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur-md">
    <div class="go-container flex items-center justify-between gap-2 py-3 sm:gap-4">
        <a href="{{ route('home') }}" class="flex min-w-0 shrink-0 items-center" aria-label="{{ $headerBrand }}">
            <img src="{{ $headerLogo }}" alt="{{ $headerBrand }}" width="120" height="40" class="h-8 w-auto object-contain sm:h-10">
        </a>

        <nav class="hidden items-center gap-7 text-sm font-semibold text-navy/80 lg:flex" aria-label="Primary">
            <a class="transition hover:text-brand {{ request()->routeIs('home') ? 'text-brand' : '' }}" href="{{ route('home') }}">{{ __('site.home') }}</a>
            <a class="transition hover:text-brand" href="{{ route('home') }}#categories">{{ __('site.categories') }}</a>
            <a class="transition hover:text-brand {{ request()->routeIs('search') ? 'text-brand' : '' }}" href="{{ route('search') }}">{{ __('site.latest') }}</a>
            <a class="transition hover:text-brand" href="{{ route('page.show', 'about-us') }}">About</a>
            <a class="transition hover:text-brand" href="{{ route('page.show', 'contact-us') }}">Contact</a>
        </nav>

        <div class="flex items-center gap-2.5">
            <form class="hidden xl:block" action="{{ route('search') }}" method="get" role="search">
                <label class="sr-only" for="site-search">{{ __('site.search_button') }}</label>
                <div class="relative">
                    <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                    <input id="site-search" class="w-56 rounded border border-slate-200 bg-slate-50 py-1.5 pl-9 pr-4 text-sm text-navy placeholder:text-slate-400 focus:border-brand focus:bg-white focus:outline-none" type="search" name="q" placeholder="{{ __('site.search_placeholder') }}..." value="{{ request('q') }}">
                </div>
            </form>

            <form action="{{ route('locale.update') }}" method="post">
                @csrf
                <label class="sr-only" for="locale-header">Language</label>
                <select id="locale-header" name="locale" onchange="this.form.submit()" class="cursor-pointer rounded border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-navy hover:border-brand focus:border-brand focus:outline-none">
                    @foreach ($locales as $code => $locale)
                        <option value="{{ $code }}" @selected($current === $code)>{{ $locale['native'] }}</option>
                    @endforeach
                </select>
            </form>

            <a class="hidden rounded bg-navy px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-brand lg:inline-flex" href="{{ route('admin.login') }}">{{ __('site.admin') }}</a>

            <button class="touch-target inline-flex h-10 w-10 items-center justify-center rounded border border-slate-200 text-navy transition hover:border-brand hover:text-brand lg:hidden" type="button" data-nav-toggle aria-expanded="false" aria-controls="mobile-nav" aria-label="Menu">
                <i data-lucide="menu" class="h-4 w-4"></i>
            </button>
        </div>
    </div>

    <div id="mobile-nav" data-nav-menu class="hidden border-t border-slate-200 bg-white px-4 py-4 shadow-lg lg:hidden">
        <form class="mb-3" action="{{ route('search') }}" method="get" role="search">
            <div class="relative">
                <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input class="w-full rounded border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm text-navy focus:border-brand focus:bg-white focus:outline-none" type="search" name="q" placeholder="{{ __('site.search_placeholder') }}..." value="{{ request('q') }}">
            </div>
        </form>
        <nav class="grid gap-1 text-sm font-semibold text-navy" aria-label="Mobile">
            <a class="rounded px-3 py-2.5 hover:bg-paper hover:text-brand" href="{{ route('home') }}">{{ __('site.home') }}</a>
            <a class="rounded px-3 py-2.5 hover:bg-paper hover:text-brand" href="{{ route('search') }}">{{ __('site.latest') }}</a>
            <a class="rounded px-3 py-2.5 hover:bg-paper hover:text-brand" href="{{ route('home') }}#categories">{{ __('site.categories') }}</a>
            <a class="rounded px-3 py-2.5 hover:bg-paper hover:text-brand" href="{{ route('page.show', 'about-us') }}">About Us</a>
            <a class="rounded px-3 py-2.5 hover:bg-paper hover:text-brand" href="{{ route('page.show', 'contact-us') }}">Contact Us</a>
            <a class="mt-2 rounded bg-navy px-4 py-2.5 text-center text-white hover:bg-brand" href="{{ route('admin.login') }}">{{ __('site.admin') }}</a>
        </nav>
    </div>
</header>
