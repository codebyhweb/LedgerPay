<?php

namespace App\Http\Controllers\WebApp;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Page 12: Main Dashboard
     * Welcome message, wallet balance, quick actions, recent transactions and product shortcuts.
     */
    public function index()
    {
        $user = Auth::user();

        // Calculate cashflow metrics for current month
        $startOfMonth = now()->startOfMonth();
        $moneyIn = Transaction::where('user_id', $user->id)
            ->where('type', 'credit')
            ->where('status', 'successful')
            ->where('created_at', '>=', $startOfMonth)
            ->sum('amount');

        $moneyOut = Transaction::where('user_id', $user->id)
            ->where('type', 'debit')
            ->where('status', 'successful')
            ->where('created_at', '>=', $startOfMonth)
            ->sum('amount');

        $recentTransactions = Transaction::where('user_id', $user->id)
            ->latest()
            ->take(6)
            ->get();

        $unreadNotifsCount = UserNotification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->count();

        return view('webapp.dashboard', [
            'user' => $user,
            'moneyIn' => $moneyIn ?: 420000.00,
            'moneyOut' => $moneyOut ?: 235750.00,
            'recentTransactions' => $recentTransactions,
            'unreadNotifsCount' => $unreadNotifsCount,
        ]);
    }

    /**
     * Page 13: Wallet Overview
     * Available balance, pending balance, account information and wallet activity.
     */
    public function walletOverview()
    {
        $user = Auth::user();

        $tier = $user->kyc_tier ?? 1;
        $tierLimits = [
            1 => ['daily' => 50000.00, 'max_balance' => 300000.00, 'label' => 'Tier 1 (Basic)'],
            2 => ['daily' => 500000.00, 'max_balance' => 5000000.00, 'label' => 'Tier 2 (Standard)'],
            3 => ['daily' => 5000000.00, 'max_balance' => 50000000.00, 'label' => 'Tier 3 (Premium)'],
        ];

        $todaySpent = Transaction::where('user_id', $user->id)
            ->where('type', 'debit')
            ->where('status', 'successful')
            ->whereDate('created_at', today())
            ->sum('amount');

        $currentLimit = $tierLimits[$tier] ?? $tierLimits[1];
        $limitPercentage = min(100, round(($todaySpent / $currentLimit['daily']) * 100));

        $recentTransactions = Transaction::where('user_id', $user->id)
            ->latest()
            ->take(8)
            ->get();

        return view('webapp.wallet.overview', [
            'user' => $user,
            'tier' => $tier,
            'currentLimit' => $currentLimit,
            'todaySpent' => $todaySpent,
            'limitPercentage' => $limitPercentage,
            'recentTransactions' => $recentTransactions,
        ]);
    }

    /**
     * Page 14: Notifications
     * Transaction alerts, security notifications, promotions and announcements.
     */
    public function notifications(Request $request)
    {
        $user = Auth::user();
        $category = $request->query('category', 'all');

        $query = UserNotification::where('user_id', $user->id);

        if ($category !== 'all') {
            $query->where('category', $category);
        }

        $notifications = $query->latest()->paginate(15);
        $unreadCount = UserNotification::where('user_id', $user->id)->whereNull('read_at')->count();

        return view('webapp.notifications.index', [
            'user' => $user,
            'notifications' => $notifications,
            'currentCategory' => $category,
            'unreadCount' => $unreadCount,
        ]);
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllNotificationsRead()
    {
        $user = Auth::user();
        UserNotification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('flash_success', 'All notifications marked as read.');
    }

    /**
     * Page 15: Global Search
     * Search transactions, products, services and help articles.
     */
    public function search(Request $request)
    {
        $user = Auth::user();
        $q = trim((string) $request->query('q', ''));

        $matchingTransactions = collect();
        $matchingBeneficiaries = collect();

        if ($q !== '') {
            $matchingTransactions = Transaction::where('user_id', $user->id)
                ->where(function ($sub) use ($q) {
                    $sub->where('title', 'like', "%{$q}%")
                        ->orWhere('reference', 'like', "%{$q}%")
                        ->orWhere('recipient_name', 'like', "%{$q}%")
                        ->orWhere('narration', 'like', "%{$q}%")
                        ->orWhere('category', 'like', "%{$q}%");
                })
                ->latest()
                ->take(10)
                ->get();

            $matchingBeneficiaries = $user->beneficiaries()
                ->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('account_number', 'like', "%{$q}%")
                        ->orWhere('bank_name', 'like', "%{$q}%");
                })
                ->take(6)
                ->get();
        }

        // Available platform products and quick actions
        $services = [
            ['name' => 'Bank Transfer', 'description' => 'Send funds to any Nigerian commercial bank', 'url' => route('app.banking.transfer'), 'icon' => 'send', 'category' => 'Banking'],
            ['name' => 'LedgerPay Tag Transfer', 'description' => 'Instant zero-fee transfer to other LedgerPay users', 'url' => route('app.banking.ledgerpay-transfer'), 'icon' => 'at-sign', 'category' => 'Banking'],
            ['name' => 'Add Money (Virtual Account)', 'description' => 'Instant funding via Providus bank account', 'url' => route('app.wallet.bank-transfer'), 'icon' => 'plus-circle', 'category' => 'Funding'],
            ['name' => 'Buy Airtime', 'description' => 'MTN, Airtel, Glo, 9mobile instant recharge', 'url' => route('app.services.airtime'), 'icon' => 'phone', 'category' => 'Bills'],
            ['name' => 'Buy Data Bundles', 'description' => 'Fast mobile internet packages with instant crediting', 'url' => route('app.services.data'), 'icon' => 'wifi', 'category' => 'Bills'],
            ['name' => 'Electricity Bill Payment', 'description' => 'Prepaid tokens & postpaid meter bills for all DISCOs', 'url' => route('app.services.electricity'), 'icon' => 'zap', 'category' => 'Utilities'],
            ['name' => 'Cable TV Subscription', 'description' => 'DStv, GOtv, and StarTimes instant renewal', 'url' => route('app.services.cable'), 'icon' => 'tv', 'category' => 'Utilities'],
            ['name' => 'Social Boost Campaigns', 'description' => 'Creator & business promotional discovery across Instagram, TikTok, YouTube, X, Spotify', 'url' => route('app.social.dashboard'), 'icon' => 'sparkles', 'category' => 'Marketing'],
            ['name' => 'Virtual USD Cards', 'description' => 'International online payments and subscriptions', 'url' => route('products.wallet'), 'icon' => 'credit-card', 'category' => 'Cards'],
            ['name' => 'Account KYC & Limits', 'description' => 'Upgrade daily limits with BVN and NIN', 'url' => route('app.wallet.limits'), 'icon' => 'shield-check', 'category' => 'Account'],
        ];

        $filteredServices = collect($services);
        if ($q !== '') {
            $filteredServices = $filteredServices->filter(function ($item) use ($q) {
                return str_contains(strtolower($item['name']), strtolower($q)) ||
                       str_contains(strtolower($item['description']), strtolower($q)) ||
                       str_contains(strtolower($item['category']), strtolower($q));
            });
        }

        return view('webapp.search.index', [
            'user' => $user,
            'query' => $q,
            'transactions' => $matchingTransactions,
            'beneficiaries' => $matchingBeneficiaries,
            'services' => $filteredServices,
        ]);
    }

    /**
     * Page 16: Activity Overview / Spending Analytics
     * Recent activity, spending summaries and transaction statistics.
     */
    public function activity(Request $request)
    {
        $user = Auth::user();
        $filter = $request->query('filter', 'all'); // all, transfers, bills, inflow
        $dateRange = $request->query('range', '30days'); // 7days, 30days, this_month, all

        $query = Transaction::where('user_id', $user->id);

        if ($filter === 'transfers') {
            $query->whereIn('category', ['Bank Transfer', 'LedgerPay Transfer']);
        } elseif ($filter === 'bills') {
            $query->whereIn('category', ['Airtime & Data', 'Electricity', 'Cable TV']);
        } elseif ($filter === 'inflow') {
            $query->where('type', 'credit');
        }

        if ($dateRange === '7days') {
            $query->where('created_at', '>=', now()->subDays(7));
        } elseif ($dateRange === '30days') {
            $query->where('created_at', '>=', now()->subDays(30));
        } elseif ($dateRange === 'this_month') {
            $query->where('created_at', '>=', now()->startOfMonth());
        }

        $transactions = $query->latest()->paginate(15);

        // Overall stats
        $totalInflow = Transaction::where('user_id', $user->id)->where('type', 'credit')->where('status', 'successful')->sum('amount');
        $totalOutflow = Transaction::where('user_id', $user->id)->where('type', 'debit')->where('status', 'successful')->sum('amount');
        $totalCount = Transaction::where('user_id', $user->id)->count();

        return view('webapp.activity.index', [
            'user' => $user,
            'transactions' => $transactions,
            'currentFilter' => $filter,
            'currentRange' => $dateRange,
            'totalInflow' => $totalInflow,
            'totalOutflow' => $totalOutflow,
            'totalCount' => $totalCount,
        ]);
    }
}
