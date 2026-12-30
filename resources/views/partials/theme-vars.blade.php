@php
    $themeVals = \Illuminate\Support\Facades\Schema::hasTable('settings')
        ? \App\Models\Setting::allCached()
        : [];
    $isHex = fn ($v) => is_string($v) && preg_match('/^#[0-9a-fA-F]{6}$/', trim($v));
    $tBrand = $isHex($themeVals['theme_brand_color'] ?? '') ? trim($themeVals['theme_brand_color']) : '#C2410C';
    $tPrimary = $isHex($themeVals['theme_primary_color'] ?? '') ? trim($themeVals['theme_primary_color']) : '#18181B';
    $tPaper = $isHex($themeVals['theme_paper_color'] ?? '') ? trim($themeVals['theme_paper_color']) : '#FAF9F6';
    $tInk = $isHex($themeVals['theme_ink_color'] ?? '') ? trim($themeVals['theme_ink_color']) : '#27272A';
@endphp
<style id="go-dynamic-theme">
:root {
    --go-brand: {{ $tBrand }};
    --go-navy: {{ $tPrimary }};
    --go-navy-deep: {{ $tPrimary }};
    --go-paper: {{ $tPaper }};
    --go-ink: {{ $tInk }};
    --admin-brand: {{ $tBrand }};
    --admin-navy: {{ $tPrimary }};
    --admin-navy-deep: {{ $tPrimary }};
    --admin-bg: {{ $tPaper }};
    --admin-text: {{ $tInk }};
}
.bg-brand { background-color: var(--go-brand) !important; }
.text-brand { color: var(--go-brand) !important; }
.border-brand, .border-t-brand, .border-l-brand { border-color: var(--go-brand) !important; }
.hover\:bg-brand:hover { background-color: var(--go-brand) !important; }
.hover\:text-brand:hover { color: var(--go-brand) !important; }
.hover\:border-brand:hover { border-color: var(--go-brand) !important; }
.accent-brand { accent-color: var(--go-brand) !important; }
.bg-navy, .bg-navy-deep, .admin-sidebar { background-color: var(--go-navy) !important; }
.text-navy { color: var(--go-navy) !important; }
.border-navy, .border-t-navy { border-color: var(--go-navy) !important; }
.hover\:bg-navy:hover { background-color: var(--go-navy) !important; }
.hover\:text-navy:hover { color: var(--go-navy) !important; }
.bg-paper { background-color: var(--go-paper) !important; }
.text-ink { color: var(--go-ink) !important; }
.bg-\[\#B85100\] { background-color: var(--go-brand) !important; }
.text-\[\#B85100\] { color: var(--go-brand) !important; }
.hover\:text-\[\#B85100\]:hover { color: var(--go-brand) !important; }
</style>
