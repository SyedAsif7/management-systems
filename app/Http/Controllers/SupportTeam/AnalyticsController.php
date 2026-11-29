<?php

namespace App\Http\Controllers\SupportTeam;

use App\Http\Controllers\Controller;
use App\Models\DigitalOrder;
use App\Models\DigitalProduct;
use App\Models\Enrollment;
use App\Models\MyClass;
use App\Models\Payment;
use App\Models\PaymentRecord;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    /**
     * Helper to resolve start & end date based on filter
     */
    protected function resolveDateRange(Request $request)
    {
        $filter = $request->query('filter', 'all_time');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        if ($startDate && $endDate) {
            return [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
                'custom'
            ];
        }

        $now = Carbon::now();
        switch ($filter) {
            case 'week':
                return [$now->copy()->subDays(7)->startOfDay(), $now->copy()->endOfDay(), 'week'];
            case 'month':
                return [$now->copy()->subDays(30)->startOfDay(), $now->copy()->endOfDay(), 'month'];
            case 'this_month':
                return [$now->copy()->startOfMonth(), $now->copy()->endOfMonth(), 'this_month'];
            case 'last_month':
                return [
                    $now->copy()->subMonth()->startOfMonth(),
                    $now->copy()->subMonth()->endOfMonth(),
                    'last_month'
                ];
            case 'all_time':
            default:
                return [Carbon::parse('2024-01-01')->startOfDay(), $now->copy()->endOfDay(), 'all_time'];
        }
    }

    /**
     * 1. SignUp User Analytics (Matching Image 6)
     */
    public function signupUsers(Request $request)
    {
        list($start, $end, $currentFilter) = $this->resolveDateRange($request);

        $query = User::whereBetween('created_at', [$start, $end]);
        $totalUsers = (clone $query)->count();

        // Generate daily data for chart
        $dailyData = (clone $query)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->pluck('count', 'date')
            ->toArray();

        // Fill in missing dates for smooth chart
        $chartLabels = [];
        $chartValues = [];
        $periodDays = $start->diffInDays($end) > 30 ? 30 : max(1, $start->diffInDays($end));
        $iterStart = $end->copy()->subDays($periodDays)->startOfDay();

        for ($date = $iterStart; $date->lte($end); $date->addDay()) {
            $formattedDate = $date->format('Y-m-d');
            $chartLabels[] = $formattedDate;
            $chartValues[] = $dailyData[$formattedDate] ?? 0;
        }

        return view('pages.support_team.analytics.signup_users', compact(
            'totalUsers',
            'chartLabels',
            'chartValues',
            'currentFilter',
            'start',
            'end'
        ));
    }

    /**
     * 2. Revenue Analytics (Matching Image 7)
     */
    public function revenue(Request $request)
    {
        list($start, $end, $currentFilter) = $this->resolveDateRange($request);

        // Revenue from Enrollments
        $enrollmentRevenue = Enrollment::whereBetween('created_at', [$start, $end])
            ->whereIn('status', ['active', 'completed', 'paid'])
            ->sum('amount_paid');

        // Revenue from Digital Orders
        $digitalRevenue = DigitalOrder::whereBetween('created_at', [$start, $end])
            ->where('payment_status', 'completed')
            ->sum('amount');

        // Revenue from Fee Payments
        $paymentRevenue = 0;
        try {
            $paymentRevenue = PaymentRecord::whereBetween('created_at', [$start, $end])->sum('amt_paid');
        } catch (\Throwable $e) {}

        $totalRevenue = (float) ($enrollmentRevenue + $digitalRevenue + $paymentRevenue);

        // Total Products (Active Courses + Digital Products)
        $totalCourses = MyClass::where('is_published', true)->count();
        $totalDigital = DigitalProduct::where('is_active', true)->count();
        $totalProducts = $totalCourses + $totalDigital;

        // Daily revenue aggregation for chart
        $dailyEnrollments = Enrollment::whereBetween('created_at', [$start, $end])
            ->whereIn('status', ['active', 'completed', 'paid'])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('sum(amount_paid) as revenue'))
            ->groupBy('date')
            ->pluck('revenue', 'date')
            ->toArray();

        $dailyDigital = DigitalOrder::whereBetween('created_at', [$start, $end])
            ->where('payment_status', 'completed')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('sum(amount) as revenue'))
            ->groupBy('date')
            ->pluck('revenue', 'date')
            ->toArray();

        $chartLabels = [];
        $chartValues = [];
        $periodDays = $start->diffInDays($end) > 30 ? 30 : max(1, $start->diffInDays($end));
        $iterStart = $end->copy()->subDays($periodDays)->startOfDay();

        for ($date = $iterStart; $date->lte($end); $date->addDay()) {
            $formattedDate = $date->format('Y-m-d');
            $chartLabels[] = $formattedDate;
            $val = ($dailyEnrollments[$formattedDate] ?? 0) + ($dailyDigital[$formattedDate] ?? 0);
            $chartValues[] = (float) $val;
        }

        return view('pages.support_team.analytics.revenue', compact(
            'totalRevenue',
            'totalProducts',
            'totalCourses',
            'totalDigital',
            'chartLabels',
            'chartValues',
            'currentFilter',
            'start',
            'end'
        ));
    }

    /**
     * 3. Digital Product Report & Analytics (Matching Image 8)
     */
    public function digitalProducts(Request $request)
    {
        list($start, $end, $currentFilter) = $this->resolveDateRange($request);

        $query = DigitalOrder::whereBetween('created_at', [$start, $end]);

        $totalOrder = (clone $query)->count();
        $totalRevenue = (float) (clone $query)->where('payment_status', 'completed')->sum('amount');
        
        $confirmedOrders = (clone $query)->whereIn('delivery_status', ['confirmed', 'delivered'])->count();
        $deliveredOrders = (clone $query)->where('delivery_status', 'delivered')->count();

        $confirmedSales = (float) (clone $query)->whereIn('delivery_status', ['confirmed', 'delivered'])->where('payment_status', 'completed')->sum('amount');
        $deliveredSales = (float) (clone $query)->where('delivery_status', 'delivered')->where('payment_status', 'completed')->sum('amount');

        // Daily chart data for Orders Report
        $dailyOrders = (clone $query)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->pluck('count', 'date')
            ->toArray();

        // Daily chart data for Sales Report
        $dailySales = (clone $query)
            ->where('payment_status', 'completed')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('sum(amount) as sales'))
            ->groupBy('date')
            ->pluck('sales', 'date')
            ->toArray();

        $chartLabels = [];
        $orderValues = [];
        $salesValues = [];

        $periodDays = $start->diffInDays($end) > 30 ? 30 : max(1, $start->diffInDays($end));
        $iterStart = $end->copy()->subDays($periodDays)->startOfDay();

        for ($date = $iterStart; $date->lte($end); $date->addDay()) {
            $formattedDate = $date->format('Y-m-d');
            $chartLabels[] = $formattedDate;
            $orderValues[] = $dailyOrders[$formattedDate] ?? 0;
            $salesValues[] = (float) ($dailySales[$formattedDate] ?? 0);
        }

        // Transactions list for the second tab
        $transactions = (clone $query)
            ->with(['user', 'product'])
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('pages.support_team.analytics.digital_products', compact(
            'totalOrder',
            'totalRevenue',
            'confirmedOrders',
            'deliveredOrders',
            'confirmedSales',
            'deliveredSales',
            'chartLabels',
            'orderValues',
            'salesValues',
            'transactions',
            'currentFilter',
            'start',
            'end'
        ));
    }

    /**
     * 4. Active Users Analytics
     */
    public function activeUsers(Request $request)
    {
        list($start, $end, $currentFilter) = $this->resolveDateRange($request);

        $totalActive = User::whereNotNull('updated_at')->count();
        $studentsActive = User::where('user_type', 'student')->count();
        $teachersActive = User::where('user_type', 'teacher')->count();

        return view('pages.support_team.analytics.active_users', compact(
            'totalActive',
            'studentsActive',
            'teachersActive',
            'currentFilter',
            'start',
            'end'
        ));
    }

    /**
     * 5. New Enrollment Analytics
     */
    public function enrollments(Request $request)
    {
        list($start, $end, $currentFilter) = $this->resolveDateRange($request);

        $query = Enrollment::whereBetween('created_at', [$start, $end]);
        $totalEnrollments = (clone $query)->count();
        $paidEnrollments = (clone $query)->where('amount_paid', '>', 0)->count();
        $freeEnrollments = (clone $query)->where('amount_paid', '<=', 0)->count();

        $dailyEnrollments = (clone $query)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->pluck('count', 'date')
            ->toArray();

        $chartLabels = [];
        $chartValues = [];
        $periodDays = $start->diffInDays($end) > 30 ? 30 : max(1, $start->diffInDays($end));
        $iterStart = $end->copy()->subDays($periodDays)->startOfDay();

        for ($date = $iterStart; $date->lte($end); $date->addDay()) {
            $formattedDate = $date->format('Y-m-d');
            $chartLabels[] = $formattedDate;
            $chartValues[] = $dailyEnrollments[$formattedDate] ?? 0;
        }

        return view('pages.support_team.analytics.enrollments', compact(
            'totalEnrollments',
            'paidEnrollments',
            'freeEnrollments',
            'chartLabels',
            'chartValues',
            'currentFilter',
            'start',
            'end'
        ));
    }

    /**
     * 6. Transaction Analytics
     */
    public function transactions(Request $request)
    {
        list($start, $end, $currentFilter) = $this->resolveDateRange($request);

        $enrollments = Enrollment::whereBetween('created_at', [$start, $end])
            ->whereNotNull('transaction_id')
            ->with(['student', 'course'])
            ->orderBy('id', 'desc')
            ->paginate(20);

        return view('pages.support_team.analytics.transactions', compact('enrollments', 'currentFilter', 'start', 'end'));
    }

    /**
     * 7. Reports Download
     */
    public function reportsDownload()
    {
        return view('pages.support_team.analytics.reports_download');
    }

    /**
     * 8. Reports Affiliate
     */
    public function affiliate()
    {
        return view('pages.support_team.analytics.affiliate');
    }
}
