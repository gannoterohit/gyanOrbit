@php
    $isOn = (bool) ($active ?? false);
    $onLabel = $onLabel ?? 'Live';
    $offLabel = $offLabel ?? 'Off';
@endphp
<form method="post" action="{{ $action }}" class="inline-flex items-center">
    @csrf
    <button
        type="submit"
        role="switch"
        aria-checked="{{ $isOn ? 'true' : 'false' }}"
        title="{{ $isOn ? 'Click to deactivate' : 'Click to activate' }}"
        class="inline-flex items-center gap-2 rounded-full px-1 py-1 pr-2.5 text-[11px] font-semibold transition {{ $isOn ? 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
        <span class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition {{ $isOn ? 'bg-emerald-600' : 'bg-slate-400' }}">
            <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white shadow transition {{ $isOn ? 'translate-x-4.5 translate-x-[18px]' : 'translate-x-0.5' }}"></span>
        </span>
        <span>{{ $isOn ? $onLabel : $offLabel }}</span>
    </button>
</form>
