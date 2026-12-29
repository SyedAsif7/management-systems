<?php

namespace App\Services;

use App\Models\CoinTransaction;
use App\Models\Setting;
use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CoinService
{
    /**
     * Award coins to a user
     */
    public static function awardCoins(User $user, int $amount, string $source, ?string $description = null): ?CoinTransaction
    {
        // Coins system is dedicated exclusively to Talib-ul-Ilm (Students)
        if ($user->user_type !== 'student') {
            return null;
        }

        return DB::transaction(function () use ($user, $amount, $source, $description) {
            $user->increment('coins_balance', $amount);

            return CoinTransaction::create([
                'user_id' => $user->id,
                'amount' => $amount,
                'type' => 'earn',
                'source' => $source,
                'description' => $description ?: "Earned {$amount} Taqwa Coins via " . ucwords(str_replace('_', ' ', $source)),
            ]);
        });
    }

    /**
     * Redeem coins from a user
     */
    public static function redeemCoins(User $user, int $amount, string $source, ?string $description = null): ?CoinTransaction
    {
        if ($user->coins_balance < $amount || $amount <= 0) {
            return null;
        }

        return DB::transaction(function () use ($user, $amount, $source, $description) {
            $user->decrement('coins_balance', $amount);

            return CoinTransaction::create([
                'user_id' => $user->id,
                'amount' => $amount,
                'type' => 'redeem',
                'source' => $source,
                'description' => $description ?: "Redeemed {$amount} Taqwa Coins for " . ucwords(str_replace('_', ' ', $source)),
            ]);
        });
    }

    /**
     * Admin manual adjustment: award, deduct, or set coins directly
     */
    public static function adminAdjust(User $targetUser, int $amount, string $action, string $taskReason, ?User $admin = null): CoinTransaction
    {
        return DB::transaction(function () use ($targetUser, $amount, $action, $taskReason, $admin) {
            $adminName = $admin ? $admin->name : 'Administrator';
            $oldBalance = $targetUser->coins_balance;

            if ($action === 'set') {
                $diff = $amount - $oldBalance;
                $targetUser->coins_balance = max(0, $amount);
                $targetUser->save();

                $type = $diff >= 0 ? 'earn' : 'redeem';
                return CoinTransaction::create([
                    'user_id' => $targetUser->id,
                    'amount' => abs($diff),
                    'type' => $type,
                    'source' => 'admin_set_balance',
                    'description' => "Balance set to {$amount} Coins by {$adminName}. Reason: {$taskReason}",
                ]);
            } elseif ($action === 'deduct') {
                $actualDeduct = min($targetUser->coins_balance, $amount);
                $targetUser->decrement('coins_balance', $actualDeduct);

                return CoinTransaction::create([
                    'user_id' => $targetUser->id,
                    'amount' => $actualDeduct,
                    'type' => 'redeem',
                    'source' => 'admin_deduction',
                    'description' => "Deducted {$actualDeduct} Coins by {$adminName}. Reason: {$taskReason}",
                ]);
            } else { // award
                $targetUser->increment('coins_balance', $amount);

                return CoinTransaction::create([
                    'user_id' => $targetUser->id,
                    'amount' => $amount,
                    'type' => 'earn',
                    'source' => 'admin_task_grant',
                    'description' => "Awarded {$amount} Coins by {$adminName} for: {$taskReason}",
                ]);
            }
        });
    }

    /**
     * Get live coin balance
     */
    public static function getBalance(User $user): int
    {
        return (int) ($user->coins_balance ?? 0);
    }

    /**
     * Calculate discount: 10 Coins = ₹1 discount, up to 20% of course price
     */
    public static function calculateDiscount(int $availableCoins, float $coursePrice): array
    {
        if ($coursePrice <= 0 || $availableCoins <= 0) {
            return [
                'discount_amount' => 0.0,
                'coins_used' => 0,
                'final_price' => $coursePrice,
                'max_discount' => 0.0,
            ];
        }

        $maxDiscount = round($coursePrice * 0.20, 2); // Max 20% discount
        $maxCoinsAllowed = (int) ($maxDiscount * 10);
        $coinsToUse = min($availableCoins, $maxCoinsAllowed);
        $discountAmount = round($coinsToUse / 10, 2);
        $finalPrice = max(0.0, round($coursePrice - $discountAmount, 2));

        return [
            'discount_amount' => $discountAmount,
            'coins_used' => $coinsToUse,
            'final_price' => $finalPrice,
            'max_discount' => $maxDiscount,
        ];
    }

    /**
     * Get Leaderboard Rankings (Students only)
     */
    public static function getLeaderboard(string $roleFilter = 'student', int $limit = 50)
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'coins_balance')) {
                return collect();
            }

            // Leaderboard is dedicated strictly to students
            $query = User::select('id', 'name', 'username', 'email', 'user_type', 'photo', 'coins_balance')
                ->where('user_type', 'student')
                ->where('coins_balance', '>=', 0);

            return $query->orderByDesc('coins_balance')
                ->orderBy('name', 'asc')
                ->take($limit)
                ->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }

    /**
     * Get user's rank within their role or overall
     */
    public static function getUserRank(User $user, string $roleFilter = 'student'): int
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'coins_balance') || $user->user_type !== 'student') {
                return 1;
            }

            $coins = $user->coins_balance ?? 0;
            $query = User::where('user_type', 'student')
                ->where('coins_balance', '>', $coins);

            return $query->count() + 1;
        } catch (\Throwable $e) {
            return 1;
        }
    }

    /**
     * Calculate User Tier Title and Badge based on Taqwa Coins
     */
    public static function getUserTier(int $balance): array
    {
        if ($balance >= 1000) {
            return [
                'name' => 'Sabiq bil Khayrat',
                'arabic' => 'السابق بالخيرات',
                'title' => 'Foremost in Good Deeds',
                'badge_color' => '#C9A35A',
                'rank_level' => 'Diamond Elite',
                'icon' => '👑',
            ];
        } elseif ($balance >= 500) {
            return [
                'name' => 'Mujtahid',
                'arabic' => 'المجتهد',
                'title' => 'Striving Scholar',
                'badge_color' => '#0B5742',
                'rank_level' => 'Platinum Scholar',
                'icon' => '🌟',
            ];
        } elseif ($balance >= 200) {
            return [
                'name' => 'Mukhlis',
                'arabic' => 'المخلص',
                'title' => 'Sincere Seeker',
                'badge_color' => '#1F7A3F',
                'rank_level' => 'Gold Seeker',
                'icon' => '✨',
            ];
        } else {
            return [
                'name' => 'Salik',
                'arabic' => 'السالك',
                'title' => 'Steadfast Seeker',
                'badge_color' => '#5F7369',
                'rank_level' => 'Seeker',
                'icon' => '🌱',
            ];
        }
    }

    /**
     * Get Administrative KPI Overview
     */
    public static function getAdminOverview(): array
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('coin_transactions') || !\Illuminate\Support\Facades\Schema::hasColumn('users', 'coins_balance')) {
                return [
                    'total_circulation' => 0,
                    'student_coins' => 0,
                    'teacher_coins' => 0,
                    'top_student' => null,
                    'top_teacher' => null,
                    'total_earned' => 0,
                    'total_redeemed' => 0,
                    'transactions_count' => 0,
                ];
            }

            $totalCoinsInCirculation = User::where('user_type', 'student')->sum('coins_balance');
            $studentCoins = $totalCoinsInCirculation;
            $teacherCoins = 0;

            $topStudent = User::where('user_type', 'student')->orderByDesc('coins_balance')->first();
            $topTeacher = null;

            $totalEarned = CoinTransaction::where('type', 'earn')->sum('amount');
            $totalRedeemed = CoinTransaction::where('type', 'redeem')->sum('amount');
            $totalTransactionsCount = CoinTransaction::count();

            return [
                'total_circulation' => $totalCoinsInCirculation,
                'student_coins' => $studentCoins,
                'teacher_coins' => $teacherCoins,
                'top_student' => $topStudent,
                'top_teacher' => $topTeacher,
                'total_earned' => $totalEarned,
                'total_redeemed' => $totalRedeemed,
                'transactions_count' => $totalTransactionsCount,
            ];
        } catch (\Throwable $e) {
            return [
                'total_circulation' => 0,
                'student_coins' => 0,
                'teacher_coins' => 0,
                'top_student' => null,
                'top_teacher' => null,
                'total_earned' => 0,
                'total_redeemed' => 0,
                'transactions_count' => 0,
            ];
        }
    }

    /**
     * Award coins once per student per live class session when attending while live.
     */
    public static function awardLiveClassAttendance(User $user, ?int $sessionId, ?string $roomId, string $classTitle = 'Live Class'): int
    {
        if ($user->user_type !== 'student') {
            return 0;
        }

        try {
            if (!Schema::hasTable('coin_transactions') || !Schema::hasColumn('users', 'coins_balance')) {
                return 0;
            }

            $reward = self::getTaskRules()['task_coin_student_halqa'] ?? 2;
            if ($reward <= 0) {
                return 0;
            }

            $sourceKey = $sessionId
                ? 'live_class_' . $sessionId
                : 'live_room_' . ($roomId ?: 'session') . '_' . date('Y-m-d');

            return DB::transaction(function () use ($user, $reward, $sourceKey, $classTitle) {
                $alreadyAwarded = CoinTransaction::where('user_id', $user->id)
                    ->where('source', $sourceKey)
                    ->exists();

                if ($alreadyAwarded) {
                    return 0;
                }

                $user->increment('coins_balance', $reward);

                CoinTransaction::create([
                    'user_id' => $user->id,
                    'amount' => $reward,
                    'type' => 'earn',
                    'source' => $sourceKey,
                    'description' => "Earned {$reward} Taqwa Coins for attending live class: {$classTitle}",
                ]);

                return $reward;
            });
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /**
     * Default Task Reward Rules (Student-focused)
     */
    public static function getTaskRules(): array
    {
        return [
            'task_coin_daily_streak' => 0,
            'task_coin_student_halqa' => self::readNumericRule('task_coin_student_halqa', 2),
            'task_coin_hifz_milestone' => self::readNumericRule('task_coin_hifz_milestone', 50),
            'task_coin_zikr_century' => self::readNumericRule('task_coin_zikr_century', 10),
            'task_coin_exam_excellence' => self::readNumericRule('task_coin_exam_excellence', 100),
            'task_coin_volunteer_task' => self::readNumericRule('task_coin_volunteer_task', 50),
        ];
    }

    private static function readNumericRule(string $type, int $default): int
    {
        try {
            if (!Schema::hasTable('settings')) {
                return $default;
            }

            $raw = Setting::where('type', $type)->value('description');

            return ($raw !== null && $raw !== '' && is_numeric($raw))
                ? max(0, (int) $raw)
                : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    /**
     * Update Task Reward Rules in settings table
     */
    public static function saveTaskRules(array $rules): void
    {
        foreach ($rules as $key => $val) {
            Setting::updateOrCreate(['type' => $key], ['description' => (string) $val]);
        }
    }
}

