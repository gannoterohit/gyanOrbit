<section class="mx-auto max-w-[1600px] px-4 pt-12 sm:px-6 lg:px-8 lg:pt-16">
    <div class="hero-grid relative overflow-hidden rounded-none bg-gradient-to-br from-navy-deep via-navy to-[#1E3A63] p-6 text-white shadow-card sm:p-10 lg:p-12">
        <div class="grid gap-6 lg:grid-cols-[1fr_auto] lg:items-center lg:gap-10">
            <div class="max-w-xl">
                <span class="inline-flex items-center gap-1.5 rounded-none bg-brand/20 px-3 py-1 text-xs font-semibold text-brand">
                    <i data-lucide="mail" class="h-3.5 w-3.5"></i>
                    Weekly Digest
                </span>
                <h2 class="mt-3 font-serif text-3xl font-semibold sm:text-4xl">Subscribe to GyanOrbit</h2>
                <p class="mt-2 text-sm leading-relaxed text-white/75 sm:text-base">Get new guides in English, Hindi, and Hinglish delivered straight to your inbox. No spam, unsubscribe anytime.</p>
            </div>
            <form action="{{ route('newsletter.subscribe') }}" method="post" class="flex w-full flex-col gap-2.5 sm:flex-row lg:w-auto">
                @csrf
                <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                <input class="field !rounded-none !border-0 !py-3 !px-5 !text-ink shadow-md sm:w-72" type="email" name="email" placeholder="you@example.com" required>
                <button class="inline-flex shrink-0 items-center justify-center gap-2 rounded-none bg-brand px-6 py-3 text-sm font-semibold text-white shadow-md transition hover:bg-brand-dark" type="submit">
                    Subscribe
                    <i data-lucide="send" class="h-4 w-4"></i>
                </button>
            </form>
        </div>
        <p class="mt-3 text-[11px] text-white/75">
            Unsubscribe anytime. By subscribing you agree to our
            <a href="{{ route('page.show', 'privacy-policy') }}" class="underline hover:text-white">Privacy Policy</a>.
        </p>
        @if (session('newsletter_status'))
            <p class="mt-4 inline-flex items-center gap-2 rounded-none bg-emerald-500/20 px-4 py-1.5 text-sm font-medium text-emerald-200">
                <i data-lucide="check-circle" class="h-4 w-4"></i>
                {{ session('newsletter_status') }}
            </p>
        @endif
    </div>
</section>
