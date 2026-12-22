@php
    $locales = config('gyanorbit.locales');
    $current = app()->getLocale();
    $headerSettings = \Illuminate\Support\Facades\Schema::hasTable('settings')
        ? \App\Models\Setting::query()->whereIn('key', [
            'site_name', 'site_tagline', 'site_logo', 'site_logo_icon', 'social_facebook', 'social_instagram', 'social_twitter', 'social_youtube', 'social_linkedin',
        ])->pluck('value', 'key')
        : collect();
    $headerBrand = ($headerSettings['site_name'] ?? '') ?: 'GyanOrbit';
    $headerTagline = ($headerSettings['site_tagline'] ?? '') ?: config('gyanorbit.tagline');
    $headerLogo = asset(($headerSettings['site_logo'] ?? '') ?: 'images/brand/gyanorbit-logo-720x180.png');
    $headerSocials = collect([
        'social_facebook' => 'facebook',
        'social_youtube' => 'youtube',
        'social_twitter' => 'twitter',
        'social_linkedin' => 'linkedin',
        'social_instagram' => 'instagram',
    ])->filter(fn ($icon, $key) => trim((string) ($headerSettings[$key] ?? '')) !== '');
@endphp
<div class="hidden bg-navy-deep text-xs text-white/80 sm:block">
    <div class="mx-auto flex max-w-[1600px] items-center justify-between gap-4 px-4 py-1.5 sm:px-6 lg:px-10 xl:px-12">
        <div class="flex items-center gap-3 truncate">
            <span class="inline-flex items-center gap-1.5 text-white/70">
                <i data-lucide="calendar" class="h-3.5 w-3.5 text-brand"></i>
                {{ now()->format('D, M d, Y') }}
            </span>
            <span class="text-white/25">|</span>
            <span class="truncate font-medium text-white/85">{{ $headerTagline }}</span>
        </div>
        <div class="flex items-center gap-3">
            @foreach ($headerSocials as $key => $icon)
                <a href="{{ $headerSettings[$key] }}" target="_blank" rel="noopener noreferrer" class="text-white/70 transition hover:text-brand" aria-label="{{ ucfirst($icon) }}">
                    <i data-lucide="{{ $icon }}" class="h-3.5 w-3.5"></i>
                </a>
            @endforeach
            <form action="{{ route('locale.update') }}" method="post" class="inline-flex items-center gap-1">
                @csrf
                <i data-lucide="globe" class="h-3.5 w-3.5 text-brand"></i>
                <label class="sr-only" for="locale-topbar">Language</label>
                <select id="locale-topbar" name="locale" onchange="this.form.submit()" class="cursor-pointer bg-transparent text-xs font-semibold text-white focus:outline-none">
                    @foreach ($locales as $code => $locale)
                        <option class="text-navy" value="{{ $code }}" @selected($current === $code)>{{ $locale['native'] }}</option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>
</div>

<header class="sticky top-0 z-40 border-b border-navy/10 bg-white/95 backdrop-blur-md">
    <div class="mx-auto flex max-w-[1600px] items-center gap-3 px-4 py-3 sm:px-6 lg:px-10 xl:px-12">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center group" aria-label="{{ $headerBrand }}">
            <img src="{{ $headerLogo }}" alt="{{ $headerBrand }}" class="h-9 w-auto object-contain sm:h-10">
        </a>

        <nav class="ml-6 hidden items-center gap-1 text-sm font-semibold text-navy/85 lg:flex" aria-label="Primary">
            <a class="rounded-full px-4 py-2 transition {{ request()->routeIs('home') ? 'bg-brand text-white shadow-sm' : 'hover:bg-paper hover:text-brand' }}" href="{{ route('home') }}">{{ __('site.home') }}</a>
            <a class="rounded-full px-3.5 py-2 transition hover:bg-paper hover:text-brand" href="{{ route('home') }}#categories">{{ __('site.categories') }}</a>
            <a class="rounded-full px-3.5 py-2 transition {{ request()->routeIs('search') ? 'text-brand' : 'hover:bg-paper hover:text-brand' }}" href="{{ route('search') }}">{{ __('site.latest') }}</a>
            <a class="rounded-full px-3.5 py-2 transition hover:bg-paper hover:text-brand" href="{{ route('page.show', 'about-us') }}">About Us</a>
            <a class="rounded-full px-3.5 py-2 transition hover:bg-paper hover:text-brand" href="{{ route('page.show', 'contact-us') }}">Contact Us</a>
        </nav>

        <form class="ml-auto hidden min-w-0 flex-1 max-w-xs xl:block" action="{{ route('search') }}" method="get" role="search">
            <label class="sr-only" for="site-search">{{ __('site.search_button') }}</label>
            <div class="relative flex items-center">
                <input id="site-search" class="field !rounded-full !py-2 !pl-4 !pr-11 !text-sm !bg-paper/80 focus:!bg-white" type="search" name="q" placeholder="{{ __('site.search_placeholder') }}..." value="{{ request('q') }}">
                <button type="submit" class="absolute right-1 grid h-8 w-8 place-items-center rounded-full bg-brand text-white transition hover:bg-navy" aria-label="{{ __('site.search_button') }}">
                    <i data-lucide="search" class="h-4 w-4"></i>
                </button>
            </div>
        </form>

        <div class="ml-auto flex items-center gap-2 xl:ml-0">
            {{-- Inline Language Switcher Pill on Mobile --}}
            <form class="sm:hidden" action="{{ route('locale.update') }}" method="post">
                @csrf
                <label class="sr-only" for="locale-header-mobile">Language</label>
                <select id="locale-header-mobile" name="locale" onchange="this.form.submit()" class="rounded-full border border-slate-200 bg-paper px-2.5 py-1.5 text-[11px] font-semibold text-navy focus:border-brand focus:outline-none">
                    @foreach ($locales as $code => $locale)
                        <option value="{{ $code }}" @selected($current === $code)>{{ $locale['native'] }}</option>
                    @endforeach
                </select>
            </form>

            <a class="hidden items-center gap-1.5 rounded-full bg-navy px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-brand lg:inline-flex" href="{{ route('admin.login') }}">
                <i data-lucide="shield-check" class="h-3.5 w-3.5"></i>
                {{ __('site.admin') }}
            </a>

            <button class="inline-flex items-center gap-1.5 rounded-full border border-navy/15 bg-white px-3 py-2 text-xs font-semibold text-navy transition hover:border-brand hover:text-brand lg:hidden" type="button" data-nav-toggle aria-expanded="false" aria-controls="mobile-nav">
                <i data-lucide="menu" class="h-4 w-4"></i>
                <span>Menu</span>
            </button>
        </div>
    </div>

    <div id="mobile-nav" data-nav-menu class="hidden border-t border-navy/10 bg-white px-4 py-5 shadow-lg lg:hidden">
        <form class="mb-4" action="{{ route('search') }}" method="get" role="search">
            <div class="relative flex items-center">
                <input class="field !rounded-full !py-2.5 !pl-4 !pr-12" type="search" name="q" placeholder="{{ __('site.search_placeholder') }}..." value="{{ request('q') }}">
                <button type="submit" class="absolute right-1.5 grid h-8 w-8 place-items-center rounded-full bg-brand text-white" aria-label="{{ __('site.search_button') }}">
                    <i data-lucide="search" class="h-4 w-4"></i>
                </button>
            </div>
        </form>
        <nav class="grid gap-1 text-sm font-semibold text-navy" aria-label="Mobile">
            <a class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 hover:bg-paper hover:text-brand" href="{{ route('home') }}"><i data-lucide="home" class="h-4 w-4 text-ink/50"></i>{{ __('site.home') }}</a>
            <a class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 hover:bg-paper hover:text-brand" href="{{ route('search') }}"><i data-lucide="compass" class="h-4 w-4 text-ink/50"></i>{{ __('site.latest') }}</a>
            <a class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 hover:bg-paper hover:text-brand" href="{{ route('home') }}#categories"><i data-lucide="layout-grid" class="h-4 w-4 text-ink/50"></i>{{ __('site.categories') }}</a>
            <a class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 hover:bg-paper hover:text-brand" href="{{ route('page.show', 'about-us') }}"><i data-lucide="info" class="h-4 w-4 text-ink/50"></i>About Us</a>
            <a class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 hover:bg-paper hover:text-brand" href="{{ route('page.show', 'contact-us') }}"><i data-lucide="mail" class="h-4 w-4 text-ink/50"></i>Contact Us</a>
            <a class="mt-2 flex items-center justify-center gap-2 rounded-full bg-navy px-4 py-2.5 text-white hover:bg-brand" href="{{ route('admin.login') }}"><i data-lucide="shield-check" class="h-4 w-4"></i>{{ __('site.admin') }}</a>
        </nav>
        <form class="mt-4 sm:hidden" action="{{ route('locale.update') }}" method="post">
            @csrf
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/50" for="locale-mobile">Language</label>
            <select id="locale-mobile" class="field" name="locale" onchange="this.form.submit()">
                @foreach ($locales as $code => $locale)
                    <option value="{{ $code }}" @selected($current === $code)>{{ $locale['native'] }}</option>
                @endforeach
            </select>
        </form>
    </div>
</header>
