@extends('layouts.admin')

@section('title', 'SEO Redirects')

@section('content')
    @include('partials.admin.page-header', [
        'title' => 'SEO Redirects',
        'description' => 'Redirect old or changed URLs with 301 (permanent) or 302 (temporary) status codes.',
    ])

    <form method="post" action="{{ route('admin.redirects.store') }}" class="admin-card mb-6 grid gap-4 p-5 sm:grid-cols-4 sm:items-end">
        @csrf
        <div>
            <label class="admin-label" for="source_path">Source path</label>
            <input class="field font-mono text-sm" id="source_path" name="source_path" type="text" placeholder="/old-article" required>
        </div>
        <div>
            <label class="admin-label" for="target_url">Target URL or path</label>
            <input class="field font-mono text-sm" id="target_url" name="target_url" type="text" placeholder="/en/new-article" required>
        </div>
        <div>
            <label class="admin-label" for="status_code">Type</label>
            <select class="field" id="status_code" name="status_code">
                <option value="301">301 Permanent</option>
                <option value="302">302 Temporary</option>
            </select>
        </div>
        <button class="admin-btn admin-btn-primary h-[2.65rem]" type="submit">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Add redirect
        </button>
    </form>

    <section class="admin-card overflow-hidden">
        @if ($redirects->isEmpty())
            @include('partials.admin.empty-state', ['icon' => 'corner-up-right', 'title' => 'No redirects configured', 'message' => 'Add a 301/302 redirect above whenever you rename or remove a published URL.'])
        @else
            <div class="table-scroll">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>From</th>
                            <th>To</th>
                            <th>Code</th>
                            <th>Hits</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($redirects as $redirect)
                            <tr>
                                <td class="font-mono text-xs text-navy">{{ $redirect->source_path }}</td>
                                <td class="font-mono text-xs text-slate-600">{{ $redirect->target_url }}</td>
                                <td>@include('partials.admin.status-badge', ['status' => 'active', 'label' => (string) $redirect->status_code])</td>
                                <td class="font-medium text-navy">{{ number_format($redirect->hits) }}</td>
                                <td class="text-right">
                                    <form method="post" action="{{ route('admin.redirects.destroy', $redirect) }}" data-confirm="Delete this redirect rule?">
                                        @csrf
                                        @method('DELETE')
                                        <button class="admin-btn admin-btn-sm admin-btn-danger" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @if ($redirects->hasPages())
        <div class="mt-5">{{ $redirects->links() }}</div>
    @endif
@endsection
