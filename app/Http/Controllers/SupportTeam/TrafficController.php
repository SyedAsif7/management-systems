<?php

namespace App\Http\Controllers\SupportTeam;

use App\Helpers\Qs;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\SiteVisit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrafficController extends Controller
{
    public function __construct()
    {
        $this->middleware('teamSA');
    }

    public function index(Request $request)
    {
        $range = $request->query('range', '7d');
        $daysMap = [
            'today' => 1,
            '7d'    => 7,
            '30d'   => 30,
            '90d'   => 90,
        ];
        if (!array_key_exists($range, $daysMap)) {
            $range = '7d';
        }
        $days = $daysMap[$range];

        $endDate = Carbon::today();
        $startDate = (clone $endDate)->subDays($days - 1);
        $todayStr = $endDate->toDateString();

        $tableReady = Qs::hasTable('site_visits');
        $gaId = trim((string) (Qs::getSetting('ga4_measurement_id') ?: env('GA4_MEASUREMENT_ID', '')));

        $summary = [
            'total_views'     => 0,
            'unique_visitors' => 0,
            'today_views'     => 0,
            'today_visitors'  => 0,
            'guest_views'     => 0,
            'member_views'    => 0,
        ];
        $dailySeries = [];
        $topPages = collect();
        $topReferrers = collect();
        $devices = collect();
        $browsers = collect();
        $countries = collect();
        $recentVisits = collect();

        // Pre-populate continuous date range buckets so charts always align cleanly
        $dailyMap = [];
        for ($i = 0; $i < $days; $i++) {
            $d = (clone $startDate)->addDays($i);
            $key = $d->toDateString();
            $dailyMap[$key] = [
                'date'     => $key,
                'label'    => $d->format($days <= 14 ? 'd M' : 'd M'),
                'views'    => 0,
                'visitors' => 0,
            ];
        }

        if ($tableReady) {
            $baseQuery = SiteVisit::whereBetween('visit_date', [$startDate->toDateString(), $todayStr]);

            $summary['total_views'] = (clone $baseQuery)->count();
            $summary['unique_visitors'] = (int) (clone $baseQuery)->distinct()->count('visitor_hash');
            $summary['guest_views'] = (clone $baseQuery)->where('user_role', 'guest')->count();
            $summary['member_views'] = max(0, $summary['total_views'] - $summary['guest_views']);

            $todayQuery = SiteVisit::where('visit_date', $todayStr);
            $summary['today_views'] = (clone $todayQuery)->count();
            $summary['today_visitors'] = (int) (clone $todayQuery)->distinct()->count('visitor_hash');

            $dailyRows = (clone $baseQuery)
                ->select('visit_date', DB::raw('COUNT(*) as views'), DB::raw('COUNT(DISTINCT visitor_hash) as visitors'))
                ->groupBy('visit_date')
                ->orderBy('visit_date', 'asc')
                ->get();

            foreach ($dailyRows as $row) {
                $dateKey = Carbon::parse($row->visit_date)->toDateString();
                if (isset($dailyMap[$dateKey])) {
                    $dailyMap[$dateKey]['views'] = (int) $row->views;
                    $dailyMap[$dateKey]['visitors'] = (int) $row->visitors;
                }
            }

            $topPages = (clone $baseQuery)
                ->select('path', DB::raw('COUNT(*) as views'), DB::raw('COUNT(DISTINCT visitor_hash) as visitors'))
                ->groupBy('path')
                ->orderByDesc('views')
                ->limit(10)
                ->get();

            $topReferrers = (clone $baseQuery)
                ->select('referer_host', DB::raw('COUNT(*) as views'), DB::raw('COUNT(DISTINCT visitor_hash) as visitors'))
                ->groupBy('referer_host')
                ->orderByDesc('views')
                ->limit(8)
                ->get();

            $devices = (clone $baseQuery)
                ->select('device_type', DB::raw('COUNT(*) as views'))
                ->groupBy('device_type')
                ->orderByDesc('views')
                ->get();

            $browsers = (clone $baseQuery)
                ->select('browser', DB::raw('COUNT(*) as views'))
                ->whereNotNull('browser')
                ->groupBy('browser')
                ->orderByDesc('views')
                ->limit(6)
                ->get();

            $countries = (clone $baseQuery)
                ->select('country_code', DB::raw('COUNT(*) as views'), DB::raw('COUNT(DISTINCT visitor_hash) as visitors'))
                ->whereNotNull('country_code')
                ->where('country_code', '!=', '')
                ->groupBy('country_code')
                ->orderByDesc('views')
                ->limit(8)
                ->get();

            $recentVisits = SiteVisit::orderByDesc('id')
                ->limit(20)
                ->get();
        }

        $dailySeries = array_values($dailyMap);

        return view('pages.support_team.traffic.index', compact(
            'range',
            'days',
            'tableReady',
            'gaId',
            'summary',
            'dailySeries',
            'topPages',
            'topReferrers',
            'devices',
            'browsers',
            'countries',
            'recentVisits'
        ));
    }

    public function saveGaSettings(Request $request)
    {
        $raw = strtoupper(trim((string) $request->input('ga4_measurement_id', '')));

        if ($raw !== '' && !preg_match('/^G-[A-Z0-9]{6,16}$/', $raw)) {
            return redirect()->back()
                ->withErrors(['ga4_measurement_id' => 'Please enter a valid Google Analytics 4 Measurement ID (e.g. G-XXXXXXXXXX), or leave blank to disable.'])
                ->withInput();
        }

        Setting::updateOrCreate(
            ['type' => 'ga4_measurement_id'],
            ['description' => $raw]
        );
        Qs::clearSettingsCache();

        $msg = $raw !== ''
            ? "Google Analytics 4 ({$raw}) connected across the website."
            : 'Google Analytics 4 tracking disabled.';

        return redirect()->route('admin.traffic.index')->with('flash_success', $msg);
    }
}
