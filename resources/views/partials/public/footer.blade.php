@php
    $footerPages = \Illuminate\Support\Facades\Schema::hasTable('pages')
        ? \App\Models\Page::query()->where('status', 'published')->where('show_in_footer', true)->with('translations')->orderBy('display_order')->get()
        : collect();
    $footerCategories = \Illuminate\Support\Facades\Schema::hasTable('categories')
        ? \App\Models\Category::query()->where('status', 'active')->with('translations')->orderBy('display_order')->limit(5)->get()
        : collect();
    $footerSettings = \Illuminate\Support\Facades\Schema::hasTable('settings')
        ? \App\Models\Setting::query()->whereIn('key', [
            'site_name', 'site_tagline', 'site_logo_icon', 'contact_email', 'contact_phone', 'office_address', 'footer_copyright',
            'social_facebook', 'social_instagram', 'social_twitter', 'social_youtube',
            'social_linkedin', 'social_telegram', 'social_whatsapp',
        ])->pluck('value', 'key')
        : collect();
    $socialLinks = collect([
        'social_facebook' => ['Facebook', 'facebook'],
        'social_youtube' => ['YouTube', 'youtube'],
        'social_twitter' => ['X', 'twitter'],
        'social_linkedin' => ['LinkedIn', 'linkedin'],
        'social_instagram' => ['Instagram', 'instagram'],
        'social_telegram' => ['Telegram', 'send'],
        'social_whatsapp' => ['WhatsApp', 'message-circle'],
    ])->filter(fn ($meta, $key) => trim((string) ($footerSettings[$key] ?? '')) !== '');
    $footerLocale = app()->getLocale();
    $siteBrand = ($footerSettings['site_name'] ?? '') ?: 'GyanOrbit';
@endphp
<footer class="border-t-4 border-brand bg-navy-deep text-white">
    <div class="go-container grid gap-8 py-12 sm:grid-cols-2 sm:gap-10 lg:grid-cols-4">
        <div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                <img src="{{ asset(($footerSettings['site_logo_icon'] ?? '') ?: 'images/brand/gyanorbit-icon-512.png') }}" alt="{{ $siteBrand }}" width="40" height="40" class="h-10 w-10 rounded-none bg-white object-contain p-0.5 shadow">
                <span class="font-serif text-2xl font-bold">{{ $siteBrand }}</span>
            </a>
            <p class="mt-3 text-sm leading-relaxed text-white/85">{{ ($footerSettings['site_tagline'] ?? '') ?: config('gyanorbit.tagline') }}</p>
            <p class="mt-2 text-xs leading-relaxed text-white/85">{{ __('site.footer_note') }}</p>
            @if ($socialLinks->isNotEmpty())
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($socialLinks as $key => [$label, $icon])
                        <a href="{{ $footerSettings[$key] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $label }}" class="grid h-8 w-8 place-items-center rounded-none bg-white/10 text-white transition hover:bg-brand">
                            <i data-lucide="{{ $icon }}" class="h-4 w-4"></i>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div>
            <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-brand">{{ __('site.quick_links') }}</h3>
            <ul class="mt-4 grid gap-2 text-sm text-white/85">
                <li><a class="transition hover:text-brand" href="{{ route('home') }}">&rsaquo; {{ __('site.home') }}</a></li>
                <li><a class="transition hover:text-brand" href="{{ route('search') }}">&rsaquo; {{ __('site.latest') }}</a></li>
                @foreach ($footerPages->take(6) as $fp)
                    <li><a class="transition hover:text-brand" href="{{ route('page.show', $fp->slug) }}">&rsaquo; {{ $fp->translation($footerLocale)?->title ?? $fp->slug }}</a></li>
                @endforeach
            </ul>
        </div>

        @if ($footerCategories->isNotEmpty())
            <div>
                <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-brand">{{ __('site.categories') }}</h3>
                <ul class="mt-4 grid gap-2 text-sm text-white/85">
                    @foreach ($footerCategories as $fc)
                        <li><a class="transition hover:text-brand" href="{{ route('category.show', $fc->slug) }}">&rsaquo; {{ $fc->displayName($footerLocale) }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div>
            <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-brand">{{ __('site.contact_us') }}</h3>
            <ul class="mt-4 grid gap-2.5 text-sm text-white/85">
                @if (! empty($footerSettings['contact_email']))
                    <li class="flex items-center gap-2"><i data-lucide="mail" class="h-4 w-4 text-brand"></i> <a class="hover:text-brand" href="mailto:{{ $footerSettings['contact_email'] }}">{{ $footerSettings['contact_email'] }}</a></li>
                @endif
                @if (! empty($footerSettings['contact_phone']))
                    <li class="flex items-center gap-2"><i data-lucide="phone" class="h-4 w-4 text-brand"></i> <span>{{ $footerSettings['contact_phone'] }}</span></li>
                @endif
                <li class="flex items-center gap-2"><i data-lucide="map-pin" class="h-4 w-4 text-brand"></i> <span>{{ ($footerSettings['office_address'] ?? '') ?: 'India' }}</span></li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="go-container flex flex-col items-center justify-between gap-2 py-5 text-xs text-white/80 sm:flex-row">
            <p>&copy; {{ date('Y') }} {{ $siteBrand }}. {{ ($footerSettings['footer_copyright'] ?? '') ?: __('site.all_rights_reserved') }}</p>
            <div class="flex flex-wrap items-center gap-3">
                <a class="hover:text-white" href="{{ route('page.show', 'editorial-policy') }}">Editorial Policy</a>
                <span>|</span>
                <a class="hover:text-white" href="{{ route('page.show', 'fact-checking-policy') }}">Fact-Checking</a>
                <span>|</span>
                <a class="hover:text-white" href="{{ route('page.show', 'corrections-policy') }}">Corrections</a>
                <span>|</span>
                <a class="hover:text-white" href="{{ route('page.show', 'advertising-affiliate-disclosure') }}">Affiliate Disclosure</a>
                <span>|</span>
                <a class="hover:text-white" href="{{ route('page.show', 'disclaimer') }}">{{ __('site.disclaimer') }}</a>
                <span>|</span>
                <a class="hover:text-white" href="{{ route('page.show', 'cookie-policy') }}">{{ __('site.cookie_policy') }}</a>
                <span>|</span>
                <button type="button" data-cookie-open-prefs class="hover:text-white">{{ __('site.cookie_settings') }}</button>
                <span>|</span>
                <a class="hover:text-white" href="{{ route('seo.html-sitemap') }}">{{ __('site.sitemap') }}</a>
            </div>
        </div>
    </div>
</footer>
