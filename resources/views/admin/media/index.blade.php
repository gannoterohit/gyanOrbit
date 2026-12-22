@extends('layouts.admin')

@section('title', 'Media Library')

@section('content')
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="font-serif text-4xl font-semibold text-navy">Media library</h1>
            <p class="mt-1 text-sm text-ink/65">All uploaded blog images live here. Click <strong>Copy URL</strong> on any image to insert it inside an article using the editor's image icon. (Max 5 MB · JPG, PNG, WebP, GIF · SVG blocked.)</p>
        </div>
        <form method="get" action="{{ route('admin.media.index') }}" class="flex w-full gap-2 sm:w-auto">
            <input class="field sm:w-64" type="search" name="q" value="{{ $search }}" placeholder="Search filename or alt...">
            <button class="rounded-full bg-navy px-4 py-2 text-sm font-semibold text-white hover:bg-brand" type="submit">Search</button>
        </form>
    </div>

    <form method="post" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="mt-6 grid gap-4 rounded-lg border border-slate-200 bg-white p-5 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
        @csrf
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60" for="file">Image file</label>
            <input class="field text-sm" id="file" name="file" type="file" accept="image/jpeg,image/png,image/webp,image/gif" required>
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60" for="alt_text">Alt text</label>
            <input class="field" id="alt_text" name="alt_text" type="text" placeholder="Describe the image for SEO & accessibility">
        </div>
        <button class="rounded-full bg-brand px-5 py-2.5 text-sm font-semibold text-white hover:bg-navy" type="submit">Upload</button>
    </form>

    <section class="mt-6">
        @if ($media->isEmpty())
            <div class="rounded-lg border border-slate-200 bg-white px-5 py-10 text-center text-sm text-ink/70">
                No images uploaded yet.
            </div>
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($media as $item)
                    <article class="flex flex-col overflow-hidden rounded-lg border border-slate-200 bg-white">
                        <div class="aspect-video bg-paper">
                            <img class="h-full w-full object-cover" src="{{ $item->url() }}" alt="{{ $item->alt_text ?: $item->original_name }}" loading="lazy">
                        </div>
                        <div class="flex flex-1 flex-col gap-2 p-3 text-xs">
                            <p class="truncate font-semibold text-navy" title="{{ $item->original_name }}">{{ $item->original_name }}</p>
                            <p class="text-ink/55">{{ $item->mime_type }} · {{ $item->humanSize() }} @if($item->width && $item->height) · {{ $item->width }}×{{ $item->height }} @endif</p>
                            <form method="post" action="{{ route('admin.media.update', $item) }}" class="mt-auto grid gap-1.5 pt-2">
                                @csrf
                                @method('PUT')
                                <input class="field py-1.5 text-xs" type="text" name="alt_text" value="{{ $item->alt_text }}" placeholder="Alt text">
                                <div class="flex items-center justify-between gap-2">
                                    <button class="rounded-full border border-slate-300 px-3 py-1 text-[11px] font-semibold text-navy hover:bg-navy/5" type="submit">Save alt</button>
                                    <button class="rounded-full border border-brand/30 bg-brand/10 px-3 py-1 text-[11px] font-semibold text-brand hover:bg-brand hover:text-white" type="button" onclick="navigator.clipboard?.writeText('{{ $item->url() }}'); this.textContent='Copied!'; setTimeout(() => this.textContent='Copy URL', 1500);">Copy URL</button>
                                </div>
                            </form>
                            <div class="flex items-center justify-between gap-2 pt-1">
                                @include('partials.admin.toggle', [
                                    'action' => route('admin.media.toggle', $item),
                                    'active' => (bool) $item->is_active,
                                    'onLabel' => 'Active',
                                    'offLabel' => 'Hidden',
                                ])
                            </div>
                            <form method="post" action="{{ route('admin.media.destroy', $item) }}" onsubmit="return confirm('Delete this image?');">
                                @csrf
                                @method('DELETE')
                                <button class="w-full rounded-full border border-red-200 px-3 py-1 text-[11px] font-semibold text-red-700 hover:bg-red-50" type="submit">Delete</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    @if ($media->hasPages())
        <div class="mt-5">{{ $media->links() }}</div>
    @endif
@endsection
