@php
    $exitEnabled = \Illuminate\Support\Facades\Schema::hasTable('settings')
        ? ((\App\Models\Setting::value('exit_intent_enabled', '0') ?? '0') === '1')
        : false;
    $exitTitle = \Illuminate\Support\Facades\Schema::hasTable('settings')
        ? trim((string) (\App\Models\Setting::value('exit_intent_title', '') ?: 'Enjoying GyanOrbit?'))
        : 'Enjoying GyanOrbit?';
    $exitText = \Illuminate\Support\Facades\Schema::hasTable('settings')
        ? trim((string) (\App\Models\Setting::value('exit_intent_text', '') ?: 'Subscribe to get our latest guides on tech, career, finance, and digital safety straight to your inbox.'))
        : 'Subscribe to get our latest guides on tech, career, finance, and digital safety straight to your inbox.';
@endphp

@if ($exitEnabled)
    <div data-exit-intent class="fixed inset-0 z-[80] hidden items-center justify-center bg-navy-deep/80 backdrop-blur-sm" role="dialog" aria-modal="true" aria-label="Newsletter popup">
        <div class="bg-white rounded-none shadow-2xl w-full max-w-md mx-4 p-6 sm:p-8 relative">
            <button type="button" data-exit-close class="absolute top-3 right-3 rounded-none bg-white/50 px-2 text-slate-600 hover:bg-slate-200 transition" aria-label="Close">
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>
            <h2 class="font-serif text-2xl font-bold text-navy mb-2">{{ $exitTitle }}</h2>
            <p class="text-sm text-ink/65 mb-5">{{ $exitText }}</p>
            <form action="{{ route('newsletter.subscribe') }}" method="post" class="grid gap-2">
                @csrf
                <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                <input class="field !rounded-none !border-0 !py-2.5 !text-sm !text-ink" type="email" name="email" placeholder="Enter your email address" required>
                <button class="rounded-none bg-navy py-2.5 text-xs font-semibold text-white transition hover:bg-brand" type="submit">Subscribe for updates</button>
            </form>
            <p class="mt-2 text-[11px] text-slate-500">No spam, unsubscribe anytime.</p>
        </div>
    </div>
@endif
