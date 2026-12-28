@extends('layouts.admin')

@section('title', 'SEO Health Report')

@section('content')
    @component('partials.admin.page-header', [
        'title' => 'SEO Health Report',
        'description' => 'Live database diagnostics for metadata, image alt text, missing covers, noindex flags, and orphan articles.',
    ])
        @slot('actions')
            <a href="{{ route('seo.sitemap') }}" target="_blank" class="admin-btn admin-btn-outline">
                <i data-lucide="code-2" class="h-4 w-4"></i>
                XML Sitemap
            </a>
            <a href="{{ route('admin.redirects.index') }}" class="admin-btn admin-btn-primary">
                <i data-lucide="corner-up-right" class="h-4 w-4"></i>
                Redirects
            </a>
        @endslot
    @endcomponent

    <section class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="admin-card border-t-[3px] border-t-emerald-600 p-5">
            <p class="text-[11px] font-bold uppercase text-slate-500">Indexable Published</p>
            <p class="mt-1 font-serif text-3xl font-bold text-emerald-700">{{ number_format($summary['indexable']) }}</p>
        </div>
        <div class="admin-card border-t-[3px] border-t-amber-500 p-5">
            <p class="text-[11px] font-bold uppercase text-slate-500">Missing SEO Title</p>
            <p class="mt-1 font-serif text-3xl font-bold text-amber-700">{{ number_format($summary['missing_title']) }}</p>
        </div>
        <div class="admin-card border-t-[3px] border-t-amber-500 p-5">
            <p class="text-[11px] font-bold uppercase text-slate-500">Missing Meta Desc</p>
            <p class="mt-1 font-serif text-3xl font-bold text-amber-700">{{ number_format($summary['missing_desc']) }}</p>
        </div>
        <div class="admin-card border-t-[3px] border-t-rose-600 p-5">
            <p class="text-[11px] font-bold uppercase text-slate-500">Missing Alt / Image</p>
            <p class="mt-1 font-serif text-3xl font-bold text-rose-700">{{ number_format($summary['missing_alt'] + $summary['missing_img']) }}</p>
        </div>
    </section>

    <div class="grid gap-5 lg:grid-cols-2">
        <section class="admin-card overflow-hidden">
            <div class="border-b border-slate-200 bg-slate-50 px-5 py-3.5">
                <h2 class="font-serif text-lg font-bold text-navy">Missing SEO Title ({{ $summary['missing_title'] }})</h2>
            </div>
            <div class="divide-y divide-slate-100 text-xs">
                @forelse ($missingSeoTitle->take(15) as $tr)
                    <div class="flex items-center justify-between gap-3 px-5 py-3">
                        <span class="truncate font-semibold text-navy">{{ $tr->title }} <span class="font-mono text-[10px] text-slate-500">({{ $tr->locale }})</span></span>
                        <a href="{{ route('admin.articles.edit', ['article' => $tr->post_id, 'locale' => $tr->locale]) }}" class="shrink-0 font-bold text-brand hover:text-navy">Fix &rarr;</a>
                    </div>
                @empty
                    <p class="px-5 py-6 text-emerald-700">All published articles have SEO titles.</p>
                @endforelse
            </div>
        </section>

        <section class="admin-card overflow-hidden">
            <div class="border-b border-slate-200 bg-slate-50 px-5 py-3.5">
                <h2 class="font-serif text-lg font-bold text-navy">Missing Meta Description ({{ $summary['missing_desc'] }})</h2>
            </div>
            <div class="divide-y divide-slate-100 text-xs">
                @forelse ($missingSeoDesc->take(15) as $tr)
                    <div class="flex items-center justify-between gap-3 px-5 py-3">
                        <span class="truncate font-semibold text-navy">{{ $tr->title }} <span class="font-mono text-[10px] text-slate-500">({{ $tr->locale }})</span></span>
                        <a href="{{ route('admin.articles.edit', ['article' => $tr->post_id, 'locale' => $tr->locale]) }}" class="shrink-0 font-bold text-brand hover:text-navy">Fix &rarr;</a>
                    </div>
                @empty
                    <p class="px-5 py-6 text-emerald-700">All published articles have meta descriptions.</p>
                @endforelse
            </div>
        </section>

        <section class="admin-card overflow-hidden">
            <div class="border-b border-slate-200 bg-slate-50 px-5 py-3.5">
                <h2 class="font-serif text-lg font-bold text-navy">Missing Featured Image Alt Text ({{ $summary['missing_alt'] }})</h2>
            </div>
            <div class="divide-y divide-slate-100 text-xs">
                @forelse ($missingAlt->take(15) as $tr)
                    <div class="flex items-center justify-between gap-3 px-5 py-3">
                        <span class="truncate font-semibold text-navy">{{ $tr->title }} <span class="font-mono text-[10px] text-slate-500">({{ $tr->locale }})</span></span>
                        <a href="{{ route('admin.articles.edit', ['article' => $tr->post_id, 'locale' => $tr->locale]) }}" class="shrink-0 font-bold text-brand hover:text-navy">Fix &rarr;</a>
                    </div>
                @empty
                    <p class="px-5 py-6 text-emerald-700">All published articles have alt text.</p>
                @endforelse
            </div>
        </section>

        <section class="admin-card overflow-hidden">
            <div class="border-b border-slate-200 bg-slate-50 px-5 py-3.5">
                <h2 class="font-serif text-lg font-bold text-navy">Quick Technical Checks</h2>
            </div>
            <div class="divide-y divide-slate-100 px-5 text-xs">
                <div class="flex items-center justify-between py-3">
                    <span class="text-slate-600">Duplicate Slugs</span>
                    <span class="font-bold {{ $summary['dup_slugs'] > 0 ? 'text-rose-700' : 'text-emerald-700' }}">{{ $summary['dup_slugs'] }}</span>
                </div>
                <div class="flex items-center justify-between py-3">
                    <span class="text-slate-600">Uncategorized / Orphan Articles</span>
                    <span class="font-bold {{ $summary['orphans'] > 0 ? 'text-amber-700' : 'text-emerald-700' }}">{{ $summary['orphans'] }}</span>
                </div>
                <div class="flex items-center justify-between py-3">
                    <span class="text-slate-600">Posts Missing Featured Image</span>
                    <span class="font-bold {{ $summary['missing_img'] > 0 ? 'text-amber-700' : 'text-emerald-700' }}">{{ $summary['missing_img'] }}</span>
                </div>
                <div class="flex items-center justify-between py-3">
                    <span class="text-slate-600">Noindex Versions (Excluded from Sitemap)</span>
                    <span class="font-bold text-navy">{{ $summary['noindex'] }}</span>
                </div>
                <div class="flex items-center justify-between py-3">
                    <span class="text-slate-600">Broken Links Detected</span>
                    <span class="font-bold {{ ($summary['broken_links'] ?? 0) > 0 ? 'text-rose-700' : 'text-emerald-700' }}">{{ $summary['broken_links'] ?? 0 }}</span>
                </div>
            </div>
        </section>
    </div>

    <section class="admin-card mt-5 overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-slate-50 px-5 py-3.5">
            <h2 class="font-serif text-lg font-bold text-navy">Broken Links Monitor ({{ $summary['broken_links'] ?? 0 }})</h2>
            <span class="font-mono text-[11px] text-slate-500">Updated by weekly scheduled check</span>
        </div>
        @if (empty($brokenLinks) || $brokenLinks->isEmpty())
            <p class="px-5 py-6 text-xs text-emerald-700">No broken links recorded.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-xs">
                    <thead class="bg-paper uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-2.5 font-bold">Source URL</th>
                            <th class="px-5 py-2.5 font-bold">Target URL</th>
                            <th class="px-5 py-2.5 font-bold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($brokenLinks as $bl)
                            <tr>
                                <td class="px-5 py-2.5 font-mono text-navy">{{ $bl->source_url }}</td>
                                <td class="px-5 py-2.5 font-mono text-rose-700">{{ $bl->target_url }}</td>
                                <td class="px-5 py-2.5 font-bold text-rose-700">{{ $bl->status_code ?? 'ERR' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
