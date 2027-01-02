<?php

namespace App\Services;

use App\Models\CouponRedemption;
use App\Models\PageView;
use App\Models\QuizSession;
use App\Models\SignupAttribution;
use App\Models\SiteVisitor;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserVideoProgress;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AnalyticsService
{
    private const FEATURE_LABELS = [
        '/' => 'Laman Utama',
        '/video' => 'Video YouTube',
        '/special' => 'Video Khas',
        '/quiz' => 'Kuiz',
        '/review' => 'Ulang Kaji',
        '/results' => 'Keputusan Kuiz',
        '/pricing' => 'Plan Harga',
        '/subscription' => 'Langganan',
        '/promo' => 'Promo / Kupon',
        '/profile' => 'Profil',
        '/login' => 'Log Masuk',
        '/register' => 'Daftar Akaun',
        '/forgot-password' => 'Lupa Kata Laluan',
        '/reset-password' => 'Set Semula Kata Laluan',
        '/auth' => 'Log Masuk Google',
    ];

    private const PRODUCT_FEATURES = [
        '/',
        '/video',
        '/special',
        '/quiz',
        '/review',
        '/results',
        '/pricing',
        '/subscription',
        '/promo',
        '/profile',
    ];

    private const AUTH_PAGES = [
        '/login',
        '/register',
        '/forgot-password',
        '/reset-password',
        '/auth',
    ];

    private ?array $adminIdsCache = null;

    private function adminUserIds(): array
    {
        if ($this->adminIdsCache === null) {
            $this->adminIdsCache = User::where('role', 'admin')
                ->pluck('id')
                ->map(fn ($id) => (string) $id)
                ->all();
        }

        return $this->adminIdsCache;
    }

    public function normalizePath(?string $path): string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return '/';
        }

        $parsed = parse_url($path, PHP_URL_PATH);
        $path = is_string($parsed) && $parsed !== '' ? $parsed : '/';
        if (strlen($path) > 1) {
            $path = rtrim($path, '/');
        }
        if ($path === '') {
            $path = '/';
        }

        foreach (['/quiz', '/review', '/results', '/video', '/special'] as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix . '/')) {
                return $prefix;
            }
        }

        if ($path === '/auth' || str_starts_with($path, '/auth/')) {
            return '/auth';
        }

        return $path;
    }

    public function featureLabel(?string $path): string
    {
        if ($path === null) {
            return 'Tidak diketahui';
        }

        $normalized = $this->normalizePath($path);

        return self::FEATURE_LABELS[$normalized] ?? $normalized;
    }

    private function cleanPagePath(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        $parsed = parse_url($path, PHP_URL_PATH);
        $clean = is_string($parsed) && $parsed !== '' ? $parsed : '/';
        if (strlen($clean) > 1) {
            $clean = rtrim($clean, '/');
        }

        return mb_substr($clean === '' ? '/' : $clean, 0, 255);
    }

    private function isAuthPath(?string $path): bool
    {
        if ($path === null || $path === '') {
            return false;
        }

        return in_array($this->normalizePath($path), self::AUTH_PAGES, true);
    }

    private function sanitizeVisitorId(?string $visitorId): ?string
    {
        if (!is_string($visitorId) || !preg_match('/^[a-zA-Z0-9_\-]{1,64}$/', $visitorId)) {
            return null;
        }

        return $visitorId;
    }

    public function linkVisitorToUser(?string $visitorId, User $user): void
    {
        $visitorId = $this->sanitizeVisitorId($visitorId);
        if (!$visitorId) {
            return;
        }

        $visitor = SiteVisitor::where('visitor_id', $visitorId)->first();
        if ($visitor && $visitor->user_id !== $user->id) {
            $visitor->update(['user_id' => $user->id]);
        }
    }

    public function recordSignup(User $user, ?string $visitorId, string $method = 'password'): void
    {
        $visitorId = $this->sanitizeVisitorId($visitorId);
        $this->linkVisitorToUser($visitorId, $user);

        if (SignupAttribution::where('user_id', $user->id)->exists()) {
            return;
        }

        $firstPage = null;
        $lastPage = null;
        $registerPage = null;
        $pagesViewed = 0;
        $firstSeenAt = null;
        $lastSeenAt = null;

        if ($visitorId) {
            $visitor = SiteVisitor::where('visitor_id', $visitorId)->first();
            $views = PageView::where('visitor_id', $visitorId)
                ->orderBy('visited_at')
                ->orderBy('id')
                ->get(['path', 'visited_at']);

            $pagesViewed = $views->count();
            $firstSeenAt = $views->first()?->visited_at ?? $visitor?->created_at;
            $lastSeenAt = $views->last()?->visited_at ?? $visitor?->last_seen_at;

            $firstRaw = $views->first()?->path ?: ($visitor?->first_page ?: $visitor?->last_page);
            $registerRaw = $views->last()?->path ?: $visitor?->last_page;

            $firstPage = $this->cleanPagePath($firstRaw);
            $registerPage = $this->cleanPagePath($registerRaw);

            $nonAuthViews = $views->filter(fn ($view) => !$this->isAuthPath($view->path));
            if ($nonAuthViews->isNotEmpty()) {
                $lastPage = $this->cleanPagePath($nonAuthViews->last()->path);
            } elseif ($visitor?->last_page && !$this->isAuthPath($visitor->last_page)) {
                $lastPage = $this->cleanPagePath($visitor->last_page);
            }
        }

        SignupAttribution::create([
            'user_id' => $user->id,
            'visitor_id' => $visitorId,
            'first_page' => $firstPage,
            'last_page' => $lastPage,
            'register_page' => $registerPage,
            'method' => $method,
            'pages_viewed' => $pagesViewed,
            'first_seen_at' => $firstSeenAt,
            'last_seen_before_signup_at' => $lastSeenAt,
        ]);
    }

    private function percentChange(float|int $current, float|int $previous): ?float
    {
        if ((float) $previous == 0.0) {
            return (float) $current == 0.0 ? 0.0 : null;
        }

        return round((((float) $current - (float) $previous) / (float) $previous) * 100, 1);
    }

    /**
     * @return array<string, array<string, bool>> date (Y-m-d) => [user_id => true]
     */
    private function activeUsersByDay(Carbon $start, Carbon $end): array
    {
        $adminIds = array_flip($this->adminUserIds());
        $byDay = [];

        $add = function ($userId, $timestamp) use (&$byDay, $adminIds): void {
            if (!$userId || !$timestamp || isset($adminIds[(string) $userId])) {
                return;
            }
            $ts = $timestamp instanceof Carbon ? $timestamp : Carbon::parse($timestamp);
            $byDay[$ts->toDateString()][(string) $userId] = true;
        };

        PageView::whereNotNull('user_id')
            ->whereBetween('visited_at', [$start, $end])
            ->get(['user_id', 'visited_at'])
            ->each(fn ($row) => $add($row->user_id, $row->visited_at));

        SiteVisitor::whereNotNull('user_id')
            ->whereBetween('last_seen_at', [$start, $end])
            ->get(['user_id', 'last_seen_at'])
            ->each(fn ($row) => $add($row->user_id, $row->last_seen_at));

        QuizSession::whereNotNull('user_id')
            ->where(function ($query) use ($start, $end) {
                $query->whereBetween('started_at', [$start, $end])
                    ->orWhere(function ($sub) use ($start, $end) {
                        $sub->whereNotNull('completed_at')->whereBetween('completed_at', [$start, $end]);
                    });
            })
            ->get(['user_id', 'started_at', 'completed_at'])
            ->each(function ($row) use ($add, $start, $end) {
                $started = $row->started_at;
                if ($started && $started->gte($start) && $started->lte($end)) {
                    $add($row->user_id, $started);
                }
                $completed = $row->completed_at;
                if ($completed && $completed->gte($start) && $completed->lte($end)) {
                    $add($row->user_id, $completed);
                }
            });

        UserVideoProgress::whereNotNull('user_id')
            ->whereNotNull('last_watched_at')
            ->whereBetween('last_watched_at', [$start, $end])
            ->get(['user_id', 'last_watched_at'])
            ->each(fn ($row) => $add($row->user_id, $row->last_watched_at));

        return $byDay;
    }

    /**
     * @param array<string, array<string, bool>> $byDay
     * @return array<string, bool>
     */
    private function userIdsInRange(array $byDay, Carbon $start, Carbon $end): array
    {
        $ids = [];
        $cursor = $start->copy()->startOfDay();
        $last = $end->copy()->startOfDay();

        while ($cursor->lte($last)) {
            foreach (($byDay[$cursor->toDateString()] ?? []) as $id => $_) {
                $ids[$id] = true;
            }
            $cursor->addDay();
        }

        return $ids;
    }

    private function monthBounds(Carbon $anyDay): array
    {
        return [
            $anyDay->copy()->startOfMonth()->startOfDay(),
            $anyDay->copy()->endOfMonth()->endOfDay(),
        ];
    }

    private function subscriptionIsActiveAt(Subscription $subscription, Carbon $moment): bool
    {
        if ($subscription->created_at && $subscription->created_at->gt($moment)) {
            return false;
        }

        if ($subscription->stripe_status === 'canceled') {
            $canceledAt = $subscription->canceled_at ?? $subscription->updated_at;
            return $canceledAt !== null && $canceledAt->gt($moment);
        }

        if ($subscription->ends_at && $subscription->ends_at->lte($moment)) {
            return false;
        }

        return true;
    }

    private function churnDate(Subscription $subscription): ?Carbon
    {
        if ($subscription->stripe_status !== 'canceled') {
            return null;
        }

        return $subscription->canceled_at ?? $subscription->updated_at ?? $subscription->created_at;
    }

    public function overview(): array
    {
        $now = now();
        $today = $now->copy()->startOfDay();
        $currentMonthStart = $now->copy()->startOfMonth()->startOfDay();
        $currentMonthEnd = $now->copy();
        $previousMonthStart = $currentMonthStart->copy()->subMonth()->startOfMonth()->startOfDay();
        $previousMonthEnd = $currentMonthStart->copy()->subMonth()->endOfMonth()->endOfDay();
        $prevPrevMonthStart = $previousMonthStart->copy()->subMonth()->startOfMonth()->startOfDay();

        $trendStart = $currentMonthStart->copy()->subMonths(11);
        $byDay = $this->activeUsersByDay($trendStart, $now);

        // Aktiviti tetamu untuk trend harian (30 hari)
        $last30Start = $today->copy()->subDays(29);
        $guestByDay = [];
        PageView::whereNull('user_id')
            ->whereBetween('visited_at', [$last30Start, $now])
            ->get(['visitor_id', 'visited_at'])
            ->each(function ($row) use (&$guestByDay) {
                $guestByDay[$row->visited_at->toDateString()][$row->visitor_id] = true;
            });
        SiteVisitor::whereNull('user_id')
            ->whereBetween('last_seen_at', [$last30Start, $now])
            ->get(['visitor_id', 'last_seen_at'])
            ->each(function ($row) use (&$guestByDay) {
                $guestByDay[$row->last_seen_at->toDateString()][$row->visitor_id] = true;
            });

        // Rolling windows
        $dauToday = count($byDay[$today->toDateString()] ?? []);
        $dauYesterday = count($byDay[$today->copy()->subDay()->toDateString()] ?? []);

        $last7Start = $today->copy()->subDays(6);
        $prev7Start = $today->copy()->subDays(13);
        $prev7End = $today->copy()->subDays(7)->endOfDay();
        $wau = count($this->userIdsInRange($byDay, $last7Start, $now));
        $wauPrev = count($this->userIdsInRange($byDay, $prev7Start, $prev7End));

        $prev30Start = $today->copy()->subDays(59);
        $prev30End = $today->copy()->subDays(30)->endOfDay();
        $mau = count($this->userIdsInRange($byDay, $last30Start, $now));
        $mauPrev = count($this->userIdsInRange($byDay, $prev30Start, $prev30End));

        // Retensi / pengguna berulang (bulan kalendar)
        $currentMonthActive = $this->userIdsInRange($byDay, $currentMonthStart, $now);
        $previousMonthActive = $this->userIdsInRange($byDay, $previousMonthStart, $previousMonthEnd);
        $prevPrevMonthActive = $this->userIdsInRange($byDay, $prevPrevMonthStart, $previousMonthStart->copy()->subDay()->endOfDay());

        $returningUsers = count(array_intersect_key($currentMonthActive, $previousMonthActive));
        $returningPrev = count(array_intersect_key($previousMonthActive, $prevPrevMonthActive));
        $prevMonthActiveCount = count($previousMonthActive);
        $prevPrevMonthActiveCount = count($prevPrevMonthActive);
        $retentionRate = $prevMonthActiveCount > 0
            ? round($returningUsers / $prevMonthActiveCount * 100, 1)
            : null;
        $prevRetentionRate = $prevPrevMonthActiveCount > 0
            ? round($returningPrev / $prevPrevMonthActiveCount * 100, 1)
            : null;

        // Pengguna & pendaftaran
        $adminIds = array_flip($this->adminUserIds());
        $usersInTrend = User::where('role', '!=', 'admin')
            ->where('created_at', '>=', $trendStart)
            ->get(['id', 'created_at']);
        $totalUsers = User::where('role', '!=', 'admin')->count();

        $countUsersBetween = function (Carbon $start, Carbon $end) use ($usersInTrend) {
            return $usersInTrend->filter(fn ($u) => $u->created_at && $u->created_at->gte($start) && $u->created_at->lte($end))->count();
        };

        $signupsCurrent = $countUsersBetween($currentMonthStart, $currentMonthEnd);
        $signupsPrev = $countUsersBetween($previousMonthStart, $previousMonthEnd);

        // Langganan
        $subscriptions = Subscription::get([
            'id',
            'user_id',
            'plan_id',
            'stripe_status',
            'auto_renew',
            'ends_at',
            'canceled_at',
            'payment_gateway',
            'is_lifetime',
            'created_at',
            'updated_at',
        ])->reject(fn ($sub) => isset($adminIds[(string) $sub->user_id]))->values();

        $activeNowSubs = $subscriptions->filter(function ($sub) use ($now) {
            return $sub->stripe_status === 'active'
                && ($sub->ends_at === null || $sub->ends_at->isFuture());
        });
        $activeSubscribers = $activeNowSubs->unique('user_id')->count();
        $activeStripe = $activeNowSubs->where('payment_gateway', 'stripe')->unique('user_id')->count();
        $activeToyyibpay = $activeNowSubs->whereIn('payment_gateway', ['toyyibpay', 'bayarcash'])->unique('user_id')->count();

        $subscriptionCreatedIn = function (Carbon $start, Carbon $end) use ($subscriptions) {
            return $subscriptions->filter(fn ($sub) => $sub->created_at && $sub->created_at->gte($start) && $sub->created_at->lte($end))->count();
        };

        $newSubsCurrent = $subscriptionCreatedIn($currentMonthStart, $currentMonthEnd);
        $newSubsPrev = $subscriptionCreatedIn($previousMonthStart, $previousMonthEnd);

        // Churn: pembatalan yang bukan sekadar penggantian langganan (upgrade/tukar plan)
        $canceledSubs = $subscriptions->filter(fn ($sub) => $sub->stripe_status === 'canceled' && $this->churnDate($sub) !== null)->values();
        $effectiveChurnedSubs = $canceledSubs->reject(function ($sub) use ($subscriptions) {
            $canceledAt = $this->churnDate($sub);
            return $subscriptions->contains(function ($other) use ($sub, $canceledAt) {
                if ($other->id === $sub->id || $other->user_id !== $sub->user_id || !$other->created_at) {
                    return false;
                }
                $created = $other->created_at;
                return $created->gte($canceledAt->copy()->subMinutes(5))
                    && $created->lte($canceledAt->copy()->addMinutes(5));
            });
        });

        $churnIn = function (Carbon $start, Carbon $end) use ($effectiveChurnedSubs) {
            return $effectiveChurnedSubs->filter(function ($sub) use ($start, $end) {
                $date = $this->churnDate($sub);
                return $date && $date->gte($start) && $date->lte($end);
            })->count();
        };

        $churnCurrent = $churnIn($currentMonthStart, $currentMonthEnd);
        $churnPrev = $churnIn($previousMonthStart, $previousMonthEnd);
        $activeAtMonthStart = $subscriptions->filter(fn ($sub) => $this->subscriptionIsActiveAt($sub, $currentMonthStart))->unique('user_id')->count();
        $activeAtPrevMonthStart = $subscriptions->filter(fn ($sub) => $this->subscriptionIsActiveAt($sub, $previousMonthStart))->unique('user_id')->count();
        $churnRate = $activeAtMonthStart > 0 ? round($churnCurrent / $activeAtMonthStart * 100, 1) : null;
        $churnRatePrev = $activeAtPrevMonthStart > 0 ? round($churnPrev / $activeAtPrevMonthStart * 100, 1) : null;

        // Transaksi & pelanggan berbayar
        $firstPayments = Transaction::where('status', 'paid')
            ->whereNotNull('paid_at')
            ->selectRaw('user_id, MIN(paid_at) as first_paid_at')
            ->groupBy('user_id')
            ->get()
            ->reject(fn ($row) => isset($adminIds[(string) $row->user_id]));

        $firstPaymentsCurrent = $firstPayments->filter(function ($row) use ($currentMonthStart, $currentMonthEnd) {
            $paidAt = Carbon::parse($row->first_paid_at);
            return $paidAt->gte($currentMonthStart) && $paidAt->lte($currentMonthEnd);
        })->count();
        $firstPaymentsPrev = $firstPayments->filter(function ($row) use ($previousMonthStart, $previousMonthEnd) {
            $paidAt = Carbon::parse($row->first_paid_at);
            return $paidAt->gte($previousMonthStart) && $paidAt->lte($previousMonthEnd);
        })->count();

        $paidTransactionsInTrend = Transaction::where('status', 'paid')
            ->whereNotNull('paid_at')
            ->where('paid_at', '>=', $trendStart)
            ->get(['user_id', 'amount', 'paid_at'])
            ->reject(fn ($tx) => isset($adminIds[(string) $tx->user_id]));

        $sumRevenueBetween = function (Carbon $start, Carbon $end) use ($paidTransactionsInTrend) {
            return (float) $paidTransactionsInTrend
                ->filter(fn ($tx) => $tx->paid_at && $tx->paid_at->gte($start) && $tx->paid_at->lte($end))
                ->sum(fn ($tx) => (float) $tx->amount);
        };

        $revenueCurrent = $sumRevenueBetween($currentMonthStart, $currentMonthEnd);
        $revenuePrev = $sumRevenueBetween($previousMonthStart, $previousMonthEnd);

        // Trend harian 30 hari
        $dailyTrend = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $key = $date->toDateString();
            $dailyTrend[] = [
                'date' => $key,
                'users' => count($byDay[$key] ?? []),
                'guests' => count($guestByDay[$key] ?? []),
            ];
        }

        // Trend bulanan 12 bulan
        $monthlyTrend = [];
        for ($i = 11; $i >= 0; $i--) {
            $monthStart = $currentMonthStart->copy()->subMonths($i)->startOfMonth()->startOfDay();
            $monthEnd = $monthStart->copy()->endOfMonth()->endOfDay();
            if ($monthEnd->gt($now)) {
                $monthEnd = $now->copy();
            }

            $monthActive = $this->userIdsInRange($byDay, $monthStart, $monthEnd);
            $daysElapsed = 0;
            $dauSum = 0;
            $cursor = $monthStart->copy();
            $lastDay = $monthEnd->copy()->startOfDay();
            while ($cursor->lte($lastDay)) {
                $dauSum += count($byDay[$cursor->toDateString()] ?? []);
                $daysElapsed++;
                $cursor->addDay();
            }

            $monthlySignups = $usersInTrend
                ->filter(fn ($u) => $u->created_at && $u->created_at->gte($monthStart) && $u->created_at->lte($monthEnd))
                ->count();

            $monthlyNewSubs = $subscriptions
                ->filter(fn ($sub) => $sub->created_at && $sub->created_at->gte($monthStart) && $sub->created_at->lte($monthEnd))
                ->count();

            $monthlyNewPaying = $firstPayments->filter(function ($row) use ($monthStart, $monthEnd) {
                $paidAt = Carbon::parse($row->first_paid_at);
                return $paidAt->gte($monthStart) && $paidAt->lte($monthEnd);
            })->count();

            $monthlyChurn = $effectiveChurnedSubs->filter(function ($sub) use ($monthStart, $monthEnd) {
                $date = $this->churnDate($sub);
                return $date && $date->gte($monthStart) && $date->lte($monthEnd);
            })->count();

            $monthlyTrend[] = [
                'month' => $monthStart->format('Y-m'),
                'active_users' => count($monthActive),
                'avg_dau' => $daysElapsed > 0 ? round($dauSum / $daysElapsed, 1) : 0.0,
                'signups' => $monthlySignups,
                'new_subscribers' => $monthlyNewSubs,
                'new_paying_customers' => $monthlyNewPaying,
                'churned' => $monthlyChurn,
                'revenue' => $sumRevenueBetween($monthStart, $monthEnd),
            ];
        }

        return [
            'generated_at' => $now->toIso8601String(),
            'period' => [
                'month' => $currentMonthStart->format('Y-m'),
                'previous_month' => $previousMonthStart->format('Y-m'),
            ],
            'totals' => [
                'total_users' => $totalUsers,
                'total_visitors' => SiteVisitor::count(),
                'active_subscribers' => $activeSubscribers,
                'paying_customers_total' => $firstPayments->count(),
            ],
            'dau' => [
                'value' => $dauToday,
                'previous' => $dauYesterday,
                'change_pct' => $this->percentChange($dauToday, $dauYesterday),
                'date' => $today->toDateString(),
                'previous_date' => $today->copy()->subDay()->toDateString(),
            ],
            'wau' => [
                'value' => $wau,
                'previous' => $wauPrev,
                'change_pct' => $this->percentChange($wau, $wauPrev),
            ],
            'mau' => [
                'value' => $mau,
                'previous' => $mauPrev,
                'change_pct' => $this->percentChange($mau, $mauPrev),
            ],
            'returning_users' => [
                'value' => $returningUsers,
                'previous' => $returningPrev,
                'change_pct' => $this->percentChange($returningUsers, $returningPrev),
                'retention_rate_pct' => $retentionRate,
                'previous_retention_rate_pct' => $prevRetentionRate,
                'previous_month_active' => $prevMonthActiveCount,
            ],
            'signups' => [
                'value' => $signupsCurrent,
                'previous' => $signupsPrev,
                'change_pct' => $this->percentChange($signupsCurrent, $signupsPrev),
            ],
            'paying' => [
                'active_subscribers' => $activeSubscribers,
                'active_stripe' => $activeStripe,
                'active_toyyibpay' => $activeToyyibpay,
                'new_subscribers' => [
                    'value' => $newSubsCurrent,
                    'previous' => $newSubsPrev,
                    'change_pct' => $this->percentChange($newSubsCurrent, $newSubsPrev),
                ],
                'new_paying_customers' => [
                    'value' => $firstPaymentsCurrent,
                    'previous' => $firstPaymentsPrev,
                    'change_pct' => $this->percentChange($firstPaymentsCurrent, $firstPaymentsPrev),
                ],
            ],
            'churn' => [
                'value' => $churnCurrent,
                'previous' => $churnPrev,
                'change_pct' => $this->percentChange($churnCurrent, $churnPrev),
                'churn_rate_pct' => $churnRate,
                'previous_churn_rate_pct' => $churnRatePrev,
            ],
            'revenue' => [
                'current' => round($revenueCurrent, 2),
                'previous' => round($revenuePrev, 2),
                'change_pct' => $this->percentChange($revenueCurrent, $revenuePrev),
            ],
            'daily_active_trend' => $dailyTrend,
            'monthly_trend' => $monthlyTrend,
        ];
    }

    public function features(int $days = 30): array
    {
        $days = max(7, min($days, 365));
        $now = now();
        $periodStart = $now->copy()->subDays($days - 1)->startOfDay();
        $trendCurrentStart = $now->copy()->subDays(6)->startOfDay();
        $trendPreviousStart = $now->copy()->subDays(13)->startOfDay();
        $trendPreviousEnd = $now->copy()->subDays(7)->endOfDay();
        $fetchStart = $periodStart->lt($trendPreviousStart) ? $periodStart : $trendPreviousStart;

        $adminIds = array_flip($this->adminUserIds());

        $views = PageView::where('visited_at', '>=', $fetchStart)
            ->where('visited_at', '<=', $now)
            ->where(function ($query) {
                $query->whereNull('path')->orWhere('path', 'not like', '/admin%');
            })
            ->orderBy('visited_at')
            ->get(['visitor_id', 'user_id', 'path', 'visited_at']);

        $features = [];
        $ensureFeature = function (string $key) use (&$features): void {
            if (!isset($features[$key])) {
                $features[$key] = [
                    'key' => $key,
                    'label' => $this->featureLabel($key),
                    'views' => 0,
                    'visitors' => [],
                    'users' => [],
                    'guests' => [],
                    'last_used_at' => null,
                    'trend_current_visitors' => [],
                    'trend_previous_visitors' => [],
                ];
            }
        };

        foreach ($views as $view) {
            if ($view->user_id && isset($adminIds[(string) $view->user_id])) {
                continue;
            }

            $visitedAt = $view->visited_at;
            $inPeriod = $visitedAt->gte($periodStart) && $visitedAt->lte($now);
            $inCurrentTrend = $visitedAt->gte($trendCurrentStart) && $visitedAt->lte($now);
            $inPreviousTrend = $visitedAt->gte($trendPreviousStart) && $visitedAt->lte($trendPreviousEnd);
            if (!$inPeriod && !$inCurrentTrend && !$inPreviousTrend) {
                continue;
            }

            $key = $this->normalizePath($view->path);
            $ensureFeature($key);

            if ($inCurrentTrend) {
                $features[$key]['trend_current_visitors'][$view->visitor_id] = true;
            } elseif ($inPreviousTrend) {
                $features[$key]['trend_previous_visitors'][$view->visitor_id] = true;
            }

            if (!$inPeriod) {
                continue;
            }

            $features[$key]['views']++;
            $features[$key]['visitors'][$view->visitor_id] = true;
            if ($view->user_id) {
                $features[$key]['users'][(string) $view->user_id] = true;
            } else {
                $features[$key]['guests'][$view->visitor_id] = true;
            }

            if ($features[$key]['last_used_at'] === null || $visitedAt->gt($features[$key]['last_used_at'])) {
                $features[$key]['last_used_at'] = $visitedAt;
            }
        }

        foreach (self::PRODUCT_FEATURES as $productFeature) {
            $ensureFeature($productFeature);
        }

        $totalViews = array_sum(array_map(fn ($feature) => $feature['views'], $features));

        $rows = array_map(function ($feature) use ($totalViews) {
            $currentVisitors = count($feature['trend_current_visitors']);
            $previousVisitors = count($feature['trend_previous_visitors']);

            return [
                'key' => $feature['key'],
                'path' => $feature['key'],
                'label' => $feature['label'],
                'views' => $feature['views'],
                'unique_visitors' => count($feature['visitors']),
                'unique_users' => count($feature['users']),
                'guest_visitors' => count($feature['guests']),
                'share_pct' => $totalViews > 0 ? round($feature['views'] / $totalViews * 100, 1) : 0.0,
                'trend_7d_current' => $currentVisitors,
                'trend_7d_previous' => $previousVisitors,
                'trend_7d_change_pct' => $this->percentChange($currentVisitors, $previousVisitors),
                'last_used_at' => $feature['last_used_at']?->toIso8601String(),
            ];
        }, array_values($features));

        usort($rows, function ($a, $b) {
            return [$b['views'], $b['unique_visitors']] <=> [$a['views'], $a['unique_visitors']];
        });

        // Pembabitan ciri sebenar (bukan sekadar lawatan halaman)
        $quizSessions = QuizSession::whereBetween('started_at', [$periodStart, $now])
            ->get(['user_id', 'status', 'completed_at'])
            ->reject(fn ($session) => isset($adminIds[(string) $session->user_id]));
        $quizStarted = $quizSessions->count();
        $quizCompleted = $quizSessions->filter(fn ($session) => $session->status === 'completed')->count();
        $quizUsers = $quizSessions->pluck('user_id')->unique()->count();

        $videoProgressRows = UserVideoProgress::whereNotNull('last_watched_at')
            ->whereBetween('last_watched_at', [$periodStart, $now])
            ->get(['user_id', 'is_completed'])
            ->reject(fn ($row) => isset($adminIds[(string) $row->user_id]));
        $videoLearners = $videoProgressRows->pluck('user_id')->unique()->count();
        $videoCompleted = $videoProgressRows->filter(fn ($row) => (bool) $row->is_completed)->count();

        $couponRedemptions = CouponRedemption::whereBetween('redeemed_at', [$periodStart, $now])
            ->get(['user_id'])
            ->reject(fn ($row) => isset($adminIds[(string) $row->user_id]));

        return [
            'period_days' => $days,
            'generated_at' => $now->toIso8601String(),
            'features' => $rows,
            'engagement' => [
                'quiz' => [
                    'sessions' => $quizStarted,
                    'completed' => $quizCompleted,
                    'completion_rate_pct' => $quizStarted > 0 ? round($quizCompleted / $quizStarted * 100, 1) : 0.0,
                    'unique_users' => $quizUsers,
                ],
                'video' => [
                    'learners' => $videoLearners,
                    'completed' => $videoCompleted,
                ],
                'coupons' => [
                    'redemptions' => $couponRedemptions->count(),
                    'unique_users' => $couponRedemptions->pluck('user_id')->unique()->count(),
                ],
            ],
        ];
    }

    public function attribution(): array
    {
        $totalSignups = User::where('role', '!=', 'admin')->count();

        $attributions = SignupAttribution::with('user:id,name,email,role')
            ->orderByDesc('created_at')
            ->get()
            ->filter(fn ($attribution) => $attribution->user && !$attribution->user->isAdmin())
            ->values();

        $recent = $attributions->take(25)->map(function ($attribution) {
            $firstPage = $attribution->first_page;
            $lastPage = $attribution->last_page;

            return [
                'user_id' => $attribution->user_id,
                'name' => $attribution->user?->name,
                'email' => $attribution->user?->email,
                'first_page' => $firstPage,
                'first_page_label' => $firstPage ? $this->featureLabel($firstPage) : 'Tidak diketahui',
                'first_page_feature' => $firstPage ? $this->normalizePath($firstPage) : null,
                'last_page' => $lastPage,
                'last_page_label' => $lastPage
                    ? $this->featureLabel($lastPage)
                    : ($attribution->visitor_id ? 'Terus ke pendaftaran' : 'Tidak diketahui'),
                'register_page' => $attribution->register_page,
                'method' => $attribution->method,
                'pages_viewed' => $attribution->pages_viewed,
                'signed_up_at' => $attribution->created_at?->toIso8601String(),
            ];
        })->values()->all();

        return [
            'generated_at' => now()->toIso8601String(),
            'total_signups' => $totalSignups,
            'attributed_signups' => $attributions->count(),
            'unattributed_signups' => max(0, $totalSignups - $attributions->count()),
            'first_page' => $this->attributionBreakdown($attributions, 'first_page'),
            'last_page' => $this->attributionBreakdown($attributions, 'last_page'),
            'recent' => $recent,
        ];
    }

    private function attributionBreakdown(Collection $attributions, string $field): array
    {
        $featureCounts = [];
        $pageCounts = [];

        foreach ($attributions as $attribution) {
            $raw = $attribution->{$field};
            if (!$raw) {
                $featureKey = 'unknown';
                $pageKey = 'unknown';
            } else {
                $featureKey = $this->normalizePath($raw);
                $pageKey = $this->cleanPagePath($raw) ?? 'unknown';
            }

            $featureCounts[$featureKey] = ($featureCounts[$featureKey] ?? 0) + 1;
            $pageCounts[$pageKey] = ($pageCounts[$pageKey] ?? 0) + 1;
        }

        $total = max($attributions->count(), 1);

        $byFeature = [];
        foreach ($featureCounts as $key => $count) {
            $byFeature[] = [
                'key' => $key,
                'label' => $key === 'unknown' ? 'Tidak diketahui' : $this->featureLabel($key),
                'count' => $count,
                'share_pct' => round($count / $total * 100, 1),
            ];
        }
        usort($byFeature, fn ($a, $b) => $b['count'] <=> $a['count']);

        $byPage = [];
        foreach ($pageCounts as $key => $count) {
            $byPage[] = [
                'key' => $key,
                'label' => $key === 'unknown' ? 'Tidak diketahui' : $this->featureLabel($key),
                'path' => $key === 'unknown' ? null : $key,
                'count' => $count,
                'share_pct' => round($count / $total * 100, 1),
            ];
        }
        usort($byPage, fn ($a, $b) => $b['count'] <=> $a['count']);

        return [
            'total' => $attributions->count(),
            'by_feature' => array_slice($byFeature, 0, 10),
            'by_page' => array_slice($byPage, 0, 15),
        ];
    }
}
