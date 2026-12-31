@extends('layouts.admin')

@section('title', 'Business Settings')

@section('content')
    <form method="post" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="w-full">
        @csrf
        @method('PUT')
        <input type="hidden" name="active_tab" data-active-tab-input value="{{ old('active_tab', session('active_tab', 'general')) }}">

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-brand">Configuration</p>
                <h1 class="mt-1 font-serif text-3xl font-semibold text-navy sm:text-4xl">Business Settings</h1>
                <p class="mt-1 text-sm text-ink/65">Manage branding, default SEO, Google Analytics, Search Console, social links, and contact details dynamically.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if (auth()->user()->hasRole('super-admin'))
                    <a href="{{ route('admin.settings.backup') }}" class="admin-btn admin-btn-outline">
                        <i data-lucide="database" class="h-4 w-4"></i>
                        Download DB Backup
                    </a>
                @endif
                <button class="inline-flex items-center gap-2 rounded-full bg-brand px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-navy" type="submit">
                    <i data-lucide="check" class="h-4 w-4"></i>
                    Save settings
                </button>
            </div>
        </div>

        <div class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            {{-- Attached Tabs --}}
            <div class="flex flex-wrap gap-1 border-b border-slate-200 bg-paper/70 px-3 pt-2.5 sm:px-5" role="tablist" aria-label="Settings sections">
                <button type="button" role="tab" aria-selected="true" data-lang-tab="general" class="rounded-t-xl border-x border-t border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-navy shadow-[0_2px_0_#fff] transition sm:text-sm">General &amp; Branding</button>
                <button type="button" role="tab" aria-selected="false" data-lang-tab="seo" class="rounded-t-xl border-x border-t border-transparent px-4 py-2.5 text-xs font-semibold text-ink/60 transition hover:bg-white/60 hover:text-navy sm:text-sm">SEO &amp; Google</button>
                <button type="button" role="tab" aria-selected="false" data-lang-tab="social" class="rounded-t-xl border-x border-t border-transparent px-4 py-2.5 text-xs font-semibold text-ink/60 transition hover:bg-white/60 hover:text-navy sm:text-sm">Social Links</button>
                <button type="button" role="tab" aria-selected="false" data-lang-tab="contact" class="rounded-t-xl border-x border-t border-transparent px-4 py-2.5 text-xs font-semibold text-ink/60 transition hover:bg-white/60 hover:text-navy sm:text-sm">Contact &amp; Footer</button>
                <button type="button" role="tab" aria-selected="false" data-lang-tab="profile" class="rounded-t-xl border-x border-t border-transparent px-4 py-2.5 text-xs font-semibold text-ink/60 transition hover:bg-white/60 hover:text-navy sm:text-sm">Admin Profile &amp; Avatar</button>
                <button type="button" role="tab" aria-selected="false" data-lang-tab="mail" class="rounded-t-xl border-x border-t border-transparent px-4 py-2.5 text-xs font-semibold text-ink/60 transition hover:bg-white/60 hover:text-navy sm:text-sm">Email / SMTP</button>
            </div>

            {{-- TAB 1: General & Branding --}}
            <div data-lang-panel="general" class="grid gap-5 p-5 sm:p-7">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="site_name">Website name</label>
                        <input class="field" id="site_name" name="settings[site_name]" type="text" value="{{ old('settings.site_name', $values['site_name'] ?? 'GyanOrbit') }}">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="default_locale">Default language</label>
                        <select class="field" id="default_locale" name="settings[default_locale]">
                            @foreach (config('gyanorbit.locales', []) as $code => $meta)
                                <option value="{{ $code }}" @selected(($values['default_locale'] ?? 'en') === $code)>{{ $meta['label'] }} ({{ $meta['native'] }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="site_tagline">Tagline</label>
                    <input class="field" id="site_tagline" name="settings[site_tagline]" type="text" value="{{ old('settings.site_tagline', $values['site_tagline'] ?? '') }}">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="site_description">Website description</label>
                    <textarea class="field" id="site_description" name="settings[site_description]" rows="3">{{ old('settings.site_description', $values['site_description'] ?? '') }}</textarea>
                </div>

                {{-- Live Website Color Theme Picker (No Code / No Rebuild Needed) --}}
                @php
                    $tBrand = old('settings.theme_brand_color', $values['theme_brand_color'] ?? '#E9781C') ?: '#E9781C';
                    $tPrimary = old('settings.theme_primary_color', $values['theme_primary_color'] ?? '#172B4D') ?: '#172B4D';
                    $tPaper = old('settings.theme_paper_color', $values['theme_paper_color'] ?? '#F7F8FA') ?: '#F7F8FA';
                    $tInk = old('settings.theme_ink_color', $values['theme_ink_color'] ?? '#242B36') ?: '#242B36';
                @endphp
                <div class="grid gap-4 border border-slate-200 bg-paper/70 p-4" data-theme-picker>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-navy">Website Color Theme</p>
                            <p class="mt-0.5 text-[11px] text-ink/65">Pick a 1-click preset or custom colors, then click <strong>Save settings</strong> — changes apply immediately across both Public Website &amp; Admin Panel.</p>
                        </div>
                    </div>

                    <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-5">
                        @foreach ([
                            ['GyanOrbit Classic', '#E9781C', '#172B4D', '#F7F8FA', '#242B36'],
                            ['Terracotta Ink', '#C2410C', '#18181B', '#FAF9F6', '#27272A'],
                            ['Editorial Royal', '#2563EB', '#0B132B', '#F8FAFC', '#1E293B'],
                            ['FT Deep Teal', '#0D7377', '#1C2526', '#FFFBF5', '#2D3748'],
                            ['Gold & Slate', '#B58A55', '#202A35', '#F7F7F5', '#343A40'],
                        ] as [$label, $b, $p, $bg, $ink])
                            @php
                                $isCurrentPreset = strtoupper($tBrand) === $b && strtoupper($tPrimary) === $p && strtoupper($tPaper) === $bg && strtoupper($tInk) === $ink;
                            @endphp
                            <button type="button" data-theme-preset data-brand="{{ $b }}" data-primary="{{ $p }}" data-paper="{{ $bg }}" data-ink="{{ $ink }}"
                                class="flex items-center justify-between gap-2 border px-3 py-2 text-left text-xs font-semibold text-navy transition hover:border-brand {{ $isCurrentPreset ? 'border-brand bg-paper ring-1 ring-brand' : 'border-slate-300 bg-white' }}">
                                <span class="truncate">{{ $label }}</span>
                                <span class="flex shrink-0 items-center gap-1">
                                    <span class="h-3.5 w-3.5 border border-slate-300" style="background: {{ $p }};"></span>
                                    <span class="h-3.5 w-3.5 border border-slate-300" style="background: {{ $b }};"></span>
                                    <span class="h-3.5 w-3.5 border border-slate-300" style="background: {{ $bg }};"></span>
                                </span>
                            </button>
                        @endforeach
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ([
                            ['theme_brand_color', 'Accent / Buttons', $tBrand],
                            ['theme_primary_color', 'Primary / Dark', $tPrimary],
                            ['theme_paper_color', 'Paper Background', $tPaper],
                            ['theme_ink_color', 'Body Text', $tInk],
                        ] as [$key, $label, $val])
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-navy/70" for="{{ $key }}">{{ $label }}</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" data-color-sync="#{{ $key }}" value="{{ $val }}" class="h-10 w-12 shrink-0 cursor-pointer border border-slate-300 bg-white p-0.5">
                                    <input class="field bg-white font-mono text-xs uppercase" id="{{ $key }}" name="settings[{{ $key }}]" type="text" value="{{ $val }}" maxlength="7" placeholder="#C2410C">
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <script>
                        (function () {
                            const wrap = document.querySelector('[data-theme-picker]');
                            if (!wrap) return;
                            wrap.querySelectorAll('[data-color-sync]').forEach((picker) => {
                                const text = wrap.querySelector(picker.getAttribute('data-color-sync'));
                                picker.addEventListener('input', () => { if (text) text.value = picker.value.toUpperCase(); });
                                text?.addEventListener('input', () => { if (/^#[0-9a-fA-F]{6}$/.test(text.value)) picker.value = text.value; });
                            });
                            wrap.querySelectorAll('[data-theme-preset]').forEach((btn) => {
                                btn.addEventListener('click', () => {
                                    const map = {
                                        theme_brand_color: btn.dataset.brand,
                                        theme_primary_color: btn.dataset.primary,
                                        theme_paper_color: btn.dataset.paper,
                                        theme_ink_color: btn.dataset.ink,
                                    };
                                    Object.entries(map).forEach(([id, hex]) => {
                                        const text = wrap.querySelector('#' + id);
                                        const picker = wrap.querySelector('[data-color-sync="#' + id + '"]');
                                        if (text) text.value = hex;
                                        if (picker) picker.value = hex;
                                    });
                                });
                            });
                        })();
                    </script>
                </div>

                {{-- Author Editorial Approval Toggle --}}
                @php
                    $requireApproval = ($values['require_admin_approval'] ?? '1') === '1';
                @endphp
                <div class="flex flex-wrap items-center justify-between gap-4 border border-slate-200 bg-slate-50 p-4">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-bold text-navy">Require Admin Approval for Author Articles</p>
                        <p class="mt-0.5 text-xs text-slate-600">
                            <strong>ON:</strong> Author jo bhi article dalega wo pehle <em>In Review (Pending)</em> mein jayega — Admin/Editor approve karne ke baad hi live hoga.
                            <strong>OFF:</strong> Author ka article bina approval ke <em>direct Live (Published)</em> ho jayega.
                        </p>
                    </div>
                    <label class="inline-flex cursor-pointer items-center gap-2.5 text-xs font-bold uppercase tracking-wide text-navy">
                        <input type="hidden" name="settings[require_admin_approval]" value="0">
                        <input type="checkbox" name="settings[require_admin_approval]" value="1" class="h-5 w-5 accent-brand" @checked($requireApproval)>
                        <span>{{ $requireApproval ? 'ON (Approval Required)' : 'OFF (Direct Live)' }}</span>
                    </label>
                </div>

                {{-- Global Announcement Bar --}}
                @php $announcementOn = ($values['announcement_enabled'] ?? '0') === '1'; @endphp
                <div class="grid gap-3 border border-slate-200 bg-paper/70 p-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-navy">Global Announcement Bar</p>
                            <p class="mt-0.5 text-[11px] text-ink/65">Website ke sabse upar ek slim notice bar dikhane ke liye (updates, offers, alerts).</p>
                        </div>
                        <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-bold uppercase tracking-wide text-navy">
                            <input type="hidden" name="settings[announcement_enabled]" value="0">
                            <input type="checkbox" name="settings[announcement_enabled]" value="1" class="h-5 w-5 accent-brand" @checked($announcementOn)>
                            <span>{{ $announcementOn ? 'ON' : 'OFF' }}</span>
                        </label>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-3">
                        <div class="sm:col-span-2">
                            <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-navy/70" for="announcement_text">Announcement Text</label>
                            <input class="field bg-white" id="announcement_text" name="settings[announcement_text]" type="text" value="{{ old('settings.announcement_text', $values['announcement_text'] ?? '') }}" placeholder="e.g. New guide published: AI Productivity Tools 2026">
                        </div>
                        <div>
                            <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-navy/70" for="announcement_url">Link URL (optional)</label>
                            <input class="field bg-white" id="announcement_url" name="settings[announcement_url]" type="text" value="{{ old('settings.announcement_url', $values['announcement_url'] ?? '') }}" placeholder="https://... or /path">
                        </div>
                    </div>
                </div>

                {{-- Maintenance Mode --}}
                @php $maintenanceOn = ($values['maintenance_mode'] ?? '0') === '1'; @endphp
                <div class="grid gap-3 border {{ $maintenanceOn ? 'border-red-300 bg-red-50/70' : 'border-slate-200 bg-paper/70' }} p-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide {{ $maintenanceOn ? 'text-red-800' : 'text-navy' }}">Maintenance Mode</p>
                            <p class="mt-0.5 text-[11px] text-ink/65">ON karne par public visitors ko 503 maintenance page dikhega. Logged-in Admin/Staff ko site normally open rahegi.</p>
                        </div>
                        <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-bold uppercase tracking-wide {{ $maintenanceOn ? 'text-red-800' : 'text-navy' }}">
                            <input type="hidden" name="settings[maintenance_mode]" value="0">
                            <input type="checkbox" name="settings[maintenance_mode]" value="1" class="h-5 w-5 accent-red-600" @checked($maintenanceOn)>
                            <span>{{ $maintenanceOn ? 'ON (Site Paused)' : 'OFF (Live)' }}</span>
                        </label>
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-navy/70" for="maintenance_message">Visitor Message</label>
                        <input class="field bg-white" id="maintenance_message" name="settings[maintenance_message]" type="text" value="{{ old('settings.maintenance_message', $values['maintenance_message'] ?? 'GyanOrbit is currently undergoing scheduled maintenance. Please check back shortly.') }}">
                    </div>
                </div>

                {{-- Exit-Intent Newsletter Popup --}}
                @php $exitOn = ($values['exit_intent_enabled'] ?? '0') === '1'; @endphp
                <div class="grid gap-3 border border-slate-200 bg-paper/70 p-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-navy">Exit-Intent Newsletter Popup</p>
                            <p class="mt-0.5 text-[11px] text-ink/65">Visitor jaane se pehle ek slim newsletter popup dikhaye (lead magnet / free PDF checklist offer).</p>
                        </div>
                        <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-bold uppercase tracking-wide text-navy">
                            <input type="hidden" name="settings[exit_intent_enabled]" value="0">
                            <input type="checkbox" name="settings[exit_intent_enabled]" value="1" class="h-5 w-5 accent-brand" @checked($exitOn)>
                            <span>{{ $exitOn ? 'ON' : 'OFF' }}</span>
                        </label>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-3">
                        <div class="sm:col-span-2">
                            <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-navy/70" for="exit_intent_title">Popup Title</label>
                            <input class="field bg-white" id="exit_intent_title" name="settings[exit_intent_title]" type="text" value="{{ old('settings.exit_intent_title', $values['exit_intent_title'] ?? 'Wait! Get our free guide') }}">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-navy/70" for="exit_intent_text">Popup Text</label>
                            <input class="field bg-white" id="exit_intent_text" name="settings[exit_intent_text]" type="text" value="{{ old('settings.exit_intent_text', $values['exit_intent_text'] ?? 'Subscribe to GyanOrbit and receive a free PDF checklist delivered to your inbox.') }}">
                        </div>
                    </div>
                </div>

                {{-- Dynamic Brand Logos & Favicon --}}
                <div class="grid gap-4 rounded-lg border border-slate-200 bg-paper/70 p-4 sm:grid-cols-3">
                    <div class="grid gap-2">
                        <label class="text-xs font-semibold uppercase tracking-wide text-navy/70" for="site_logo_file">Main Logo (Header)</label>
                        <div class="flex h-16 items-center justify-center rounded-lg border border-slate-200 bg-white p-2">
                            <img class="max-h-12 w-auto object-contain" src="{{ asset($values['site_logo'] ?? 'images/brand/gyanorbit-logo-720x180.png') }}" alt="Site Logo">
                        </div>
                        <input class="field bg-white text-xs" id="site_logo_file" name="site_logo_file" type="file" accept="image/png,image/jpeg,image/webp">
                        <input class="field font-mono text-[11px]" name="settings[site_logo]" type="text" value="{{ old('settings.site_logo', $values['site_logo'] ?? 'images/brand/gyanorbit-logo-720x180.png') }}">
                    </div>

                    <div class="grid gap-2">
                        <label class="text-xs font-semibold uppercase tracking-wide text-navy/70" for="site_logo_icon_file">Square Brand Icon (Sidebar / Footer)</label>
                        <div class="flex h-16 items-center justify-center rounded-lg border border-slate-200 bg-white p-2">
                            <img class="h-12 w-12 rounded-lg object-contain" src="{{ asset($values['site_logo_icon'] ?? 'images/brand/gyanorbit-icon-512.png') }}" alt="Brand Icon">
                        </div>
                        <input class="field bg-white text-xs" id="site_logo_icon_file" name="site_logo_icon_file" type="file" accept="image/png,image/jpeg,image/webp">
                        <input class="field font-mono text-[11px]" name="settings[site_logo_icon]" type="text" value="{{ old('settings.site_logo_icon', $values['site_logo_icon'] ?? 'images/brand/gyanorbit-icon-512.png') }}">
                    </div>

                    <div class="grid gap-2">
                        <label class="text-xs font-semibold uppercase tracking-wide text-navy/70" for="site_favicon_file">Favicon (.ico / .png)</label>
                        <div class="flex h-16 items-center justify-center rounded-lg border border-slate-200 bg-white p-2">
                            <img class="h-10 w-10 object-contain" src="{{ asset($values['site_favicon'] ?? 'images/brand/favicon.ico') }}" alt="Favicon">
                        </div>
                        <input class="field bg-white text-xs" id="site_favicon_file" name="site_favicon_file" type="file" accept=".ico,image/png,image/x-icon">
                        <input class="field font-mono text-[11px]" name="settings[site_favicon]" type="text" value="{{ old('settings.site_favicon', $values['site_favicon'] ?? 'images/brand/favicon.ico') }}">
                    </div>
                </div>
            </div>

            {{-- TAB 2: SEO & Google Keys --}}
            <div data-lang-panel="seo" class="hidden grid gap-5 p-5 sm:p-7">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="default_seo_title">Default SEO title</label>
                        <input class="field" id="default_seo_title" name="settings[default_seo_title]" type="text" value="{{ old('settings.default_seo_title', $values['default_seo_title'] ?? '') }}">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="default_seo_keywords">Default meta keywords</label>
                        <input class="field" id="default_seo_keywords" name="settings[default_seo_keywords]" type="text" value="{{ old('settings.default_seo_keywords', $values['default_seo_keywords'] ?? '') }}" placeholder="keyword1, keyword2, keyword3">
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="default_seo_description">Default meta description</label>
                    <textarea class="field" id="default_seo_description" name="settings[default_seo_description]" rows="2">{{ old('settings.default_seo_description', $values['default_seo_description'] ?? '') }}</textarea>
                </div>

                <div class="grid gap-4 rounded-lg border border-slate-200 bg-paper/70 p-4 sm:grid-cols-3">
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="google_analytics_id">Google Analytics (GA4) ID</label>
                        <input class="field font-mono text-xs" id="google_analytics_id" name="settings[google_analytics_id]" type="text" value="{{ old('settings.google_analytics_id', $values['google_analytics_id'] ?? '') }}" placeholder="G-XXXXXXXXXX">
                        <p class="mt-1 text-[11px] text-ink/55">Auto-injected on public site when set.</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="google_search_console_meta">Search Console Verification Key</label>
                        <input class="field font-mono text-xs" id="google_search_console_meta" name="settings[google_search_console_meta]" type="text" value="{{ old('settings.google_search_console_meta', $values['google_search_console_meta'] ?? '') }}" placeholder="google-site-verification content">
                        <p class="mt-1 text-[11px] text-ink/55">Only paste the <code>content="..."</code> value.</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="adsense_publisher_id">Google AdSense Publisher ID</label>
                        <input class="field font-mono text-xs" id="adsense_publisher_id" name="settings[adsense_publisher_id]" type="text" value="{{ old('settings.adsense_publisher_id', $values['adsense_publisher_id'] ?? '') }}" placeholder="ca-pub-XXXXXXXXXXXXXXXX">
                        <p class="mt-1 text-[11px] text-ink/55">Optional global AdSense client ID.</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="bing_webmaster_id">Bing Webmaster Verification</label>
                        <input class="field font-mono text-xs" id="bing_webmaster_id" name="settings[bing_webmaster_id]" type="text" value="{{ old('settings.bing_webmaster_id', $values['bing_webmaster_id'] ?? '') }}" placeholder="msvalidate.01 content value">
                        <p class="mt-1 text-[11px] text-ink/55">Paste the <code>content="..."</code> value from Bing Webmaster Tools meta tag.</p>
                    </div>
                </div>

                {{-- OneSignal Web Push Notifications --}}
                @php $onesignalOn = ($values['onesignal_enabled'] ?? '0') === '1'; @endphp
                <div class="grid gap-3 rounded-lg border border-slate-200 bg-paper/70 p-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-navy">Web Push Notifications (OneSignal)</p>
                            <p class="mt-0.5 text-[11px] text-ink/65">Live HTTPS domain par readers ko naye articles ka browser push notification bhejne ke liye (10,000 subscribers tak free).</p>
                        </div>
                        <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-bold uppercase tracking-wide text-navy">
                            <input type="hidden" name="settings[onesignal_enabled]" value="0">
                            <input type="checkbox" name="settings[onesignal_enabled]" value="1" class="h-5 w-5 accent-brand" @checked($onesignalOn)>
                            <span>{{ $onesignalOn ? 'ON' : 'OFF' }}</span>
                        </label>
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-navy/70" for="onesignal_app_id">OneSignal App ID</label>
                        <input class="field bg-white font-mono text-xs" id="onesignal_app_id" name="settings[onesignal_app_id]" type="text" value="{{ old('settings.onesignal_app_id', $values['onesignal_app_id'] ?? '') }}" placeholder="xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx">
                        <p class="mt-1 text-[11px] text-ink/55">Live upload ke baad OneSignal ki <code>OneSignalSDKWorker.js</code> file ko <code>public/</code> folder me rakhna zaroori hai.</p>
                    </div>
                </div>
            </div>

            {{-- TAB 3: Social Links --}}
            <div data-lang-panel="social" class="hidden grid gap-4 p-5 sm:grid-cols-2 sm:p-7">
                @foreach ([
                    'social_facebook' => ['Facebook URL', 'https://facebook.com/gyanorbit'],
                    'social_instagram' => ['Instagram URL', 'https://instagram.com/gyanorbit'],
                    'social_twitter' => ['X / Twitter URL', 'https://x.com/gyanorbit'],
                    'social_youtube' => ['YouTube Channel URL', 'https://youtube.com/@gyanorbit'],
                    'social_linkedin' => ['LinkedIn URL', 'https://linkedin.com/company/gyanorbit'],
                    'social_telegram' => ['Telegram URL', 'https://t.me/gyanorbit'],
                    'social_whatsapp' => ['WhatsApp Channel / Link', 'https://whatsapp.com/channel/...'],
                ] as $key => [$label, $placeholder])
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="{{ $key }}">{{ $label }}</label>
                        <input class="field text-sm" id="{{ $key }}" name="settings[{{ $key }}]" type="url" value="{{ old("settings.{$key}", $values[$key] ?? '') }}" placeholder="{{ $placeholder }}">
                    </div>
                @endforeach
            </div>

            {{-- TAB 4: Contact & Footer --}}
            <div data-lang-panel="contact" class="hidden grid gap-5 p-5 sm:p-7">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="contact_email">Support / Contact email</label>
                        <input class="field" id="contact_email" name="settings[contact_email]" type="email" value="{{ old('settings.contact_email', $values['contact_email'] ?? '') }}" placeholder="hello@gyanorbit.com">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="contact_phone">Contact phone <span class="font-normal lowercase text-ink/45">(optional)</span></label>
                        <input class="field" id="contact_phone" name="settings[contact_phone]" type="text" value="{{ old('settings.contact_phone', $values['contact_phone'] ?? '') }}" placeholder="+91 XXXXX XXXXX">
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="office_address">Office / Business address <span class="font-normal lowercase text-ink/45">(optional)</span></label>
                    <input class="field" id="office_address" name="settings[office_address]" type="text" value="{{ old('settings.office_address', $values['office_address'] ?? '') }}">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="footer_copyright">Footer copyright note</label>
                    <input class="field" id="footer_copyright" name="settings[footer_copyright]" type="text" value="{{ old('settings.footer_copyright', $values['footer_copyright'] ?? 'All rights reserved.') }}">
                </div>
            </div>

            {{-- TAB 5: Admin Profile & Avatar --}}
            <div data-lang-panel="profile" class="hidden grid gap-5 p-5 sm:p-7">
                <div class="flex flex-col gap-5 rounded-lg border border-slate-200 bg-paper/70 p-5 sm:flex-row sm:items-center">
                    @include('partials.avatar', ['user' => $adminUser, 'class' => 'h-20 w-20 text-2xl'])
                    <div class="min-w-0 flex-1 space-y-2">
                        <label class="block text-xs font-semibold uppercase tracking-wide text-navy/70" for="admin_avatar_file">Author Avatar Photo</label>
                        <input class="field bg-white text-xs" id="admin_avatar_file" name="admin_avatar_file" type="file" accept="image/png,image/jpeg,image/webp">
                        <p class="text-[11px] text-ink/55">JPG, PNG ya WebP (max 2 MB). Ye photo aapke har published article par author avatar ki tarah dikhegi.</p>
                        @if ($adminUser->avatar_path)
                            <label class="inline-flex items-center gap-2 text-xs font-medium text-red-700">
                                <input type="checkbox" name="remove_admin_avatar" value="1">
                                Remove current avatar
                            </label>
                        @endif
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="admin_name">Display Name (Author Name)</label>
                        <input class="field" id="admin_name" name="admin_name" type="text" value="{{ old('admin_name', $adminUser->name) }}" placeholder="e.g. Rohit Gannote">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="admin_job_title">Role / Designation</label>
                        <input class="field" id="admin_job_title" name="admin_job_title" type="text" value="{{ old('admin_job_title', $adminUser->job_title) }}" placeholder="e.g. Founder & Chief Editor">
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="admin_bio">Short Author Bio</label>
                    <textarea class="field" id="admin_bio" name="admin_bio" rows="3" placeholder="Write a short bio shown below your articles and on your author profile page...">{{ old('admin_bio', $adminUser->bio) }}</textarea>
                </div>
            </div>

            {{-- TAB 6: Email / SMTP Configuration --}}
            <div data-lang-panel="mail" class="hidden grid gap-5 p-5 sm:p-7">
                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="mail_mailer">Mail driver</label>
                        <select class="field" id="mail_mailer" name="settings[mail_mailer]">
                            <option value="log" @selected(($values['mail_mailer'] ?? 'log') === 'log')>Log (Local testing)</option>
                            <option value="smtp" @selected(($values['mail_mailer'] ?? 'log') === 'smtp')>SMTP (Live email)</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="mail_encryption">Encryption</label>
                        <select class="field" id="mail_encryption" name="settings[mail_encryption]">
                            <option value="ssl" @selected(($values['mail_encryption'] ?? 'ssl') === 'ssl')>SSL (Port 465)</option>
                            <option value="tls" @selected(($values['mail_encryption'] ?? 'ssl') === 'tls')>TLS (Port 587)</option>
                            <option value="none" @selected(($values['mail_encryption'] ?? 'ssl') === 'none')>None</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="mail_port">SMTP port</label>
                        <input class="field font-mono text-sm" id="mail_port" name="settings[mail_port]" type="number" value="{{ old('settings.mail_port', $values['mail_port'] ?? '465') }}" placeholder="465">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="mail_host">SMTP host</label>
                        <input class="field font-mono text-sm" id="mail_host" name="settings[mail_host]" type="text" value="{{ old('settings.mail_host', $values['mail_host'] ?? '') }}" placeholder="smtp.hostinger.com">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="mail_username">SMTP username (email)</label>
                        <input class="field text-sm" id="mail_username" name="settings[mail_username]" type="text" value="{{ old('settings.mail_username', $values['mail_username'] ?? '') }}" placeholder="noreply@yourdomain.com" autocomplete="off">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="mail_password_input">SMTP password</label>
                        <input class="field text-sm" id="mail_password_input" name="mail_password_input" type="password" value="" placeholder="{{ ! empty($hasMailPassword) ? '•••••••• (saved — leave blank to keep)' : 'Enter SMTP password' }}" autocomplete="new-password">
                        <p class="mt-1 text-[11px] text-ink/55">Encrypted securely in database.</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="mail_from_address">From email</label>
                        <input class="field text-sm" id="mail_from_address" name="settings[mail_from_address]" type="email" value="{{ old('settings.mail_from_address', $values['mail_from_address'] ?? '') }}" placeholder="noreply@yourdomain.com">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="mail_from_name">From name</label>
                        <input class="field text-sm" id="mail_from_name" name="settings[mail_from_name]" type="text" value="{{ old('settings.mail_from_name', $values['mail_from_name'] ?? 'GyanOrbit') }}" placeholder="GyanOrbit">
                    </div>
                </div>

                <div class="rounded-lg border border-slate-200 bg-paper/70 p-4">
                    <p class="text-xs font-bold uppercase tracking-wide text-navy">Send Test Email</p>
                    <p class="mt-0.5 text-xs text-ink/60">Pehle upar SMTP details save karein, phir test email bhejkar verify karein.</p>
                    <div class="mt-3 flex flex-col gap-2.5 sm:flex-row">
                        <input class="field flex-1 bg-white text-sm" type="email" name="test_email_to" value="{{ old('test_email_to', $adminUser->email) }}" placeholder="your-email@gmail.com">
                        <button class="shrink-0 rounded-full bg-navy px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-brand" type="submit" formaction="{{ route('admin.settings.test-email') }}" formmethod="post" onclick="this.form.querySelector('input[name=_method]').disabled=true;">
                            Send Test Email
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end border-t border-slate-200 bg-paper/50 px-5 py-3.5">
                <button class="inline-flex items-center gap-2 rounded-full bg-brand px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-navy" type="submit">
                    <i data-lucide="check" class="h-4 w-4"></i>
                    Save business settings
                </button>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.querySelector('[data-active-tab-input]');
        const tabs = document.querySelectorAll('[data-lang-tab]');
        if (!input || !tabs.length) return;

        const hashTab = window.location.hash.replace('#', '');
        const initial = ['general', 'seo', 'social', 'contact', 'profile', 'mail'].includes(hashTab)
            ? hashTab
            : (input.value || 'general');

        const targetBtn = document.querySelector(`[data-lang-tab="${initial}"]`);
        if (targetBtn && initial !== 'general') {
            targetBtn.click();
        }
        input.value = initial;

        tabs.forEach((btn) => {
            btn.addEventListener('click', () => {
                const name = btn.getAttribute('data-lang-tab');
                if (name) {
                    input.value = name;
                    history.replaceState(null, '', `#${name}`);
                }
            });
        });
    });
</script>
@endpush
