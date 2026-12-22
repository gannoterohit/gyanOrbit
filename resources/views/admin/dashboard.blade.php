@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    @php
        $user = auth()->user();
        $totalPending = $pending['reviews'] + $pending['comments'] + $pending['messages'];
    @endphp

    {{-- Welcome Header Banner --}}
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-navy-deep via-navy to-[#1E3A63] p-6 text-white shadow-sm sm:p-7">
        <div class="flex flex-wrap items-center justify-between gap-5">
            <div>
                <p class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.14em] text-brand">
                    <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                    {{ now()->timezone(config('app.timezone'))->format('l, d M Y') }}
                </p>
                <h1 class="mt-2 font-serif text-3xl font-semibold sm:text-4xl">Welcome back, {{ $user->name }}</h1>
                <p class="mt-1 text-sm text-white/75">Here is your live GyanOrbit overview — articles, readers, and pending actions.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @can('create', \App\Models\Post::class)
                    <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-sm font-semibold text-white shadow transition hover:bg-brand-dark">
                        <i data-lucide="plus" class="h-4 w-4"></i>
                        Write New Article
                    </a>
                @endcan
                @if ($user->hasPermission('media.manage'))
                    <a href="{{ route('admin.media.index') }}" class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/20">
                        <i data-lucide="image" class="h-4 w-4"></i>
                        Media Library
                    </a>
                @endif
                <a href="{{ route('home') }}" target="_blank" class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/20">
                    <i data-lucide="external-link" class="h-4 w-4"></i>
                    Live Site
                </a>
            </div>
        </div>
    </section>

    {{-- 4 Primary KPI Cards (Balanced 4-Column Row) --}}
    <section class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($primaryStats as $stat)
            <a href="{{ $stat['route'] }}" class="group flex items-start justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-brand/50 hover:shadow-md">
                <div class="min-w-0">
                    <p class="text-xs font-bold uppercase tracking-wide text-ink/55">{{ $stat['label'] }}</p>
                    <p class="mt-2 font-serif text-4xl font-semibold text-navy">{{ number_format($stat['value']) }}</p>
                    <p class="mt-1.5 truncate text-xs text-ink/55">{{ $stat['meta'] }}</p>
                </div>
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl {{ $stat['tone'] }} transition group-hover:scale-105">
                    <i data-lucide="{{ $stat['icon'] }}" class="h-5 w-5"></i>
                </span>
            </a>
        @endforeach
    </section>

    {{-- Main 2-Column Content Row --}}
    <div class="mt-6 grid gap-6 xl:grid-cols-12 xl:items-start">
        {{-- Left: Recent Articles Table --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:col-span-8">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-5 py-4">
                <div class="flex items-center gap-2">
                    <span class="h-5 w-1 rounded-full bg-brand"></span>
                    <h2 class="font-serif text-2xl font-semibold text-navy">Recent Articles</h2>
                </div>
                <div class="flex items-center gap-3 text-xs font-semibold">
                    @if ($user->hasPermission('articles.view'))
                        <a href="{{ route('admin.articles.index') }}" class="text-brand hover:text-navy">View all &rarr;</a>
                    @endif
                </div>
            </div>

            @if ($recentArticles->isEmpty())
                <div class="p-10 text-center">
                    <i data-lucide="feather" class="mx-auto h-9 w-9 text-navy/30"></i>
                    <p class="mt-2 text-sm text-ink/65">No articles yet. Write your first blog post!</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-paper text-[11px] uppercase tracking-wide text-ink/55">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Article</th>
                                <th class="px-4 py-3 font-semibold">Status</th>
                                <th class="px-4 py-3 font-semibold text-right">Views</th>
                                <th class="px-5 py-3 font-semibold text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($recentArticles as $post)
                                @php $primary = $post->primaryTranslation(); @endphp
                                <tr>
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <div class="h-11 w-16 shrink-0 overflow-hidden rounded-lg bg-navy/10">
                                                @if ($post->featuredMedia)
                                                    <img class="h-full w-full object-cover" src="{{ $post->featuredMedia->url() }}" alt="{{ $primary?->title }}">
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <p class="max-w-xs truncate font-semibold text-navy">{{ $primary?->title ?? 'Untitled' }}</p>
                                                <p class="text-xs text-ink/55">
                                                    {{ $post->category?->displayName('en') ?? 'Uncategorized' }} · {{ $post->author?->name ?? 'Staff' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5">
                                        @php
                                            $pStatus = $primary?->status ?? 'draft';
                                            $pClass = match ($pStatus) {
                                                'published' => 'bg-emerald-100 text-emerald-800',
                                                'in_review' => 'bg-blue-100 text-blue-800',
                                                'scheduled' => 'bg-purple-100 text-purple-800',
                                                'rejected' => 'bg-red-100 text-red-800',
                                                default => 'bg-amber-100 text-amber-800',
                                            };
                                        @endphp
                                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $pClass }}">
                                            {{ \App\Models\PostTranslation::STATUSES[$pStatus] ?? ucfirst($pStatus) }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-right font-medium text-navy">{{ number_format($post->views_count) }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                        @can('update', $post)
                                            <a href="{{ route('admin.articles.edit', $post) }}" class="rounded-full border border-slate-200 px-3 py-1 text-xs font-semibold text-navy transition hover:border-brand hover:text-brand">Edit</a>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Right: Quick Totals & Pending Actions --}}
        <div class="grid gap-6 xl:col-span-4">
            {{-- Compact Secondary Stats (6-tile 2x3 grid) --}}
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-3 font-serif text-xl font-semibold text-navy">Quick Totals</h2>
                <div class="grid grid-cols-1 gap-2.5 min-[360px]:grid-cols-2 sm:grid-cols-3 xl:grid-cols-2">
                    @foreach ($miniStats as $ms)
                        <div class="flex items-center gap-2.5 rounded-xl border border-slate-100 bg-paper/70 px-3 py-2.5">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg {{ $ms['tone'] }}">
                                <i data-lucide="{{ $ms['icon'] }}" class="h-4 w-4"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="text-lg font-bold leading-none text-navy">{{ number_format($ms['value']) }}</p>
                                <p class="mt-0.5 truncate text-[11px] text-ink/55">{{ $ms['label'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Pending Queue Alert --}}
            @if ($totalPending > 0)
                <section class="rounded-2xl border border-amber-200 bg-amber-50/80 p-5">
                    <h2 class="flex items-center gap-2 text-sm font-bold text-amber-900">
                        <i data-lucide="alert-circle" class="h-4 w-4 text-amber-600"></i>
                        Pending Actions ({{ $totalPending }})
                    </h2>
                    <div class="mt-3 grid gap-2 text-xs">
                        @if ($pending['reviews'] > 0 && $user->hasPermission('articles.review'))
                            <a href="{{ route('admin.articles.index', ['status' => 'in_review']) }}" class="flex items-center justify-between rounded-lg bg-white px-3 py-2 font-semibold text-navy hover:text-brand">
                                <span>Articles in review</span>
                                <span class="rounded-full bg-blue-100 px-2 py-0.5 text-blue-800">{{ $pending['reviews'] }}</span>
                            </a>
                        @endif
                        @if ($pending['comments'] > 0 && $user->hasPermission('comments.manage'))
                            <a href="{{ route('admin.comments.index', ['status' => 'pending']) }}" class="flex items-center justify-between rounded-lg bg-white px-3 py-2 font-semibold text-navy hover:text-brand">
                                <span>Comments to moderate</span>
                                <span class="rounded-full bg-amber-100 px-2 py-0.5 text-amber-800">{{ $pending['comments'] }}</span>
                            </a>
                        @endif
                        @if ($pending['messages'] > 0 && $user->hasPermission('contacts.manage'))
                            <a href="{{ route('admin.contacts.index') }}" class="flex items-center justify-between rounded-lg bg-white px-3 py-2 font-semibold text-navy hover:text-brand">
                                <span>Unread contact messages</span>
                                <span class="rounded-full bg-rose-100 px-2 py-0.5 text-rose-800">{{ $pending['messages'] }}</span>
                            </a>
                        @endif
                    </div>
                </section>
            @endif
        </div>
    </div>

    {{-- Bottom 2-Column Row: Top Articles & Activity Feed --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        {{-- Top Viewed Articles --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div class="flex items-center gap-2">
                    <i data-lucide="trending-up" class="h-4 w-4 text-brand"></i>
                    <h2 class="font-serif text-2xl font-semibold text-navy">Top Viewed Articles</h2>
                </div>
            </div>
            @if ($topArticles->isEmpty())
                <p class="px-5 py-8 text-sm text-ink/60">No views recorded yet.</p>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($topArticles as $index => $post)
                        @php $tr = $post->primaryTranslation(); @endphp
                        <a href="{{ route('admin.articles.edit', $post) }}" class="flex items-center gap-3 px-5 py-3.5 transition hover:bg-paper">
                            <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-brand text-[11px] font-bold text-white">{{ $index + 1 }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-navy">{{ $tr?->title ?? 'Untitled' }}</p>
                            </div>
                            <span class="shrink-0 rounded-full bg-paper px-2.5 py-0.5 text-xs font-semibold text-navy">{{ number_format($post->views_count) }} views</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Recent Activity Feed --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div class="flex items-center gap-2">
                    <i data-lucide="activity" class="h-4 w-4 text-brand"></i>
                    <h2 class="font-serif text-2xl font-semibold text-navy">Recent Activity</h2>
                </div>
                @if ($user->hasPermission('activity.view'))
                    <a href="{{ route('admin.activity.index') }}" class="text-xs font-semibold text-brand hover:text-navy">View all &rarr;</a>
                @endif
            </div>
            @if ($activities->isEmpty())
                <p class="px-5 py-8 text-sm text-ink/60">No activity recorded yet.</p>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($activities as $activity)
                        <div class="flex items-start gap-3 px-5 py-3.5 text-sm">
                            <span class="mt-0.5 grid h-7 w-7 shrink-0 place-items-center rounded-full bg-navy/10 text-[11px] font-bold text-navy">{{ strtoupper(substr($activity->user?->name ?? 'G', 0, 1)) }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="text-ink/85"><strong class="font-semibold text-navy">{{ $activity->user?->name ?? 'Guest' }}</strong> — {{ $activity->description ?: $activity->action }}</p>
                                <p class="mt-0.5 text-xs text-ink/50">{{ $activity->created_at?->timezone(config('app.timezone'))->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
