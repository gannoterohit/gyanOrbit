@extends('layouts.admin')

@section('title', 'Advertising Manager')

@section('content')
    @php
        $totalSlots = $slots->count();
        $activeSlots = $slots->where('is_active', true)->count();
        $testSlots = $slots->where('is_test_mode', true)->count();
    @endphp

    @component('partials.admin.page-header', [
        'title' => 'Advertising Manager',
        'description' => 'Manage Google AdSense, GAM, custom scripts, and direct banners across your website.',
    ])
        @slot('actions')
            <a href="{{ url('/?ad_preview=1') }}" target="_blank" class="admin-btn admin-btn-outline">
                <i data-lucide="eye" class="h-4 w-4"></i>
                Preview Site
            </a>
            <form method="post" action="{{ route('admin.ads.toggle-master') }}">
                @csrf
                <button type="submit" class="admin-btn {{ $adsMasterOn ? 'admin-btn-navy' : 'admin-btn-outline' }}">
                    <i data-lucide="{{ $adsMasterOn ? 'power' : 'power-off' }}" class="h-4 w-4"></i>
                    {{ $adsMasterOn ? 'Ads Master: ON' : 'Ads Master: OFF' }}
                </button>
            </form>
            <a href="{{ route('admin.ads.create') }}" class="admin-btn admin-btn-primary">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Add Ad Slot
            </a>
        @endslot
    @endcomponent

    @include('admin.ads._nav')

    {{-- KPI Summary Cards --}}
    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="admin-card border-t-[3px] border-t-navy p-4">
            <p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Total Slots</p>
            <p class="mt-1 font-serif text-3xl font-bold text-navy">{{ $totalSlots }}</p>
        </div>
        <div class="admin-card border-t-[3px] border-t-emerald-600 p-4">
            <p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Active Slots</p>
            <p class="mt-1 font-serif text-3xl font-bold text-emerald-700">{{ $activeSlots }}</p>
        </div>
        <div class="admin-card border-t-[3px] border-t-amber-500 p-4">
            <p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Test Mode</p>
            <p class="mt-1 font-serif text-3xl font-bold text-amber-700">{{ $testSlots }}</p>
        </div>
        <div class="admin-card border-t-[3px] {{ $adsMasterOn ? 'border-t-brand' : 'border-t-rose-600' }} p-4">
            <p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Master Status</p>
            <p class="mt-1 font-serif text-3xl font-bold {{ $adsMasterOn ? 'text-brand' : 'text-rose-700' }}">{{ $adsMasterOn ? 'ON' : 'OFF' }}</p>
        </div>
    </div>

    {{-- Clean Table ONLY (no mixed create/edit forms) --}}
    <section class="admin-card overflow-hidden">
        @if ($slots->isEmpty())
            @include('partials.admin.empty-state', [
                'icon' => 'layout-template',
                'title' => 'No advertisement slots yet',
                'message' => 'Click "Add Ad Slot" above to create your first placement.',
            ])
        @else
            <div class="table-scroll">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Slot Name</th>
                            <th>Placement</th>
                            <th>Provider</th>
                            <th>Device / Height</th>
                            <th>Mode</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($slots as $slot)
                            <tr>
                                <td>
                                    <span class="font-semibold text-navy">{{ $slot->name }}</span>
                                    <p class="text-[11px] text-slate-500">Priority: {{ $slot->priority }}</p>
                                </td>
                                <td class="whitespace-nowrap text-xs font-medium text-slate-700">
                                    {{ $placements[$slot->placement] ?? $slot->placement }}
                                </td>
                                <td class="whitespace-nowrap">
                                    <span class="border border-slate-200 bg-paper px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-slate-600">{{ $providers[$slot->provider] ?? $slot->provider }}</span>
                                </td>
                                <td class="whitespace-nowrap font-mono text-xs text-slate-600">
                                    {{ $devices[$slot->device_visibility] ?? $slot->device_visibility }} · {{ $slot->min_height }}px
                                </td>
                                <td class="whitespace-nowrap">
                                    @if ($slot->is_test_mode)
                                        <span class="bg-amber-100 px-2 py-0.5 text-[10px] font-bold uppercase text-amber-800">Test</span>
                                    @else
                                        <span class="bg-emerald-50 px-2 py-0.5 text-[10px] font-bold uppercase text-emerald-700">Live</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap">
                                    @include('partials.admin.status-badge', ['status' => $slot->is_active ? 'active' : 'inactive'])
                                </td>
                                <td class="whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.ads.edit', $slot) }}" class="admin-btn admin-btn-sm admin-btn-outline">Edit</a>
                                        <form method="post" action="{{ route('admin.ads.destroy', $slot) }}" data-confirm="Delete {{ $slot->name }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button class="admin-btn admin-btn-sm admin-btn-danger" type="submit">Delete</button>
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
