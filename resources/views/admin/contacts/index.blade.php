@extends('layouts.admin')

@section('title', 'Contact Messages')

@section('content')
    @include('partials.admin.page-header', [
        'title' => 'Contact Messages',
        'description' => number_format($unreadCount).' unread message(s).',
    ])

    <section class="grid gap-3">
        @forelse ($messages as $msg)
            <article class="admin-card p-5 {{ $msg->is_read ? '' : 'border-l-4 border-l-brand bg-brand/[0.02]' }}">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="font-semibold text-navy">{{ $msg->subject }}</p>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $msg->name }} ({{ $msg->email }}) · {{ \App\Models\ContactMessage::INQUIRY_TYPES[$msg->inquiry_type] ?? $msg->inquiry_type }} · {{ $msg->created_at?->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5">
                        @if ($msg->replied_at)
                            @include('partials.admin.status-badge', ['status' => 'replied'])
                        @endif
                        @include('partials.admin.status-badge', ['status' => $msg->is_read ? 'read' : 'unread'])
                    </div>
                </div>
                <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-ink">{{ $msg->message }}</p>
                <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-3">
                    <a class="admin-btn admin-btn-sm admin-btn-primary" href="mailto:{{ $msg->email }}?subject={{ rawurlencode('Re: '.$msg->subject) }}">
                        <i data-lucide="reply" class="h-3.5 w-3.5"></i>
                        Reply via Email
                    </a>
                    <form method="post" action="{{ route('admin.contacts.replied', $msg) }}">
                        @csrf
                        <button class="admin-btn admin-btn-sm admin-btn-outline" type="submit">
                            {{ $msg->replied_at ? 'Unmark replied' : 'Mark as replied' }}
                        </button>
                    </form>
                    <form method="post" action="{{ route('admin.contacts.toggle', $msg) }}">
                        @csrf
                        <button class="admin-btn admin-btn-sm admin-btn-outline" type="submit">
                            Mark as {{ $msg->is_read ? 'unread' : 'read' }}
                        </button>
                    </form>
                    <form method="post" action="{{ route('admin.contacts.destroy', $msg) }}" data-confirm="Delete this contact message permanently?">
                        @csrf
                        @method('DELETE')
                        <button class="admin-btn admin-btn-sm admin-btn-danger" type="submit">Delete</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="admin-card">
                @include('partials.admin.empty-state', ['icon' => 'inbox', 'title' => 'No contact messages yet', 'message' => 'Messages submitted through the Contact Us page will appear in this inbox.'])
            </div>
        @endforelse
    </section>

    @if ($messages->hasPages())
        <div class="mt-5">{{ $messages->links() }}</div>
    @endif
@endsection
