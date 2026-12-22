@extends('layouts.admin')

@section('title', 'Roles')

@section('content')
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="font-serif text-4xl text-navy">Roles</h1>
            <p class="mt-1 text-sm text-ink/70">Group permissions into roles and assign them to staff accounts.</p>
        </div>
        @can('create', \App\Models\Role::class)
            <a href="{{ route('admin.roles.create') }}" class="inline-flex items-center gap-2 rounded-full bg-brand px-4 py-2.5 text-sm font-semibold text-white hover:bg-navy">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Add role
            </a>
        @endcan
    </div>

    <section class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white">
        @if ($roles->isEmpty())
            <p class="px-5 py-8 text-sm text-ink/70">No roles have been created yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Role</th>
                            <th class="px-5 py-3 font-semibold">Slug</th>
                            <th class="px-5 py-3 font-semibold">Permissions</th>
                            <th class="px-5 py-3 font-semibold">Users</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($roles as $role)
                            <tr class="border-t border-slate-200">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold text-navy">{{ $role->name }}</span>
                                        @if ($role->is_system)
                                            <span class="rounded-full bg-navy/10 px-2 py-0.5 text-[11px] font-semibold text-navy">System</span>
                                        @endif
                                    </div>
                                    @if ($role->description)
                                        <p class="mt-0.5 text-xs text-ink/60">{{ $role->description }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-3 font-mono text-xs text-ink/70">{{ $role->slug }}</td>
                                <td class="whitespace-nowrap px-5 py-3">{{ $role->permissions_count }}</td>
                                <td class="whitespace-nowrap px-5 py-3">{{ $role->users_count }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        @can('update', $role)
                                            <a href="{{ route('admin.roles.edit', $role) }}" class="rounded-full border border-slate-300 px-3 py-1 text-xs font-semibold text-navy hover:bg-navy/5">Edit</a>
                                        @endcan
                                        @can('delete', $role)
                                            <form method="post" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Delete this role?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="rounded-full border border-red-200 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-50" type="submit">Delete</button>
                                            </form>
                                        @endcan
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
