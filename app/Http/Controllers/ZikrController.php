<?php

namespace App\Http\Controllers;

use App\Models\ZikrLog;
use App\Services\CoinService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class ZikrController extends Controller
{
    /**
     * Interactive Tasbeeh & Durood Participation View
     */
    public function index(Request $request)
    {
        $activeTab = $request->query('tab', 'tasbeeh');
        if (!in_array($activeTab, ['tasbeeh', 'durood'])) {
            $activeTab = 'tasbeeh';
        }

        $stats = $this->computeStats($request);

        return view('pages.storefront.zikr_durood', [
            'activeTab' => $activeTab,
            'displayGlobalTotal' => $stats['global_total'],
            'weeklyGoal' => 1000000,
            'weeklyProgress' => $stats['global_total'] > 0
                ? min(100, round(($stats['global_total'] % 1000000) / 10000, 1))
                : 0,
            'userToday' => $stats['user_today'],
            'userCoins' => Auth::check() ? CoinService::getBalance(Auth::user()) : 0,
            'tasbeehTotal' => $stats['tasbeeh_all_time'],
            'duroodToday' => $stats['durood_today'],
            'duroodMonth' => $stats['durood_month'],
            'duroodAllTime' => $stats['durood_all_time'],
        ]);
    }

    /**
     * Submit Tasbeeh tap batch or Durood Shareef entry
     */
    public function submit(Request $request)
    {
        $request->validate([
            'zikr_type' => 'required|string|max:50',
            'count' => 'required|integer|min:1|max:100000',
        ]);

        $count = (int) $request->count;
        $zikrType = $request->zikr_type;
        $user = Auth::user();
        $coinsEarned = 0;

        try {
            if (Schema::hasTable('zikr_logs')) {
                ZikrLog::create([
                    'user_id' => $user ? $user->id : null,
                    'zikr_type' => $zikrType,
                    'count' => $count,
                    'ip_address' => $request->ip(),
                    'session_id' => $request->hasSession() ? $request->session()->getId() : null,
                ]);
            }
        } catch (\Throwable $e) {
            // Non-fatal fallback
        }

        // Award Taqwa Coins for authenticated students (10 Coins per 100 count, cap 100 coins/day)
        if ($user && $user->user_type === 'student') {
            try {
                if (Schema::hasTable('coin_transactions') && Schema::hasColumn('users', 'coins_balance')) {
                    $todayTotalZikr = (int) ZikrLog::where('user_id', $user->id)
                        ->whereDate('created_at', Carbon::today())
                        ->sum('count');

                    $todayCoinsEarned = (int) \App\Models\CoinTransaction::where('user_id', $user->id)
                        ->where('source', 'zikr_completion')
                        ->whereDate('created_at', Carbon::today())
                        ->sum('amount');

                    $dailyCoinCap = 100;
                    $targetCoins = min($dailyCoinCap, (int) floor($todayTotalZikr / 10));
                    $potentialCoins = max(0, $targetCoins - $todayCoinsEarned);

                    if ($potentialCoins > 0) {
                        CoinService::awardCoins(
                            $user,
                            $potentialCoins,
                            'zikr_completion',
                            "Recited {$count}x " . ucwords(str_replace('_', ' ', $zikrType))
                        );
                        $coinsEarned = $potentialCoins;
                    }
                }
            } catch (\Throwable $e) {
                // Non-fatal fallback
            }
        }

        $stats = $this->computeStats($request);

        return response()->json([
            'success' => true,
            'added' => $count,
            'global_total' => $stats['global_total'],
            'tasbeeh_all_time' => $stats['tasbeeh_all_time'],
            'durood_today' => $stats['durood_today'],
            'durood_month' => $stats['durood_month'],
            'durood_all_time' => $stats['durood_all_time'],
            'coins_earned' => $coinsEarned,
            'coins_balance' => ($user && $user->user_type === 'student') ? ($user->fresh()->coins_balance ?? 0) : 0,
            'message' => 'SubhanAllah! Your Zikr has been recorded.',
        ]);
    }

    /**
     * Get live statistics
     */
    public function stats(Request $request)
    {
        $stats = $this->computeStats($request);

        return response()->json([
            'success' => true,
            'global_total' => $stats['global_total'],
            'tasbeeh_all_time' => $stats['tasbeeh_all_time'],
            'durood_today' => $stats['durood_today'],
            'durood_month' => $stats['durood_month'],
            'durood_all_time' => $stats['durood_all_time'],
        ]);
    }

    /**
     * Compute aggregate Zikr and Durood metrics scoped cleanly to the signed-in user or guest session
     */
    protected function computeStats(Request $request)
    {
        $defaults = [
            'global_total' => 0,
            'user_today' => 0,
            'tasbeeh_all_time' => 0,
            'durood_today' => 0,
            'durood_month' => 0,
            'durood_all_time' => 0,
        ];

        try {
            if (!Schema::hasTable('zikr_logs')) {
                return $defaults;
            }

            $globalTotal = (int) ZikrLog::sum('count');

            $scopeQuery = function () use ($request) {
                $q = ZikrLog::query();
                if (Auth::check()) {
                    $q->where('user_id', Auth::id());
                } else {
                    $sessionId = $request->hasSession() ? $request->session()->getId() : null;
                    if ($sessionId) {
                        $q->where('session_id', $sessionId);
                    } else {
                        $q->whereRaw('1 = 0');
                    }
                }
                return $q;
            };

            $now = Carbon::now();

            return [
                'global_total' => $globalTotal,
                'user_today' => (int) $scopeQuery()->whereDate('created_at', Carbon::today())->sum('count'),
                'tasbeeh_all_time' => (int) $scopeQuery()->sum('count'),
                'durood_today' => (int) $scopeQuery()
                    ->where('zikr_type', 'durood_sharif')
                    ->whereDate('created_at', Carbon::today())
                    ->sum('count'),
                'durood_month' => (int) $scopeQuery()
                    ->where('zikr_type', 'durood_sharif')
                    ->whereYear('created_at', $now->year)
                    ->whereMonth('created_at', $now->month)
                    ->sum('count'),
                'durood_all_time' => (int) $scopeQuery()
                    ->where('zikr_type', 'durood_sharif')
                    ->sum('count'),
            ];
        } catch (\Throwable $e) {
            return $defaults;
        }
    }
}
