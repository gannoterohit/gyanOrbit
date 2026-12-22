@extends('layouts.admin')

@section('title', 'Preview: '.$translation->title)

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-900">
            Admin preview · {{ $locale }} · {{ \App\Models\PostTranslation::STATUSES[$translation->status] ?? $translation->status }}
        </span>
        <a href="{{ route('admin.articles.edit', ['article' => $post, 'locale' => $locale]) }}" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-navy hover:bg-navy/5">Back to editor</a>
    </div>

    <article class="mx-auto max-w-3xl rounded-lg border border-slate-200 bg-white p-6 sm:p-10">
        @if ($post->category)
            <p class="text-xs font-bold uppercase tracking-wide text-brand">{{ $post->category->displayName($locale) }}</p>
        @endif
        <h1 class="mt-2 font-serif text-4xl text-navy">{{ $translation->title }}</h1>
        @if ($translation->excerpt)
            <p class="mt-3 text-lg text-ink/75">{{ $translation->excerpt }}</p>
        @endif
        <p class="mt-4 text-xs text-ink/55">By {{ $post->author?->name ?? 'Staff' }}</p>

        @if ($post->featuredMedia)
            <img class="mt-6 max-h-96 w-full rounded-lg object-cover" src="{{ $post->featuredMedia->url() }}" alt="{{ $translation->featured_image_alt ?: $post->featuredMedia->alt_text ?: $translation->title }}">
        @endif

        <div class="mt-8 space-y-4 leading-relaxed text-ink">
            {!! \App\Support\HtmlSanitizer::clean($translation->content ?? '') !!}
        </div>

        @if ($post->tags->isNotEmpty())
            <div class="mt-8 flex flex-wrap gap-2 border-t border-slate-200 pt-4">
                @foreach ($post->tags as $tag)
                    <span class="rounded-full bg-paper px-3 py-1 text-xs font-semibold text-navy">#{{ $tag->displayName($locale) }}</span>
                @endforeach
            </div>
        @endif
    </article>
@endsection
