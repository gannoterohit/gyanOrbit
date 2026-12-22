@extends('layouts.admin')

@section('title', 'Tags')

@section('content')
    <div>
        <h1 class="font-serif text-4xl font-semibold text-navy">Tags</h1>
        <p class="mt-1 text-sm text-ink/65">Tags are short topic keywords (like <em>ChatGPT</em>, <em>UPI</em>, <em>Exams</em>). Only <strong>Active</strong> tags appear on the website.</p>
    </div>

    <form method="post" action="{{ route('admin.tags.store') }}" class="mt-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:grid-cols-2 lg:grid-cols-5 lg:items-end">
        @csrf
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="name">Name (English) *</label>
            <input class="field" id="name" name="name" type="text" value="{{ old('name') }}" placeholder="e.g. AI Tools" required>
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="hi_name">Name (हिन्दी)</label>
            <input class="field" id="hi_name" name="hi_name" type="text" value="{{ old('hi_name') }}" placeholder="e.g. एआई टूल्स">
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="hi_latn_name">Name (Hinglish)</label>
            <input class="field" id="hi_latn_name" name="hi_latn_name" type="text" value="{{ old('hi_latn_name') }}" placeholder="e.g. AI Tools">
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70" for="slug">Slug <span class="font-normal lowercase text-ink/45">(auto)</span></label>
            <input class="field font-mono text-sm" id="slug" name="slug" type="text" value="{{ old('slug') }}" placeholder="auto-generated">
        </div>
        <button class="rounded-full bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-navy" type="submit">Add tag</button>
    </form>

    <section class="mt-6 grid gap-3">
        @forelse ($tags as $tag)
            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="font-semibold text-navy">{{ $tag->displayName('en') }}</span>
                        <span class="rounded-full bg-paper px-2.5 py-0.5 font-mono text-xs text-ink/65">{{ $tag->slug }}</span>
                        <span class="text-xs text-ink/50">· {{ $tag->posts_count }} article(s)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        @include('partials.admin.toggle', [
                            'action' => route('admin.tags.toggle', $tag),
                            'active' => $tag->status === 'active',
                            'onLabel' => 'Active',
                            'offLabel' => 'Inactive',
                        ])
                        <form method="post" action="{{ route('admin.tags.destroy', $tag) }}" onsubmit="return confirm('Delete this tag?');">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-full border border-red-200 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-50" type="submit">Delete</button>
                        </form>
                    </div>
                </div>
                <details class="border-t border-slate-100">
                    <summary class="cursor-pointer px-5 py-2 text-xs font-semibold text-brand hover:bg-paper/60">Edit tag names</summary>
                    <form method="post" action="{{ route('admin.tags.update', $tag) }}" class="grid gap-3 border-t border-slate-100 p-5 sm:grid-cols-2 lg:grid-cols-4 lg:items-end">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70">Slug</label>
                            <input class="field font-mono text-sm" name="slug" type="text" value="{{ $tag->slug }}" required>
                        </div>
                        @foreach ($locales as $code => $meta)
                            @php $tr = $tag->translations->firstWhere('locale', $code); @endphp
                            <div>
                                <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-navy/70">{{ $meta['native'] }} ({{ $code }})</label>
                                <input class="field text-sm" name="translations[{{ $code }}][name]" type="text" value="{{ $tr?->name }}" @required($code === 'en')>
                            </div>
                        @endforeach
                        <div class="sm:col-span-2 lg:col-span-4 lg:text-right">
                            <button class="rounded-full bg-navy px-5 py-2 text-xs font-semibold text-white transition hover:bg-brand" type="submit">Save tag</button>
                        </div>
                    </form>
                </details>
            </div>
        @empty
            <p class="rounded-2xl border border-dashed border-navy/20 bg-white p-8 text-center text-sm text-ink/65">No tags created yet.</p>
        @endforelse
    </section>

    @if ($tags->hasPages())
        <div class="mt-5">{{ $tags->links() }}</div>
    @endif
@endsection
