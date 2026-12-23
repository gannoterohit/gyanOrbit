@extends('layouts.admin')

@section('title', 'Cookie Consent Management')

@section('content')
    @component('partials.admin.page-header', [
        'title' => 'Cookie Consent Management',
        'description' => 'Configure the Cookie Consent banner, policy version, category statistics, and export anonymous consent records.',
    ])
        @slot('actions')
            <div class="flex flex-wrap items-center gap-1.5">
                @foreach (['today' => 'Today', '7d' => '7 Days', '30d' => '30 Days', 'all' => 'All Time'] as $rk => $rl)
                    <a href="{{ route('admin.cookies.index', ['range' => $rk]) }}" class="admin-btn admin-btn-sm {{ ($range ?? 'all') === $rk ? 'admin-btn-navy' : 'admin-btn-outline' }}">{{ $rl }}</a>
                @endforeach
                <a href="{{ route('admin.cookies.export') }}" class="admin-btn admin-btn-sm admin-btn-outline">
                    <i data-lucide="download" class="h-3.5 w-3.5"></i>
                    Export CSV
                </a>
            </div>
        @endslot
    @endcomponent

    {{-- Real DB Consent Statistics --}}
    <section class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="admin-card p-5">
            <p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Total Consents</p>
            <p class="mt-1 font-serif text-3xl font-bold text-navy">{{ number_format($stats['total']) }}</p>
        </div>
        <div class="admin-card p-5">
            <p class="text-[11px] font-bold uppercase tracking-wide text-emerald-700">Accepted All</p>
            <p class="mt-1 font-serif text-3xl font-bold text-emerald-700">{{ number_format($stats['accepted_all']) }}</p>
        </div>
        <div class="admin-card p-5">
            <p class="text-[11px] font-bold uppercase tracking-wide text-amber-700">Essential Only</p>
            <p class="mt-1 font-serif text-3xl font-bold text-amber-700">{{ number_format($stats['essential_only']) }}</p>
        </div>
        <div class="admin-card p-5">
            <p class="text-[11px] font-bold uppercase tracking-wide text-blue-700">Custom Preferences</p>
            <p class="mt-1 font-serif text-3xl font-bold text-blue-700">{{ number_format($stats['custom']) }}</p>
        </div>
    </section>

    <section class="mb-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div class="admin-card flex items-center justify-between p-4 text-xs">
            <span class="font-semibold text-navy">Analytics Opt-ins</span>
            <span class="bg-slate-100 px-2 py-0.5 font-bold text-navy">{{ number_format($stats['analytics']) }}</span>
        </div>
        <div class="admin-card flex items-center justify-between p-4 text-xs">
            <span class="font-semibold text-navy">Functional Opt-ins</span>
            <span class="bg-slate-100 px-2 py-0.5 font-bold text-navy">{{ number_format($stats['functional']) }}</span>
        </div>
        <div class="admin-card flex items-center justify-between p-4 text-xs">
            <span class="font-semibold text-navy">Advertising Opt-ins</span>
            <span class="bg-slate-100 px-2 py-0.5 font-bold text-navy">{{ number_format($stats['advertising']) }}</span>
        </div>
        <div class="admin-card flex items-center justify-between p-4 text-xs">
            <span class="font-semibold text-navy">Performance Opt-ins</span>
            <span class="bg-slate-100 px-2 py-0.5 font-bold text-navy">{{ number_format($stats['performance']) }}</span>
        </div>
    </section>

    {{-- Banner Settings Form --}}
    <form method="post" action="{{ route('admin.cookies.settings') }}" class="admin-card mb-6 grid gap-4 p-5 sm:p-6">
        @csrf
        @method('PUT')
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <h2 class="font-serif text-xl font-bold text-navy">Banner Configuration</h2>
                <p class="text-xs text-slate-500">Changing the policy version automatically prompts returning visitors to re-confirm consent.</p>
            </div>
            <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-bold uppercase tracking-wide text-navy">
                <input type="hidden" name="cookie_banner_enabled" value="0">
                <input type="checkbox" name="cookie_banner_enabled" value="1" class="h-4 w-4 accent-brand" @checked(($settings['cookie_banner_enabled'] ?? '1') !== '0')>
                Banner Enabled
            </label>
        </div>

        <div class="grid gap-4 sm:grid-cols-6">
            <div>
                <label class="admin-label" for="cookie_policy_version">Policy Version</label>
                <input class="field font-mono text-sm" id="cookie_policy_version" name="cookie_policy_version" type="text" value="{{ old('cookie_policy_version', $settings['cookie_policy_version'] ?? '1.0') }}" required>
            </div>
            <div>
                <label class="admin-label" for="cookie_expiry_days">Expiry (Days)</label>
                <input class="field font-mono text-sm" id="cookie_expiry_days" name="cookie_expiry_days" type="number" min="1" max="365" value="{{ old('cookie_expiry_days', $settings['cookie_expiry_days'] ?? '180') }}">
            </div>
            <div class="sm:col-span-4">
                <label class="admin-label" for="cookie_banner_text">Banner Message</label>
                <input class="field text-sm" id="cookie_banner_text" name="cookie_banner_text" type="text" value="{{ old('cookie_banner_text', $settings['cookie_banner_text'] ?? '') }}" placeholder="Leave blank to use default privacy message...">
            </div>
        </div>

        <div class="flex justify-end">
            <button class="admin-btn admin-btn-primary" type="submit">Save Cookie Settings</button>
        </div>
    </form>

    {{-- Registered Cookies Catalog (synced to public Cookie Policy page) --}}
    <section class="admin-card mb-6 overflow-hidden">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-serif text-xl font-bold text-navy">Registered Cookies Catalog</h2>
            <p class="text-xs text-slate-500">Active entries automatically appear inside your public <strong>Cookie Policy</strong> page table.</p>
        </div>

        <form method="post" action="{{ route('admin.cookies.items.store') }}" class="grid gap-3 border-b border-slate-200 bg-slate-50 p-4 sm:grid-cols-6 sm:items-end">
            @csrf
            <div>
                <label class="admin-label" for="ci_cat">Category</label>
                <select class="field text-xs" id="ci_cat" name="cookie_category_id" required>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="admin-label" for="ci_name">Cookie Name</label>
                <input class="field font-mono text-xs" id="ci_name" name="name" type="text" placeholder="_ga" required>
            </div>
            <div>
                <label class="admin-label" for="ci_provider">Provider</label>
                <input class="field text-xs" id="ci_provider" name="provider" type="text" placeholder="Google Analytics" required>
            </div>
            <div>
                <label class="admin-label" for="ci_duration">Duration</label>
                <input class="field text-xs" id="ci_duration" name="duration" type="text" placeholder="2 years" required>
            </div>
            <div>
                <label class="admin-label" for="ci_party">Type</label>
                <select class="field text-xs" id="ci_party" name="party_type">
                    <option value="first_party">First-party</option>
                    <option value="third_party">Third-party</option>
                </select>
            </div>
            <button class="admin-btn admin-btn-primary h-[2.65rem]" type="submit">Add Cookie</button>
            <div class="sm:col-span-6">
                <input class="field text-xs" name="purpose" type="text" placeholder="Short purpose description shown on the Cookie Policy page...">
            </div>
        </form>

        @if ($cookieItems->isEmpty())
            @include('partials.admin.empty-state', ['icon' => 'cookie', 'title' => 'No cookies registered', 'message' => 'Add your first cookie entry above or run CookieCatalogSeeder.'])
        @else
            <div class="table-scroll">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Cookie</th>
                            <th>Category</th>
                            <th>Provider</th>
                            <th>Duration</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cookieItems as $item)
                            <tr>
                                <td>
                                    <p class="font-mono text-xs font-bold text-navy">{{ $item->name }}</p>
                                    @if ($item->purpose)
                                        <p class="mt-0.5 max-w-xs truncate text-[11px] text-slate-500">{{ $item->purpose }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap text-xs text-slate-700">{{ $item->category?->name ?? '—' }}</td>
                                <td class="whitespace-nowrap text-xs text-slate-600">{{ $item->provider }}</td>
                                <td class="whitespace-nowrap text-xs text-slate-600">{{ $item->duration }}</td>
                                <td class="whitespace-nowrap text-xs text-slate-600">{{ $item->party_type === 'third_party' ? 'Third-party' : 'First-party' }}</td>
                                <td>
                                    @include('partials.admin.toggle', [
                                        'action' => route('admin.cookies.items.toggle', $item),
                                        'active' => $item->is_active,
                                        'onLabel' => 'Active',
                                        'offLabel' => 'Hidden',
                                    ])
                                </td>
                                <td class="whitespace-nowrap text-right">
                                    <form method="post" action="{{ route('admin.cookies.items.destroy', $item) }}" data-confirm="Remove cookie {{ $item->name }} from catalog?">
                                        @csrf
                                        @method('DELETE')
                                        <button class="admin-btn admin-btn-sm admin-btn-danger" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    {{-- Recent Anonymous Consent Records --}}
    <section class="admin-card overflow-hidden">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-serif text-xl font-bold text-navy">Recent Consent Records (Anonymous)</h2>
        </div>
        @if ($recent->isEmpty())
            @include('partials.admin.empty-state', ['icon' => 'cookie', 'title' => 'No consent records yet', 'message' => 'Visitor choices will be logged anonymously here when they interact with the banner.'])
        @else
            <div class="table-scroll">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Visitor ID</th>
                            <th>Status</th>
                            <th>Analytics</th>
                            <th>Functional</th>
                            <th>Advertising</th>
                            <th>Performance</th>
                            <th>Version</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recent as $row)
                            <tr>
                                <td class="font-mono text-xs text-slate-600">{{ \Illuminate\Support\Str::limit($row->visitor_id, 18) }}</td>
                                <td>@include('partials.admin.status-badge', ['status' => $row->status === 'accepted_all' ? 'active' : ($row->status === 'essential_only' ? 'pending' : 'in_review'), 'label' => str_replace('_', ' ', ucfirst($row->status))])</td>
                                <td>{{ $row->analytics ? 'Yes' : 'No' }}</td>
                                <td>{{ $row->functional ? 'Yes' : 'No' }}</td>
                                <td>{{ $row->advertising ? 'Yes' : 'No' }}</td>
                                <td>{{ $row->performance ? 'Yes' : 'No' }}</td>
                                <td class="font-mono text-xs">{{ $row->policy_version }}</td>
                                <td class="whitespace-nowrap text-xs text-slate-500">{{ $row->consented_at?->format('d M Y, H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @if ($recent->hasPages())
        <div class="mt-5">{{ $recent->links() }}</div>
    @endif
@endsection
