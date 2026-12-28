@extends('layouts.admin')

@section('title', 'AdSense Performance Reports')

@section('content')
    @component('partials.admin.page-header', [
        'title' => 'AdSense Performance Reports',
        'description' => 'Official reporting and earnings source of truth for GyanOrbit.',
    ])
        @slot('actions')
            <a href="https://www.google.com/adsense/new/u/0/home" target="_blank" rel="noopener noreferrer" class="admin-btn admin-btn-primary">
                <i data-lucide="external-link" class="h-4 w-4"></i> Open Google AdSense
            </a>
        @endslot
    @endcomponent

    @include('admin.ads._nav')

    <section class="admin-card max-w-3xl p-6 sm:p-8">
        <div class="flex items-start gap-4">
            <span class="grid h-12 w-12 shrink-0 place-items-center bg-brand/10 text-brand">
                <i data-lucide="bar-chart-3" class="h-6 w-6"></i>
            </span>
            <div>
                <h2 class="font-serif text-xl font-bold text-navy">Google AdSense is the Source of Truth</h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    To remain accurate and policy-compliant, GyanOrbit <strong>does not display simulated or fake AdSense earnings</strong>. All real metrics — Estimated Earnings, Page RPM, Impression RPM, Impressions, Clicks, CTR, and Country breakdowns — are available directly inside your official Google AdSense dashboard.
                </p>

                <div class="mt-5 grid gap-3 border-t border-slate-200 pt-5 text-xs sm:grid-cols-2">
                    <div class="border border-slate-200 bg-paper p-3">
                        <p class="font-bold uppercase text-slate-500">AdSense Status</p>
                        <p class="mt-1 font-semibold text-navy">{{ $adsenseEnabled ? 'Enabled (Awaiting/Serving Google)' : 'Disabled' }}</p>
                    </div>
                    <div class="border border-slate-200 bg-paper p-3">
                        <p class="font-bold uppercase text-slate-500">Publisher ID</p>
                        <p class="mt-1 font-mono font-semibold text-navy">{{ $validPub ? $publisherId : 'Not configured yet' }}</p>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="https://www.google.com/adsense/new/u/0/home" target="_blank" rel="noopener noreferrer" class="admin-btn admin-btn-navy">
                        Go to Official AdSense Reports &rarr;
                    </a>
                    <a href="{{ route('admin.ads.settings') }}" class="admin-btn admin-btn-outline">
                        Review Settings
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
