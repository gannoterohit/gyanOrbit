@extends('layouts.admin')

@section('title', 'Authors')

@section('content')
    <div>
        <h1 class="font-serif text-4xl font-semibold text-navy">Authors</h1>
        <p class="mt-1 text-sm text-ink/65">Click any author row to edit their public title and biography.</p>
    </div>

    <section class="mt-6 grid gap-3">
        @foreach ($authors as $author)
            <details class="rounded-lg border border-slate-200 bg-white shadow-sm">
                <summary class="flex cursor-pointer flex-wrap items-center justify-between gap-3 px-5 py-4">
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-navy text-xs font-bold text-white">{{ strtoupper(substr($author->name, 0, 1)) }}</span>
                        <div>
                            <p class="font-semibold text-navy">{{ $author->name }}</p>
                            <p class="text-xs text-ink/55">{{ $author->email }} · {{ $author->posts_count }} article(s) @if($author->job_title) · {{ $author->job_title }} @endif</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach ($author->roles as $role)
                            <span class="rounded-full bg-paper px-2.5 py-0.5 text-xs font-semibold text-navy">{{ $role->name }}</span>
                        @endforeach
                        @can('update', $author)
                            <span class="text-xs font-semibold text-brand">Edit bio</span>
                        @endcan
                    </div>
                </summary>

                @can('update', $author)
                    <form method="post" action="{{ route('admin.authors.update', $author) }}" class="grid gap-3 border-t border-slate-200 p-5 sm:grid-cols-2">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60">Job title</label>
                            <input class="field" name="job_title" type="text" value="{{ $author->job_title }}" placeholder="e.g. Senior Technology Writer">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60">Author bio</label>
                            <textarea class="field" name="bio" rows="2" placeholder="Short biography shown on articles and author profile...">{{ $author->bio }}</textarea>
                        </div>
                        <div>
                            <button class="rounded-full bg-navy px-5 py-2 text-xs font-semibold text-white transition hover:bg-brand" type="submit">Save author profile</button>
                        </div>
                    </form>
                @endcan
            </details>
        @endforeach
    </section>

    @if ($authors->hasPages())
        <div class="mt-5">{{ $authors->links() }}</div>
    @endif
@endsection
