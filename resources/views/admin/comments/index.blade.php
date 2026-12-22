@extends('layouts.admin')

@section('title', 'Comments')

@section('content')
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="font-serif text-4xl text-navy">Comments</h1>
            <p class="mt-1 text-sm text-ink/70">Moderate reader comments before they appear on public articles.</p>
        </div>
        <div class="flex flex-wrap gap-2 text-sm">
            @foreach (['' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'spam' => 'Spam'] as $key => $label)
                <a href="{{ route('admin.comments.index', array_filter(['status' => $key])) }}"
                   class="rounded-full px-3.5 py-1.5 font-semibold {{ $status === $key ? 'bg-navy text-white' : 'border border-navy/15 bg-white text-navy' }}">{{ $label }}</a>
            @endforeach
        </div>
    </div>

    <section class="mt-6 grid gap-4">
        @forelse ($comments as $comment)
            <article class="rounded-2xl border border-navy/10 bg-white p-5">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <p class="font-semibold text-navy">{{ $comment->name }} <span class="text-xs font-normal text-ink/55">({{ $comment->email }})</span></p>
                        <p class="text-xs text-ink/55">On: {{ $comment->post?->primaryTranslation()?->title ?? 'Deleted article' }} · {{ $comment->created_at?->format('d M Y, H:i') }}</p>
                    </div>
                    <span class="rounded-full bg-paper px-2.5 py-0.5 text-xs font-semibold uppercase text-navy">{{ $comment->status }}</span>
                </div>
                <p class="mt-3 text-sm text-ink/85">{{ $comment->body }}</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach (['approved' => 'Approve', 'spam' => 'Mark spam', 'pending' => 'Pending'] as $next => $label)
                        @if ($comment->status !== $next)
                            <form method="post" action="{{ route('admin.comments.update', $comment) }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="{{ $next }}">
                                <button class="rounded-full border border-navy/15 px-3 py-1 text-xs font-semibold text-navy hover:bg-navy/5" type="submit">{{ $label }}</button>
                            </form>
                        @endif
                    @endforeach
                    <form method="post" action="{{ route('admin.comments.destroy', $comment) }}" onsubmit="return confirm('Delete this comment?');">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-full border border-red-200 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-50" type="submit">Delete</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="rounded-2xl border border-navy/10 bg-white p-6 text-sm text-ink/70">No comments found.</p>
        @endforelse
    </section>

    @if ($comments->hasPages())
        <div class="mt-5">{{ $comments->links() }}</div>
    @endif
@endsection
