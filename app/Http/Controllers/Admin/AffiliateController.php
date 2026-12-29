<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateAuditLog;
use App\Models\AffiliateCampaign;
use App\Models\AffiliateClick;
use App\Models\AffiliateConversion;
use App\Models\AffiliateLink;
use App\Models\AffiliatePartner;
use App\Models\AffiliatePayout;
use App\Models\Post;
use App\Models\Setting;
use App\Services\Admin\MediaManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AffiliateController extends Controller
{
    private function authorizeAffiliate(): void
    {
        abort_unless(auth()->user()->hasPermission('affiliate.manage'), 403);
    }

    /**
     * @return array{0: string, 1: ?Carbon, 2: ?Carbon}
     */
    private function parseRange(Request $request): array
    {
        $range = (string) $request->query('range', '30d');
        $now = now();

        return match ($range) {
            'today' => ['today', $now->copy()->startOfDay(), $now->copy()->endOfDay()],
            'yesterday' => ['yesterday', $now->copy()->subDay()->startOfDay(), $now->copy()->subDay()->endOfDay()],
            '7d' => ['7d', $now->copy()->subDays(6)->startOfDay(), $now->copy()->endOfDay()],
            'this_month' => ['this_month', $now->copy()->startOfMonth(), $now->copy()->endOfDay()],
            'last_month' => ['last_month', $now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow()->endOfMonth()],
            'all' => ['all', null, null],
            'custom' => [
                'custom',
                $request->filled('from') ? Carbon::parse((string) $request->query('from'))->startOfDay() : $now->copy()->subDays(29)->startOfDay(),
                $request->filled('to') ? Carbon::parse((string) $request->query('to'))->endOfDay() : $now->copy()->endOfDay(),
            ],
            default => ['30d', $now->copy()->subDays(29)->startOfDay(), $now->copy()->endOfDay()],
        };
    }

    public function dashboard(Request $request): View
    {
        $this->authorizeAffiliate();
        [$range, $from, $to] = $this->parseRange($request);

        $clicksQ = AffiliateClick::query();
        $convQ = AffiliateConversion::query();
        $payoutQ = AffiliatePayout::query();

        if ($from && $to) {
            $clicksQ->whereBetween('clicked_at', [$from, $to]);
            $convQ->whereBetween('transaction_date', [$from, $to]);
            $payoutQ->whereBetween('paid_at', [$from->toDateString(), $to->toDateString()]);
        }

        $totalClicks = (clone $clicksQ)->count();
        $uniqueClicks = (clone $clicksQ)->where('is_unique', true)->count();
        $totalConversions = (clone $convQ)->count();
        $conversionRate = $totalClicks > 0 ? round(($totalConversions / $totalClicks) * 100, 2) : 0.0;

        $pendingComm = (float) (clone $convQ)->where('status', 'pending')->sum('commission_amount');
        $approvedComm = (float) (clone $convQ)->where('status', 'approved')->sum('commission_amount');
        $rejectedComm = (float) (clone $convQ)->whereIn('status', ['rejected', 'cancelled', 'reversed'])->sum('commission_amount');
        $totalPaid = (float) (clone $payoutQ)->where('status', 'paid')->sum('amount');

        $dailyClicks = (clone $clicksQ)
            ->selectRaw('DATE(clicked_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->orderBy('day')
            ->limit(31)
            ->get();
        $maxDaily = max(1, (int) ($dailyClicks->max('total') ?? 0));

        $topLinks = AffiliateLink::query()
            ->with('partner')
            ->when($from && $to, fn ($q) => $q->withCount(['clicks as period_clicks' => fn ($c) => $c->whereBetween('clicked_at', [$from, $to])])->orderByDesc('period_clicks'), fn ($q) => $q->orderByDesc('click_count'))
            ->limit(8)
            ->get();

        $topPartners = AffiliatePartner::query()
            ->withCount('links')
            ->withCount(['clicks as total_clicks' => fn ($q) => $from && $to ? $q->whereBetween('clicked_at', [$from, $to]) : $q])
            ->withSum(['conversions as approved_commission' => function ($q) use ($from, $to): void {
                $q->where('status', 'approved');
                if ($from && $to) {
                    $q->whereBetween('transaction_date', [$from, $to]);
                }
            }], 'commission_amount')
            ->orderByDesc('approved_commission')
            ->limit(6)
            ->get();

        $recentLogs = AffiliateAuditLog::query()->with('user')->latest('id')->limit(8)->get();

        return view('admin.affiliate.dashboard', [
            'range' => $range,
            'from' => $from?->toDateString(),
            'to' => $to?->toDateString(),
            'stats' => [
                'partners' => AffiliatePartner::query()->count(),
                'active_links' => AffiliateLink::query()->where('is_active', true)->count(),
                'total_clicks' => $totalClicks,
                'unique_clicks' => $uniqueClicks,
                'conversions' => $totalConversions,
                'conversion_rate' => $conversionRate,
                'pending_commission' => $pendingComm,
                'approved_commission' => $approvedComm,
                'rejected_commission' => $rejectedComm,
                'paid_commission' => $totalPaid,
                'estimated_earnings' => $pendingComm + $approvedComm,
            ],
            'dailyClicks' => $dailyClicks,
            'maxDaily' => $maxDaily,
            'topLinks' => $topLinks,
            'topPartners' => $topPartners,
            'recentLogs' => $recentLogs,
        ]);
    }

    // ------------------------------------------------------------------
    // Partners
    // ------------------------------------------------------------------
    public function partners(): View
    {
        $this->authorizeAffiliate();

        $partners = AffiliatePartner::query()
            ->withCount('links')
            ->withCount('clicks')
            ->withSum(['conversions as approved_commission' => fn ($q) => $q->where('status', 'approved')], 'commission_amount')
            ->withSum(['payouts as paid_total' => fn ($q) => $q->where('status', 'paid')], 'amount')
            ->latest('id')
            ->paginate(20);

        return view('admin.affiliate.partners', ['partners' => $partners]);
    }

    public function storePartner(Request $request): RedirectResponse
    {
        $this->authorizeAffiliate();

        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:160'],
            'logo_url' => ['nullable', 'url', 'max:500'],
            'network_name' => ['nullable', 'string', 'max:120'],
            'dashboard_url' => ['nullable', 'url', 'max:500'],
            'account_id' => ['nullable', 'string', 'max:120'],
            'tracking_id' => ['nullable', 'string', 'max:120'],
            'commission_type' => ['required', 'in:percentage,fixed,tiered'],
            'default_commission_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'payment_threshold' => ['nullable', 'numeric', 'min:0'],
            'payment_frequency' => ['nullable', 'string', 'max:60'],
            'currency' => ['required', 'string', 'max:10'],
            'status' => ['required', 'in:active,inactive,pending'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $partner = AffiliatePartner::query()->create($data);
        AffiliateAuditLog::record('partner.created', "Added affiliate partner {$partner->company_name}", $partner);

        return back()->with('status', 'Affiliate partner added.');
    }

    public function updatePartner(Request $request, AffiliatePartner $partner): RedirectResponse
    {
        $this->authorizeAffiliate();

        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:160'],
            'logo_url' => ['nullable', 'url', 'max:500'],
            'network_name' => ['nullable', 'string', 'max:120'],
            'dashboard_url' => ['nullable', 'url', 'max:500'],
            'account_id' => ['nullable', 'string', 'max:120'],
            'tracking_id' => ['nullable', 'string', 'max:120'],
            'commission_type' => ['required', 'in:percentage,fixed,tiered'],
            'default_commission_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'payment_threshold' => ['nullable', 'numeric', 'min:0'],
            'payment_frequency' => ['nullable', 'string', 'max:60'],
            'currency' => ['required', 'string', 'max:10'],
            'status' => ['required', 'in:active,inactive,pending'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $partner->update($data);
        AffiliateAuditLog::record('partner.updated', "Updated affiliate partner {$partner->company_name}", $partner);

        return back()->with('status', 'Affiliate partner updated.');
    }

    public function destroyPartner(AffiliatePartner $partner): RedirectResponse
    {
        $this->authorizeAffiliate();
        $name = $partner->company_name;
        $partner->delete();
        AffiliateAuditLog::record('partner.deleted', "Deleted affiliate partner {$name}");

        return back()->with('status', 'Affiliate partner deleted.');
    }

    // ------------------------------------------------------------------
    // Links Manager
    // ------------------------------------------------------------------
    public function index(Request $request): View
    {
        $this->authorizeAffiliate();

        $q = AffiliateLink::query()
            ->with(['partner', 'campaign', 'post.translations'])
            ->withCount('conversions')
            ->withSum(['conversions as approved_commission' => fn ($s) => $s->where('status', 'approved')], 'commission_amount');

        if ($request->filled('search')) {
            $term = '%'.trim((string) $request->query('search')).'%';
            $q->where(fn ($w) => $w->where('title', 'like', $term)->orWhere('code', 'like', $term)->orWhere('product_name', 'like', $term));
        }
        if ($request->filled('partner_id')) {
            $q->where('affiliate_partner_id', (int) $request->query('partner_id'));
        }
        if ($request->filled('status')) {
            $q->where('is_active', $request->query('status') === 'active');
        }
        if ($request->filled('category')) {
            $q->where('product_category', (string) $request->query('category'));
        }

        match ($request->query('sort')) {
            'clicks' => $q->orderByDesc('click_count'),
            'conversions' => $q->orderByDesc('conversions_count'),
            'commission' => $q->orderByDesc('approved_commission'),
            default => $q->latest('id'),
        };

        return view('admin.affiliate.index', [
            'links' => $q->paginate(20)->withQueryString(),
            'partners' => AffiliatePartner::query()->orderBy('company_name')->get(),
            'campaigns' => AffiliateCampaign::query()->orderBy('name')->get(),
            'posts' => Post::query()->with('translations')->latest('id')->limit(100)->get(),
            'categories' => AffiliateLink::query()->whereNotNull('product_category')->distinct()->pluck('product_category'),
        ]);
    }

    public function create(): View
    {
        $this->authorizeAffiliate();

        return view('admin.affiliate.create', [
            'partners' => AffiliatePartner::query()->orderBy('company_name')->get(),
            'campaigns' => AffiliateCampaign::query()->orderBy('name')->get(),
            'posts' => Post::query()->with('translations')->latest('id')->limit(100)->get(),
        ]);
    }

    public function edit(AffiliateLink $link): View
    {
        $this->authorizeAffiliate();

        return view('admin.affiliate.edit', [
            'link' => $link,
            'partners' => AffiliatePartner::query()->orderBy('company_name')->get(),
            'campaigns' => AffiliateCampaign::query()->orderBy('name')->get(),
            'posts' => Post::query()->with('translations')->latest('id')->limit(100)->get(),
        ]);
    }

    public function toggle(AffiliateLink $link): RedirectResponse
    {
        $this->authorizeAffiliate();

        $link->update(['is_active' => ! $link->is_active]);
        $state = $link->is_active ? 'activated' : 'deactivated';
        AffiliateAuditLog::record('link.toggled', "Link /go/{$link->code} {$state}", $link);

        return back()->with('status', "Link /go/{$link->code} {$state}.");
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAffiliate();

        $validated = $request->validate([
            'affiliate_partner_id' => ['nullable', 'exists:affiliate_partners,id'],
            'affiliate_campaign_id' => ['nullable', 'exists:affiliate_campaigns,id'],
            'post_id' => ['nullable', 'exists:posts,id'],
            'code' => ['required', 'string', 'max:80', 'alpha_dash', 'unique:affiliate_links,code'],
            'title' => ['required', 'string', 'max:200'],
            'destination_url' => ['required', 'url:http,https', 'max:1000'],
            'product_name' => ['nullable', 'string', 'max:200'],
            'product_image' => ['nullable', 'string', 'max:500'],
            'product_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'product_price' => ['nullable', 'numeric', 'min:0'],
            'product_category' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        if ($request->hasFile('product_image_file')) {
            $path = MediaManager::storeOptimizedImage($request->file('product_image_file'), 'affiliate', 800, 78);
            $validated['product_image'] = asset('storage/'.$path);
        }
        unset($validated['product_image_file']);

        $validated['is_active'] = $request->boolean('is_active', true);
        $link = AffiliateLink::query()->create($validated);
        AffiliateAuditLog::record('link.created', "Created affiliate link /go/{$link->code}", $link);

        return redirect()->route('admin.affiliate.index')->with('status', "Affiliate link /go/{$link->code} created.");
    }

    public function update(Request $request, AffiliateLink $link): RedirectResponse
    {
        $this->authorizeAffiliate();

        $validated = $request->validate([
            'affiliate_partner_id' => ['nullable', 'exists:affiliate_partners,id'],
            'affiliate_campaign_id' => ['nullable', 'exists:affiliate_campaigns,id'],
            'post_id' => ['nullable', 'exists:posts,id'],
            'title' => ['required', 'string', 'max:200'],
            'destination_url' => ['required', 'url:http,https', 'max:1000'],
            'product_name' => ['nullable', 'string', 'max:200'],
            'product_image' => ['nullable', 'string', 'max:500'],
            'product_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'product_price' => ['nullable', 'numeric', 'min:0'],
            'product_category' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        if ($request->hasFile('product_image_file')) {
            $path = MediaManager::storeOptimizedImage($request->file('product_image_file'), 'affiliate', 800, 78);
            $validated['product_image'] = asset('storage/'.$path);
        }
        unset($validated['product_image_file']);

        $validated['is_active'] = $request->boolean('is_active');
        $link->update($validated);
        AffiliateAuditLog::record('link.updated', "Updated affiliate link /go/{$link->code}", $link);

        return back()->with('status', "Affiliate link /go/{$link->code} updated (short URL preserved).");
    }

    public function bulk(Request $request): RedirectResponse
    {
        $this->authorizeAffiliate();

        $validated = $request->validate([
            'action' => ['required', 'in:activate,deactivate,delete'],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:affiliate_links,id'],
        ]);

        $q = AffiliateLink::query()->whereIn('id', $validated['ids']);
        $count = count($validated['ids']);

        match ($validated['action']) {
            'activate' => $q->update(['is_active' => true]),
            'deactivate' => $q->update(['is_active' => false]),
            'delete' => $q->delete(),
        };

        AffiliateAuditLog::record('link.bulk', "Bulk {$validated['action']} on {$count} links", null, $validated);

        return back()->with('status', "Bulk action applied to {$count} link(s).");
    }

    public function show(AffiliateLink $link): View
    {
        $this->authorizeAffiliate();

        $link->load(['partner', 'campaign', 'post.translations']);

        $totalConversions = $link->conversions()->count();
        $convRate = $link->click_count > 0 ? round(($totalConversions / $link->click_count) * 100, 2) : 0.0;

        $summary = [
            'conversions' => $totalConversions,
            'conversion_rate' => $convRate,
            'order_value' => (float) $link->conversions()->sum('order_amount'),
            'pending' => (float) $link->conversions()->where('status', 'pending')->sum('commission_amount'),
            'approved' => (float) $link->conversions()->where('status', 'approved')->sum('commission_amount'),
        ];

        $daily = $link->clicks()
            ->selectRaw('DATE(clicked_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->orderByDesc('day')
            ->limit(14)
            ->get()
            ->reverse()
            ->values();

        $devices = $link->clicks()
            ->selectRaw('COALESCE(device_type, "unknown") as device, COUNT(*) as total')
            ->groupBy('device')
            ->get();

        $recentClicks = $link->clicks()->with('post.translations')->latest('clicked_at')->limit(30)->get();

        return view('admin.affiliate.show', [
            'link' => $link,
            'summary' => $summary,
            'daily' => $daily,
            'maxDaily' => max(1, (int) ($daily->max('total') ?? 0)),
            'devices' => $devices,
            'recentClicks' => $recentClicks,
        ]);
    }

    public function destroy(AffiliateLink $link): RedirectResponse
    {
        $this->authorizeAffiliate();
        $code = $link->code;
        $link->delete();
        AffiliateAuditLog::record('link.deleted', "Deleted affiliate link /go/{$code}");

        return redirect()->route('admin.affiliate.index')->with('status', 'Affiliate link deleted.');
    }

    // ------------------------------------------------------------------
    // Click Analytics & Export
    // ------------------------------------------------------------------
    public function clicks(Request $request): View
    {
        $this->authorizeAffiliate();
        [$range, $from, $to] = $this->parseRange($request);

        $q = AffiliateClick::query()->with(['link', 'partner', 'post.translations']);
        if ($from && $to) {
            $q->whereBetween('clicked_at', [$from, $to]);
        }
        if ($request->filled('partner_id')) {
            $q->where('affiliate_partner_id', (int) $request->query('partner_id'));
        }
        if ($request->filled('link_id')) {
            $q->where('affiliate_link_id', (int) $request->query('link_id'));
        }

        return view('admin.affiliate.clicks', [
            'clicks' => $q->latest('clicked_at')->paginate(30)->withQueryString(),
            'partners' => AffiliatePartner::query()->orderBy('company_name')->get(),
            'links' => AffiliateLink::query()->orderBy('title')->get(),
            'range' => $range,
        ]);
    }

    public function exportClicks(Request $request): StreamedResponse
    {
        $this->authorizeAffiliate();
        [$range, $from, $to] = $this->parseRange($request);

        $q = AffiliateClick::query()->with(['link', 'partner'])->latest('clicked_at');
        if ($from && $to) {
            $q->whereBetween('clicked_at', [$from, $to]);
        }

        return response()->streamDownload(function () use ($q): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Date', 'Link Code', 'Partner', 'Unique', 'Device', 'Browser', 'OS', 'Country', 'UTM Source', 'UTM Campaign', 'Referrer']);
            $q->chunk(200, function ($rows) use ($out): void {
                foreach ($rows as $r) {
                    fputcsv($out, \App\Support\CsvSanitizer::row([
                        $r->clicked_at?->toDateTimeString(),
                        $r->link?->code,
                        $r->partner?->company_name,
                        $r->is_unique ? 'Yes' : 'No',
                        $r->device_type,
                        $r->browser,
                        $r->os,
                        $r->country,
                        $r->utm_source,
                        $r->utm_campaign,
                        $r->referrer_url,
                    ]));
                }
            });
            fclose($out);
        }, 'affiliate-clicks-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    // ------------------------------------------------------------------
    // Conversions & Commissions
    // ------------------------------------------------------------------
    public function conversions(Request $request): View
    {
        $this->authorizeAffiliate();

        $q = AffiliateConversion::query()->with(['partner', 'link']);
        if ($request->filled('status')) {
            $q->where('status', (string) $request->query('status'));
        }
        if ($request->filled('partner_id')) {
            $q->where('affiliate_partner_id', (int) $request->query('partner_id'));
        }

        $totals = [
            'pending' => (float) AffiliateConversion::query()->where('status', 'pending')->sum('commission_amount'),
            'approved' => (float) AffiliateConversion::query()->where('status', 'approved')->sum('commission_amount'),
            'rejected' => (float) AffiliateConversion::query()->whereIn('status', ['rejected', 'cancelled', 'reversed'])->sum('commission_amount'),
            'order_value' => (float) AffiliateConversion::query()->where('status', 'approved')->sum('order_amount'),
        ];

        return view('admin.affiliate.conversions', [
            'conversions' => $q->latest('transaction_date')->paginate(25)->withQueryString(),
            'partners' => AffiliatePartner::query()->orderBy('company_name')->get(),
            'links' => AffiliateLink::query()->orderBy('title')->get(),
            'totals' => $totals,
        ]);
    }

    public function storeConversion(Request $request): RedirectResponse
    {
        $this->authorizeAffiliate();

        $data = $request->validate([
            'affiliate_partner_id' => ['nullable', 'exists:affiliate_partners,id'],
            'affiliate_link_id' => ['nullable', 'exists:affiliate_links,id'],
            'transaction_ref' => ['required', 'string', 'max:160', 'unique:affiliate_conversions,transaction_ref'],
            'product_name' => ['nullable', 'string', 'max:200'],
            'order_amount' => ['required', 'numeric', 'min:0'],
            'commission_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'commission_amount' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'max:10'],
            'status' => ['required', 'in:pending,approved,rejected,cancelled,reversed'],
            'transaction_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $data['source'] = 'manual';
        $data['approved_at'] = $data['status'] === 'approved' ? now() : null;

        $conv = AffiliateConversion::query()->create($data);
        AffiliateAuditLog::record('conversion.created', "Recorded conversion {$conv->transaction_ref}", $conv);

        return back()->with('status', 'Conversion recorded.');
    }

    public function updateConversionStatus(Request $request, AffiliateConversion $conversion): RedirectResponse
    {
        $this->authorizeAffiliate();

        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected,cancelled,reversed'],
        ]);

        $old = $conversion->status;
        $conversion->update([
            'status' => $validated['status'],
            'approved_at' => $validated['status'] === 'approved' ? ($conversion->approved_at ?? now()) : null,
        ]);

        AffiliateAuditLog::record('conversion.status', "Changed {$conversion->transaction_ref}: {$old} → {$validated['status']}", $conversion);

        return back()->with('status', 'Conversion status updated.');
    }

    public function importConversions(Request $request): RedirectResponse
    {
        $this->authorizeAffiliate();

        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
            'affiliate_partner_id' => ['nullable', 'exists:affiliate_partners,id'],
        ]);

        $partnerId = $request->filled('affiliate_partner_id') ? (int) $request->input('affiliate_partner_id') : null;
        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        $header = fgetcsv($handle);
        if (! $header) {
            fclose($handle);
            return back()->withErrors(['csv_file' => 'CSV file is empty.']);
        }

        $imported = 0;
        $skipped = 0;
        $cols = array_map(fn ($c) => strtolower(trim((string) $c)), $header);

        DB::transaction(function () use ($handle, $cols, $partnerId, &$imported, &$skipped): void {
            while (($row = fgetcsv($handle)) !== false) {
                $row = array_slice(array_pad($row, count($cols), null), 0, count($cols));
                $assoc = array_combine($cols, $row);
                $ref = trim((string) ($assoc['transaction_ref'] ?? $assoc['order_id'] ?? ''));
                if ($ref === '' || AffiliateConversion::query()->where('transaction_ref', $ref)->exists()) {
                    $skipped++;
                    continue;
                }

                $status = strtolower(trim((string) ($assoc['status'] ?? 'pending')));
                if (! array_key_exists($status, AffiliateConversion::STATUSES)) {
                    $status = 'pending';
                }

                $txDate = now();
                if (! empty($assoc['transaction_date'])) {
                    try {
                        $txDate = Carbon::parse($assoc['transaction_date']);
                    } catch (\Throwable) {
                        $txDate = now();
                    }
                }

                AffiliateConversion::query()->create([
                    'affiliate_partner_id' => $partnerId,
                    'transaction_ref' => $ref,
                    'product_name' => $assoc['product_name'] ?? null,
                    'order_amount' => (float) ($assoc['order_amount'] ?? 0),
                    'commission_amount' => (float) ($assoc['commission_amount'] ?? 0),
                    'currency' => strtoupper(trim((string) ($assoc['currency'] ?? 'INR')) ?: 'INR'),
                    'status' => $status,
                    'source' => 'csv',
                    'transaction_date' => $txDate,
                    'approved_at' => $status === 'approved' ? now() : null,
                ]);
                $imported++;
            }
        });

        fclose($handle);
        AffiliateAuditLog::record('conversion.import', "Imported {$imported} conversions ({$skipped} skipped)");

        return back()->with('status', "CSV import complete: {$imported} added, {$skipped} duplicate/empty rows skipped.");
    }

    // ------------------------------------------------------------------
    // Payouts
    // ------------------------------------------------------------------
    public function payouts(): View
    {
        $this->authorizeAffiliate();

        return view('admin.affiliate.payouts', [
            'payouts' => AffiliatePayout::query()->with('partner')->latest('paid_at')->paginate(25),
            'partners' => AffiliatePartner::query()->orderBy('company_name')->get(),
            'totalPaid' => (float) AffiliatePayout::query()->where('status', 'paid')->sum('amount'),
        ]);
    }

    public function storePayout(Request $request): RedirectResponse
    {
        $this->authorizeAffiliate();

        $data = $request->validate([
            'affiliate_partner_id' => ['required', 'exists:affiliate_partners,id'],
            'payout_ref' => ['nullable', 'string', 'max:120'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'currency' => ['required', 'string', 'max:10'],
            'paid_at' => ['nullable', 'date'],
            'payment_method' => ['nullable', 'string', 'max:80'],
            'transaction_id' => ['nullable', 'string', 'max:160'],
            'status' => ['required', 'in:pending,processing,paid,failed'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $payout = AffiliatePayout::query()->create($data);
        AffiliateAuditLog::record('payout.created', "Recorded payout {$payout->amount} {$payout->currency}", $payout);

        return back()->with('status', 'Payout record saved.');
    }

    public function destroyPayout(AffiliatePayout $payout): RedirectResponse
    {
        $this->authorizeAffiliate();
        $payout->delete();
        AffiliateAuditLog::record('payout.deleted', "Deleted payout #{$payout->id}");

        return back()->with('status', 'Payout deleted.');
    }

    public function exportPayouts(): StreamedResponse
    {
        $this->authorizeAffiliate();

        return response()->streamDownload(function (): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Date', 'Partner', 'Payout Ref', 'Amount', 'Currency', 'Method', 'Transaction ID', 'Status']);
            AffiliatePayout::query()->with('partner')->latest('paid_at')->chunk(200, function ($rows) use ($out): void {
                foreach ($rows as $r) {
                    fputcsv($out, \App\Support\CsvSanitizer::row([
                        $r->paid_at?->toDateString(),
                        $r->partner?->company_name,
                        $r->payout_ref,
                        $r->amount,
                        $r->currency,
                        $r->payment_method,
                        $r->transaction_id,
                        $r->status,
                    ]));
                }
            });
            fclose($out);
        }, 'affiliate-payouts-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    // ------------------------------------------------------------------
    // Campaigns
    // ------------------------------------------------------------------
    public function campaigns(): View
    {
        $this->authorizeAffiliate();

        return view('admin.affiliate.campaigns', [
            'campaigns' => AffiliateCampaign::query()->with('partner')->withCount('links')->latest('id')->paginate(25),
            'partners' => AffiliatePartner::query()->orderBy('company_name')->get(),
        ]);
    }

    public function storeCampaign(Request $request): RedirectResponse
    {
        $this->authorizeAffiliate();

        $data = $request->validate([
            'affiliate_partner_id' => ['nullable', 'exists:affiliate_partners,id'],
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:120', 'unique:affiliate_campaigns,slug'],
            'description' => ['nullable', 'string', 'max:1000'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
            'status' => ['required', 'in:active,paused,ended'],
        ]);

        $data['slug'] = ! empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']).'-'.Str::random(4);
        $campaign = AffiliateCampaign::query()->create($data);
        AffiliateAuditLog::record('campaign.created', "Created campaign {$campaign->name}", $campaign);

        return back()->with('status', 'Campaign created.');
    }

    public function destroyCampaign(AffiliateCampaign $campaign): RedirectResponse
    {
        $this->authorizeAffiliate();
        $campaign->delete();

        return back()->with('status', 'Campaign deleted.');
    }

    // ------------------------------------------------------------------
    // Settings (Affiliate Disclosure)
    // ------------------------------------------------------------------
    public function settings(): View
    {
        $this->authorizeAffiliate();

        return view('admin.affiliate.settings', [
            'disclosure' => Setting::value(
                'affiliate_disclosure_text',
                'This article may contain affiliate links. If you purchase through these links, GyanOrbit may earn a commission at no additional cost to you.'
            ),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $this->authorizeAffiliate();

        $validated = $request->validate([
            'affiliate_disclosure_text' => ['required', 'string', 'max:1000'],
        ]);

        Setting::query()->updateOrCreate(
            ['key' => 'affiliate_disclosure_text'],
            ['value' => trim($validated['affiliate_disclosure_text']), 'group' => 'general']
        );
        Cache::forget(Setting::CACHE_KEY);
        AffiliateAuditLog::record('settings.updated', 'Updated affiliate disclosure text');

        return back()->with('status', 'Affiliate disclosure saved.');
    }
}
