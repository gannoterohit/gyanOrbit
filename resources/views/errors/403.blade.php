@extends('layouts.public')

@section('title', 'Access Denied — GyanOrbit')
@section('robots', 'noindex, nofollow')
@section('seo')
    <meta property="og:site_name" content="GyanOrbit">
    <meta property="og:title" content="Access Denied — GyanOrbit">
@endsection

@section('content')
    <section class="mx-auto max-w-2xl px-4 py-20 text-center">
        <span class="inline-block rounded-none bg-red-100 px-4 py-1 text-xs font-bold uppercase tracking-widest text-red-700">Error 403</span>
        <h1 class="mt-4 font-serif text-5xl font-bold text-navy sm:text-6xl">Access denied</h1>
        <p class="mt-3 text-base text-ink/70">You do not have permission to view this page or perform this action.</p>
        <div class="mt-7 flex flex-wrap justify-center gap-3">
            <a href="{{ route('home') }}" class="rounded-none bg-brand px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-navy">{{ __('site.back_home') }}</a>
        </div>
    </section>
@endsection
