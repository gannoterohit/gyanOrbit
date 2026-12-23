<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyPageView;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('dashboard.view'), 403);

        $range = $request->query('range', '7d');
        if (! in_array($range, ['today', '7d', '30d', 'all'], true)) {
            $range = '7d';
        }

        $query = DailyPageView::query();
        if ($range === 'today') {
            $query->whereDate('date', now()->toDateString());
        } elseif ($range === '7d') {
            $query->whereDate('date', '>=', now()->subDays(6)->toDateString());
        } elseif ($range === '30d') {
            $query->whereDate('date', '>=', now()->subDays(29)->toDateString());
        }

        $totals = (clone $query)->selectRaw('
            COALESCE(SUM(views), 0) as views,
            COALESCE(SUM(device_mobile), 0) as device_mobile,
            COALESCE(SUM(device_desktop), 0) as device_desktop,
            COALESCE(SUM(ref_search), 0) as ref_search,
            COALESCE(SUM(ref_social), 0) as ref_social,
            COALESCE(SUM(ref_direct), 0) as ref_direct,
            COALESCE(SUM(ref_other), 0) as ref_other
        ')->first();

        $totalViews = (int) ($totals->views ?? 0);

        $dailyRows = (clone $query)
            ->selectRaw('date, SUM(views) as views')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $maxDaily = max(1, (int) ($dailyRows->max('views') ?? 0));

        $topPages = (clone $query)
            ->selectRaw('path, SUM(views) as views, SUM(device_mobile) as mobile_views, SUM(ref_search) as search_views')
            ->groupBy('path')
            ->orderByDesc('views')
            ->limit(15)
            ->get();

        $hasGa4 = trim((string) Setting::value('google_analytics_id', '')) !== '';

        return view('admin.analytics.index', [
            'range' => $range,
            'totalViews' => $totalViews,
            'totals' => $totals,
            'dailyRows' => $dailyRows,
            'maxDaily' => $maxDaily,
            'topPages' => $topPages,
            'hasGa4' => $hasGa4,
        ]);
    }
}
