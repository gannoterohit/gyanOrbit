@extends('layouts.public')

@section('title', 'Link Unavailable — GyanOrbit')
@section('robots', 'noindex, nofollow')

@section('content')
    <section class="go-container py-16">
        <div class="mx-auto max-w-lg border border-slate-200 border-t-4 border-t-brand bg-white p-8 text-center shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#B85100]">Link Unavailable</p>
            <h1 class="mt-2 font-serif text-3xl font-bold text-navy">This offer link is no longer active.</h1>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">
                The link you followed may have expired or been paused. Explore our latest verified guides and recommendations on GyanOrbit.
            </p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="{{ route('home') }}" class="inline-flex min-h-[42px] items-center justify-center bg-navy px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-brand">Back to Home</a>
                <a href="{{ route('search') }}" class="inline-flex min-h-[42px] items-center justify-center border border-slate-300 bg-white px-5 py-2.5 text-xs font-semibold text-navy transition hover:border-brand hover:text-brand">Browse Articles</a>
            </div>
        </div>
    </section>
@endsection
