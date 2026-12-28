@php
    $authSiteName = \Illuminate\Support\Facades\Schema::hasTable('settings') ? (\App\Models\Setting::value('site_name', 'GyanOrbit') ?: 'GyanOrbit') : 'GyanOrbit';
    $authRawFavicon = \Illuminate\Support\Facades\Schema::hasTable('settings') ? (trim((string) \App\Models\Setting::value('site_favicon', '')) ?: 'images/brand/favicon.ico') : 'images/brand/favicon.ico';
    $authFaviconVer = is_file(public_path($authRawFavicon)) ? filemtime(public_path($authRawFavicon)) : time();
    $authRawIcon = \Illuminate\Support\Facades\Schema::hasTable('settings') ? (trim((string) \App\Models\Setting::value('site_logo_icon', '')) ?: 'images/brand/gyanorbit-icon-512.png') : 'images/brand/gyanorbit-icon-512.png';
    $authIconVer = is_file(public_path($authRawIcon)) ? filemtime(public_path($authRawIcon)) : time();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Two-Factor Verification — {{ $authSiteName }}</title>
    <link rel="icon" href="{{ asset($authRawFavicon) }}?v={{ $authFaviconVer }}">
    <link rel="shortcut icon" href="{{ asset($authRawFavicon) }}?v={{ $authFaviconVer }}">
    @include('partials.assets')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ is_file(public_path('css/admin.css')) ? filemtime(public_path('css/admin.css')) : '1' }}">
</head>
<body class="min-h-screen bg-gradient-to-br from-navy-deep via-navy to-[#1E3A63] font-sans text-ink antialiased">
    <main class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-4 py-12">
        <a href="{{ route('home') }}" class="mb-7 inline-flex items-center justify-center gap-3 text-white">
            <img src="{{ asset($authRawIcon) }}?v={{ $authIconVer }}" alt="{{ $authSiteName }}" class="h-11 w-11 rounded-none bg-white object-contain p-1 shadow-lg">
            <span class="font-serif text-3xl font-semibold tracking-tight">{{ $authSiteName }}</span>
        </a>

        <section class="rounded-none border border-white/10 bg-white p-7 shadow-2xl sm:p-9">
            <h1 class="font-serif text-3xl font-semibold text-navy">Verify your identity</h1>
            <p class="mt-1.5 text-sm text-ink/65">Enter the 6-digit code from your authenticator app to complete sign-in.</p>

            <form method="post" action="{{ route('admin.2fa.verify.submit') }}" class="mt-6 grid gap-4">
                @csrf
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-navy" for="code">6-digit code</label>
                    <input class="field text-center font-mono text-2xl tracking-[0.25em]" id="code" name="code" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="6" placeholder="000000" autocomplete="one-time-code" autofocus>
                    @error('code')
                        <p class="mt-1.5 text-xs font-semibold text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <button class="admin-btn admin-btn-primary h-11 w-full text-sm" type="submit">Verify &amp; continue</button>

                <p class="text-center text-xs text-slate-600">
                    Lost your phone?
                    <button type="button" class="font-semibold text-brand underline hover:text-navy" onclick="document.getElementById('recovery-box').classList.toggle('hidden')">Use a recovery code</button>
                </p>

                <div id="recovery-box" class="hidden grid gap-2.5 border-t border-slate-200 pt-4">
                    <label class="text-xs font-semibold text-navy" for="recovery_code">Recovery code</label>
                    <input class="field font-mono text-sm uppercase" id="recovery_code" name="recovery_code" type="text" placeholder="e.g. A1B2C3D4">
                    <button class="admin-btn admin-btn-navy h-10 w-full text-xs" type="submit">Verify with recovery code</button>
                </div>
            </form>
        </section>

        <p class="mt-6 text-center text-xs text-white/70">
            <a class="hover:text-white" href="{{ route('admin.login') }}">&larr; Back to sign in</a>
        </p>
    </main>
</body>
</html>
