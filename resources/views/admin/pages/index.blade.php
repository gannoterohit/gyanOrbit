@extends('layouts.admin')

@section('title', 'Pages')

@section('content')
    <div>
        <h1 class="font-serif text-4xl text-navy">Pages</h1>
        <p class="mt-1 text-sm text-ink/70">Manage About Us, Contact Us, Privacy Policy, Terms, Disclaimer, and Cookie Policy.</p>
    </div>

    <section class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Title</th>
                        <th class="px-5 py-3 font-semibold">Slug</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pages as $page)
                        <tr class="border-t border-slate-200">
                            <td class="px-5 py-3 font-semibold text-navy">{{ $page->translation('en')?->title ?? $page->slug }}</td>
                            <td class="px-5 py-3 font-mono text-xs text-ink/60">/{{ $page->slug }}</td>
                            <td class="px-5 py-3">
                                @include('partials.admin.toggle', [
                                    'action' => route('admin.pages.toggle', $page),
                                    'active' => $page->status === 'published',
                                    'onLabel' => 'Live',
                                    'offLabel' => 'Draft',
                                ])
                            </td>
                            <td class="px-5 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('page.show', $page->slug) }}" target="_blank" class="rounded-full border border-slate-300 px-3 py-1 text-xs font-semibold text-navy hover:bg-navy/5">View</a>
                                    <a href="{{ route('admin.pages.edit', $page) }}" class="rounded-full border border-slate-300 px-3 py-1 text-xs font-semibold text-navy hover:bg-navy/5">Edit</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
