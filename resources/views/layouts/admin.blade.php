<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $adminFavRaw = \Illuminate\Support\Facades\Schema::hasTable('settings')
            ? (\App\Models\Setting::value('site_favicon', 'images/brand/favicon.ico') ?: 'images/brand/favicon.ico')
            : 'images/brand/favicon.ico';
        $adminFavAbs = public_path($adminFavRaw);
        $adminFavVer = is_file($adminFavAbs) ? filemtime($adminFavAbs) : time();
        $adminFavUrl = asset($adminFavRaw).'?v='.$adminFavVer;
    @endphp
    <title>@yield('title', 'Admin') — GyanOrbit</title>
    <link rel="icon" href="{{ $adminFavUrl }}">
    <link rel="shortcut icon" href="{{ $adminFavUrl }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/brand/favicon-180x180.png') }}?v={{ $adminFavVer }}">
    @include('partials.assets')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ is_file(public_path('css/admin.css')) ? filemtime(public_path('css/admin.css')) : '1' }}">
    @include('partials.theme-vars')
    @stack('head')
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased" data-editor-upload-url="{{ auth()->check() && auth()->user()->hasPermission('media.manage') ? route('admin.media.editor-upload') : '' }}">
    <div data-sidebar-backdrop class="sidebar-backdrop fixed inset-0 z-30 hidden lg:hidden" aria-hidden="true"></div>

    <div class="min-h-screen lg:pl-[16.5rem]">
        @include('partials.admin.sidebar')

        <div class="flex min-h-screen min-w-0 flex-col">
            <header class="sticky top-0 z-20 flex items-center justify-between gap-3 border-b border-navy/10 bg-white/95 px-4 py-3 backdrop-blur sm:px-6 lg:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button class="inline-flex min-h-[40px] items-center gap-1.5 rounded-full border border-navy/15 bg-white px-3.5 py-2 text-xs font-semibold text-navy transition hover:border-brand hover:text-brand lg:hidden" type="button" data-sidebar-toggle aria-expanded="false" aria-controls="admin-sidebar">
                        <i data-lucide="menu" class="h-4 w-4"></i>
                        <span>Menu</span>
                    </button>
                    <a href="{{ route('home') }}" target="_blank" class="hidden items-center gap-1.5 rounded border border-slate-200 bg-paper px-3 py-1.5 text-xs font-semibold text-navy transition hover:border-brand hover:text-brand sm:inline-flex">
                        <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                        View site
                    </a>
                    <span class="hidden h-4 w-px bg-slate-200 md:inline-block"></span>
                    <span class="hidden text-xs font-semibold text-slate-500 md:inline-block">@yield('title', 'Admin')</span>
                </div>

                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2">
                        @include('partials.avatar', ['user' => auth()->user(), 'class' => 'h-8 w-8 text-xs'])
                        <span class="hidden max-w-[10rem] truncate text-sm font-medium text-navy sm:block">{{ auth()->user()->name }}</span>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="post">
                        @csrf
                        <button class="inline-flex items-center gap-1.5 rounded-full bg-navy px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-brand" type="submit">
                            <i data-lucide="log-out" class="h-3.5 w-3.5"></i>
                            <span class="hidden sm:inline">Log out</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="w-full flex-1 px-4 py-5 sm:px-6 lg:px-8 lg:py-6">
                @if (session('status'))
                    <div class="mb-5 flex items-center gap-2 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900 shadow-sm" role="status">
                        <i data-lucide="check-circle" class="h-4 w-4 shrink-0 text-emerald-600"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 shadow-sm" role="alert">
                        <p class="flex items-center gap-2 font-semibold">
                            <i data-lucide="alert-circle" class="h-4 w-4 shrink-0"></i>
                            Please fix the errors below:
                        </p>
                        <ul class="mt-1.5 list-disc space-y-0.5 pl-6">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    @include('partials.admin.confirm-modal')
    <script src="{{ asset('js/admin.js') }}?v={{ is_file(public_path('js/admin.js')) ? filemtime(public_path('js/admin.js')) : '1' }}"></script>
    @stack('scripts')
</body>
</html>
