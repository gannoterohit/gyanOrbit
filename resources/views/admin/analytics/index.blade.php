@extends('layouts.admin')

@section('title', 'Traffic & Analytics — GyanOrbit Admin')

@section('content')
    @php
        $pct = fn (int $val): int => $totalViews > 0 ? (int) round(($val / $totalViews) * 100) : 0;
        $mobileCount = (int) ($totals->device_mobile ?? 0);
        $desktopCount = (int) ($totals->device_desktop ?? 0);
        $refSearch = (int) ($totals->ref_search ?? 0);
        $refSocial = (int) ($totals->ref_social ?? 0);
        $refDirect = (int) ($totals->ref_direct ?? 0);
        $refOther = (int) ($totals->ref_other ?? 0);
    @endphp

    <div class="mb-6 flex flex-wrap items-end justify-between gap-4 border-b border-slate-200 pb-4">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-brand">Overview</p>
            <h1 class="mt-1 font-serif text-3xl font-bold text-navy">Traffic &amp; Analytics</h1>
            <p class="mt-1 text-sm text-ink/65">Privacy-friendly built-in daily views, devices, and traffic sources (no IP or personal data stored).</p>
        </div>
        <div class="inline-flex border border-slate-200 bg-white">
            @foreach (['today' => 'Today', '7d' => '7 Days', '30d' => '30 Days', 'all' => 'All Time'] as $key => $label)
                <a href="{{ route('admin.analytics.index', ['range' => $key]) }}"
                   class="px-3.5 py-2 text-xs font-semibold transition {{ $range === $key ? 'bg-navy text-white' : 'text-navy hover:bg-paper' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    @if (! $hasGa4)
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3 border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-900">
            <span><strong>Tip:</strong> For real-time live visitors, countries, and engagement time after launch, add your Google Analytics 4 ID (<code>G-XXXXXXXXXX</code>) in Business Settings.</span>
            <a href="{{ route('admin.settings.index') }}#seo" class="font-bold text-navy underline hover:text-brand">Open SEO &amp; Google Settings &rarr;</a>
        </div>
    @endif

    {{-- 4 KPI Cards --}}
    <div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="border border-slate-200 border-t-[3px] border-t-brand bg-white p-5">
            <p class="text-[11px] font-bold uppercase tracking-wide text-ink/55">Total Page Views</p>
            <p class="mt-2 font-serif text-3xl font-bold text-navy">{{ number_format($totalViews) }}</p>
            <p class="mt-1 text-[11px] text-ink/55">Deduplicated per session/day</p>
        </div>
        <div class="border border-slate-200 border-t-[3px] border-t-navy bg-white p-5">
            <p class="text-[11px] font-bold uppercase tracking-wide text-ink/55">Mobile Readers</p>
            <p class="mt-2 font-serif text-3xl font-bold text-navy">{{ $pct($mobileCount) }}%</p>
            <p class="mt-1 text-[11px] text-ink/55">{{ number_format($mobileCount) }} mobile · {{ number_format($desktopCount) }} desktop</p>
        </div>
        <div class="border border-slate-200 border-t-[3px] border-t-emerald-600 bg-white p-5">
            <p class="text-[11px] font-bold uppercase tracking-wide text-ink/55">Search Traffic</p>
            <p class="mt-2 font-serif text-3xl font-bold text-navy">{{ $pct($refSearch) }}%</p>
            <p class="mt-1 text-[11px] text-ink/55">{{ number_format($refSearch) }} views from Google/Bing</p>
        </div>
        <div class="border border-slate-200 border-t-[3px] border-t-sky-600 bg-white p-5">
            <p class="text-[11px] font-bold uppercase tracking-wide text-ink/55">Social Traffic</p>
            <p class="mt-2 font-serif text-3xl font-bold text-navy">{{ $pct($refSocial) }}%</p>
            <p class="mt-1 text-[11px] text-ink/55">{{ number_format($refSocial) }} views from social apps</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Daily Views Chart --}}
        <section class="border border-slate-200 bg-white p-5 lg:col-span-7">
            <h2 class="mb-4 text-sm font-bold uppercase tracking-wide text-navy">Daily Views Trend</h2>
            @if ($dailyRows->isEmpty())
                <p class="py-10 text-center text-sm text-ink/55">No visitor views recorded yet for this range. Open public pages in an incognito/guest window to see data populate automatically.</p>
            @else
                <div class="grid gap-2.5">
                    @foreach ($dailyRows as $row)
                        @php $w = max(2, (int) round(($row->views / $maxDaily) * 100)); @endphp
                        <div class="grid grid-cols-[5.5rem_1fr_3.5rem] items-center gap-3 text-xs">
                            <span class="font-mono text-ink/65">{{ \Illuminate\Support\Carbon::parse($row->date)->format('M d') }}</span>
                            <div class="h-5 bg-slate-100">
                                <div class="h-full bg-brand" style="width: {{ $w }}%;"></div>
                            </div>
                            <span class="text-right font-bold text-navy">{{ number_format($row->views) }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Traffic Sources & Devices --}}
        <section class="grid gap-6 lg:col-span-5">
            <div class="border border-slate-200 bg-white p-5">
                <h2 class="mb-4 text-sm font-bold uppercase tracking-wide text-navy">Traffic Sources</h2>
                <div class="grid gap-3 text-xs">
                    @foreach ([
                        ['Search (Google, Bing, etc.)', $refSearch, 'bg-emerald-600'],
                        ['Social (WhatsApp, FB, X, etc.)', $refSocial, 'bg-sky-600'],
                        ['Direct / Bookmarks', $refDirect, 'bg-navy'],
                        ['Other Websites', $refOther, 'bg-slate-500'],
                    ] as [$label, $count, $color])
                        <div>
                            <div class="mb-1 flex justify-between">
                                <span class="font-medium text-ink/80">{{ $label }}</span>
                                <span class="font-bold text-navy">{{ number_format($count) }} ({{ $pct($count) }}%)</span>
                            </div>
                            <div class="h-2 bg-slate-100">
                                <div class="h-full {{ $color }}" style="width: {{ $pct($count) }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="border border-slate-200 bg-white p-5">
                <h2 class="mb-3 text-sm font-bold uppercase tracking-wide text-navy">Device Breakdown</h2>
                <div class="flex h-3 overflow-hidden bg-slate-100">
                    @if ($totalViews > 0)
                        <div class="bg-navy" style="width: {{ $pct($desktopCount) }}%;"></div>
                        <div class="bg-brand" style="width: {{ $pct($mobileCount) }}%;"></div>
                    @endif
                </div>
                <div class="mt-3 flex justify-between text-xs text-ink/75">
                    <span><span class="mr-1.5 inline-block h-2.5 w-2.5 bg-navy"></span>Desktop: <strong>{{ number_format($desktopCount) }}</strong> ({{ $pct($desktopCount) }}%)</span>
                    <span><span class="mr-1.5 inline-block h-2.5 w-2.5 bg-brand"></span>Mobile: <strong>{{ number_format($mobileCount) }}</strong> ({{ $pct($mobileCount) }}%)</span>
                </div>
            </div>
        </section>
    </div>

    {{-- Top Viewed Pages --}}
    <section class="mt-6 border border-slate-200 bg-white">
        <div class="border-b border-slate-200 px-5 py-3.5">
            <h2 class="text-sm font-bold uppercase tracking-wide text-navy">Top Viewed Pages</h2>
        </div>
        @if ($topPages->isEmpty())
            <p class="p-6 text-center text-sm text-ink/55">No page data yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-xs">
                    <thead class="bg-paper uppercase tracking-wide text-ink/60">
                        <tr>
                            <th class="px-5 py-3 font-bold">Page Path</th>
                            <th class="px-5 py-3 font-bold text-right">Views</th>
                            <th class="px-5 py-3 font-bold text-right">Mobile</th>
                            <th class="px-5 py-3 font-bold text-right">From Search</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($topPages as $page)
                            <tr class="hover:bg-paper/60">
                                <td class="px-5 py-3 font-mono text-navy">
                                    <a href="{{ url($page->path) }}" target="_blank" rel="noopener" class="hover:text-brand hover:underline">{{ $page->path }}</a>
                                </td>
                                <td class="px-5 py-3 text-right font-bold text-navy">{{ number_format($page->views) }}</td>
                                <td class="px-5 py-3 text-right text-ink/70">{{ number_format($page->mobile_views) }}</td>
                                <td class="px-5 py-3 text-right text-emerald-700">{{ number_format($page->search_views) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
