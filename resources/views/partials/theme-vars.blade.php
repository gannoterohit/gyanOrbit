@php
    $themeVals = \Illuminate\Support\Facades\Schema::hasTable('settings')
        ? \App\Models\Setting::allCached()
        : [];
    $isHex = fn ($v) => is_string($v) && preg_match('/^#[0-9a-fA-F]{6}$/', trim($v));
    $tBrand = $isHex($themeVals['theme_brand_color'] ?? '') ? trim($themeVals['theme_brand_color']) : '#E9781C';
    $tPrimary = $isHex($themeVals['theme_primary_color'] ?? '') ? trim($themeVals['theme_primary_color']) : '#172B4D';
    $tPaper = $isHex($themeVals['theme_paper_color'] ?? '') ? trim($themeVals['theme_paper_color']) : '#F7F8FA';
    $tInk = $isHex($themeVals['theme_ink_color'] ?? '') ? trim($themeVals['theme_ink_color']) : '#242B36';
@endphp
<style id="go-dynamic-theme">
:root {
    --go-brand: {{ $tBrand }};
    --go-brand-dark: color-mix(in srgb, {{ $tBrand }} 82%, #000000);
    --go-navy: {{ $tPrimary }};
    --go-navy-deep: color-mix(in srgb, {{ $tPrimary }} 85%, #000000);
    --go-paper: {{ $tPaper }};
    --go-ink: {{ $tInk }};
    --admin-brand: var(--go-brand);
    --admin-brand-dark: var(--go-brand-dark);
    --admin-navy: var(--go-navy);
    --admin-navy-deep: var(--go-navy-deep);
    --admin-bg: var(--go-paper);
    --admin-text: var(--go-ink);
}

/* Base Brand / Primary / Surface Utilities */
.bg-brand, .bg-\[\#B85100\] { background-color: var(--go-brand) !important; }
.text-brand, .text-\[\#B85100\] { color: var(--go-brand) !important; }
.border-brand, .border-t-brand, .border-l-brand { border-color: var(--go-brand) !important; }
.accent-brand { accent-color: var(--go-brand) !important; }

.bg-navy { background-color: var(--go-navy) !important; }
.bg-navy-deep, .admin-sidebar { background-color: var(--go-navy-deep) !important; }
.text-navy { color: var(--go-navy) !important; }
.border-navy, .border-t-navy { border-color: var(--go-navy) !important; }

.bg-paper { background-color: var(--go-paper) !important; }
.text-ink { color: var(--go-ink) !important; }

/* Hover & Group-Hover States */
.hover\:bg-brand:hover { background-color: var(--go-brand) !important; }
.hover\:bg-brand-dark:hover,
.hover\:bg-\[\#994300\]:hover,
.hover\:bg-\[\#CF630D\]:hover { background-color: var(--go-brand-dark) !important; }
.hover\:text-brand:hover,
.hover\:text-\[\#B85100\]:hover { color: var(--go-brand) !important; }
.hover\:border-brand:hover { border-color: var(--go-brand) !important; }

.hover\:bg-navy:hover { background-color: var(--go-navy) !important; }
.hover\:bg-navy-deep:hover { background-color: var(--go-navy-deep) !important; }
.hover\:text-navy:hover { color: var(--go-navy) !important; }
.hover\:border-navy:hover { border-color: var(--go-navy) !important; }

.group:hover .group-hover\:text-brand,
.group:hover .group-hover\:text-\[\#B85100\] { color: var(--go-brand) !important; }
.group:hover .group-hover\:bg-brand { background-color: var(--go-brand) !important; }
.group:hover .group-hover\:border-brand { border-color: var(--go-brand) !important; }

/* Admin Button Hover Overrides */
.admin-btn-primary:hover { background-color: var(--go-navy) !important; border-color: var(--go-navy) !important; }
.admin-btn-navy:hover { background-color: var(--go-brand) !important; border-color: var(--go-brand) !important; }
.admin-btn-outline:hover { border-color: var(--go-brand) !important; color: var(--go-brand) !important; }

/* Gradients, Progress Bar & Article Prose */
.bg-gradient-to-br.from-brand.to-brand-dark {
    background-image: linear-gradient(135deg, var(--go-brand), var(--go-brand-dark)) !important;
    background-color: var(--go-brand) !important;
}
.reading-progress {
    background: linear-gradient(90deg, var(--go-brand), var(--go-brand-dark)) !important;
}
.prose-article h2 { border-left-color: var(--go-brand) !important; }
.prose-article a { color: var(--go-brand) !important; }
.prose-article blockquote { border-left-color: var(--go-brand) !important; }

/* Focus Ring */
.field:focus,
input:focus-visible,
textarea:focus-visible,
select:focus-visible {
    border-color: var(--go-brand) !important;
}
</style>
