@extends('layouts.admin')

@section('title', 'Activity Logs')

@section('content')
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="font-serif text-4xl text-navy">Activity logs</h1>
            <p class="mt-1 text-sm text-ink/70">Audit trail of staff actions inside the admin panel.</p>
        </div>
        <form method="get" action="{{ route('admin.activity.index') }}" class="flex w-full gap-2 sm:w-auto">
            <input class="field sm:w-64" type="search" name="q" value="{{ $search }}" placeholder="Search action or details...">
            <button class="rounded-full bg-navy px-4 py-2 text-sm font-semibold text-white hover:bg-brand" type="submit">Search</button>
        </form>
    </div>

    <section class="mt-6 overflow-hidden rounded-2xl border border-navy/10 bg-white">
        @if ($activities->isEmpty())
            <p class="px-5 py-8 text-sm text-ink/70">No activity logs match your query.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-paper text-ink/60">
                        <tr>
                            <th class="px-5 py-3 font-semibold">When</th>
                            <th class="px-5 py-3 font-semibold">User</th>
                            <th class="px-5 py-3 font-semibold">Action</th>
                            <th class="px-5 py-3 font-semibold">Description</th>
                            <th class="px-5 py-3 font-semibold">IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($activities as $activity)
                            <tr class="border-t border-navy/10">
                                <td class="whitespace-nowrap px-5 py-3 text-ink/70">{{ $activity->created_at?->timezone(config('app.timezone'))->format('d M Y, H:i') }}</td>
                                <td class="whitespace-nowrap px-5 py-3 font-medium text-navy">{{ $activity->user?->name ?? 'Guest' }}</td>
                                <td class="whitespace-nowrap px-5 py-3 font-mono text-xs text-navy">{{ $activity->action }}</td>
                                <td class="px-5 py-3">{{ $activity->description ?: '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-3 font-mono text-xs text-ink/60">{{ $activity->ip_address ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @if ($activities->hasPages())
        <div class="mt-5">
            {{ $activities->links() }}
        </div>
    @endif
@endsection
