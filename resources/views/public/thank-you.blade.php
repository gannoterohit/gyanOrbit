@extends('layouts.public')

@section('title', 'Thank You — GyanOrbit')
@section('description', $message ?? 'Thank you.')
@section('robots', 'noindex, nofollow')

@section('seo')
    <link rel="canonical" href="{{ url('/thank-you') }}">
    <meta property="og:title" content="Thank You — GyanOrbit">
    <meta property="og:description" content="{{ $message }}">
    <meta property="og:type" content="website">
@endsection

@section('content')
    <section class="mx-auto max-w-2xl px-4 py-20 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 mb-4">
            <i data-lucide="check-circle" class="h-8 w-8"></i>
        </div>
        <h1 class="font-serif text-4xl font-bold text-navy sm:text-5xl mb-3">Thank You!</h1>
        <p class="text-lg text-ink/70 mb-8">{{ $message }}</p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('home') }}" class="rounded-none bg-brand px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-navy">Back to Home</a>
            <a href="{{ route('search') }}" class="rounded-none border border-navy/15 bg-white px-7 py-3 text-sm font-semibold text-navy transition hover:border-brand hover:text-brand">Explore Articles</a>
        </div>
    </section>
@endsection
