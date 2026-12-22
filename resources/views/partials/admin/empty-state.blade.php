<div class="flex flex-col items-center justify-center px-6 py-12 text-center">
    <span class="grid h-12 w-12 place-items-center rounded-lg bg-slate-100 text-slate-400">
        <i data-lucide="{{ $icon ?? 'inbox' }}" class="h-6 w-6"></i>
    </span>
    <p class="mt-3 text-sm font-semibold text-navy">{{ $title ?? 'No records found' }}</p>
    @if (! empty($message))
        <p class="mt-1 max-w-sm text-xs text-slate-500">{{ $message }}</p>
    @endif
</div>
