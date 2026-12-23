@php
    $cmpSettings = \Illuminate\Support\Facades\Schema::hasTable('settings')
        ? \App\Models\Setting::query()->whereIn('key', ['cookie_banner_enabled', 'cookie_policy_version', 'cookie_banner_text'])->pluck('value', 'key')
        : collect();
    $cmpEnabled = ($cmpSettings['cookie_banner_enabled'] ?? '1') !== '0';
    $cmpText = trim((string) ($cmpSettings['cookie_banner_text'] ?? ''))
        ?: 'We use essential cookies to keep GyanOrbit working properly and optional cookies (only with your consent) for analytics, preferences, performance, and relevant ads.';
@endphp

@if ($cmpEnabled)
    {{-- Initial Cookie Consent Banner --}}
    <div data-cookie-banner class="fixed inset-x-0 bottom-14 z-50 hidden border-t-2 border-brand bg-navy-deep text-white shadow-2xl lg:bottom-0" role="region" aria-label="Cookie consent">
        <div class="go-container flex flex-col items-start justify-between gap-4 py-4 lg:flex-row lg:items-center">
            <div class="min-w-0 flex-1">
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-brand">Your Privacy Choices</p>
                <p class="mt-1 text-xs leading-relaxed text-white/90 sm:text-sm">
                    {{ $cmpText }}
                    <a href="{{ route('page.show', 'cookie-policy') }}" class="font-semibold text-white underline underline-offset-2 hover:text-brand">Cookie Policy</a>
                    ·
                    <a href="{{ route('page.show', 'privacy-policy') }}" class="font-semibold text-white underline underline-offset-2 hover:text-brand">Privacy Policy</a>
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-cookie-open-prefs class="min-h-[40px] border border-white/30 px-3.5 py-2 text-xs font-semibold text-white transition hover:border-white">Customize Preferences</button>
                <button type="button" data-cookie-essential class="min-h-[40px] border border-white/30 px-3.5 py-2 text-xs font-semibold text-white transition hover:border-white">Essential Only</button>
                <button type="button" data-cookie-accept-all class="min-h-[40px] bg-brand px-4 py-2 text-xs font-bold text-white transition hover:bg-brand-dark">Accept All</button>
                <button type="button" data-cookie-dismiss-banner aria-label="Close cookie banner" title="Close" class="grid h-10 w-10 shrink-0 place-items-center border border-white/30 text-white transition hover:border-white hover:bg-white/10">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
        </div>
    </div>
@endif

{{-- Customize Cookie Preferences Modal (Always available from footer "Cookie Settings") --}}
<div data-cookie-modal class="fixed inset-0 z-[70] hidden items-center justify-center bg-navy-deep/75 p-4 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-labelledby="cookie-modal-title">
    <div class="flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden border border-slate-300 bg-white text-ink shadow-2xl">
        <div class="flex items-start justify-between gap-4 border-b border-slate-200 bg-navy px-5 py-4 text-white">
            <div>
                <h2 id="cookie-modal-title" class="font-serif text-xl font-bold">Cookie Preferences</h2>
                <p class="mt-0.5 text-xs text-white/80">Choose which cookie categories you allow. Optional cookies stay OFF until you consent.</p>
            </div>
            <button type="button" data-cookie-close aria-label="Close preferences" class="grid h-8 w-8 shrink-0 place-items-center border border-white/25 text-white hover:border-brand hover:bg-brand">
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>

        <div class="flex-1 space-y-3 overflow-y-auto p-5">
            {{-- 1. Essential --}}
            <div class="flex items-start justify-between gap-4 border border-slate-200 bg-paper p-4">
                <div>
                    <p class="text-sm font-bold text-navy">Essential Cookies</p>
                    <p class="mt-0.5 text-xs text-slate-600">Required for login sessions, security, CSRF protection, and core site navigation. Always active.</p>
                </div>
                <span class="shrink-0 bg-emerald-700 px-2 py-1 text-[10px] font-bold uppercase tracking-wide text-white">Always On</span>
            </div>

            {{-- 2. Analytics --}}
            <label class="flex cursor-pointer items-start justify-between gap-4 border border-slate-200 p-4 hover:border-brand">
                <div>
                    <span class="block text-sm font-bold text-navy">Analytics Cookies</span>
                    <span class="mt-0.5 block text-xs text-slate-600">Google Analytics 4 (GA4) for page views, reading statistics, and traffic analysis.</span>
                </div>
                <input type="checkbox" data-cookie-cat="analytics" class="mt-1 h-5 w-5 shrink-0 accent-brand">
            </label>

            {{-- 3. Functional --}}
            <label class="flex cursor-pointer items-start justify-between gap-4 border border-slate-200 p-4 hover:border-brand">
                <div>
                    <span class="block text-sm font-bold text-navy">Functional Cookies</span>
                    <span class="mt-0.5 block text-xs text-slate-600">Remembers your reading language preference and interface settings across visits.</span>
                </div>
                <input type="checkbox" data-cookie-cat="functional" class="mt-1 h-5 w-5 shrink-0 accent-brand">
            </label>

            {{-- 4. Advertising --}}
            <label class="flex cursor-pointer items-start justify-between gap-4 border border-slate-200 p-4 hover:border-brand">
                <div>
                    <span class="block text-sm font-bold text-navy">Advertising &amp; Marketing Cookies</span>
                    <span class="mt-0.5 block text-xs text-slate-600">Google AdSense for displaying relevant advertisements and measuring ad performance.</span>
                </div>
                <input type="checkbox" data-cookie-cat="advertising" class="mt-1 h-5 w-5 shrink-0 accent-brand">
            </label>

            {{-- 5. Performance --}}
            <label class="flex cursor-pointer items-start justify-between gap-4 border border-slate-200 p-4 hover:border-brand">
                <div>
                    <span class="block text-sm font-bold text-navy">Performance Cookies</span>
                    <span class="mt-0.5 block text-xs text-slate-600">Helps monitor loading speed and reliability so pages stay fast across devices.</span>
                </div>
                <input type="checkbox" data-cookie-cat="performance" class="mt-1 h-5 w-5 shrink-0 accent-brand">
            </label>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-200 bg-paper px-5 py-3.5">
            <button type="button" data-cookie-essential class="min-h-[40px] border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-navy hover:border-brand hover:text-brand">Reject Optional</button>
            <div class="flex flex-wrap gap-2">
                <button type="button" data-cookie-close class="min-h-[40px] border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-navy hover:border-navy">Cancel</button>
                <button type="button" data-cookie-save class="min-h-[40px] bg-navy px-4 py-2 text-xs font-bold text-white hover:bg-brand">Save My Preferences</button>
                <button type="button" data-cookie-accept-all class="min-h-[40px] bg-brand px-4 py-2 text-xs font-bold text-white hover:bg-brand-dark">Accept All</button>
            </div>
        </div>
    </div>
</div>
