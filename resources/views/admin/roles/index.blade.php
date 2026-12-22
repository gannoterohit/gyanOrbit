@extends('layouts.admin')

@section('title', 'Roles')

@section('content')
    @component('partials.admin.page-header', [
        'title' => 'Roles',
        'description' => 'Create dynamic roles, toggle status, and assign granular module permissions.',
    ])
        @slot('actions')
            @can('create', \App\Models\Role::class)
                <a href="{{ route('admin.roles.create') }}" class="admin-btn admin-btn-primary">
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    Add role
                </a>
            @endcan
        @endslot
    @endcomponent

    <section class="admin-card overflow-hidden">
        @if ($roles->isEmpty())
            @include('partials.admin.empty-state', ['icon' => 'shield', 'title' => 'No roles found', 'message' => 'Create your first role to start assigning permissions.'])
        @else
            <div class="table-scroll">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Role</th>
                            <th>Slug</th>
                            <th>Permissions</th>
                            <th>Users</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($roles as $role)
                            <tr>
                                <td>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-semibold text-navy">{{ $role->name }}</span>
                                        @if ($role->is_system)
                                            <span class="border border-navy/20 bg-navy/5 px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-navy">System</span>
                                        @endif
                                    </div>
                                    @if ($role->description)
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $role->description }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap font-mono text-xs text-slate-600">{{ $role->slug }}</td>
                                <td class="whitespace-nowrap font-medium text-navy">{{ $role->permissions_count }}</td>
                                <td class="whitespace-nowrap font-medium text-navy">{{ $role->users_count }}</td>
                                <td class="whitespace-nowrap">
                                    @if ($role->slug === 'super-admin')
                                        @include('partials.admin.status-badge', ['status' => 'active', 'label' => 'Protected'])
                                    @elseif (auth()->user()->can('update', $role))
                                        @include('partials.admin.toggle', [
                                            'action' => route('admin.roles.toggle', $role),
                                            'active' => $role->is_active,
                                            'onLabel' => 'Active',
                                            'offLabel' => 'Inactive',
                                        ])
                                    @else
                                        @include('partials.admin.status-badge', ['status' => $role->is_active ? 'active' : 'inactive'])
                                    @endif
                                </td>
                                <td class="whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-2">
                                        @can('update', $role)
                                            <a href="{{ route('admin.roles.edit', $role) }}" class="admin-btn admin-btn-sm admin-btn-outline">Edit</a>
                                        @endcan
                                        @can('delete', $role)
                                            <form method="post" action="{{ route('admin.roles.destroy', $role) }}" data-confirm="Delete role {{ $role->name }}?">
                                                @csrf
                                                @method('DELETE')
                                                <button class="admin-btn admin-btn-sm admin-btn-danger" type="submit">Delete</button>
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
