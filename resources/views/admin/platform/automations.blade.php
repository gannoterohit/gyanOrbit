@extends('layouts.admin')

@section('title', 'Automations & System Health')

@section('content')
    @include('partials.admin.page-header', [
        'title' => 'Automations & System Health',
        'description' => 'Control scheduled automations and inspect live server, database, cache, and backup health.',
    ])

    @include('admin.platform._nav')

    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="admin-card border-t-[3px] {{ $health['db_ok'] ? 'border-t-emerald-600' : 'border-t-rose-600' }} p-4">
            <p class="text-[11px] font-bold uppercase text-slate-500">Database Status</p>
            <p class="mt-1 text-xl font-bold {{ $health['db_ok'] ? 'text-emerald-700' : 'text-rose-700' }}">{{ $health['db_ok'] ? 'Connected' : 'Error' }}</p>
        </div>
        <div class="admin-card border-t-[3px] border-t-navy p-4">
            <p class="text-[11px] font-bold uppercase text-slate-500">PHP / Laravel</p>
            <p class="mt-1 text-lg font-bold text-navy">{{ $health['php'] }} / {{ $health['laravel'] }}</p>
        </div>
        <div class="admin-card border-t-[3px] border-t-brand p-4">
            <p class="text-[11px] font-bold uppercase text-slate-500">SQL Backups Stored</p>
            <p class="mt-1 text-xl font-bold text-navy">{{ $health['backups'] }}</p>
        </div>
        <div class="admin-card border-t-[3px] {{ $health['debug'] ? 'border-t-amber-500' : 'border-t-emerald-600' }} p-4">
            <p class="text-[11px] font-bold uppercase text-slate-500">Environment</p>
            <p class="mt-1 text-lg font-bold text-navy">{{ strtoupper($health['env']) }} <span class="text-xs font-normal text-slate-500">({{ $health['debug'] ? 'DEBUG ON' : 'DEBUG OFF' }})</span></p>
        </div>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="border-b border-slate-200 bg-slate-50 px-5 py-3.5">
            <h2 class="font-serif text-lg font-bold text-navy">Automation Rules</h2>
        </div>
        <div class="divide-y divide-slate-100">
            @foreach ($rules as $rule)
                <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
                    <div>
                        <p class="font-bold text-navy">{{ $rule->name }}</p>
                        <p class="font-mono text-[11px] text-slate-500">Trigger: {{ $rule->trigger_event }} → Action: {{ $rule->action_type }}</p>
                    </div>
                    <form method="post" action="{{ route('admin.platform.automations.toggle', $rule) }}">
                        @csrf
                        <button type="submit" class="admin-btn {{ $rule->is_active ? 'admin-btn-outline' : 'admin-btn-primary' }} admin-btn-sm">
                            {{ $rule->is_active ? 'Active (Disable)' : 'Disabled (Enable)' }}
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endsection
