@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="font-serif text-4xl text-navy">Categories</h1>
            <p class="mt-1 text-sm text-ink/70">Organize articles into multilingual topics with SEO metadata.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center gap-2 rounded-full bg-brand px-4 py-2.5 text-sm font-semibold text-white hover:bg-navy">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Add category
        </a>
    </div>

    <section class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white">
        @if ($categories->isEmpty())
            <p class="px-5 py-8 text-sm text-ink/70">No categories created yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Order</th>
                            <th class="px-5 py-3 font-semibold">Cover</th>
                            <th class="px-5 py-3 font-semibold">Name / Hierarchy</th>
                            <th class="px-5 py-3 font-semibold">Slug</th>
                            <th class="px-5 py-3 font-semibold">Articles</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr class="border-t border-slate-200">
                                <td class="whitespace-nowrap px-5 py-3 text-ink/70">{{ $category->display_order }}</td>
                                <td class="px-5 py-3">
                                    @if ($category->imageUrl())
                                        <img src="{{ $category->imageUrl() }}" alt="{{ $category->displayName('en') }}" class="h-10 w-16 border border-slate-200 object-cover">
                                    @else
                                        <div class="grid h-10 w-16 place-items-center border border-slate-200 bg-slate-50 text-[10px] text-slate-400">No img</div>
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    <p class="font-semibold text-navy">
                                        @if ($category->parent_id)
                                            <span class="mr-1 text-slate-400">↳</span>
                                        @endif
                                        {{ $category->displayName('en') }}
                                    </p>
                                    @if ($category->parent)
                                        <p class="text-[11px] text-slate-500">Parent: {{ $category->parent->displayName('en') }}</p>
                                    @elseif ($category->children_count > 0)
                                        <p class="text-[11px] text-brand">{{ $category->children_count }} subcategor{{ $category->children_count === 1 ? 'y' : 'ies' }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-3 font-mono text-xs text-ink/60">{{ $category->slug }}</td>
                                <td class="whitespace-nowrap px-5 py-3">{{ $category->posts_count }}</td>
                                <td class="whitespace-nowrap px-5 py-3">
                                    @include('partials.admin.toggle', [
                                        'action' => route('admin.categories.toggle', $category),
                                        'active' => $category->status === 'active',
                                        'onLabel' => 'Active',
                                        'offLabel' => 'Inactive',
                                    ])
                                </td>
                                <td class="whitespace-nowrap px-5 py-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-full border border-slate-300 px-3 py-1 text-xs font-semibold text-navy hover:bg-navy/5">Edit</a>
                                        <form method="post" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?');">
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
@endsection
