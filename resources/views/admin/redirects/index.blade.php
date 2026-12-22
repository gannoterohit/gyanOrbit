@extends('layouts.admin')

@section('title', 'Redirects')

@section('content')
    <div>
        <h1 class="font-serif text-4xl text-navy">SEO Redirects</h1>
        <p class="mt-1 text-sm text-ink/70">Redirect old or changed URLs with 301 (permanent) or 302 (temporary) status codes.</p>
    </div>

    <form method="post" action="{{ route('admin.redirects.store') }}" class="mt-6 grid gap-4 rounded-2xl border border-navy/10 bg-white p-5 sm:grid-cols-4 sm:items-end">
        @csrf
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60" for="source_path">Source path</label>
            <input class="field font-mono text-sm" id="source_path" name="source_path" type="text" placeholder="/old-article" required>
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60" for="target_url">Target URL or path</label>
            <input class="field font-mono text-sm" id="target_url" name="target_url" type="text" placeholder="/en/new-article" required>
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/60" for="status_code">Type</label>
            <select class="field" id="status_code" name="status_code">
                <option value="301">301 Permanent</option>
                <option value="302">302 Temporary</option>
            </select>
        </div>
        <button class="rounded-full bg-brand px-5 py-2.5 text-sm font-semibold text-white hover:bg-navy" type="submit">Add redirect</button>
    </form>

    <section class="mt-6 overflow-hidden rounded-2xl border border-navy/10 bg-white">
        @if ($redirects->isEmpty())
            <p class="px-5 py-8 text-sm text-ink/70">No redirects configured yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-paper text-ink/60">
                        <tr>
                            <th class="px-5 py-3 font-semibold">From</th>
                            <th class="px-5 py-3 font-semibold">To</th>
                            <th class="px-5 py-3 font-semibold">Code</th>
                            <th class="px-5 py-3 font-semibold">Hits</th>
                            <th class="px-5 py-3 text-right font-semibold">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($redirects as $redirect)
                            <tr class="border-t border-navy/10">
                                <td class="px-5 py-3 font-mono text-xs text-navy">{{ $redirect->source_path }}</td>
                                <td class="px-5 py-3 font-mono text-xs text-ink/75">{{ $redirect->target_url }}</td>
                                <td class="px-5 py-3"><span class="rounded-full bg-paper px-2.5 py-0.5 text-xs font-semibold text-navy">{{ $redirect->status_code }}</span></td>
                                <td class="px-5 py-3">{{ number_format($redirect->hits) }}</td>
                                <td class="px-5 py-3 text-right">
                                    <form method="post" action="{{ route('admin.redirects.destroy', $redirect) }}" onsubmit="return confirm('Delete this redirect?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-full border border-red-200 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-50" type="submit">Delete</button>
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
