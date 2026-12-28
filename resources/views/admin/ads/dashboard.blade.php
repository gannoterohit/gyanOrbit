@extends('layouts.admin')

@section('title', 'Google AdSense Dashboard')

@section('content')
    @component('partials.admin.page-header', [
        'title' => 'Google AdSense Manager',
        'description' => 'Centralized status overview for AdSense Auto Ads, manual ad units, ads.txt, and site verification.',
    ])
        @slot('actions')
            <a href="{{ url('/?ad_preview=1') }}" target="_blank" class="admin-btn admin-btn-outline">
                <i data-lucide="eye" class="h-4 w-4"></i>
                Preview Site
            </a>
            <form method="post" action="{{ route('admin.ads.toggle-master') }}">
                @csrf
                <button type="submit" class="admin-btn {{ $adsMasterOn ? 'admin-btn-navy' : 'admin-btn-outline' }}">
                    <i data-lucide="{{ $adsMasterOn ? 'power' : 'power-off' }}" class="h-4 w-4"></i>
                    {{ $adsMasterOn ? 'Ads Master: ON' : 'Ads Master: OFF' }}
                </button>
            </form>
            <a href="{{ route('admin.ads.settings') }}" class="admin-btn admin-btn-primary">
                <i data-lucide="settings" class="h-4 w-4"></i>
                Configure AdSense
            </a>
        @endslot
    @endcomponent

    @include('admin.ads._nav')

    @php
        $badgeClasses = match ($statusTone) {
            'amber' => 'border-amber-300 bg-amber-50 text-amber-800',
            'rose' => 'border-rose-300 bg-rose-50 text-rose-800',
            default => 'border-slate-300 bg-slate-100 text-slate-700',
        };
    @endphp

    {{-- Honest Integration Status Banner --}}
    <div class="admin-card mb-6 flex flex-wrap items-center justify-between gap-4 border-l-4 border-l-brand p-5">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Integration Status</p>
            <div class="mt-1.5 flex flex-wrap items-center gap-3">
                <span class="border px-2.5 py-1 text-xs font-bold uppercase tracking-wide {{ $badgeClasses }}">{{ $statusLabel }}</span>
                <span class="font-mono text-xs text-slate-600">
                    Publisher ID: <strong class="text-navy">{{ $publisherId !== '' ? $publisherId : 'Not configured' }}</strong>
                </span>
            </div>
            <p class="mt-2 text-xs text-slate-500">
                Note: Actual Google AdSense approval and earnings are confirmed strictly inside your official Google AdSense dashboard. No simulated earnings are shown here.
            </p>
        </div>
        @if ($lastUpdated)
            <div class="text-right text-xs text-slate-500">
                <span class="block font-semibold text-navy">Last Updated</span>
                <span>{{ \Illuminate\Support\Carbon::parse($lastUpdated)->diffForHumans() }}</span>
            </div>
        @endif
    </div>

    {{-- KPI Summary Cards --}}
    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="admin-card border-t-[3px] {{ $autoAdsEnabled ? 'border-t-emerald-600' : 'border-t-slate-400' }} p-4">
            <p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Auto Ads</p>
            <p class="mt-1 font-serif text-3xl font-bold {{ $autoAdsEnabled ? 'text-emerald-700' : 'text-slate-600' }}">{{ $autoAdsEnabled ? 'ON' : 'OFF' }}</p>
            <p class="mt-1 text-[11px] text-slate-500">Official AdSense script</p>
        </div>
        <div class="admin-card border-t-[3px] {{ $manualAdsEnabled ? 'border-t-emerald-600' : 'border-t-slate-400' }} p-4">
            <p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Manual Ad Units</p>
            <p class="mt-1 font-serif text-3xl font-bold {{ $manualAdsEnabled ? 'text-emerald-700' : 'text-slate-600' }}">{{ $enabledSlots }} / {{ $totalSlots }}</p>
            <p class="mt-1 text-[11px] text-slate-500">{{ $disabledSlots }} disabled · {{ $testSlots }} test mode</p>
        </div>
        <div class="admin-card border-t-[3px] {{ $adsTxtHasGoogle ? 'border-t-emerald-600' : ($adsTxtConfigured ? 'border-t-amber-500' : 'border-t-slate-400') }} p-4">
            <p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Ads.txt Status</p>
            <p class="mt-1 font-serif text-3xl font-bold {{ $adsTxtHasGoogle ? 'text-emerald-700' : 'text-navy' }}">{{ $adsTxtConfigured ? 'Active' : 'Empty' }}</p>
            <p class="mt-1 text-[11px] text-slate-500">{{ $adsTxtLines }} seller line(s) · <a href="{{ url('/ads.txt') }}" target="_blank" class="underline hover:text-brand">/ads.txt</a></p>
        </div>
        <div class="admin-card border-t-[3px] border-t-navy p-4">
            <p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Consent Mode v2</p>
            <p class="mt-1 font-serif text-3xl font-bold text-navy">Active</p>
            <p class="mt-1 text-[11px] text-slate-500">Default denied until opt-in</p>
        </div>
    </div>

    {{-- Verification & Launch Checklist --}}
    <section class="admin-card p-5 sm:p-6">
        <h2 class="mb-4 border-b border-slate-200 pb-3 font-serif text-lg font-bold text-navy">Google AdSense Setup Checklist</h2>
        <div class="grid gap-3 md:grid-cols-2">
            @php
                $checks = [
                    ['done' => $validPub, 'title' => 'Publisher ID Configured', 'desc' => $validPub ? "Saved as {$publisherId}" : 'Add your real ca-pub-XXXXXXXXXXXXXXXX ID in Settings.'],
                    ['done' => $adsenseEnabled, 'title' => 'AdSense Integration Enabled', 'desc' => $adsenseEnabled ? 'Loads once per page after advertising consent.' : 'Currently disabled globally.'],
                    ['done' => $adsTxtHasGoogle, 'title' => 'ads.txt Published with Google Entry', 'desc' => $adsTxtHasGoogle ? 'Live at /ads.txt with google.com entry.' : 'Paste the exact seller line from your AdSense account in Ads.txt tab.'],
                    ['done' => $enabledSlots > 0, 'title' => 'Responsive Ad Placements Ready', 'desc' => "{$enabledSlots} active placement(s) configured with CLS min-height."],
                ];
            @endphp
            @foreach ($checks as $chk)
                <div class="flex items-start gap-3 border border-slate-200 bg-paper/60 p-4">
                    <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center {{ $chk['done'] ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-500' }}">
                        <i data-lucide="{{ $chk['done'] ? 'check' : 'clock' }}" class="h-3.5 w-3.5"></i>
                    </span>
                    <div>
                        <p class="text-sm font-bold text-navy">{{ $chk['title'] }}</p>
                        <p class="mt-0.5 text-xs text-slate-600">{{ $chk['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
