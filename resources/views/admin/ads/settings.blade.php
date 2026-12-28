@extends('layouts.admin')

@section('title', 'AdSense Settings & Auto Ads')

@section('content')
    @component('partials.admin.page-header', [
        'title' => 'AdSense Settings & Auto Ads',
        'description' => 'Configure your official Google AdSense Publisher ID, Auto Ads, verification method, and global exclusions.',
    ])
        @slot('actions')
            <a href="{{ route('admin.ads.dashboard') }}" class="admin-btn admin-btn-outline">
                <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to Dashboard
            </a>
        @endslot
    @endcomponent

    @include('admin.ads._nav')

    <form method="post" action="{{ route('admin.ads.settings.update') }}" class="grid w-full gap-6 lg:grid-cols-12 lg:items-start">
        @csrf
        @method('PUT')

        <div class="min-w-0 space-y-6 lg:col-span-8">
            <section class="admin-card space-y-5 p-5 sm:p-6">
                <h2 class="border-b border-slate-200 pb-3 font-serif text-lg font-bold text-navy">Account &amp; Publisher ID</h2>
                <div>
                    <label class="admin-label" for="adsense_publisher_id">Google AdSense Publisher ID</label>
                    <input class="field font-mono text-sm" id="adsense_publisher_id" name="adsense_publisher_id" type="text"
                           value="{{ old('adsense_publisher_id', $publisherId) }}"
                           placeholder="ca-pub-1234567890123456">
                    <p class="mt-1.5 text-xs text-slate-500">Accepts <code>pub-XXXXXXXXXXXXXXXX</code> or <code>ca-pub-XXXXXXXXXXXXXXXX</code>. Never hardcoded across Blade files.</p>
                </div>

                <div class="grid gap-4 border-t border-slate-200 pt-5 sm:grid-cols-2">
                    <div>
                        <label class="admin-label" for="adsense_paragraph_after">In-Article Ad Position</label>
                        <select class="field" id="adsense_paragraph_after" name="adsense_paragraph_after">
                            <option value="0" @selected((int) old('adsense_paragraph_after', $paragraphAfter) === 0)>Automatic Midpoint (Default)</option>
                            <option value="2" @selected((int) old('adsense_paragraph_after', $paragraphAfter) === 2)>After Paragraph 2</option>
                            <option value="3" @selected((int) old('adsense_paragraph_after', $paragraphAfter) === 3)>After Paragraph 3</option>
                            <option value="4" @selected((int) old('adsense_paragraph_after', $paragraphAfter) === 4)>After Paragraph 4</option>
                            <option value="5" @selected((int) old('adsense_paragraph_after', $paragraphAfter) === 5)>After Paragraph 5</option>
                        </select>
                        <p class="mt-1 text-[11px] text-slate-500">Inserted safely after closing <code>&lt;/p&gt;</code> tags only.</p>
                    </div>
                    <div>
                        <label class="admin-label" for="adsense_verification_method">Preferred Verification Method</label>
                        <select class="field" id="adsense_verification_method" name="adsense_verification_method">
                            <option value="ads_txt" @selected(old('adsense_verification_method', $verificationMethod) === 'ads_txt')>ads.txt File (Recommended)</option>
                            <option value="meta" @selected(old('adsense_verification_method', $verificationMethod) === 'meta')>Meta Tag (google-adsense-account)</option>
                            <option value="script" @selected(old('adsense_verification_method', $verificationMethod) === 'script')>AdSense Script</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="admin-label" for="adsense_verification_meta">Optional Verification Meta Value</label>
                        <input class="field font-mono text-xs" id="adsense_verification_meta" name="adsense_verification_meta" type="text"
                               value="{{ old('adsense_verification_meta', $verificationMeta) }}"
                               placeholder="Leave blank to automatically use your Publisher ID">
                    </div>
                </div>
            </section>

            <section class="admin-card space-y-4 p-5 sm:p-6">
                <h2 class="border-b border-slate-200 pb-3 font-serif text-lg font-bold text-navy">Global Page Exclusions</h2>
                <p class="text-xs text-slate-500">Prevent both Auto Ads and manual ad units from loading on selected page types.</p>
                <div class="grid gap-2.5 sm:grid-cols-2 md:grid-cols-3 text-xs font-semibold text-navy">
                    @foreach ($pages as $pk => $pl)
                        <label class="flex cursor-pointer items-center gap-2.5 border border-slate-200 bg-paper px-3 py-2.5">
                            <input type="checkbox" name="adsense_excluded_pages[]" value="{{ $pk }}" class="h-4 w-4 accent-brand" @checked(in_array($pk, old('adsense_excluded_pages', $excludedPages), true))>
                            <span>Exclude {{ $pl }}</span>
                        </label>
                    @endforeach
                </div>
            </section>
        </div>

        <aside class="min-w-0 space-y-5 lg:col-span-4 lg:sticky lg:top-20">
            <section class="admin-card border-t-[3px] border-t-brand p-5">
                <h2 class="mb-4 text-xs font-bold uppercase tracking-[0.14em] text-navy">Master Controls</h2>
                <div class="space-y-3 text-xs font-semibold text-navy">
                    <label class="flex cursor-pointer items-center gap-2.5 border border-slate-200 bg-paper p-3">
                        <input type="checkbox" name="ads_master_enabled" value="1" class="h-4 w-4 accent-brand" @checked(old('ads_master_enabled', $adsMasterOn))>
                        <span>Master Switch (All Site Ads)</span>
                    </label>
                    <label class="flex cursor-pointer items-center gap-2.5 border border-slate-200 bg-paper p-3">
                        <input type="checkbox" name="adsense_enabled" value="1" class="h-4 w-4 accent-brand" @checked(old('adsense_enabled', $adsenseEnabled))>
                        <span>Enable Google AdSense</span>
                    </label>
                    <label class="flex cursor-pointer items-center gap-2.5 border border-slate-200 bg-paper p-3">
                        <input type="checkbox" name="adsense_auto_ads_enabled" value="1" class="h-4 w-4 accent-brand" @checked(old('adsense_auto_ads_enabled', $autoAdsEnabled))>
                        <span>Enable Auto Ads</span>
                    </label>
                    <label class="flex cursor-pointer items-center gap-2.5 border border-slate-200 bg-paper p-3">
                        <input type="checkbox" name="adsense_manual_ads_enabled" value="1" class="h-4 w-4 accent-brand" @checked(old('adsense_manual_ads_enabled', $manualAdsEnabled))>
                        <span>Enable Manual Ad Units</span>
                    </label>
                    <label class="flex cursor-pointer items-center gap-2.5 border border-amber-300 bg-amber-50 p-3 text-amber-900">
                        <input type="checkbox" name="adsense_test_mode" value="1" class="h-4 w-4 accent-brand" @checked(old('adsense_test_mode', $testMode))>
                        <span>Global Test / Preview Mode</span>
                    </label>
                </div>

                <div class="mt-5 border-t border-slate-200 pt-4">
                    <button type="submit" class="admin-btn admin-btn-primary h-10 w-full">Save AdSense Settings</button>
                </div>
            </section>

            <section class="admin-card bg-paper/70 p-5 text-xs leading-relaxed text-slate-600">
                <p class="mb-1.5 font-bold uppercase tracking-wide text-navy">Consent Compliance</p>
                <code>adsbygoogle.js</code> loads <strong>strictly once per page</strong> after the visitor grants advertising consent via GyanOrbit's Cookie Consent Mode v2 banner.
            </section>
        </aside>
    </form>
@endsection
