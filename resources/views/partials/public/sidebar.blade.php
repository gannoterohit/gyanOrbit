@php
    $sidebarLocale = app()->getLocale();
    $sidebarPopular = \Illuminate\Support\Facades\Schema::hasTable('posts')
        ? \App\Models\Post::query()
            ->whereHas('translations', fn ($q) => $q->where('status', 'published'))
            ->with(['featuredMedia', 'translations' => fn ($q) => $q->where('status', 'published')])
            ->orderByDesc('views_count')
            ->limit(5)
            ->get()
            ->map(fn ($item) => [
                'post' => $item,
                'translation' => $item->translations->firstWhere('locale', $sidebarLocale) ?? $item->translations->first(),
            ])
            ->filter(fn ($row) => $row['translation'] !== null)
            ->values()
        : collect();
    $sidebarCategories = \Illuminate\Support\Facades\Schema::hasTable('categories')
        ? \App\Models\Category::query()->where('status', 'active')->with('translations')->orderBy('display_order')->get()
        : collect();
    $categoryIcons = [
        'technology-ai' => ['cpu', 'text-sky-600 bg-sky-50'],
        'education-career' => ['graduation-cap', 'text-navy bg-navy/10'],
        'finance-banking' => ['landmark', 'text-amber-600 bg-amber-50'],
        'internet-digital-guides' => ['globe', 'text-blue-600 bg-blue-50'],
        'lifestyle-general-knowledge' => ['heart', 'text-rose-500 bg-rose-50'],
    ];
@endphp

<aside class="grid gap-6 lg:sticky lg:top-20">
    {{-- Search Widget --}}
    <section class="rounded-none border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="flex items-center gap-2 font-serif text-lg font-bold text-navy">
            <i data-lucide="search" class="h-4 w-4 text-brand"></i>
            Search Articles
        </h2>
        <form action="{{ route('search') }}" method="get" class="mt-3 flex gap-2">
            <input class="field min-w-0 flex-1 !rounded-none !py-2 !text-sm" type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('site.search_placeholder') }}...">
            <button class="shrink-0 rounded-none bg-brand px-4 py-2 text-xs font-semibold text-white transition hover:bg-navy" type="submit">Search</button>
        </form>
    </section>

    {{-- Popular Articles --}}
    @if ($sidebarPopular->isNotEmpty())
        <section class="overflow-hidden rounded-none border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center gap-2 bg-navy px-5 py-3 text-white">
                <i data-lucide="star" class="h-4 w-4 text-brand"></i>
                <h2 class="font-serif text-lg font-semibold">{{ __('site.popular_articles') }}</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach ($sidebarPopular as $index => $item)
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
        @if (session('newsletter_status'))
            <p class="mt-2.5 text-xs font-medium text-white">{{ session('newsletter_status') }}</p>
        @endif
    </section>

    {{-- Categories Widget --}}
    @if ($sidebarCategories->isNotEmpty())
        <section class="rounded-none border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="mb-3 flex items-center gap-2 font-serif text-lg font-bold text-navy">
                <span class="h-4 w-1 rounded-full bg-brand"></span>
                {{ __('site.categories') }}
            </h2>
            <div class="grid gap-2">
                @foreach ($sidebarCategories as $cat)
                    @php [$icon, $tone] = $categoryIcons[$cat->slug] ?? ['folder', 'text-brand bg-brand/10']; @endphp
                    <a href="{{ route('category.show', $cat->slug) }}" class="flex items-center gap-2.5 rounded-none border border-slate-100 bg-paper/60 px-3 py-2 text-xs font-semibold text-navy transition hover:border-brand hover:bg-white hover:text-brand">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-none {{ $tone }}">
                            <i data-lucide="{{ $icon }}" class="h-3.5 w-3.5"></i>
                        </span>
                        <span class="truncate">{{ $cat->displayName($sidebarLocale) }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @include('partials.public.ad-slot', ['placement' => 'sidebar'])
</aside>
