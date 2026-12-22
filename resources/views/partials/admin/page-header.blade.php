@props([
    'title',
    'description' => null,
    'breadcrumb' => null,
])
<div class="mb-6 flex flex-wrap items-end justify-between gap-4 border-b border-slate-200 pb-4">
    <div class="min-w-0">
        <nav class="mb-1.5 flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500" aria-label="Breadcrumb">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-brand">Dashboard</a>
            <i data-lucide="chevron-right" class="h-3 w-3 text-slate-300"></i>
            <span class="text-navy">{{ $breadcrumb ?? $title }}</span>
        </nav>
        <h1 class="font-serif text-2xl font-bold tracking-tight text-navy sm:text-3xl">{{ $title }}</h1>
        @if ($description)
            <p class="mt-1 text-sm text-slate-600">{{ $description }}</p>
        @endif
    </div>
    @if (isset($actions) && trim((string) $actions) !== '')
        <div class="flex flex-wrap items-center gap-2">
            {{ $actions }}
        </div>
    @endif
</div>
