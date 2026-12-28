@extends('layouts.admin')

@section('title', 'Homepage Section Builder')

@section('content')
    @include('partials.admin.page-header', [
        'title' => 'Homepage Section Builder',
        'description' => 'Show, hide, rename, and reorder homepage sections dynamically without editing Blade files.',
    ])

    {{-- Clean standalone page --}}

    <form method="post" action="{{ route('admin.platform.homepage.update') }}" class="admin-card overflow-hidden">
        @csrf
        @method('PUT')
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs">
                <thead class="bg-paper uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-bold">Order</th>
                        <th class="px-5 py-3 font-bold">Key</th>
                        <th class="px-5 py-3 font-bold">Section Title</th>
                        <th class="px-5 py-3 font-bold">Layout</th>
                        <th class="px-5 py-3 font-bold">Visible</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($sections as $i => $sec)
                        <tr>
                            <td class="px-5 py-3 w-24">
                                <input type="hidden" name="sections[{{ $i }}][id]" value="{{ $sec->id }}">
                                <input type="number" min="0" max="100" name="sections[{{ $i }}][display_order]" value="{{ $sec->display_order }}" class="field !py-1.5 text-xs">
                            </td>
                            <td class="px-5 py-3 font-mono text-slate-600">{{ $sec->key }}</td>
                            <td class="px-5 py-3">
                                <input type="text" name="sections[{{ $i }}][title]" value="{{ $sec->title }}" class="field !py-1.5 text-xs" required>
                            </td>
                            <td class="px-5 py-3 font-mono text-[11px] text-slate-500">{{ $sec->layout }}</td>
                            <td class="px-5 py-3">
                                <label class="inline-flex items-center gap-2 font-semibold text-navy">
                                    <input type="checkbox" name="sections[{{ $i }}][is_enabled]" value="1" class="h-4 w-4 accent-brand" @checked($sec->is_enabled)>
                                    {{ $sec->is_enabled ? 'ON' : 'OFF' }}
                                </label>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 bg-paper px-5 py-3.5 text-right">
            <button type="submit" class="admin-btn admin-btn-primary">Save Homepage Layout</button>
        </div>
    </form>
@endsection
