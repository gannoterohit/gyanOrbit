@extends('layouts.admin')

@section('title', 'Edit user')

@section('content')
    @php
        $assignedRoleIds = old('roles', $account->roles->pluck('id')->all());
    @endphp
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="font-serif text-4xl text-navy">Edit user</h1>
            <p class="mt-1 text-sm text-ink/70">Update profile details, status, and assigned roles for {{ $account->email }}.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-navy hover:bg-navy/5">Back to users</a>
    </div>

    <form method="post" action="{{ route('admin.users.update', $account) }}" class="mt-5 w-full rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        <div class="grid gap-5">
            <div>
                <label class="mb-1 block text-sm font-semibold" for="name">Full name</label>
                <input class="field" id="name" name="name" type="text" value="{{ old('name', $account->name) }}" required>
                @error('name')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold" for="email">Email address</label>
                <input class="field" id="email" name="email" type="email" value="{{ old('email', $account->email) }}" required>
                @error('email')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-semibold" for="password">New password <span class="font-normal text-ink/50">(optional)</span></label>
                    <input class="field" id="password" name="password" type="password" autocomplete="new-password">
                    @error('password')
                        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-semibold" for="password_confirmation">Confirm new password</label>
                    <input class="field" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
                </div>
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold" for="status">Account status</label>
                <select class="field" id="status" name="status" required>
                    <option value="active" @selected(old('status', $account->status) === 'active')>Active</option>
                    <option value="inactive" @selected(old('status', $account->status) === 'inactive')>Inactive</option>
                </select>
                @error('status')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <fieldset>
                <legend class="mb-2 text-sm font-semibold">Roles</legend>
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach ($roles as $role)
                        <label class="flex items-start gap-2.5 rounded-lg border border-slate-200 bg-paper px-3 py-2.5 text-sm">
                            <input class="mt-0.5" type="checkbox" name="roles[]" value="{{ $role->id }}" @checked(in_array($role->id, $assignedRoleIds))>
                            <span>
                                <span class="block font-semibold text-navy">{{ $role->name }}</span>
                                @if ($role->description)
                                    <span class="block text-xs text-ink/60">{{ $role->description }}</span>
                                @endif
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('roles')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </fieldset>

            <div class="flex flex-wrap items-center gap-3 pt-2">
                <button class="rounded-full bg-brand px-5 py-2.5 text-sm font-semibold text-white hover:bg-navy" type="submit">Save changes</button>
                <a href="{{ route('admin.users.index') }}" class="rounded-full border border-slate-300 px-5 py-2.5 text-sm font-semibold text-navy hover:bg-navy/5">Cancel</a>
            </div>
        </div>
    </form>
@endsection
