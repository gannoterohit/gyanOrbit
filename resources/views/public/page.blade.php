@extends('layouts.public')

@section('title', $translation->seo_title ?: ($translation->title.' — GyanOrbit'))
@section('description', $translation->seo_description ?? '')

@section('seo')
    @php
        $pageUrl = route('page.show', $page->slug);
        $pageTitle = $translation->seo_title ?: ($translation->title.' — GyanOrbit');
        $pageDesc = $translation->seo_description ?? '';
        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $translation->title, 'item' => $pageUrl],
            ],
        ];
    @endphp
    <link rel="canonical" href="{{ $pageUrl }}">
    <meta property="og:site_name" content="GyanOrbit">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDesc }}">
    <meta property="og:url" content="{{ $pageUrl }}">
    <meta property="og:image" content="{{ asset(\App\Models\Setting::value('site_logo_icon', 'images/brand/gyanorbit-icon-512.png') ?: 'images/brand/gyanorbit-icon-512.png') }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:image" content="{{ asset(\App\Models\Setting::value('site_logo_icon', 'images/brand/gyanorbit-icon-512.png') ?: 'images/brand/gyanorbit-icon-512.png') }}">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDesc }}">
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endsection

@section('content')
    <article class="go-container py-8">
        <nav class="mb-5 flex items-center gap-2 text-xs font-medium text-ink/60" aria-label="Breadcrumb">
            <a class="inline-flex items-center gap-1 hover:text-brand" href="{{ route('home') }}"><i data-lucide="home" class="h-3.5 w-3.5"></i>{{ __('site.home') }}</a>
            <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-ink/35"></i>
            <span class="text-ink/85">{{ $translation->title }}</span>
        </nav>

        <div class="grid gap-8 lg:grid-cols-[1fr_22rem] lg:items-start">
            <div class="min-w-0 rounded-none border border-slate-200 bg-white p-6 shadow-sm sm:p-10">
                <div class="mb-6 flex items-center gap-3 border-b border-slate-100 pb-4">
                    <span class="h-7 w-1.5 rounded-full bg-brand"></span>
                    <h1 class="fluid-h1 font-serif font-bold text-navy">{{ $translation->title }}</h1>
                </div>

                <div class="prose-article">
                    {!! \App\Support\HtmlSanitizer::clean($translation->content ?? '') !!}
                </div>

                @if ($page->slug === 'cookie-policy' && \Illuminate\Support\Facades\Schema::hasTable('cookie_items'))
                    @php
                        $policyCookies = \App\Models\CookieItem::query()
                            ->where('is_active', true)
                            ->with('category')
                            ->orderBy('cookie_category_id')
                            ->orderBy('name')
                            ->get();
                    @endphp
                    @if ($policyCookies->isNotEmpty())
                        <section class="mt-8 border-t border-slate-200 pt-8">
                            <h2 class="font-serif text-2xl font-bold text-navy">Cookies Used on GyanOrbit</h2>
                            <p class="mt-1 text-xs text-slate-600">You can review, change, or withdraw optional cookie consent anytime using the <button type="button" data-cookie-open-prefs class="font-semibold text-[#B85100] underline hover:text-navy">Cookie Settings</button> button below.</p>
                            <div class="mt-4 overflow-x-auto border border-slate-200">
                                <table class="min-w-full text-left text-xs">
                                    <thead class="bg-slate-50 uppercase tracking-wide text-slate-600">
                                        <tr>
                                            <th class="px-4 py-3 font-bold">Cookie</th>
                                            <th class="px-4 py-3 font-bold">Category</th>
                                            <th class="px-4 py-3 font-bold">Provider</th>
                                            <th class="px-4 py-3 font-bold">Duration</th>
                                            <th class="px-4 py-3 font-bold">Purpose</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-200">
                                        @foreach ($policyCookies as $pc)
                                            <tr>
                                                <td class="whitespace-nowrap px-4 py-3 font-mono font-bold text-navy">{{ $pc->name }}</td>
                                                <td class="whitespace-nowrap px-4 py-3 text-slate-700">{{ $pc->category?->name ?? '—' }}</td>
                                                <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ $pc->provider }}</td>
                                                <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ $pc->duration }}</td>
                                                <td class="px-4 py-3 text-slate-600">{{ $pc->purpose ?: '—' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    @endif
                @endif

                @if ($page->slug === 'contact-us')
                    @if (session('contact_status'))
                        <div class="mt-6 rounded-none border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">
                            {{ session('contact_status') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="mt-6 rounded-none border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
                            <ul class="list-disc pl-5 space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="post" action="{{ route('contact.store') }}" class="mt-8 grid gap-4 border-t border-slate-200 pt-8">
                        @csrf
                        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="contact-name">Name</label>
                                <input class="field" id="contact-name" name="name" type="text" value="{{ old('name') }}" placeholder="Your full name" required>
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="contact-email">Email</label>
                                <input class="field" id="contact-email" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" required>
                            </div>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="inquiry_type">Inquiry type</label>
                                <select class="field" id="inquiry_type" name="inquiry_type" required>
                                    @foreach (\App\Models\ContactMessage::INQUIRY_TYPES as $key => $label)
                                        <option value="{{ $key }}" @selected(old('inquiry_type') === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="subject">Subject</label>
                                <input class="field" id="subject" name="subject" type="text" value="{{ old('subject') }}" placeholder="How can we help?" required>
                            </div>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="message">Message</label>
                            <textarea class="field" id="message" name="message" rows="5" placeholder="Write your message here..." required>{{ old('message') }}</textarea>
                        </div>
                        <div>
                            <button class="inline-flex items-center gap-2 rounded-none bg-brand px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-navy" type="submit">
                                <i data-lucide="send" class="h-4 w-4"></i>
                                Send message
                            </button>
                            <p class="mt-2.5 text-xs text-slate-600">
                                We use your name, email, and message only to respond to your inquiry. Read our
                                <a href="{{ route('page.show', 'privacy-policy') }}" class="font-semibold text-[#B85100] underline hover:text-navy">Privacy Policy</a>.
                            </p>
                        </div>
                    </form>
                @endif
            </div>

            @include('partials.public.sidebar')
        </div>
    </article>
@endsection
