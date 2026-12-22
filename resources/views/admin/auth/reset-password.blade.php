<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Set new password — GyanOrbit</title>
    <link rel="icon" href="{{ asset('images/brand/favicon.ico') }}">
    @include('partials.assets')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="min-h-screen bg-gradient-to-br from-navy-deep via-navy to-[#1E3A63] font-sans text-ink antialiased">
    <main class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-4 py-12">
        <a href="{{ route('home') }}" class="mb-7 inline-flex items-center justify-center gap-3 text-white">
            <img src="{{ asset('images/brand/gyanorbit-icon-512.png') }}" alt="GyanOrbit" class="h-11 w-11 rounded-2xl bg-white object-contain p-1 shadow-lg">
            <span class="font-serif text-3xl font-semibold tracking-tight">GyanOrbit</span>
        </a>

        <section class="rounded-3xl border border-white/10 bg-white p-7 shadow-2xl sm:p-9">
            <h1 class="font-serif text-3xl font-semibold text-navy">Choose a new password</h1>
            <p class="mt-1.5 text-sm text-ink/65">Enter a strong password (minimum 8 characters) for your account.</p>

            <form class="mt-6 grid gap-4" method="post" action="{{ route('admin.password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-navy" for="email">Email</label>
                    <input class="field" id="email" name="email" type="email" value="{{ old('email', $email) }}" required>
                    @error('email')
                        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-navy" for="password">New password</label>
                    <input class="field" id="password" name="password" type="password" required minlength="8">
                    @error('password')
                        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-navy" for="password_confirmation">Confirm password</label>
                    <input class="field" id="password_confirmation" name="password_confirmation" type="password" required minlength="8">
                </div>
                <button class="mt-1 rounded-full bg-brand px-4 py-3 text-sm font-semibold text-white shadow-md transition hover:bg-navy" type="submit">Reset password</button>
            </form>
        </section>

        <p class="mt-6 text-center text-xs text-white/60">
            <a class="hover:text-white" href="{{ route('admin.login') }}">&larr; Back to admin sign in</a>
        </p>
    </main>
</body>
</html>
