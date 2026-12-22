@extends('layouts.admin')

@section('title', 'Activity Logs')

@section('content')
    @component('partials.admin.page-header', [
        'title' => 'Activity Logs',
        'description' => 'Audit trail of staff actions inside the admin panel.',
    ])
        @slot('actions')
            <form method="get" action="{{ route('admin.activity.index') }}" class="flex w-full gap-2 sm:w-auto">
                <input class="field !min-h-[2.35rem] sm:w-64" type="search" name="q" value="{{ $search }}" placeholder="Search action or details...">
                <button class="admin-btn admin-btn-navy" type="submit">Search</button>
            </form>
        @endslot
    @endcomponent

    <section class="admin-card overflow-hidden">
        @if ($activities->isEmpty())
            @include('partials.admin.empty-state', ['icon' => 'activity', 'title' => 'No activity logs found', 'message' => 'No staff activity matches your search query.'])
        @else
            <div class="table-scroll">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>When</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Description</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($activities as $activity)
                            <tr>
                                <td class="whitespace-nowrap text-xs text-slate-600">{{ $activity->created_at?->timezone(config('app.timezone'))->format('d M Y, H:i') }}</td>
                                <td class="whitespace-nowrap font-semibold text-navy">{{ $activity->user?->name ?? 'Guest' }}</td>
                                <td class="whitespace-nowrap font-mono text-xs text-navy">{{ $activity->action }}</td>
                                <td class="text-sm text-ink">{{ $activity->description ?: '—' }}</td>
                                <td class="whitespace-nowrap font-mono text-xs text-slate-500">{{ $activity->ip_address ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @if ($activities->hasPages())
        <div class="mt-5">{{ $activities->links() }}</div>
    @endif
@endsection
