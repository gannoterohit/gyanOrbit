@php
    $st = strtolower((string) ($status ?? 'draft'));
    $badgeMap = [
        'published' => ['Published', 'bg-emerald-50 text-emerald-800 border-emerald-200'],
        'active' => ['Active', 'bg-emerald-50 text-emerald-800 border-emerald-200'],
        'approved' => ['Approved', 'bg-emerald-50 text-emerald-800 border-emerald-200'],
        'replied' => ['Replied', 'bg-emerald-50 text-emerald-800 border-emerald-200'],
        'in_review' => ['In Review', 'bg-blue-50 text-blue-800 border-blue-200'],
        'scheduled' => ['Scheduled', 'bg-purple-50 text-purple-800 border-purple-200'],
        'draft' => ['Draft', 'bg-amber-50 text-amber-800 border-amber-200'],
        'pending' => ['Pending', 'bg-amber-50 text-amber-800 border-amber-200'],
        'unread' => ['Unread', 'bg-brand/10 text-brand-dark border-brand/30'],
        'rejected' => ['Rejected', 'bg-red-50 text-red-800 border-red-200'],
        'spam' => ['Spam', 'bg-red-50 text-red-800 border-red-200'],
        'inactive' => ['Inactive', 'bg-slate-100 text-slate-600 border-slate-200'],
        'unsubscribed' => ['Unsubscribed', 'bg-slate-100 text-slate-600 border-slate-200'],
        'read' => ['Read', 'bg-slate-100 text-slate-600 border-slate-200'],
    ];
    [$badgeLabel, $badgeClass] = $badgeMap[$st] ?? [ucfirst(str_replace('_', ' ', $st)), 'bg-slate-100 text-slate-700 border-slate-200'];
@endphp
<span class="inline-flex items-center rounded border px-2 py-0.5 text-[11px] font-semibold {{ $badgeClass }}">
    {{ $label ?? $badgeLabel }}
</span>
