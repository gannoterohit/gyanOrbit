@php
    $locales = config('gyanorbit.locales');
    $current = app()->getLocale();
    $headerSettings = \Illuminate\Support\Facades\Schema::hasTable('settings')
        ? \App\Models\Setting::allCached()
        : [];
    $headerBrand = ($headerSettings['site_name'] ?? '') ?: 'GyanOrbit';
    $headerLogo = asset(($headerSettings['site_logo'] ?? '') ?: 'images/brand/gyanorbit-logo-720x180.png');
@endphp
<header class="sticky top-0 z-40 border-b border-slate-200 bg-white shadow-[0_4px_16px_-4px_rgba(23,43,77,0.12)]">
    <div class="go-container flex items-center justify-between gap-2 py-3 sm:gap-4">
        <a href="{{ route('home') }}" class="flex min-w-0 shrink-0 items-center" aria-label="{{ $headerBrand }}">
            <img src="{{ $headerLogo }}" alt="{{ $headerBrand }}" width="120" height="40" class="h-8 w-auto object-contain sm:h-10">
        </a>

        <nav class="hidden items-center gap-7 text-sm font-semibold text-navy/85 lg:flex" aria-label="Primary">
            <a class="transition hover:text-[#B85100] {{ request()->routeIs('home') ? 'text-[#B85100]' : '' }}" href="{{ route('home') }}">{{ __('site.home') }}</a>
            <a class="transition hover:text-[#B85100]" href="{{ route('home') }}#categories">{{ __('site.categories') }}</a>
            <a class="transition hover:text-[#B85100] {{ request()->routeIs('search') ? 'text-[#B85100]' : '' }}" href="{{ route('search') }}">{{ __('site.latest') }}</a>
            <a class="transition hover:text-[#B85100]" href="{{ route('page.show', 'about-us') }}">{{ __('site.about') }}</a>
            <a class="transition hover:text-[#B85100]" href="{{ route('page.show', 'contact-us') }}">{{ __('site.contact') }}</a>
        </nav>

        <div class="flex items-center gap-1.5 sm:gap-2.5">
            <form class="relative hidden xl:block" action="{{ route('search') }}" method="get" role="search" data-live-search data-suggest-url="{{ route('search.suggest') }}">
                <label class="sr-only" for="site-search">{{ __('site.search_button') }}</label>
                <div class="relative">
                    <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                    <input id="site-search" autocomplete="off" class="w-56 rounded-none border border-slate-200 bg-slate-50 py-1.5 pl-9 pr-4 text-sm text-navy placeholder:text-slate-400 focus:border-brand focus:bg-white focus:outline-none" type="search" name="q" placeholder="{{ __('site.search_placeholder') }}..." value="{{ request('q') }}">
                </div>
                <div data-live-search-results class="absolute left-0 right-0 top-full z-50 mt-1 hidden border border-slate-200 bg-white shadow-xl"></div>
            </form>

            <button type="button" data-saved-open aria-label="Saved articles" title="Saved articles" class="touch-target relative inline-flex h-10 items-center justify-center gap-1 border border-slate-200 bg-white px-2.5 text-xs font-semibold text-navy transition hover:border-brand hover:text-brand sm:h-9">
                <i data-lucide="bookmark" class="h-4 w-4"></i>
                <span data-saved-count class="hidden bg-brand px-1 text-[10px] font-bold text-white">0</span>
            </button>

            <button type="button" data-theme-toggle aria-label="Dark mode" title="Dark mode" class="touch-target inline-flex h-10 w-10 items-center justify-center rounded-none border border-slate-200 bg-white text-navy transition hover:border-brand hover:text-brand sm:h-9 sm:w-9 sm:px-0">
                <i data-lucide="sun" data-theme-icon-sun class="h-4 w-4"></i>
                <i data-lucide="moon" data-theme-icon-moon class="hidden h-4 w-4"></i>
            </button>

            <div class="relative" data-lang-menu>
                <button type="button" data-lang-menu-toggle aria-expanded="false" aria-haspopup="menu" aria-label="Change language"
                    class="touch-target inline-flex h-10 items-center gap-1.5 rounded-none border border-slate-200 bg-white px-2.5 text-xs font-semibold text-navy transition hover:border-brand hover:text-brand sm:h-9 sm:px-3">
                    <i data-lucide="languages" class="h-4 w-4 text-brand"></i>
                    <span class="hidden sm:inline">{{ match ($current) { 'hi' => 'HI', 'hi-Latn' => 'HI-L', default => strtoupper($current) } }}</span>
                    <i data-lucide="chevron-down" class="hidden h-3.5 w-3.5 text-slate-400 sm:inline"></i>
                </button>

                <div data-lang-menu-panel role="menu" class="absolute right-0 top-full z-50 mt-2 hidden w-44 rounded-none border border-slate-200 bg-white py-1 shadow-lg">
                    @foreach ($locales as $code => $locale)
                        <form action="{{ route('locale.update') }}" method="post">
                            @csrf
                            <input type="hidden" name="locale" value="{{ $code }}">
                            <button type="submit" role="menuitem"
                                class="flex w-full items-center justify-between px-3.5 py-2.5 text-left text-xs font-semibold transition hover:bg-paper hover:text-brand {{ $current === $code ? 'bg-paper/80 text-brand' : 'text-navy' }}">
                                <span>{{ $locale['native'] }}</span>
                                @if ($current === $code)
                                    <i data-lucide="check" class="h-3.5 w-3.5 text-brand"></i>
                                @endif
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>

            <a class="hidden items-center gap-1.5 rounded-none bg-navy px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-brand lg:inline-flex" href="{{ route('home') }}#newsletter">
                {{ __('site.subscribe') }}
                <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
            </a>

            <button class="touch-target inline-flex h-10 w-10 items-center justify-center rounded-none border border-slate-200 text-navy transition hover:border-brand hover:text-brand lg:hidden" type="button" data-nav-toggle aria-expanded="false" aria-controls="mobile-nav" aria-label="Menu">
                <i data-lucide="menu" class="h-4 w-4"></i>
            </button>
        </div>
    </div>

    <div id="mobile-nav" data-nav-menu class="hidden border-t border-slate-200 bg-white px-4 py-4 shadow-lg lg:hidden">
        <form class="mb-3" action="{{ route('search') }}" method="get" role="search">
            <div class="relative">
                <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input class="w-full rounded-none border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm text-navy focus:border-brand focus:bg-white focus:outline-none" type="search" name="q" placeholder="{{ __('site.search_placeholder') }}..." value="{{ request('q') }}">
            </div>
        </form>
        <nav class="grid gap-1 text-sm font-semibold text-navy" aria-label="Mobile">
            <a class="rounded-none px-3 py-2.5 hover:bg-paper hover:text-brand" href="{{ route('home') }}">{{ __('site.home') }}</a>
            <a class="rounded-none px-3 py-2.5 hover:bg-paper hover:text-brand" href="{{ route('search') }}">{{ __('site.latest') }}</a>
            <a class="rounded-none px-3 py-2.5 hover:bg-paper hover:text-brand" href="{{ route('home') }}#categories">{{ __('site.categories') }}</a>
            <a class="rounded-none px-3 py-2.5 hover:bg-paper hover:text-brand" href="{{ route('page.show', 'about-us') }}">{{ __('site.about_us') }}</a>
            <a class="rounded-none px-3 py-2.5 hover:bg-paper hover:text-brand" href="{{ route('page.show', 'contact-us') }}">{{ __('site.contact_us') }}</a>
            <a class="mt-2 inline-flex items-center justify-center gap-1.5 rounded-none bg-navy px-4 py-2.5 text-center text-white hover:bg-brand" href="{{ route('home') }}#newsletter">
                {{ __('site.subscribe') }}
                <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
            </a>
        </nav>
    </div>
</header>
