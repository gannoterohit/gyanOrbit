@extends('layouts.admin')

@section('title', 'Newsletter')

@section('content')
    @component('partials.admin.page-header', [
        'title' => 'Newsletter Subscribers',
        'description' => number_format($activeCount).' active subscriber(s).',
    ])
        @slot('actions')
            <a href="{{ route('admin.newsletter.export') }}" class="admin-btn admin-btn-outline">
                <i data-lucide="download" class="h-4 w-4"></i>
                Export CSV
            </a>
        @endslot
    @endcomponent

    <section class="admin-card overflow-hidden">
        @if ($subscribers->isEmpty())
            @include('partials.admin.empty-state', ['icon' => 'mail', 'title' => 'No subscribers yet', 'message' => 'Readers who subscribe via the newsletter form will appear here.'])
        @else
            <div class="table-scroll">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Subscribed</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($subscribers as $sub)
                            <tr>
                                <td class="font-semibold text-navy">{{ $sub->email }}</td>
                                <td>@include('partials.admin.status-badge', ['status' => $sub->status])</td>
                                <td class="text-xs text-slate-600">{{ $sub->subscribed_at?->format('d M Y') }}</td>
                                <td class="whitespace-nowrap text-right">
                                    <div class="inline-flex gap-2">
                                        <form method="post" action="{{ route('admin.newsletter.toggle', $sub) }}">
                                            @csrf
                                            <button class="admin-btn admin-btn-sm admin-btn-outline" type="submit">
                                                {{ $sub->status === 'active' ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                        <form method="post" action="{{ route('admin.newsletter.destroy', $sub) }}" data-confirm="Remove this newsletter subscriber?">
                                            @csrf
                                            @method('DELETE')
                                            <button class="admin-btn admin-btn-sm admin-btn-danger" type="submit">Delete</button>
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
