@php
    $isHome = request()->routeIs('home');
    $isCategories = request()->routeIs('category.*');
    $isSearch = request()->routeIs('search');
    $isAbout = request()->routeIs('page.*');
@endphp
<nav class="fixed inset-x-0 bottom-0 z-50 border-t border-slate-200 bg-white/95 pb-[env(safe-area-inset-bottom)] shadow-[0_-4px_20px_rgba(15,23,42,0.06)] backdrop-blur-md lg:hidden" aria-label="Mobile app navigation">
    <div class="grid grid-cols-5">
        <a href="{{ route('home') }}" class="flex min-h-[56px] flex-col items-center justify-center gap-0.5 py-2 text-[10px] font-semibold transition {{ $isHome ? 'text-[#B85100]' : 'text-ink/70 hover:text-navy' }}">
            <i data-lucide="home" class="h-5 w-5"></i>
            <span>{{ __('site.home') }}</span>
            @if ($isHome)<span class="mt-0.5 h-0.5 w-6 bg-[#B85100]"></span>@endif
        </a>
        <a href="{{ route('home') }}#categories" class="flex min-h-[56px] flex-col items-center justify-center gap-0.5 py-2 text-[10px] font-semibold transition {{ $isCategories ? 'text-[#B85100]' : 'text-ink/70 hover:text-navy' }}">
            <i data-lucide="layout-grid" class="h-5 w-5"></i>
            <span>{{ __('site.categories') }}</span>
            @if ($isCategories)<span class="mt-0.5 h-0.5 w-6 bg-[#B85100]"></span>@endif
        </a>
        <a href="{{ route('search') }}" class="flex min-h-[56px] flex-col items-center justify-center gap-0.5 py-2 text-[10px] font-semibold transition {{ $isSearch ? 'text-[#B85100]' : 'text-ink/70 hover:text-navy' }}">
            <i data-lucide="search" class="h-5 w-5"></i>
            <span>{{ __('site.search_button') }}</span>
            @if ($isSearch)<span class="mt-0.5 h-0.5 w-6 bg-[#B85100]"></span>@endif
        </a>
        <a href="{{ route('page.show', 'about-us') }}" class="flex min-h-[56px] flex-col items-center justify-center gap-0.5 py-2 text-[10px] font-semibold transition {{ $isAbout ? 'text-[#B85100]' : 'text-ink/70 hover:text-navy' }}">
            <i data-lucide="info" class="h-5 w-5"></i>
            <span>About</span>
            @if ($isAbout)<span class="mt-0.5 h-0.5 w-6 bg-[#B85100]"></span>@endif
        </a>
        <a href="{{ route('home') }}#newsletter" class="flex min-h-[56px] flex-col items-center justify-center gap-0.5 py-2 text-[10px] font-semibold text-ink/70 transition hover:text-navy">
            <i data-lucide="mail" class="h-5 w-5"></i>
            <span>Subscribe</span>
        </a>
    </div>
</nav>
