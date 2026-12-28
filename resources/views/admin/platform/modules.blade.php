@extends('layouts.admin')

@section('title', 'Module Management')

@section('content')
    @include('partials.admin.page-header', [
        'title' => 'Dynamic Module & Feature Toggles',
        'description' => 'Enable or disable optional platform features from admin without modifying code.',
    ])

    @include('admin.platform._nav')

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($modules as $mod)
            <div class="admin-card flex flex-col justify-between p-5 border-t-[3px] {{ $mod->is_enabled ? 'border-t-emerald-600' : 'border-t-slate-300' }}">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ $mod->category }}</span>
                        @include('partials.admin.status-badge', ['status' => $mod->is_enabled ? 'active' : 'inactive'])
                    </div>
                    <h2 class="mt-2 font-serif text-lg font-bold text-navy">{{ $mod->name }}</h2>
                    <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $mod->description }}</p>
                </div>
                <form method="post" action="{{ route('admin.platform.modules.toggle', $mod) }}" class="mt-4 pt-3 border-t border-slate-100">
                    @csrf
                    <button type="submit" class="admin-btn {{ $mod->is_enabled ? 'admin-btn-outline' : 'admin-btn-primary' }} admin-btn-sm w-full">
                        {{ $mod->is_enabled ? 'Disable Module' : 'Enable Module' }}
                    </button>
                </form>
            </div>
        @endforeach
    </div>
@endsection
