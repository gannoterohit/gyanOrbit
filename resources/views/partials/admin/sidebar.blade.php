@php
    $user = auth()->user();
    $sidebarIcon = \Illuminate\Support\Facades\Schema::hasTable('settings')
        ? (\App\Models\Setting::value('site_logo_icon', 'images/brand/gyanorbit-icon-512.png') ?: 'images/brand/gyanorbit-icon-512.png')
        : 'images/brand/gyanorbit-icon-512.png';

    $pendingReviewCount = \Illuminate\Support\Facades\Schema::hasTable('post_translations')
        ? \App\Models\PostTranslation::query()->where('status', 'in_review')->count()
        : 0;
    $pendingCommentCount = \Illuminate\Support\Facades\Schema::hasTable('comments')
        ? \App\Models\Comment::query()->where('status', 'pending')->count()
        : 0;
    $unreadMessageCount = \Illuminate\Support\Facades\Schema::hasTable('contact_messages')
        ? \App\Models\ContactMessage::query()->where('is_read', false)->count()
        : 0;

    $sections = [
        [
            'heading' => 'Overview',
            'items' => [
                ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Dashboard', 'permission' => 'dashboard.view', 'icon' => 'layout-dashboard'],
                ['route' => 'admin.analytics.index', 'match' => 'admin.analytics.*', 'label' => 'Analytics', 'permission' => 'dashboard.view', 'icon' => 'bar-chart-3'],
            ],
        ],
        [
            'heading' => 'Content',
            'items' => [
                ['route' => 'admin.articles.index', 'match' => ['admin.articles.index', 'admin.articles.edit', 'admin.articles.preview'], 'label' => 'All Articles', 'permission' => 'articles.view', 'icon' => 'file-text', 'badge' => $pendingReviewCount],
                ['route' => 'admin.categories.index', 'match' => 'admin.categories.*', 'label' => 'Categories', 'permission' => 'categories.manage', 'icon' => 'folder'],
                ['route' => 'admin.tags.index', 'match' => 'admin.tags.*', 'label' => 'Tags', 'permission' => 'tags.manage', 'icon' => 'tag'],
                ['route' => 'admin.media.index', 'match' => 'admin.media.*', 'label' => 'Media Library', 'permission' => 'media.manage', 'icon' => 'image'],
                ['route' => 'admin.pages.index', 'match' => 'admin.pages.*', 'label' => 'Static Pages', 'permission' => 'pages.manage', 'icon' => 'file'],
            ],
        ],
        [
            'heading' => 'Engagement',
            'items' => [
                ['route' => 'admin.comments.index', 'match' => 'admin.comments.*', 'label' => 'Comments', 'permission' => 'comments.manage', 'icon' => 'message-square', 'badge' => $pendingCommentCount],
                ['route' => 'admin.contacts.index', 'match' => 'admin.contacts.*', 'label' => 'Messages', 'permission' => 'contacts.manage', 'icon' => 'inbox', 'badge' => $unreadMessageCount],
                ['route' => 'admin.newsletter.index', 'match' => 'admin.newsletter.*', 'label' => 'Newsletter', 'permission' => 'newsletter.manage', 'icon' => 'mail'],
                ['route' => 'admin.authors.index', 'match' => 'admin.authors.*', 'label' => 'Authors', 'permission' => 'users.view', 'icon' => 'pen-tool'],
            ],
        ],
        [
            'heading' => 'SEO & Monetization',
            'items' => [
                ['route' => 'admin.ads.index', 'match' => 'admin.ads.*', 'label' => 'Ad Slots (AdSense)', 'permission' => 'ads.manage', 'icon' => 'megaphone'],
                ['route' => 'admin.seo.health', 'match' => 'admin.seo.*', 'label' => 'SEO Health', 'permission' => 'seo.manage', 'icon' => 'activity'],
                ['route' => 'admin.redirects.index', 'match' => 'admin.redirects.*', 'label' => 'SEO Redirects', 'permission' => 'seo.manage', 'icon' => 'corner-up-right'],
            ],
        ],
        [
            'heading' => 'Settings & Team',
            'items' => [
                ['route' => 'admin.settings.index', 'match' => 'admin.settings.*', 'label' => 'Business Settings', 'permission' => 'settings.manage', 'icon' => 'settings'],
                ['route' => 'admin.cookies.index', 'match' => 'admin.cookies.*', 'label' => 'Cookie Consent', 'permission' => 'settings.manage', 'icon' => 'shield-check'],
                ['route' => 'admin.users.index', 'match' => 'admin.users.*', 'label' => 'Users', 'permission' => 'users.view', 'icon' => 'users'],
                ['route' => 'admin.roles.index', 'match' => 'admin.roles.*', 'label' => 'Roles', 'permission' => 'roles.view', 'icon' => 'shield'],
                ['route' => 'admin.permissions.index', 'match' => 'admin.permissions.*', 'label' => 'Permissions', 'permission' => 'roles.view', 'icon' => 'key-round'],
                ['route' => 'admin.activity.index', 'match' => 'admin.activity.*', 'label' => 'Activity Logs', 'permission' => 'activity.view', 'icon' => 'scroll-text'],
            ],
        ],
    ];
    $primaryRole = $user->roles->first()?->name ?? 'Staff';
@endphp
<aside id="admin-sidebar" data-sidebar class="admin-sidebar fixed inset-y-0 left-0 z-40 hidden w-[16.5rem] flex-col overflow-y-auto border-t-[3px] border-t-brand bg-[#0F1E38] text-white shadow-2xl lg:flex lg:shadow-none">
    {{-- Brand Header --}}
    <div class="sticky top-0 z-10 flex items-center justify-between border-b border-white/10 bg-[#0F1E38] px-4 py-4">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
            <img src="{{ asset($sidebarIcon) }}" alt="GyanOrbit" class="h-9 w-9 shrink-0 rounded-none bg-white object-contain p-0.5">
            <span class="leading-tight">
                <span class="block font-serif text-lg font-bold tracking-tight text-white">GyanOrbit</span>
                <span class="block text-[10px] font-bold uppercase tracking-[0.18em] text-brand">Editorial Studio</span>
            </span>
        </a>
        <button class="rounded-none p-1.5 text-white/70 hover:bg-white/10 hover:text-white lg:hidden" type="button" data-sidebar-close aria-label="Close sidebar">
            <i data-lucide="x" class="h-4 w-4"></i>
        </button>
    </div>

    {{-- Primary Quick Action CTA --}}
    @if ($user->hasPermission('articles.create'))
        <div class="border-b border-white/10 p-3">
            <a href="{{ route('admin.articles.create') }}" class="flex w-full items-center justify-center gap-2 rounded-none bg-brand px-4 py-2.5 text-xs font-bold uppercase tracking-[0.08em] text-white transition hover:bg-[#CF630D]">
                <i data-lucide="plus" class="h-4 w-4"></i>
                <span>Write New Article</span>
            </a>
        </div>
    @endif

    {{-- Navigation Sections --}}
    <nav class="flex-1 space-y-5 px-3 py-4 text-[13px]" aria-label="Admin">
        @foreach ($sections as $section)
            @php
                $visible = collect($section['items'])->filter(fn ($i) => $user->hasPermission($i['permission']));
            @endphp
            @continue($visible->isEmpty())
            <div>
                <p class="mb-2 border-b border-white/10 px-2.5 pb-1.5 text-[10px] font-bold uppercase tracking-[0.16em] text-white/55">{{ $section['heading'] }}</p>
                <div class="grid gap-0.5">
                    @foreach ($visible as $item)
                        @php
                            $patterns = is_array($item['match']) ? $item['match'] : [$item['match']];
                            $active = request()->routeIs(...$patterns);
                            $badge = (int) ($item['badge'] ?? 0);
                        @endphp
                        <a class="group relative flex items-center gap-2.5 rounded-none px-3 py-2 transition {{ $active ? 'bg-[#1D355D] font-semibold text-white' : 'text-slate-300 hover:bg-white/[0.07] hover:text-white' }}" href="{{ route($item['route']) }}">
                            @if ($active)
                                <span class="absolute inset-y-0 left-0 w-[3px] bg-brand"></span>
                            @endif
                            <i data-lucide="{{ $item['icon'] }}" class="h-4 w-4 shrink-0 transition {{ $active ? 'text-brand' : 'text-slate-400 group-hover:text-brand' }}"></i>
                            <span class="min-w-0 flex-1 truncate">{{ $item['label'] }}</span>
                            @if ($badge > 0)
                                <span class="rounded-none bg-brand px-1.5 py-0.5 text-[10px] font-bold leading-none text-white">{{ $badge }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>

    {{-- Bottom Staff Profile Card --}}
    <div class="mt-auto border-t border-white/10 bg-[#0B172B] p-3">
        <div class="flex items-center gap-2.5">
            @include('partials.avatar', ['user' => $user, 'class' => 'h-8 w-8 text-xs'])
            <div class="min-w-0 flex-1">
                <p class="truncate text-xs font-semibold text-white">{{ $user->name }}</p>
                <p class="truncate text-[10px] font-medium uppercase tracking-wide text-brand">{{ $primaryRole }}</p>
            </div>
            <a href="{{ route('home') }}" target="_blank" title="View live site" aria-label="View live site" class="grid h-8 w-8 shrink-0 place-items-center border border-white/15 text-slate-300 transition hover:border-brand hover:bg-brand hover:text-white">
                <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
            </a>
        </div>
    </div>
</aside>
