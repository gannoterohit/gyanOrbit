@php
    $selectedIds = $assignedPermissionIds ?? [];
@endphp
<fieldset data-perm-matrix class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-3">
        <div class="flex flex-wrap items-center gap-2.5">
            <legend class="text-sm font-bold text-navy">Permissions</legend>
            <span data-perm-count class="border border-brand/30 bg-brand/10 px-2 py-0.5 text-[11px] font-bold text-brand-dark">0 selected</span>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <input type="search" data-perm-search placeholder="Search permissions..." class="field !min-h-[2.15rem] !w-52 !py-1 text-xs">
            <button type="button" data-perm-all class="admin-btn admin-btn-sm admin-btn-outline">Select All</button>
            <button type="button" data-perm-none class="admin-btn admin-btn-sm admin-btn-outline">Clear All</button>
        </div>
    </div>

    <div class="grid gap-3">
        @foreach ($permissionGroups as $group => $items)
            <details open data-perm-group class="border border-slate-200 bg-paper/60">
                <summary class="flex cursor-pointer flex-wrap items-center justify-between gap-2 bg-slate-50 px-4 py-2.5">
                    <span class="text-xs font-bold uppercase tracking-wider text-navy">{{ str_replace(['-', '_'], ' ', $group) }} ({{ $items->count() }})</span>
                    <button type="button" data-perm-group-toggle class="admin-btn admin-btn-sm admin-btn-outline !min-h-[1.6rem] !px-2 !py-0 text-[10px]">Toggle Module</button>
                </summary>
                <div class="grid gap-2.5 border-t border-slate-200 bg-white p-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($items as $permission)
                        <label data-perm-item="{{ strtolower($permission->name.' '.$permission->slug.' '.$group) }}" class="flex cursor-pointer items-start gap-2.5 border border-slate-100 p-2.5 text-sm transition hover:border-brand/40 hover:bg-paper/60">
                            <input class="mt-0.5 h-4 w-4 accent-brand" type="checkbox" name="permissions[]" value="{{ $permission->id }}" data-perm-checkbox @checked(in_array($permission->id, $selectedIds))>
                            <span class="min-w-0">
                                <span class="block text-xs font-semibold text-navy">{{ $permission->name }}</span>
                                <span class="block truncate font-mono text-[10px] text-slate-500">{{ $permission->slug }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </details>
        @endforeach
    </div>

    @error('permissions')
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</fieldset>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const root = document.querySelector('[data-perm-matrix]');
        if (!root) return;

        const checkboxes = () => Array.from(root.querySelectorAll('[data-perm-checkbox]'));
        const countEl = root.querySelector('[data-perm-count]');
        const searchEl = root.querySelector('[data-perm-search]');

        const updateCount = () => {
            const all = checkboxes();
            const checked = all.filter((cb) => cb.checked).length;
            if (countEl) countEl.textContent = `${checked} / ${all.length} selected`;
        };

        root.addEventListener('change', (e) => {
            if (e.target.matches('[data-perm-checkbox]')) updateCount();
        });

        root.querySelector('[data-perm-all]')?.addEventListener('click', () => {
            checkboxes().forEach((cb) => { cb.checked = true; });
            updateCount();
        });

        root.querySelector('[data-perm-none]')?.addEventListener('click', () => {
            checkboxes().forEach((cb) => { cb.checked = false; });
            updateCount();
        });

        root.querySelectorAll('[data-perm-group-toggle]').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                const group = btn.closest('[data-perm-group]');
                const cbs = Array.from(group.querySelectorAll('[data-perm-checkbox]'));
                const allChecked = cbs.every((cb) => cb.checked);
                cbs.forEach((cb) => { cb.checked = !allChecked; });
                updateCount();
            });
        });

        searchEl?.addEventListener('input', () => {
            const term = searchEl.value.trim().toLowerCase();
            root.querySelectorAll('[data-perm-group]').forEach((group) => {
                let visible = 0;
                group.querySelectorAll('[data-perm-item]').forEach((item) => {
                    const hit = term === '' || item.getAttribute('data-perm-item').includes(term);
                    item.classList.toggle('hidden', !hit);
                    if (hit) visible++;
                });
                group.classList.toggle('hidden', visible === 0);
                if (term !== '' && visible > 0) group.open = true;
            });
        });

        updateCount();
    });
</script>
@endpush
