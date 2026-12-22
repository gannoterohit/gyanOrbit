@extends('layouts.public')

@section('title', 'Page Not Found — GyanOrbit')
@section('robots', 'noindex, nofollow')
@section('seo')
    <meta property="og:site_name" content="GyanOrbit">
    <meta property="og:title" content="Page Not Found — GyanOrbit">
@endsection

@section('content')
    <section class="mx-auto max-w-2xl px-4 py-20 text-center">
        <span class="inline-block rounded-none bg-brand/10 px-4 py-1 text-xs font-bold uppercase tracking-widest text-brand">Error 404</span>
        <h1 class="mt-4 font-serif text-5xl font-bold text-navy sm:text-6xl">Page not found</h1>
        <p class="mt-3 text-base text-ink/70">The article or page you are looking for may have been moved, renamed, or unpublished.</p>
        <div class="mt-7 flex flex-wrap justify-center gap-3">
            <a href="{{ route('home') }}" class="rounded-none bg-brand px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-navy">{{ __('site.back_home') }}</a>
            <a href="{{ route('search') }}" class="rounded-none border border-navy/15 bg-white px-6 py-3 text-sm font-semibold text-navy transition hover:border-brand hover:text-brand">{{ __('site.search_button') }}</a>
        </div>
    </section>
@endsection
