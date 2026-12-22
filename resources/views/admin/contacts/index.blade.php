@extends('layouts.admin')

@section('title', 'Contact Messages')

@section('content')
    <div>
        <h1 class="font-serif text-4xl text-navy">Contact messages</h1>
        <p class="mt-1 text-sm text-ink/70">{{ number_format($unreadCount) }} unread message(s).</p>
    </div>

    <section class="mt-6 grid gap-4">
        @forelse ($messages as $msg)
            <article class="rounded-2xl border {{ $msg->is_read ? 'border-navy/10 bg-white' : 'border-brand/40 bg-brand/5' }} p-5">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <p class="font-semibold text-navy">{{ $msg->subject }}</p>
                        <p class="text-xs text-ink/60">{{ $msg->name }} ({{ $msg->email }}) · {{ \App\Models\ContactMessage::INQUIRY_TYPES[$msg->inquiry_type] ?? $msg->inquiry_type }} · {{ $msg->created_at?->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5">
                        @if ($msg->replied_at)
                            <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">Replied</span>
                        @endif
                        <span class="rounded-full bg-paper px-2.5 py-0.5 text-xs font-semibold text-navy">{{ $msg->is_read ? 'Read' : 'Unread' }}</span>
                    </div>
                </div>
                <p class="mt-3 whitespace-pre-line text-sm text-ink/85">{{ $msg->message }}</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <a class="rounded-full bg-brand px-3.5 py-1 text-xs font-semibold text-white hover:bg-navy" href="mailto:{{ $msg->email }}?subject={{ rawurlencode('Re: '.$msg->subject) }}">Reply via Email</a>
                    <form method="post" action="{{ route('admin.contacts.replied', $msg) }}">
                        @csrf
                        <button class="rounded-full border border-emerald-200 bg-white px-3 py-1 text-xs font-semibold text-emerald-800 hover:bg-emerald-50" type="submit">
                            {{ $msg->replied_at ? 'Unmark replied' : 'Mark as replied' }}
                        </button>
                    </form>
                    <form method="post" action="{{ route('admin.contacts.toggle', $msg) }}">
                        @csrf
                        <button class="rounded-full border border-navy/15 bg-white px-3 py-1 text-xs font-semibold text-navy hover:bg-navy/5" type="submit">
                            Mark as {{ $msg->is_read ? 'unread' : 'read' }}
                        </button>
                    </form>
                    <form method="post" action="{{ route('admin.contacts.destroy', $msg) }}" onsubmit="return confirm('Delete this message?');">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-full border border-red-200 bg-white px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-50" type="submit">Delete</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="rounded-2xl border border-navy/10 bg-white p-6 text-sm text-ink/70">No contact messages yet.</p>
        @endforelse
    </section>

    @if ($messages->hasPages())
        <div class="mt-5">{{ $messages->links() }}</div>
    @endif
@endsection
