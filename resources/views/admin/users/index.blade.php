@extends('layouts.admin')

@section('title', 'Users')

@section('content')
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="font-serif text-4xl text-navy">Users</h1>
            <p class="mt-1 text-sm text-ink/70">Manage staff accounts, roles, and access status.</p>
        </div>
        @can('create', \App\Models\User::class)
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 rounded-full bg-brand px-4 py-2.5 text-sm font-semibold text-white hover:bg-navy">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Add user
            </a>
        @endcan
    </div>

    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2 text-sm">
            <a href="{{ route('admin.users.index', array_filter(['q' => $search])) }}"
               class="rounded-full px-4 py-2 font-semibold {{ ! $trashed ? 'bg-navy text-white' : 'border border-slate-300 bg-white text-navy hover:bg-navy/5' }}">
                Active
            </a>
            <a href="{{ route('admin.users.index', array_filter(['trashed' => 1, 'q' => $search])) }}"
               class="rounded-full px-4 py-2 font-semibold {{ $trashed ? 'bg-navy text-white' : 'border border-slate-300 bg-white text-navy hover:bg-navy/5' }}">
                Deleted ({{ $deletedCount }})
            </a>
        </div>

        <form method="get" action="{{ route('admin.users.index') }}" class="flex w-full gap-2 sm:w-auto">
            @if ($trashed)
                <input type="hidden" name="trashed" value="1">
            @endif
            <input class="field sm:w-64" type="search" name="q" value="{{ $search }}" placeholder="Search name or email...">
            <button class="rounded-full bg-navy px-4 py-2 text-sm font-semibold text-white hover:bg-brand" type="submit">Search</button>
        </form>
    </div>

    <section class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white">
        @if ($users->isEmpty())
            <p class="px-5 py-8 text-sm text-ink/70">
                {{ $trashed ? 'No deleted accounts found.' : 'No staff accounts match your filter.' }}
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Name</th>
                            <th class="px-5 py-3 font-semibold">Email</th>
                            <th class="px-5 py-3 font-semibold">Roles</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $account)
                            <tr class="border-t border-slate-200">
                                <td class="whitespace-nowrap px-5 py-3 font-semibold text-navy">{{ $account->name }}</td>
                                <td class="whitespace-nowrap px-5 py-3">{{ $account->email }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex flex-wrap gap-1.5">
                                        @forelse ($account->roles as $role)
                                            <span class="rounded-full bg-paper px-2.5 py-0.5 text-xs font-semibold text-navy">{{ $role->name }}</span>
                                        @empty
                                            <span class="text-xs text-ink/50">None</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3">
                                    @if ($trashed)
                                        <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-800">Deleted</span>
                                    @elseif ($account->status === 'active')
                                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">Active</span>
                                    @else
                                        <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">Inactive</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        @if ($trashed)
                                            @can('restore', $account)
                                                <form method="post" action="{{ route('admin.users.restore', $account->id) }}">
                                                    @csrf
                                                    <button class="rounded-full border border-emerald-300 px-3 py-1 text-xs font-semibold text-emerald-800 hover:bg-emerald-50" type="submit">Restore</button>
                                                </form>
                                            @endcan
                                        @else
                                            @can('update', $account)
                                                <a href="{{ route('admin.users.edit', $account) }}" class="rounded-full border border-slate-300 px-3 py-1 text-xs font-semibold text-navy hover:bg-navy/5">Edit</a>
                                            @endcan
                                            @can('delete', $account)
                                                <form method="post" action="{{ route('admin.users.destroy', $account) }}" onsubmit="return confirm('Delete this staff account?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="rounded-full border border-red-200 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-50" type="submit">Delete</button>
                                                </form>
                                            @endcan
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @if ($users->hasPages())
        <div class="mt-5">
            {{ $users->links() }}
        </div>
    @endif
@endsection
