@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    @php
        $user = auth()->user();
        $totalPending = $pending['reviews'] + $pending['comments'] + $pending['messages'];
        $maxViews = max(1, (int) ($topArticles->max('views_count') ?? 1));
        $kpiBorders = ['border-t-navy', 'border-t-brand', 'border-t-emerald-600', $totalPending > 0 ? 'border-t-rose-600' : 'border-t-sky-600'];
    @endphp

    {{-- Top Executive Navy Command Header --}}
    <section class="relative overflow-hidden border-l-4 border-l-brand bg-[#0F1E38] p-6 text-white shadow-sm sm:p-7" style="background-image: radial-gradient(rgba(255,255,255,0.06) 1px, transparent 1px); background-size: 20px 20px;">
        <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-center">
            <div class="min-w-0">
                <p class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.16em] text-brand">
                    <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                    {{ now()->timezone(config('app.timezone'))->format('l, d M Y') }}
                </p>
                <h1 class="mt-2 font-serif text-3xl font-bold tracking-tight text-white sm:text-4xl">Welcome back, {{ $user->name }}</h1>
                <p class="mt-1.5 max-w-2xl text-sm text-white/75">Live editorial command center — articles, readers, SEO health, cookie consents, and team activity in one view.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @can('create', \App\Models\Post::class)
                    <a href="{{ route('admin.articles.create') }}" class="admin-btn admin-btn-primary">
                        <i data-lucide="plus" class="h-4 w-4"></i>
                        Write Article
                    </a>
                @endcan
                @if ($user->hasPermission('media.manage'))
                    <a href="{{ route('admin.media.index') }}" class="admin-btn border border-white/25 bg-white/10 text-white hover:border-brand hover:bg-brand">
                        <i data-lucide="image" class="h-4 w-4"></i>
                        Media
                    </a>
                @endif
                @if ($user->hasPermission('settings.manage'))
                    <a href="{{ route('admin.settings.index') }}" class="admin-btn border border-white/25 bg-white/10 text-white hover:border-brand hover:bg-brand">
                        <i data-lucide="settings" class="h-4 w-4"></i>
                        Settings
                    </a>
                @endif
                <a href="{{ route('home') }}" target="_blank" class="admin-btn border border-white/25 bg-white text-navy hover:border-brand hover:bg-brand hover:text-white">
                    <i data-lucide="external-link" class="h-4 w-4"></i>
                    Live Site
                </a>
            </div>
        </div>
    </section>

    {{-- Pending Actions Strip (shown only when items await review/action) --}}
    @if ($totalPending > 0)
        <section class="mt-5 flex flex-wrap items-center justify-between gap-3 border border-amber-300 bg-amber-50 px-5 py-3">
            <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-amber-900">
                <i data-lucide="alert-circle" class="h-4 w-4 text-amber-600"></i>
                {{ $totalPending }} Pending Action(s) Require Attention
            </p>
            <div class="flex flex-wrap gap-2 text-xs">
                @if ($pending['reviews'] > 0 && $user->hasPermission('articles.review'))
                    <a href="{{ route('admin.articles.index', ['status' => 'in_review']) }}" class="admin-btn admin-btn-sm admin-btn-outline border-amber-300">
                        {{ $pending['reviews'] }} Article Review
                    </a>
                @endif
                @if ($pending['comments'] > 0 && $user->hasPermission('comments.manage'))
                    <a href="{{ route('admin.comments.index', ['status' => 'pending']) }}" class="admin-btn admin-btn-sm admin-btn-outline border-amber-300">
                        {{ $pending['comments'] }} Comment(s)
                    </a>
                @endif
                @if ($pending['messages'] > 0 && $user->hasPermission('contacts.manage'))
                    <a href="{{ route('admin.contacts.index') }}" class="admin-btn admin-btn-sm admin-btn-outline border-amber-300">
                        {{ $pending['messages'] }} Unread Message(s)
                    </a>
                @endif
            </div>
        </section>
    @endif

    {{-- 4 Primary KPI Cards --}}
    <section class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($primaryStats as $idx => $stat)
            <a href="{{ $stat['route'] }}" class="admin-card group flex flex-col justify-between border-t-[3px] {{ $kpiBorders[$idx] ?? 'border-t-navy' }} p-6 transition hover:-translate-y-0.5 hover:border-brand hover:shadow-md">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-[0.1em] text-slate-500">{{ $stat['label'] }}</p>
                        <p class="mt-2.5 font-serif text-4xl font-bold leading-none tabular-nums text-navy">{{ number_format($stat['value']) }}</p>
                    </div>
                    <span class="grid h-11 w-11 shrink-0 place-items-center {{ $stat['tone'] }}">
                        <i data-lucide="{{ $stat['icon'] }}" class="h-5 w-5"></i>
                    </span>
                </div>
                <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                    <span class="truncate text-slate-600">{{ $stat['meta'] }}</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5 shrink-0 text-slate-400 transition group-hover:translate-x-0.5 group-hover:text-brand"></i>
                </div>
            </a>
        @endforeach
    </section>

    {{-- Main 12-Col Row --}}
    <div class="mt-5 grid gap-5 xl:grid-cols-12 xl:items-start">
        {{-- Left: Recent Articles Table --}}
        <section class="admin-card overflow-hidden xl:col-span-8">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-slate-50 px-5 py-3.5">
                <h2 class="flex items-center gap-2 font-serif text-xl font-bold text-navy">
                    <span class="h-4 w-1 bg-brand"></span>
                    Recent Articles
                </h2>
                @if ($user->hasPermission('articles.view'))
                    <a href="{{ route('admin.articles.index') }}" class="text-xs font-bold uppercase tracking-wide text-brand hover:text-navy">Manage all &rarr;</a>
                @endif
            </div>

            @if ($recentArticles->isEmpty())
                @include('partials.admin.empty-state', ['icon' => 'feather', 'title' => 'No articles yet', 'message' => 'Click Write Article to publish your first post.'])
            @else
                <div class="table-scroll">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Article</th>
                                <th>Status</th>
                                <th class="text-right">Views</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentArticles as $post)
                                @php $primary = $post->primaryTranslation(); @endphp
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="h-11 w-16 shrink-0 overflow-hidden bg-slate-100">
                                                @if ($post->featuredMedia)
                                                    <img class="h-full w-full object-cover" src="{{ $post->featuredMedia->url() }}" alt="{{ $primary?->title }}" loading="lazy">
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <p class="max-w-xs truncate font-semibold text-navy">{{ $primary?->title ?? 'Untitled' }}</p>
                                                <p class="text-xs text-slate-500">{{ $post->category?->displayName('en') ?? 'Uncategorized' }} · {{ $post->author?->name ?? 'Staff' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap">
                                        @include('partials.admin.status-badge', ['status' => $primary?->status ?? 'draft'])
                                    </td>
                                    <td class="whitespace-nowrap text-right font-semibold text-navy">{{ number_format($post->views_count) }}</td>
                                    <td class="whitespace-nowrap text-right">
                                        @can('update', $post)
                                            <a href="{{ route('admin.articles.edit', $post) }}" class="admin-btn admin-btn-sm admin-btn-outline">Edit</a>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Right: Site Snapshot & Quick Shortcuts --}}
        <div class="grid gap-5 xl:col-span-4">
            <section class="admin-card p-5">
                <h2 class="mb-3 flex items-center gap-2 font-serif text-xl font-bold text-navy">
                    <span class="h-4 w-1 bg-brand"></span>
                    Site Snapshot
                </h2>
                <div class="grid grid-cols-1 gap-2.5 min-[360px]:grid-cols-2 sm:grid-cols-3 xl:grid-cols-2">
                    @foreach ($miniStats as $ms)
                        <div class="flex items-center gap-2.5 border border-slate-200 bg-paper p-3">
                            <span class="grid h-8 w-8 shrink-0 place-items-center {{ $ms['tone'] }}">
                                <i data-lucide="{{ $ms['icon'] }}" class="h-4 w-4"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="text-lg font-bold leading-none text-navy">{{ number_format($ms['value']) }}</p>
                                <p class="mt-0.5 truncate text-[11px] font-medium text-slate-500">{{ $ms['label'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="admin-card p-5">
                <h2 class="mb-3 font-serif text-lg font-bold text-navy">Quick Access</h2>
                <div class="grid grid-cols-2 gap-2 text-xs font-semibold">
                    @if ($user->hasPermission('categories.manage'))
                        <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-2 border border-slate-200 px-3 py-2.5 text-navy transition hover:border-brand hover:text-brand">
                            <i data-lucide="folder" class="h-3.5 w-3.5 text-brand"></i> Categories
                        </a>
                    @endif
                    @if ($user->hasPermission('ads.manage'))
                        <a href="{{ route('admin.ads.index') }}" class="flex items-center gap-2 border border-slate-200 px-3 py-2.5 text-navy transition hover:border-brand hover:text-brand">
                            <i data-lucide="megaphone" class="h-3.5 w-3.5 text-brand"></i> Ad Slots
                        </a>
                    @endif
                    @if ($user->hasPermission('seo.manage'))
                        <a href="{{ route('admin.redirects.index') }}" class="flex items-center gap-2 border border-slate-200 px-3 py-2.5 text-navy transition hover:border-brand hover:text-brand">
                            <i data-lucide="corner-up-right" class="h-3.5 w-3.5 text-brand"></i> Redirects
                        </a>
                    @endif
                    @if ($user->hasPermission('settings.manage'))
                        <a href="{{ route('admin.cookies.index') }}" class="flex items-center gap-2 border border-slate-200 px-3 py-2.5 text-navy transition hover:border-brand hover:text-brand">
                            <i data-lucide="shield-check" class="h-3.5 w-3.5 text-brand"></i> Cookies
                        </a>
                    @endif
                    @if ($user->hasPermission('roles.view'))
                        <a href="{{ route('admin.roles.index') }}" class="flex items-center gap-2 border border-slate-200 px-3 py-2.5 text-navy transition hover:border-brand hover:text-brand">
                            <i data-lucide="shield" class="h-3.5 w-3.5 text-brand"></i> Roles
                        </a>
                    @endif
                    @if ($user->hasPermission('pages.manage'))
                        <a href="{{ route('admin.pages.index') }}" class="flex items-center gap-2 border border-slate-200 px-3 py-2.5 text-navy transition hover:border-brand hover:text-brand">
                            <i data-lucide="file" class="h-3.5 w-3.5 text-brand"></i> Pages
                        </a>
                    @endif
                </div>
            </section>
        </div>
    </div>

    {{-- Bottom Row: Top Viewed Articles (with proportional bars) & Activity Timeline --}}
    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        <section class="admin-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 bg-slate-50 px-5 py-3.5">
                <h2 class="flex items-center gap-2 font-serif text-xl font-bold text-navy">
                    <i data-lucide="trending-up" class="h-4 w-4 text-brand"></i>
                    Top Viewed Articles
                </h2>
            </div>
            @if ($topArticles->isEmpty())
                @include('partials.admin.empty-state', ['icon' => 'bar-chart-2', 'title' => 'No view data yet', 'message' => 'Article view rankings will appear as readers visit your posts.'])
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($topArticles as $index => $post)
                        @php
                            $tr = $post->primaryTranslation();
                            $pct = $maxViews > 0 ? min(100, (int) round(($post->views_count / $maxViews) * 100)) : 0;
                        @endphp
                        <a href="{{ route('admin.articles.edit', $post) }}" class="block px-5 py-3.5 transition hover:bg-slate-50">
                            <div class="flex items-center gap-3">
                                <span class="grid h-6 w-6 shrink-0 place-items-center bg-navy text-[11px] font-bold text-white">{{ $index + 1 }}</span>
                                <p class="min-w-0 flex-1 truncate text-sm font-semibold text-navy">{{ $tr?->title ?? 'Untitled' }}</p>
                                <span class="shrink-0 text-xs font-bold text-navy">{{ number_format($post->views_count) }}</span>
                            </div>
                            <div class="mt-2 ml-9 h-1.5 w-auto bg-slate-100">
                                <div class="h-1.5 bg-brand" style="width: {{ max($pct, $post->views_count > 0 ? 4 : 0) }}%"></div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="admin-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 bg-slate-50 px-5 py-3.5">
                <h2 class="flex items-center gap-2 font-serif text-xl font-bold text-navy">
                    <i data-lucide="activity" class="h-4 w-4 text-brand"></i>
                    Recent Activity
                </h2>
                @if ($user->hasPermission('activity.view'))
                    <a href="{{ route('admin.activity.index') }}" class="text-xs font-bold uppercase tracking-wide text-brand hover:text-navy">View all &rarr;</a>
                @endif
            </div>
            @if ($activities->isEmpty())
                @include('partials.admin.empty-state', ['icon' => 'clock', 'title' => 'No activity recorded', 'message' => 'Staff actions will appear in this timeline automatically.'])
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($activities as $activity)
                        <div class="flex items-start gap-3 px-5 py-3.5 text-sm">
                            <span class="mt-0.5 grid h-7 w-7 shrink-0 place-items-center rounded-full bg-navy text-[11px] font-bold text-white">{{ strtoupper(substr($activity->user?->name ?? 'G', 0, 1)) }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="text-ink"><strong class="font-semibold text-navy">{{ $activity->user?->name ?? 'Guest' }}</strong> — {{ $activity->description ?: $activity->action }}</p>
                                <p class="mt-0.5 text-[11px] text-slate-500">{{ $activity->created_at?->timezone(config('app.timezone'))->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    {{-- Executive Insights Row: Categories, SEO Health & Cookie Consent --}}
    @php
        $maxCatPosts = max(1, (int) ($categoryBreakdown->max('posts_count') ?? 1));
    @endphp
    <div class="mt-5 grid gap-5 lg:grid-cols-3">
        {{-- Top Categories Breakdown --}}
        <section class="admin-card p-5">
            <div class="mb-4 flex items-center justify-between border-b border-slate-200 pb-3">
                <h2 class="flex items-center gap-2 font-serif text-lg font-bold text-navy">
                    <i data-lucide="folder" class="h-4 w-4 text-brand"></i>
                    Articles by Category
                </h2>
                @if ($user->hasPermission('categories.manage'))
                    <a href="{{ route('admin.categories.index') }}" class="text-[11px] font-bold uppercase text-brand hover:text-navy">Manage</a>
                @endif
            </div>
            <div class="space-y-3">
                @forelse ($categoryBreakdown as $cat)
                    @php
                        $catPct = min(100, (int) round(($cat->posts_count / $maxCatPosts) * 100));
                    @endphp
                    <div>
                        <div class="mb-1 flex items-center justify-between text-xs">
                            <span class="truncate font-semibold text-navy">{{ $cat->displayName('en') }}</span>
                            <span class="font-bold text-slate-600">{{ $cat->posts_count }}</span>
                        </div>
                        <div class="h-2 w-full bg-slate-100">
                            <div class="h-2 bg-navy" style="width: {{ max($catPct, $cat->posts_count > 0 ? 6 : 0) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">No categories yet.</p>
                @endforelse
            </div>
        </section>

        {{-- SEO & Monetization Health --}}
        <section class="admin-card p-5">
            <div class="mb-4 flex items-center justify-between border-b border-slate-200 pb-3">
                <h2 class="flex items-center gap-2 font-serif text-lg font-bold text-navy">
                    <i data-lucide="search" class="h-4 w-4 text-brand"></i>
                    SEO &amp; Ads Snapshot
                </h2>
                @if ($user->hasPermission('seo.manage'))
                    <a href="{{ route('admin.redirects.index') }}" class="text-[11px] font-bold uppercase text-brand hover:text-navy">Redirects</a>
                @endif
            </div>
            <div class="divide-y divide-slate-100 text-xs">
                <div class="flex items-center justify-between py-2.5">
                    <span class="text-slate-600">Published Indexable Versions</span>
                    <span class="font-bold text-emerald-700">{{ number_format($seoHealth['indexable']) }}</span>
                </div>
                <div class="flex items-center justify-between py-2.5">
                    <span class="text-slate-600">Noindex Versions</span>
                    <span class="font-bold text-amber-700">{{ number_format($seoHealth['noindex']) }}</span>
                </div>
                <div class="flex items-center justify-between py-2.5">
                    <span class="text-slate-600">Posts Missing Featured Image</span>
                    <span class="font-bold {{ $seoHealth['missing_image'] > 0 ? 'text-rose-700' : 'text-emerald-700' }}">{{ number_format($seoHealth['missing_image']) }}</span>
                </div>
                <div class="flex items-center justify-between py-2.5">
                    <span class="text-slate-600">Active 301/302 Redirects</span>
                    <span class="font-bold text-navy">{{ number_format($seoHealth['redirects']) }}</span>
                </div>
                <div class="flex items-center justify-between py-2.5">
                    <span class="text-slate-600">Active AdSense Slots</span>
                    <span class="font-bold text-navy">{{ number_format($seoHealth['active_ads']) }}</span>
                </div>
            </div>
        </section>

        {{-- Cookie Consent Live Snapshot --}}
        @php
            $cTotal = max(1, (int) $cookieStats['total']);
            $cAccPct = $cookieStats['total'] > 0 ? round(($cookieStats['accepted'] / $cTotal) * 100) : 0;
            $cEssPct = $cookieStats['total'] > 0 ? round(($cookieStats['essential'] / $cTotal) * 100) : 0;
            $cCusPct = $cookieStats['total'] > 0 ? max(0, 100 - $cAccPct - $cEssPct) : 0;
        @endphp
        <section class="admin-card p-5">
            <div class="mb-4 flex items-center justify-between border-b border-slate-200 pb-3">
                <h2 class="flex items-center gap-2 font-serif text-lg font-bold text-navy">
                    <i data-lucide="shield-check" class="h-4 w-4 text-brand"></i>
                    Cookie Consent Live
                </h2>
                @if ($user->hasPermission('settings.manage'))
                    <a href="{{ route('admin.cookies.index') }}" class="text-[11px] font-bold uppercase text-brand hover:text-navy">Open CMP</a>
                @endif
            </div>
            @if ($cookieStats['total'] > 0)
                <div class="mb-4 flex h-2.5 w-full overflow-hidden bg-slate-100" title="Consent distribution">
                    <div class="bg-emerald-600" style="width: {{ $cAccPct }}%"></div>
                    <div class="bg-amber-500" style="width: {{ $cEssPct }}%"></div>
                    <div class="bg-blue-600" style="width: {{ $cCusPct }}%"></div>
                </div>
            @endif
            <div class="grid grid-cols-2 gap-2.5">
                <div class="border border-slate-200 bg-paper p-3">
                    <p class="text-[10px] font-bold uppercase text-slate-500">Total Logged</p>
                    <p class="mt-1 font-serif text-2xl font-bold tabular-nums text-navy">{{ number_format($cookieStats['total']) }}</p>
                </div>
                <div class="border border-emerald-200 bg-emerald-50 p-3">
                    <p class="text-[10px] font-bold uppercase text-emerald-800">Accepted All</p>
                    <p class="mt-1 font-serif text-2xl font-bold tabular-nums text-emerald-800">{{ number_format($cookieStats['accepted']) }}</p>
                </div>
                <div class="border border-amber-200 bg-amber-50 p-3">
                    <p class="text-[10px] font-bold uppercase text-amber-800">Essential Only</p>
                    <p class="mt-1 font-serif text-2xl font-bold tabular-nums text-amber-800">{{ number_format($cookieStats['essential']) }}</p>
                </div>
                <div class="border border-blue-200 bg-blue-50 p-3">
                    <p class="text-[10px] font-bold uppercase text-blue-800">Custom</p>
                    <p class="mt-1 font-serif text-2xl font-bold tabular-nums text-blue-800">{{ number_format($cookieStats['custom']) }}</p>
                </div>
            </div>
        </section>
    </div>

    {{-- Audience Row: Recent Contact Messages & Newsletter Signups --}}
    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        <section class="admin-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 bg-slate-50 px-5 py-3.5">
                <h2 class="flex items-center gap-2 font-serif text-lg font-bold text-navy">
                    <i data-lucide="inbox" class="h-4 w-4 text-brand"></i>
                    Recent Contact Messages
                </h2>
                @if ($user->hasPermission('contacts.manage'))
                    <a href="{{ route('admin.contacts.index') }}" class="text-xs font-bold uppercase text-brand hover:text-navy">Inbox &rarr;</a>
                @endif
            </div>
            @if ($recentMessages->isEmpty())
                @include('partials.admin.empty-state', ['icon' => 'inbox', 'title' => 'No contact messages yet'])
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($recentMessages as $msg)
                        <div class="flex items-start justify-between gap-3 px-5 py-3 text-xs">
                            <div class="min-w-0">
                                <p class="truncate font-semibold text-navy">{{ $msg->subject }}</p>
                                <p class="mt-0.5 truncate text-slate-500">{{ $msg->name }} · {{ $msg->email }}</p>
                            </div>
                            @include('partials.admin.status-badge', ['status' => $msg->replied_at ? 'replied' : ($msg->is_read ? 'read' : 'unread')])
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="admin-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 bg-slate-50 px-5 py-3.5">
                <h2 class="flex items-center gap-2 font-serif text-lg font-bold text-navy">
                    <i data-lucide="mail" class="h-4 w-4 text-brand"></i>
                    Recent Newsletter Subscribers
                </h2>
                @if ($user->hasPermission('newsletter.manage'))
                    <a href="{{ route('admin.newsletter.index') }}" class="text-xs font-bold uppercase text-brand hover:text-navy">View all &rarr;</a>
                @endif
            </div>
            @if ($recentSubscribers->isEmpty())
                @include('partials.admin.empty-state', ['icon' => 'mail', 'title' => 'No subscribers yet'])
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($recentSubscribers as $sub)
                        <div class="flex items-center justify-between gap-3 px-5 py-3 text-xs">
                            <div class="min-w-0">
                                <p class="truncate font-semibold text-navy">{{ $sub->email }}</p>
                                <p class="mt-0.5 text-slate-500">{{ $sub->subscribed_at?->format('d M Y, H:i') }}</p>
                            </div>
                            @include('partials.admin.status-badge', ['status' => $sub->status])
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
