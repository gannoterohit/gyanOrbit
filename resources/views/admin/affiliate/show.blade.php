@extends('layouts.admin')

@section('title', 'Link Analytics — '.$link->title)

@section('content')
    @component('partials.admin.page-header', [
        'title' => $link->title,
        'description' => 'Short URL: '.$link->shortUrl().' · Partner: '.($link->partner?->company_name ?? 'Unassigned'),
    ])
        @slot('actions')
            <button type="button" onclick="navigator.clipboard?.writeText('{{ $link->shortUrl() }}'); this.textContent='Copied!'; setTimeout(()=>this.textContent='Copy Short URL',1500);" class="admin-btn admin-btn-outline">Copy Short URL</button>
            <a href="{{ $link->shortUrl() }}" target="_blank" class="admin-btn admin-btn-primary">Test Link</a>
        @endslot
    @endcomponent

    @include('admin.affiliate._nav')

    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="admin-card border-t-[3px] border-t-brand p-5">
            <p class="text-[11px] font-bold uppercase text-slate-500">Total / Unique Clicks</p>
            <p class="mt-1 font-serif text-3xl font-bold text-navy">{{ number_format($link->click_count) }} <span class="text-lg font-normal text-slate-500">/ {{ number_format($link->unique_click_count) }}</span></p>
        </div>
        <div class="admin-card border-t-[3px] border-t-sky-600 p-5">
            <p class="text-[11px] font-bold uppercase text-slate-500">Conversions (Rate)</p>
            <p class="mt-1 font-serif text-3xl font-bold text-navy">{{ $summary['conversions'] }} <span class="text-sm text-sky-700">({{ $summary['conversion_rate'] }}%)</span></p>
        </div>
        <div class="admin-card border-t-[3px] border-t-amber-500 p-5">
            <p class="text-[11px] font-bold uppercase text-slate-500">Pending Commission</p>
            <p class="mt-1 font-serif text-3xl font-bold text-amber-700">&#8377;{{ number_format($summary['pending'], 2) }}</p>
        </div>
        <div class="admin-card border-t-[3px] border-t-emerald-600 p-5">
            <p class="text-[11px] font-bold uppercase text-slate-500">Approved Commission</p>
            <p class="mt-1 font-serif text-3xl font-bold text-emerald-700">&#8377;{{ number_format($summary['approved'], 2) }}</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Edit Link Destination (keeps short URL intact) --}}
        <section class="admin-card p-5 lg:col-span-7">
            <h2 class="mb-4 text-sm font-bold uppercase tracking-wide text-navy">Edit Link (Short Code Protected)</h2>
            <form method="post" action="{{ route('admin.affiliate.update', $link) }}" class="grid gap-3 sm:grid-cols-2">
                @csrf
                @method('PUT')
                <div>
                    <label class="admin-label">Title</label>
                    <input class="field" name="title" value="{{ $link->title }}" required>
                </div>
                <div>
                    <label class="admin-label">Product Name</label>
                    <input class="field" name="product_name" value="{{ $link->product_name }}">
                </div>
                <div class="sm:col-span-2">
                    <label class="admin-label">Destination URL</label>
                    <input class="field" name="destination_url" type="url" value="{{ $link->destination_url }}" required>
                </div>
                <div>
                    <label class="admin-label">Start Date</label>
                    <input class="field" name="starts_at" type="date" value="{{ $link->starts_at?->toDateString() }}">
                </div>
                <div>
                    <label class="admin-label">Expiry Date</label>
                    <input class="field" name="expires_at" type="date" value="{{ $link->expires_at?->toDateString() }}">
                </div>
                <div class="sm:col-span-2 flex flex-wrap items-center justify-between gap-2 pt-2">
                    <label class="flex items-center gap-2 text-xs font-semibold text-navy">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" class="h-4 w-4 accent-brand" @checked($link->is_active)> Active
                    </label>
                    <button type="submit" class="admin-btn admin-btn-primary">Save Changes</button>
                </div>
            </form>
        </section>

        {{-- Device Split & Daily Bars --}}
        <section class="admin-card p-5 lg:col-span-5">
            <h2 class="mb-3 text-sm font-bold uppercase tracking-wide text-navy">Last 14 Days Clicks</h2>
            @if ($daily->isEmpty())
                <p class="py-6 text-center text-xs text-slate-500">No clicks yet.</p>
            @else
                <div class="grid gap-1.5">
                    @foreach ($daily as $d)
                        <div class="grid grid-cols-[4.5rem_1fr_2.5rem] items-center gap-2 text-xs">
                            <span class="font-mono text-slate-600">{{ \Illuminate\Support\Carbon::parse($d->day)->format('M d') }}</span>
                            <div class="h-3.5 bg-slate-100"><div class="h-full bg-brand" style="width: {{ max(3, (int) round(($d->total / $maxDaily) * 100)) }}%;"></div></div>
                            <span class="text-right font-bold text-navy">{{ $d->total }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <h3 class="mt-5 mb-2 text-xs font-bold uppercase tracking-wide text-navy">Devices</h3>
            <div class="flex flex-wrap gap-2 text-xs">
                @foreach ($devices as $dev)
                    <span class="border border-slate-200 bg-paper px-2.5 py-1 font-semibold text-navy">{{ ucfirst($dev->device) }}: {{ $dev->total }}</span>
                @endforeach
            </div>
        </section>
    </div>

    <section class="admin-card mt-6 overflow-hidden">
        <div class="border-b border-slate-200 bg-slate-50 px-5 py-3">
            <h2 class="text-sm font-bold uppercase tracking-wide text-navy">Recent Clicks</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs">
                <thead class="bg-paper uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-2.5 font-bold">Time</th>
                        <th class="px-4 py-2.5 font-bold">Device / Browser</th>
                        <th class="px-4 py-2.5 font-bold">Unique</th>
                        <th class="px-4 py-2.5 font-bold">UTM Source</th>
                        <th class="px-4 py-2.5 font-bold">Referrer</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentClicks as $c)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-2.5 text-slate-600">{{ $c->clicked_at?->format('M d, H:i') }}</td>
                            <td class="px-4 py-2.5 text-navy">{{ ucfirst($c->device_type ?? '—') }} · {{ $c->browser ?? '—' }}</td>
                            <td class="px-4 py-2.5">{{ $c->is_unique ? 'Yes' : 'Repeat' }}</td>
                            <td class="px-4 py-2.5 text-slate-600">{{ $c->utm_source ?? '—' }}</td>
                            <td class="max-w-xs truncate px-4 py-2.5 text-slate-500">{{ $c->referrer_url ?? 'Direct' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">No clicks recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
