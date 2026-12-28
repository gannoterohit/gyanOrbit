@extends('layouts.admin')

@section('title', 'Two-Factor Security')

@section('content')
    @include('partials.admin.page-header', [
        'title' => 'Two-Factor Authentication (2FA)',
        'description' => 'Secure your admin login with an authenticator app (Google Authenticator, Authy, etc.).',
    ])

    @if (! empty($enabled))
        <div class="max-w-lg">
            <div class="admin-card border-t-[3px] border-t-emerald-600 p-6">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center bg-emerald-50 text-emerald-700">
                        <i data-lucide="shield-check" class="h-5 w-5"></i>
                    </span>
                    <div>
                        <h2 class="font-serif text-xl font-bold text-navy">2FA is Enabled</h2>
                        <p class="text-xs text-slate-600">Your account is protected with an authenticator app.</p>
                    </div>
                </div>

                <div class="mt-4 border border-slate-200 bg-paper px-4 py-3 text-xs text-slate-700">
                    Remaining recovery codes: <strong class="text-navy">{{ $recoveryCount ?? 0 }}</strong>
                </div>

                <form method="post" action="{{ route('admin.2fa.disable') }}" class="mt-5 grid gap-3 border-t border-slate-200 pt-5" onsubmit="return confirm('Disable two-factor authentication on your account?');">
                    @csrf
                    <div>
                        <label class="admin-label" for="password">Enter your current password to disable 2FA</label>
                        <input class="field" id="password" name="password" type="password" autocomplete="current-password" placeholder="Current password" required>
                        @error('password')
                            <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                    <button class="admin-btn admin-btn-danger h-10 w-full" type="submit">Disable 2FA</button>
                </form>
            </div>
        </div>
    @else
        <div class="max-w-2xl">
            <div class="admin-card p-6">
                <p class="mb-6 text-sm text-slate-600">Scan the QR code below with your authenticator app, then enter the 6-digit code to verify and enable 2FA.</p>

                <div class="grid items-start gap-6 sm:grid-cols-2">
                    <div class="flex flex-col items-center gap-3 border border-slate-200 bg-white p-5">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($uri) }}" alt="2FA QR Code" width="192" height="192" class="h-48 w-48 border border-slate-200 bg-white p-2">
                        <p class="select-all break-all text-center font-mono text-xs font-semibold text-navy">{{ $secret }}</p>
                        <button type="button" onclick="navigator.clipboard?.writeText('{{ $secret }}'); this.textContent='Copied!'; setTimeout(() => this.textContent='Copy setup key', 1500);" class="admin-btn admin-btn-outline admin-btn-sm">Copy setup key</button>
                    </div>

                    <div>
                        <h2 class="mb-1 text-lg font-bold text-navy">Verify &amp; Enable</h2>
                        <p class="mb-4 text-sm text-slate-600">Enter the 6-digit code from your authenticator app to confirm setup.</p>
                        <form method="post" action="{{ route('admin.2fa.enable') }}" class="grid gap-3">
                            @csrf
                            <div>
                                <label class="admin-label" for="code">6-digit code</label>
                                <input class="field text-center font-mono text-xl tracking-[0.2em]" id="code" name="code" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="6" placeholder="000000" required autocomplete="one-time-code">
                                @error('code')
                                    <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
                                @enderror
                            </div>
                            <label class="flex items-center gap-2 text-xs font-semibold text-navy">
                                <input type="hidden" name="recovery_codes" value="0">
                                <input type="checkbox" name="recovery_codes" value="1" class="h-4 w-4 accent-brand" checked>
                                Generate recovery codes (recommended)
                            </label>
                            <button class="admin-btn admin-btn-primary h-10 w-full" type="submit">Enable 2FA</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
