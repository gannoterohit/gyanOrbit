<div data-saved-drawer class="fixed inset-0 z-[70] hidden justify-end bg-navy-deep/65 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-label="Saved articles">
    <div class="flex h-full w-full max-w-sm flex-col bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-200 bg-navy px-5 py-4 text-white">
            <div class="flex items-center gap-2">
                <i data-lucide="bookmark" class="h-4 w-4 text-brand"></i>
                <h2 class="font-serif text-lg font-bold">Saved Articles</h2>
            </div>
            <button type="button" data-saved-close aria-label="Close saved drawer" class="grid h-8 w-8 place-items-center border border-white/25 text-white hover:border-brand hover:bg-brand">
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>

        <div data-saved-list class="flex-1 divide-y divide-slate-100 overflow-y-auto p-4 text-sm">
            <p class="py-10 text-center text-xs text-slate-500">No saved articles yet. Click <strong>Save</strong> on any article to read later.</p>
        </div>

        <div class="border-t border-slate-200 bg-paper px-5 py-3 text-right">
            <button type="button" data-saved-clear class="text-xs font-semibold text-red-700 hover:underline">Clear all saved</button>
        </div>
    </div>
</div>
