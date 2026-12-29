@extends('layouts.admin')

@section('title', 'Recovery Codes')

@section('content')
    @include('partials.admin.page-header', [
        'title' => 'Save Your Recovery Codes',
        'description' => 'Keep these codes somewhere safe. Each code can be used once to sign in if you lose your authenticator app.',
    ])

    <div class="mx-auto max-w-md">
        <div class="admin-card">
            <div class="p-6 text-center">
                <h2 class="mb-2 font-serif text-2xl font-bold text-navy">Recovery Codes</h2>
                <p class="mb-5 text-sm text-slate-600">Copy or screenshot these codes right now. They will not be shown again.</p>
                <div class="mb-5 grid grid-cols-2 gap-2.5">
                    @foreach ($codes as $code)
                        <span class="border border-slate-200 bg-paper px-3 py-2.5 font-mono text-sm font-bold tracking-wider text-navy">{{ $code }}</span>
                    @endforeach
                </div>
                <div class="flex flex-wrap justify-center gap-2">
                    <button type="button" class="admin-btn admin-btn-outline" data-copy-codes="{{ implode("\n", $codes) }}">Copy codes</button>
                    <a class="admin-btn admin-btn-primary" href="{{ route('admin.dashboard') }}">Go to dashboard</a>
                </div>
                <p class="mt-4 text-[11px] text-slate-500">Each code can only be used once.</p>
            </div>
        </div>
    </div>
    <script>
        document.querySelector('[data-copy-codes]')?.addEventListener('click', function () {
            const btn = this;
            navigator.clipboard?.writeText(btn.dataset.copyCodes || '').then(function () {
                btn.textContent = 'Copied!';
                setTimeout(function () { btn.textContent = 'Copy codes'; }, 1500);
            });
        });
    </script>
@endsection
