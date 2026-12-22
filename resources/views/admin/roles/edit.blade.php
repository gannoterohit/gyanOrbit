@extends('layouts.admin')

@section('title', 'Edit role')

@section('content')
    @php
        $assignedPermissionIds = old('permissions', $role->permissions->pluck('id')->all());
    @endphp
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="font-serif text-4xl text-navy">Edit role</h1>
            <p class="mt-1 text-sm text-ink/70">Update details and assigned permissions for {{ $role->name }}.</p>
        </div>
        <a href="{{ route('admin.roles.index') }}" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-navy hover:bg-navy/5">Back to roles</a>
    </div>

    <form method="post" action="{{ route('admin.roles.update', $role) }}" class="mt-5 w-full rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        <div class="grid gap-5">
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-semibold" for="name">Role name</label>
                    <input class="field" id="name" name="name" type="text" value="{{ old('name', $role->name) }}" required>
                    @error('name')
                        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-semibold" for="slug">Slug</label>
                    <input class="field {{ $role->is_system ? 'bg-paper text-ink/60' : '' }}" id="slug" name="slug" type="text" value="{{ old('slug', $role->slug) }}" @readonly($role->is_system) required>
                    @if ($role->is_system)
                        <p class="mt-1 text-xs text-ink/60">System role slugs cannot be changed.</p>
                    @endif
                    @error('slug')
                        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold" for="description">Description</label>
                <input class="field" id="description" name="description" type="text" value="{{ old('description', $role->description) }}">
                @error('description')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <fieldset>
                <legend class="mb-2 text-sm font-semibold">Permissions</legend>
                <div class="grid gap-4">
                    @foreach ($permissionGroups as $group => $items)
                        <div class="rounded-lg border border-slate-200 bg-paper p-4">
                            <p class="mb-2 text-xs font-bold uppercase tracking-wide text-navy/70">{{ str_replace('-', ' ', $group) }}</p>
                            <div class="grid gap-2 sm:grid-cols-2">
                                @foreach ($items as $permission)
                                    <label class="flex items-start gap-2 text-sm">
                                        <input class="mt-0.5" type="checkbox" name="permissions[]" value="{{ $permission->id }}" @checked(in_array($permission->id, $assignedPermissionIds))>
                                        <span>
                                            <span class="block font-medium text-ink">{{ $permission->name }}</span>
                                            <span class="block font-mono text-[11px] text-ink/55">{{ $permission->slug }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                @error('permissions')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </fieldset>

            <div class="flex flex-wrap items-center gap-3 pt-2">
                <button class="rounded-full bg-brand px-5 py-2.5 text-sm font-semibold text-white hover:bg-navy" type="submit">Save changes</button>
                <a href="{{ route('admin.roles.index') }}" class="rounded-full border border-slate-300 px-5 py-2.5 text-sm font-semibold text-navy hover:bg-navy/5">Cancel</a>
            </div>
        </div>
    </form>
@endsection
