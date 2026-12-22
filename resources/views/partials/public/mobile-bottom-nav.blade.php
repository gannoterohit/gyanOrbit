@php
    $isHome = request()->routeIs('home');
    $isCategories = request()->routeIs('category.*');
    $isSearch = request()->routeIs('search');
    $isAbout = request()->routeIs('page.*');
@endphp
<nav class="fixed inset-x-0 bottom-0 z-50 border-t border-slate-200 bg-white/95 pb-[env(safe-area-inset-bottom)] shadow-[0_-4px_20px_rgba(15,23,42,0.06)] backdrop-blur-md lg:hidden" aria-label="Mobile app navigation">
    <div class="grid grid-cols-5">
        <a href="{{ route('home') }}" class="flex flex-col items-center justify-center gap-0.5 py-2 text-[10px] font-semibold transition {{ $isHome ? 'text-brand' : 'text-ink/60 hover:text-navy' }}">
            <i data-lucide="home" class="h-5 w-5"></i>
            <span>{{ __('site.home') }}</span>
            @if ($isHome)<span class="mt-0.5 h-0.5 w-6 rounded-full bg-brand"></span>@endif
        </a>
        <a href="{{ route('home') }}#categories" class="flex flex-col items-center justify-center gap-0.5 py-2 text-[10px] font-semibold transition {{ $isCategories ? 'text-brand' : 'text-ink/60 hover:text-navy' }}">
            <i data-lucide="layout-grid" class="h-5 w-5"></i>
            <span>{{ __('site.categories') }}</span>
            @if ($isCategories)<span class="mt-0.5 h-0.5 w-6 rounded-full bg-brand"></span>@endif
        </a>
        <a href="{{ route('search') }}" class="flex flex-col items-center justify-center gap-0.5 py-2 text-[10px] font-semibold transition {{ $isSearch ? 'text-brand' : 'text-ink/60 hover:text-navy' }}">
            <i data-lucide="search" class="h-5 w-5"></i>
            <span>{{ __('site.search_button') }}</span>
            @if ($isSearch)<span class="mt-0.5 h-0.5 w-6 rounded-full bg-brand"></span>@endif
        </a>
        <a href="{{ route('page.show', 'about-us') }}" class="flex flex-col items-center justify-center gap-0.5 py-2 text-[10px] font-semibold transition {{ $isAbout ? 'text-brand' : 'text-ink/60 hover:text-navy' }}">
            <i data-lucide="info" class="h-5 w-5"></i>
            <span>About</span>
            @if ($isAbout)<span class="mt-0.5 h-0.5 w-6 rounded-full bg-brand"></span>@endif
        </a>
        <a href="{{ route('admin.login') }}" class="flex flex-col items-center justify-center gap-0.5 py-2 text-[10px] font-semibold text-ink/60 transition hover:text-navy">
            <i data-lucide="user" class="h-5 w-5"></i>
            <span>{{ __('site.admin') }}</span>
        </a>
    </div>
</nav>
