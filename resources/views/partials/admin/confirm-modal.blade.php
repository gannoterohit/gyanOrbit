<div data-confirm-modal class="fixed inset-0 z-[70] hidden items-center justify-center bg-navy-deep/60 p-4 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title">
    <div class="w-full max-w-md rounded-lg border border-slate-200 bg-white p-6 shadow-2xl">
        <div class="flex items-start gap-3.5">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-red-50 text-red-600">
                <i data-lucide="alert-triangle" class="h-5 w-5"></i>
            </span>
            <div class="min-w-0 flex-1">
                <h2 id="confirm-modal-title" class="font-serif text-xl font-bold text-navy">Confirm action</h2>
                <p data-confirm-message class="mt-1.5 text-sm leading-relaxed text-slate-600">Are you sure you want to continue?</p>
            </div>
        </div>
        <div class="mt-6 flex items-center justify-end gap-2">
            <button type="button" data-confirm-cancel class="admin-btn admin-btn-outline">Cancel</button>
            <button type="button" data-confirm-ok class="admin-btn bg-red-600 text-white hover:bg-red-700">Confirm</button>
        </div>
    </div>
</div>
