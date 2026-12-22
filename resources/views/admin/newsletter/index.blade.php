@extends('layouts.admin')

@section('title', 'Newsletter')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="font-serif text-4xl text-navy">Newsletter subscribers</h1>
            <p class="mt-1 text-sm text-ink/70">{{ number_format($activeCount) }} active subscriber(s).</p>
        </div>
        <a href="{{ route('admin.newsletter.export') }}" class="inline-flex items-center gap-2 rounded-full border border-navy/15 bg-white px-4 py-2 text-xs font-semibold text-navy shadow-sm transition hover:border-brand hover:text-brand">
            <i data-lucide="download" class="h-4 w-4"></i>
            Export CSV
        </a>
    </div>

    <section class="mt-6 overflow-hidden rounded-2xl border border-navy/10 bg-white">
        @if ($subscribers->isEmpty())
            <p class="px-5 py-8 text-sm text-ink/70">No subscribers yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-paper text-ink/60">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Email</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Subscribed</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($subscribers as $sub)
                            <tr class="border-t border-navy/10">
                                <td class="px-5 py-3 font-medium text-navy">{{ $sub->email }}</td>
                                <td class="px-5 py-3">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $sub->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-paper text-ink/60' }}">{{ ucfirst($sub->status) }}</span>
                                </td>
                                <td class="px-5 py-3 text-ink/65">{{ $sub->subscribed_at?->format('d M Y') }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-right">
                                    <div class="inline-flex gap-2">
                                        <form method="post" action="{{ route('admin.newsletter.toggle', $sub) }}">
                                            @csrf
                                            <button class="rounded-full border border-navy/15 px-3 py-1 text-xs font-semibold text-navy hover:bg-navy/5" type="submit">
                                                {{ $sub->status === 'active' ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                        <form method="post" action="{{ route('admin.newsletter.destroy', $sub) }}" onsubmit="return confirm('Remove subscriber?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-full border border-red-200 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-50" type="submit">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @if ($subscribers->hasPages())
        <div class="mt-5">{{ $subscribers->links() }}</div>
    @endif
@endsection
