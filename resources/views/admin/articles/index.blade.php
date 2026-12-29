@extends('layouts.admin')

@section('title', 'Articles')

@section('content')
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="font-serif text-4xl text-navy">Articles</h1>
            <p class="mt-1 text-sm text-ink/70">Manage multilingual articles, review workflow, and publishing schedule.</p>
        </div>
        @can('create', \App\Models\Post::class)
            <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center gap-2 rounded-full bg-brand px-4 py-2.5 text-sm font-semibold text-white hover:bg-navy">
                <i data-lucide="plus" class="h-4 w-4"></i>
                New article
            </a>
        @endcan
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2 text-sm">
        <a href="{{ route('admin.articles.index') }}" class="rounded-full px-4 py-2 font-semibold {{ ! $filters['trashed'] && ! $filters['stale'] ? 'bg-navy text-white' : 'border border-slate-300 bg-white text-navy hover:bg-navy/5' }}">Active</a>
        <a href="{{ route('admin.articles.index', ['stale' => 1]) }}" class="rounded-full px-4 py-2 font-semibold {{ $filters['stale'] ? 'bg-amber-600 text-white' : 'border border-amber-300 bg-amber-50 text-amber-900 hover:bg-amber-100' }}">Needs Update ({{ $staleCount }})</a>
        @if (auth()->user()->hasPermission('articles.delete'))
            <a href="{{ route('admin.articles.index', ['trashed' => 1]) }}" class="rounded-full px-4 py-2 font-semibold {{ $filters['trashed'] ? 'bg-navy text-white' : 'border border-slate-300 bg-white text-navy hover:bg-navy/5' }}">Trash ({{ $deletedCount }})</a>
        @endif
    </div>

    <form method="get" action="{{ route('admin.articles.index') }}" class="mt-4 grid gap-3 rounded-lg border border-slate-200 bg-white p-4 sm:grid-cols-2 lg:grid-cols-5">
        @if ($filters['trashed'])
            <input type="hidden" name="trashed" value="1">
        @endif
        <input class="field" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Search title or slug...">
        <select class="field" name="locale">
            <option value="">All languages</option>
            @foreach ($locales as $code => $meta)
                <option value="{{ $code }}" @selected($filters['locale'] === $code)>{{ $meta['label'] }} ({{ $code }})</option>
            @endforeach
        </select>
        <select class="field" name="status">
            <option value="">All statuses</option>
            @foreach ($statuses as $key => $label)
                <option value="{{ $key }}" @selected($filters['status'] === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <select class="field" name="category_id">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($filters['category_id'] === $category->id)>{{ $category->displayName('en') }}</option>
            @endforeach
        </select>
        <button class="rounded-full bg-navy px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand" type="submit">Filter</button>
    </form>

    <section class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white">
        @if ($posts->isEmpty())
            <p class="px-5 py-8 text-sm text-ink/70">No articles found matching these filters.</p>
        @else
            @if (! $filters['trashed'])
                <form id="bulk-articles-form" method="post" action="{{ route('admin.articles.bulk') }}" class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-slate-50 px-5 py-2.5 text-xs">
                    @csrf
                    <label class="inline-flex cursor-pointer items-center gap-2 font-semibold text-navy">
                        <input type="checkbox" data-bulk-all class="h-4 w-4 accent-brand">
                        Select all
                    </label>
                    <div class="flex flex-wrap items-center gap-2">
                        <select name="action" required class="border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-navy">
                            <option value="">Bulk action...</option>
                            <option value="publish">Publish selected</option>
                            <option value="draft">Move to Draft</option>
                            <option value="trash">Move to Trash</option>
                        </select>
                        <button type="submit" class="admin-btn admin-btn-sm admin-btn-navy">Apply</button>
                    </div>
                </form>
            @endif
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            @if (! $filters['trashed'])
                                <th class="w-10 px-4 py-3"></th>
                            @endif
                            <th class="px-5 py-3 font-semibold">Title</th>
                            <th class="px-5 py-3 font-semibold">Category</th>
                            <th class="px-5 py-3 font-semibold">Author</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($posts as $post)
                            @php $primary = $post->primaryTranslation(); @endphp
                            <tr class="border-t border-slate-200">
                                @if (! $filters['trashed'])
                                    <td class="px-4 py-3">
                                        <input type="checkbox" form="bulk-articles-form" name="ids[]" value="{{ $post->id }}" data-bulk-item class="h-4 w-4 accent-brand">
                                    </td>
                                @endif
                                <td class="px-5 py-3">
                                    <p class="font-semibold text-navy">{{ $primary?->title ?? 'Untitled article' }}</p>
                                    @if ($primary)
                                        <p class="mt-0.5 font-mono text-xs text-ink/55">{{ $primary->slug }}</p>
                                    @endif
                                    <div class="mt-1 flex flex-wrap gap-1">
                                        @if ($post->is_featured)
                                            <span class="rounded-full bg-brand/15 px-2 py-0.5 text-[10px] font-bold uppercase text-brand">Featured</span>
                                        @endif
                                        @if ($post->is_editors_pick)
                                            <span class="rounded-full bg-navy/10 px-2 py-0.5 text-[10px] font-bold uppercase text-navy">Editor's Pick</span>
                                        @endif
                                        @if ($primary && $primary->status === 'published' && $primary->updated_at && $primary->updated_at->lt(now()->subMonths(6)))
                                            <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold uppercase text-amber-800">Needs Update</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3 text-ink/80">{{ $post->category?->displayName('en') ?? '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-3">{{ $post->author?->name ?? '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-3">
                                    @php
                                        $isLive = $post->translations->where('status', 'published')->isNotEmpty();
                                        $pStatus = $primary?->status ?? 'draft';
                                    @endphp
                                    @can('publish', $post)
                                        @include('partials.admin.toggle', [
                                            'action' => route('admin.articles.toggle', $post),
                                            'active' => $isLive,
                                            'onLabel' => 'Live',
                                            'offLabel' => $statuses[$pStatus] ?? 'Off',
                                        ])
                                    @else
                                        <span class="rounded-full bg-paper px-2.5 py-0.5 text-[11px] font-semibold text-navy">
                                            {{ $statuses[$pStatus] ?? ucfirst($pStatus) }}
                                        </span>
                                    @endcan
                                </td>
                                <td class="whitespace-nowrap px-5 py-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        @if ($filters['trashed'])
                                            @can('restore', $post)
                                                <form method="post" action="{{ route('admin.articles.restore', $post->id) }}">
                                                    @csrf
                                                    <button class="rounded-full border border-emerald-300 px-3 py-1 text-xs font-semibold text-emerald-800 hover:bg-emerald-50" type="submit">Restore</button>
                                                </form>
                                            @endcan
                                        @else
                                            <a href="{{ route('admin.articles.preview', $post) }}" class="rounded-full border border-slate-300 px-3 py-1 text-xs font-semibold text-navy hover:bg-navy/5">Preview</a>
                                            @can('update', $post)
                                                <a href="{{ route('admin.articles.edit', $post) }}" class="rounded-full border border-slate-300 px-3 py-1 text-xs font-semibold text-navy hover:bg-navy/5">Edit</a>
                                            @endcan
                                            @if (auth()->user()->hasPermission('articles.create'))
                                                <form method="post" action="{{ route('admin.articles.duplicate', $post) }}">
                                                    @csrf
                                                    <button class="rounded-full border border-slate-300 px-3 py-1 text-xs font-semibold text-navy hover:bg-navy/5" type="submit" title="Duplicate as draft">Copy</button>
                                                </form>
                                            @endif
                                            @can('delete', $post)
                                                <form method="post" action="{{ route('admin.articles.destroy', $post) }}" onsubmit="return confirm('Move this article to trash?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="rounded-full border border-red-200 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-50" type="submit">Trash</button>
                                                </form>
                                            @endcan
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @if ($posts->hasPages())
        <div class="mt-5">{{ $posts->links() }}</div>
    @endif
@endsection
