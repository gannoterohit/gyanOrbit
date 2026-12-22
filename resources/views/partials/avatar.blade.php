@php
    $avatarUser = $user ?? null;
    $avatarName = $avatarUser?->name ?? 'GyanOrbit';
    $avatarSrc = $avatarUser?->avatarUrl();
    $avatarClass = $class ?? 'h-8 w-8 text-xs';
@endphp
@if ($avatarSrc)
    <img src="{{ $avatarSrc }}" alt="{{ $avatarName }}" width="64" height="64" class="{{ $avatarClass }} shrink-0 rounded-full object-cover ring-1 ring-slate-200" loading="lazy" decoding="async">
@else
    <span class="grid {{ $avatarClass }} shrink-0 place-items-center rounded-full bg-navy font-bold text-white">{{ strtoupper(substr($avatarName, 0, 1)) }}</span>
@endif
