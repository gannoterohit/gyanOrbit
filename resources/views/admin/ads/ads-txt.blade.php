@extends('layouts.admin')

@section('title', 'Ads.txt Management')

@section('content')
    @component('partials.admin.page-header', [
        'title' => 'Ads.txt Management',
        'description' => 'Manage authorized digital sellers served dynamically at the root /ads.txt URL.',
    ])
        @slot('actions')
            <a href="{{ $liveUrl }}" target="_blank" class="admin-btn admin-btn-outline">
                <i data-lucide="external-link" class="h-4 w-4"></i> Open /ads.txt
            </a>
        @endslot
    @endcomponent

    @include('admin.ads._nav')

    <div class="grid gap-6 lg:grid-cols-12 lg:items-start">
        <form method="post" action="{{ route('admin.ads.ads-txt.update') }}" class="admin-card space-y-4 p-5 sm:p-6 lg:col-span-8">
            @csrf
            @method('PUT')
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-3">
                <h2 class="font-serif text-lg font-bold text-navy">Authorized Seller Entries</h2>
                <span class="font-mono text-xs text-slate-500">{{ $liveUrl }}</span>
            </div>
            <textarea class="field font-mono text-xs leading-relaxed" name="adsense_ads_txt_content" rows="12" placeholder="Paste the exact seller line provided by your Google AdSense account...">{{ old('adsense_ads_txt_content', $content) }}</textarea>
            <p class="text-xs text-slate-500">Duplicate lines are automatically removed on save. Comments starting with <code>#</code> and entries from other legitimate ad networks are preserved.</p>
            <div class="flex items-center justify-end gap-2 border-t border-slate-200 pt-4">
                <button type="submit" class="admin-btn admin-btn-primary">Save &amp; Publish ads.txt</button>
            </div>
        </form>

        <aside class="admin-card space-y-4 bg-paper/70 p-5 text-xs leading-relaxed text-slate-600 lg:col-span-4">
            <h3 class="font-bold uppercase tracking-wide text-navy">Format Example</h3>
            @if ($publisherId !== '')
                <p>Based on your configured Publisher ID, your official Google line typically looks like:</p>
                <pre class="overflow-x-auto border border-slate-200 bg-white p-3 font-mono text-[11px] text-navy">google.com, {{ $publisherId }}, DIRECT, f08c47fec0942fa0</pre>
            @else
                <p>Configure your real Publisher ID in <strong>Settings &amp; Auto Ads</strong> first, or copy the exact line directly from your Google AdSense account dashboard.</p>
            @endif
            <p class="text-slate-500">Never invent seller account IDs. Always verify the exact certification ID inside your AdSense account under <em>Sites &rarr; ads.txt</em>.</p>
        </aside>
    </div>
@endsection
