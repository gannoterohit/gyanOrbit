@extends('layouts.admin')

@section('title', 'Permissions')

@section('content')
    <div>
        <h1 class="font-serif text-4xl text-navy">Permissions</h1>
        <p class="mt-1 text-sm text-ink/70">View built-in permissions and register custom ones for future modules.</p>
    </div>

    @can('create', \App\Models\Permission::class)
        <form method="post" action="{{ route('admin.permissions.store') }}" class="mt-6 rounded-lg border border-slate-200 bg-white p-5">
            @csrf
            <h2 class="font-serif text-2xl text-navy">Add custom permission</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/70" for="name">Name</label>
                    <input class="field" id="name" name="name" type="text" value="{{ old('name') }}" placeholder="e.g. Export reports" required>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/70" for="slug">Slug</label>
                    <input class="field" id="slug" name="slug" type="text" value="{{ old('slug') }}" placeholder="e.g. reports.export" required>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/70" for="group">Group</label>
                    <input class="field" id="group" name="group" type="text" value="{{ old('group') }}" placeholder="e.g. reports" required>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-ink/70" for="description">Description</label>
                    <input class="field" id="description" name="description" type="text" value="{{ old('description') }}" placeholder="Optional note">
                </div>
            </div>
            <div class="mt-4">
                <button class="rounded-full bg-brand px-5 py-2 text-sm font-semibold text-white hover:bg-navy" type="submit">Create permission</button>
            </div>
        </form>
    @endcan

    <section class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white">
        @if ($permissions->isEmpty())
            <p class="px-5 py-8 text-sm text-ink/70">No permissions found.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Name</th>
                            <th class="px-5 py-3 font-semibold">Slug</th>
                            <th class="px-5 py-3 font-semibold">Group</th>
                            <th class="px-5 py-3 font-semibold">Roles</th>
                            <th class="px-5 py-3 text-right font-semibold">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($permissions as $permission)
                            @php $isBuiltIn = $builtIn->contains($permission->slug); @endphp
                            <tr class="border-t border-slate-200">
                                <td class="px-5 py-3">
                                    <span class="font-semibold text-navy">{{ $permission->name }}</span>
                                    @if ($permission->description)
                                        <p class="mt-0.5 text-xs text-ink/60">{{ $permission->description }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-3 font-mono text-xs text-ink/70">{{ $permission->slug }}</td>
                                <td class="whitespace-nowrap px-5 py-3">
                                    <span class="rounded-full bg-paper px-2.5 py-0.5 text-xs font-semibold text-navy">{{ $permission->group }}</span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3">{{ $permission->roles_count }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-right">
                                    @if ($isBuiltIn)
                                        <span class="rounded-full bg-navy/10 px-2.5 py-0.5 text-[11px] font-semibold text-navy">Built-in</span>
                                    @else
                                        @can('delete', $permission)
                                            <form method="post" action="{{ route('admin.permissions.destroy', $permission) }}" onsubmit="return confirm('Delete this custom permission?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="rounded-full border border-red-200 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-50" type="submit">Delete</button>
                                            </form>
                                        @endcan
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
