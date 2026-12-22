@extends('layouts.admin')

@section('title', 'Comments')

@section('content')
    @component('partials.admin.page-header', [
        'title' => 'Comments',
        'description' => 'Moderate reader comments before they appear on public articles.',
    ])
        @slot('actions')
            <div class="flex flex-wrap gap-1.5">
                @foreach (['' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'spam' => 'Spam'] as $key => $label)
                    <a href="{{ route('admin.comments.index', array_filter(['status' => $key])) }}"
                       class="admin-btn admin-btn-sm {{ $status === $key ? 'admin-btn-navy' : 'admin-btn-outline' }}">{{ $label }}</a>
                @endforeach
            </div>
        @endslot
    @endcomponent

    <section class="grid gap-3">
        @forelse ($comments as $comment)
            <article class="admin-card p-5">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="font-semibold text-navy">{{ $comment->name }} <span class="text-xs font-normal text-slate-500">({{ $comment->email }})</span></p>
                        <p class="mt-0.5 text-xs text-slate-500">On: <strong class="font-medium text-navy">{{ $comment->post?->primaryTranslation()?->title ?? 'Deleted article' }}</strong> · {{ $comment->created_at?->format('d M Y, H:i') }}</p>
                    </div>
                    @include('partials.admin.status-badge', ['status' => $comment->status])
                </div>
                <p class="mt-3 text-sm leading-relaxed text-ink">{{ $comment->body }}</p>
                <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-3">
                    @foreach (['approved' => 'Approve', 'spam' => 'Mark spam', 'pending' => 'Pending'] as $next => $label)
                        @if ($comment->status !== $next)
                            <form method="post" action="{{ route('admin.comments.update', $comment) }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="{{ $next }}">
                                <button class="admin-btn admin-btn-sm {{ $next === 'approved' ? 'admin-btn-success' : 'admin-btn-outline' }}" type="submit">{{ $label }}</button>
                            </form>
                        @endif
                    @endforeach
                    <form method="post" action="{{ route('admin.comments.destroy', $comment) }}" data-confirm="Delete this comment permanently?">
                        @csrf
                        @method('DELETE')
                        <button class="admin-btn admin-btn-sm admin-btn-danger" type="submit">Delete</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="admin-card">
                @include('partials.admin.empty-state', ['icon' => 'message-square', 'title' => 'No comments found', 'message' => 'Reader comments matching this filter will appear here.'])
            </div>
        @endforelse
    </section>

    @if ($comments->hasPages())
        <div class="mt-5">{{ $comments->links() }}</div>
    @endif
@endsection
