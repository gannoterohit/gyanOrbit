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
            ],
        ],
        [
            'heading' => 'Content',
            'items' => [
                ['route' => 'admin.articles.create', 'match' => 'admin.articles.create', 'label' => 'Write New Article', 'permission' => 'articles.create', 'icon' => 'plus-circle', 'highlight' => true],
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
                ['route' => 'admin.redirects.index', 'match' => 'admin.redirects.*', 'label' => 'SEO Redirects', 'permission' => 'seo.manage', 'icon' => 'corner-up-right'],
            ],
        ],
        [
            'heading' => 'Settings & Team',
            'items' => [
                ['route' => 'admin.settings.index', 'match' => 'admin.settings.*', 'label' => 'Business Settings', 'permission' => 'settings.manage', 'icon' => 'settings'],
                ['route' => 'admin.users.index', 'match' => 'admin.users.*', 'label' => 'Users', 'permission' => 'users.view', 'icon' => 'users'],
                ['route' => 'admin.roles.index', 'match' => 'admin.roles.*', 'label' => 'Roles', 'permission' => 'roles.view', 'icon' => 'shield'],
                ['route' => 'admin.permissions.index', 'match' => 'admin.permissions.*', 'label' => 'Permissions', 'permission' => 'roles.view', 'icon' => 'key-round'],
                ['route' => 'admin.activity.index', 'match' => 'admin.activity.*', 'label' => 'Activity Logs', 'permission' => 'activity.view', 'icon' => 'scroll-text'],
            ],
        ],
    ];
@endphp
<aside id="admin-sidebar" data-sidebar class="admin-sidebar fixed inset-y-0 left-0 z-40 hidden w-[16.5rem] overflow-y-auto bg-gradient-to-b from-navy-deep to-navy text-white shadow-2xl lg:block lg:shadow-none">
    <div class="sticky top-0 z-10 flex items-center justify-between border-b border-white/10 bg-navy-deep/95 px-5 py-4 backdrop-blur">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
            <img src="{{ asset($sidebarIcon) }}" alt="GyanOrbit" class="h-9 w-9 shrink-0 rounded-xl bg-white object-contain p-0.5 shadow">
            <span class="leading-none">
                <span class="block font-serif text-xl font-semibold">GyanOrbit</span>
                <span class="block text-[10px] font-semibold uppercase tracking-[0.16em] text-brand">Admin Studio</span>
            </span>
        </a>
        <button class="rounded-lg p-1.5 text-white/70 hover:bg-white/10 hover:text-white lg:hidden" type="button" data-sidebar-close aria-label="Close sidebar">
            <i data-lucide="x" class="h-4 w-4"></i>
        </button>
    </div>

    <nav class="grid gap-4 px-3 py-4 pb-8 text-sm" aria-label="Admin">
        @foreach ($sections as $section)
            @php
                $visible = collect($section['items'])->filter(fn ($i) => $user->hasPermission($i['permission']));
            @endphp
            @continue($visible->isEmpty())
            <div>
                <p class="mb-1.5 px-3 text-[10px] font-bold uppercase tracking-[0.15em] text-white/40">{{ $section['heading'] }}</p>
                <div class="grid gap-0.5">
                    @foreach ($visible as $item)
                        @php
                            $patterns = is_array($item['match']) ? $item['match'] : [$item['match']];
                            $active = request()->routeIs(...$patterns);
                            $highlight = ! empty($item['highlight']) && ! $active;
                            $badge = (int) ($item['badge'] ?? 0);
                        @endphp
                        <a class="group relative flex items-center gap-2.5 rounded-xl px-3 py-2 transition {{ $active ? 'bg-white/15 font-semibold text-white' : ($highlight ? 'bg-brand/20 font-semibold text-white hover:bg-brand' : 'text-white/75 hover:bg-white/10 hover:text-white') }}" href="{{ route($item['route']) }}">
                            @if ($active)
                                <span class="absolute left-0 top-1.5 bottom-1.5 w-1 rounded-r-full bg-brand"></span>
                            @endif
                            <i data-lucide="{{ $item['icon'] }}" class="h-4 w-4 shrink-0 {{ $active ? 'text-brand' : ($highlight ? 'text-brand group-hover:text-white' : 'text-white/50 group-hover:text-white') }}"></i>
                            <span class="min-w-0 flex-1 truncate">{{ $item['label'] }}</span>
                            @if ($badge > 0)
                                <span class="rounded-full bg-brand px-1.5 py-0.5 text-[10px] font-bold leading-none text-white">{{ $badge }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>
</aside>
