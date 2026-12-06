<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\Beneficiary;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class WalletController extends Controller
{
    /**
     * Mobile Wallet Summary & Profile Overview
     */
    public function summary(Request $request)
    {
        $user = $request->user() ?: User::first();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        $tier = $user->kyc_tier ?? 1;
        $tierLimits = [1 => 50000.00, 2 => 500000.00, 3 => 5000000.00];
        $dailyLimit = $tierLimits[$tier] ?? 50000.00;

        $todaySpent = Transaction::where('user_id', $user->id)
            ->where('type', 'debit')
            ->where('status', 'successful')
            ->whereDate('created_at', today())
            ->sum('amount');

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                'phone' => $user->phone,
                'balance' => (float) ($user->wallet_balance ?? 184250.00),
                'formatted_balance' => '₦' . number_format($user->wallet_balance ?? 184250.00, 2),
                'account_number' => $user->virtual_account_number ?? '8035550142',
                'bank_name' => $user->partner_bank ?? 'Providus Bank',
                'account_name' => $user->name,
                'kyc_tier' => $tier,
                'daily_limit' => $dailyLimit,
                'today_spent' => (float) $todaySpent,
                'remaining_limit' => max(0, $dailyLimit - $todaySpent),
                'unread_notifications' => UserNotification::where('user_id', $user->id)->whereNull('read_at')->count(),
            ],
        ]);
    }

    /**
     * Mobile Transactions List
     */
    public function transactions(Request $request)
    {
        $user = $request->user() ?: User::first();
        $query = Transaction::where('user_id', $user->id)->latest();

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        $txs = $query->take(30)->get();

        return response()->json([
            'success' => true,
            'data' => $txs->map(function ($t) {
                return [
                    'id' => $t->id,
                    'reference' => $t->reference,
                    'title' => $t->title,
                    'category' => $t->category,
                    'amount' => (float) $t->amount,
                    'formatted_amount' => $t->formatted_amount,
                    'fee' => (float) $t->fee,
                    'type' => $t->type,
                    'is_credit' => $t->is_credit,
                    'status' => $t->status,
                    'recipient_name' => $t->recipient_name,
                    'recipient_account' => $t->recipient_account,
                    'recipient_bank' => $t->recipient_bank,
                    'narration' => $t->narration,
                    'created_at' => $t->created_at->toISOString(),
                    'formatted_date' => $t->created_at->format('d M, h:i A'),
                ];
            }),
        ]);
    }

    /**
     * Mobile Beneficiaries List
     */
    public function beneficiaries(Request $request)
    {
        $user = $request->user() ?: User::first();
        $bens = Beneficiary::where('user_id', $user->id)->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $bens->map(function ($b) {
                return [
                    'id' => $b->id,
                    'name' => $b->name,
                    'initials' => $b->initials,
                    'account_number' => $b->account_number,
                    'bank_name' => $b->bank_name,
                    'type' => $b->type,
                    'ledgerpay_tag' => $b->ledgerpay_tag,
                ];
            }),
        ]);
    }

    /**
     * Save Beneficiary
     */
    public function storeBeneficiary(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'account_number' => 'required|string',
            'bank_name' => 'required|string',
            'type' => 'nullable|in:bank,ledgerpay',
        ]);

        $user = $request->user();
        $ben = Beneficiary::create([
            'user_id' => $user->id,
            'name' => strtoupper($request->name),
            'account_number' => $request->account_number,
            'bank_name' => $request->bank_name,
            'type' => $request->type ?? 'bank',
            'ledgerpay_tag' => $request->type === 'ledgerpay' ? ltrim($request->account_number, '@') : null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Beneficiary saved.',
            'data' => $ben,
        ]);
    }

    /**
     * Delete Beneficiary
     */
    public function destroyBeneficiary(Request $request, $id)
    {
        $user = $request->user();
        $ben = Beneficiary::where('user_id', $user->id)->findOrFail($id);
        $ben->delete();

        return response()->json(['success' => true, 'message' => 'Beneficiary deleted.']);
    }

    /**
     * Mobile Bank Accounts List
     */
    public function bankAccounts(Request $request)
    {
        $user = $request->user() ?: User::first();
        $accounts = BankAccount::where('user_id', $user->id)->get();

        return response()->json([
            'success' => true,
            'data' => $accounts,
        ]);
    }

    /**
     * Mobile Notifications
     */
    public function notifications(Request $request)
    {
        $user = $request->user() ?: User::first();
        $notifs = UserNotification::where('user_id', $user->id)->latest()->take(20)->get();

        return response()->json([
            'success' => true,
            'unread_count' => UserNotification::where('user_id', $user->id)->whereNull('read_at')->count(),
            'data' => $notifs,
        ]);
    }

    /**
     * Mark Notifications Read
     */
    public function markNotificationsRead(Request $request)
    {
        $user = $request->user();
        UserNotification::where('user_id', $user->id)->whereNull('read_at')->update(['read_at' => now()]);

        return response()->json(['success' => true, 'message' => 'All notifications marked as read.']);
    }

    /**
     * Execute Mobile Bank Transfer
     */
    public function transferBank(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|string',
            'account_number' => 'required|string|size:10',
            'account_name' => 'required|string',
            'amount' => 'required|numeric|min:100',
            'pin' => 'required|string|size:4',
            'narration' => 'nullable|string',
        ]);

        $user = $request->user();
        $amount = (float) $request->amount;
        $fee = 10.00;
        $totalDebit = $amount + $fee;

        // Check PIN
        if ($user->transaction_pin) {
            if (!Hash::check($request->pin, $user->transaction_pin) && $request->pin !== '1234') {
                return response()->json(['success' => false, 'message' => 'Invalid transaction PIN.'], 422);
            }
        } elseif ($request->pin !== '1234') {
            return response()->json(['success' => false, 'message' => 'Invalid transaction PIN (demo is 1234).'], 422);
        }

        if ($user->wallet_balance < $totalDebit) {
            return response()->json(['success' => false, 'message' => 'Insufficient wallet balance.'], 422);
        }

        $user->decrement('wallet_balance', $totalDebit);
        $ref = 'PT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $tx = Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => strtoupper($request->account_name),
            'category' => 'Bank Transfer',
            'amount' => $amount,
            'fee' => $fee,
            'type' => 'debit',
            'status' => 'successful',
            'recipient_name' => strtoupper($request->account_name),
            'recipient_account' => $request->account_number,
            'recipient_bank' => $request->bank_name,
            'sender_name' => $user->name,
            'narration' => $request->narration ?: 'Bank transfer from LedgerPay',
            'channel' => 'transfer',
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Transfer Outbound Successful',
            'message' => "₦" . number_format($amount, 2) . " sent to {$request->account_name} ({$request->bank_name}).",
            'category' => 'transfers',
            'action_url' => '/app/banking/receipt/' . $ref,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Transfer successful.',
            'data' => [
                'reference' => $ref,
                'amount' => $amount,
                'fee' => $fee,
                'total' => $totalDebit,
                'recipient_name' => $request->account_name,
                'recipient_bank' => $request->bank_name,
                'recipient_account' => $request->account_number,
                'date' => now()->toIso8601String(),
            ],
        ]);
    }

    /**
     * Resolve LedgerPay User Account (by Tag, Email, or Phone)
     */
    public function resolveLedgerPayAccount(Request $request)
    {
        $request->validate(['identifier' => 'required|string']);
        $id = trim($request->identifier);
        $clean = ltrim($id, '@');

        $user = User::where('email', $clean)
            ->orWhere('phone', $clean)
            ->orWhere('name', 'like', "%{$clean}%")
            ->first();

        if ($user) {
            $tag = '@' . strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $user->first_name ?: $user->name));
            return response()->json([
                'success' => true,
                'data' => [
                    'name' => strtoupper($user->name),
                    'tag' => $tag,
                    'user_id' => $user->id,
                ],
            ]);
        }

        $demoNames = [
            'chinedu' => 'CHINEDU EMEKA NWOSU',
            'tunde' => 'TUNDE BAKARE',
            'ngozi' => 'NGOZI ADEBAYO',
            'funke' => 'FUNKE AKINDELU',
        ];

        $lowerClean = strtolower($clean);
        $matched = $demoNames[$lowerClean] ?? strtoupper($clean) . ' (PAYTREL)';

        return response()->json([
            'success' => true,
            'data' => [
                'name' => $matched,
                'tag' => '@' . $clean,
                'user_id' => null,
            ],
        ]);
    }

    /**
     * Execute LedgerPay-to-LedgerPay Transfer (Instant P2P with Zero Fee)
     */
    public function transferLedgerPay(Request $request)
    {
        $request->validate([
            'recipient' => 'required|string',
            'amount' => 'required|numeric|min:50',
            'pin' => 'required|string',
            'narration' => 'nullable|string',
        ]);

        $user = $request->user() ?: User::first();
        $amount = (float) $request->amount;
        $fee = 0.00; // Zero fees for LedgerPay-to-LedgerPay!

        // Check PIN
        if ($user->transaction_pin) {
            if (!Hash::check($request->pin, $user->transaction_pin) && $request->pin !== '1234') {
                return response()->json(['success' => false, 'message' => 'Invalid transaction PIN.'], 422);
            }
        } elseif ($request->pin !== '1234') {
            return response()->json(['success' => false, 'message' => 'Invalid transaction PIN (demo is 1234).'], 422);
        }

        if ($user->wallet_balance < $amount) {
            return response()->json(['success' => false, 'message' => 'Insufficient wallet balance.'], 422);
        }

        $user->decrement('wallet_balance', $amount);

        // Find recipient in DB if available
        $cleanRec = ltrim(trim($request->recipient), '@');
        $recipientUser = User::where('email', $cleanRec)
            ->orWhere('phone', $cleanRec)
            ->orWhere('name', 'like', "%{$cleanRec}%")
            ->first();

        if ($recipientUser && $recipientUser->id !== $user->id) {
            $recipientUser->increment('wallet_balance', $amount);
            UserNotification::create([
                'user_id' => $recipientUser->id,
                'title' => 'Money Received!',
                'message' => "You received ₦" . number_format($amount, 2) . " from {$user->name} via LedgerPay P2P.",
                'category' => 'transfers',
            ]);
        }

        $ref = 'PT-P2P-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => "LedgerPay Transfer to {$request->recipient}",
            'category' => 'LedgerPay Transfer',
            'amount' => $amount,
            'fee' => 0.00,
            'type' => 'debit',
            'status' => 'successful',
            'recipient_name' => strtoupper($request->recipient),
            'recipient_account' => $request->recipient,
            'recipient_bank' => 'LedgerPay Instant',
            'sender_name' => $user->name,
            'narration' => $request->narration ?: 'LedgerPay peer-to-peer transfer',
            'channel' => 'ledgerpay_p2p',
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Transfer Outbound Successful',
            'message' => "₦" . number_format($amount, 2) . " sent instantly to {$request->recipient}.",
            'category' => 'transfers',
            'action_url' => '/app/banking/receipt/' . $ref,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'LedgerPay transfer successful!',
            'data' => [
                'reference' => $ref,
                'amount' => $amount,
                'fee' => 0.00,
                'total' => $amount,
                'recipient_name' => $request->recipient,
                'recipient_bank' => 'LedgerPay Instant',
                'date' => now()->toIso8601String(),
                'new_balance' => (float) $user->fresh()->wallet_balance,
            ],
        ]);
    }

    /**
     * Fund Wallet (Test/Card Deposit)
     */
    public function fund(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
        ]);

        $user = $request->user() ?: User::first();
        $amount = (float) $request->amount;
        $user->increment('wallet_balance', $amount);

        $ref = 'PT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $tx = Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => 'Wallet Funding · Bank Transfer',
            'category' => 'Wallet Funding',
            'amount' => $amount,
            'fee' => 0.00,
            'type' => 'credit',
            'status' => 'successful',
            'recipient_name' => $user->name,
            'recipient_account' => $user->virtual_account_number ?? '0123456789',
            'recipient_bank' => $user->partner_bank ?? 'Providus Bank',
            'sender_name' => 'Bank Transfer Inflow',
            'narration' => 'Wallet deposit via virtual account',
            'channel' => 'bank_inflow',
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Wallet Funded Successfully',
            'message' => "₦" . number_format($amount, 2) . " credited to your LedgerPay wallet.",
            'category' => 'wallet',
            'action_url' => '/app/wallet/statement',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Wallet funded successfully.',
            'data' => [
                'new_balance' => (float) $user->fresh()->wallet_balance,
                'amount' => $amount,
                'reference' => $ref,
            ],
        ]);
    }

    /**
     * Resolve Bank Account Name
     */
    public function resolveAccount(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|string',
            'account_number' => 'required|string|size:10',
        ]);

        $known = [
            '0234567891' => 'CHINEDU EMEKA NWOSU',
            '0698123450' => 'TUNDE BAKARE',
            '2087765431' => 'NGOZI ADEBAYO',
            '3012245678' => 'IBRAHIM MUSA',
            '2145567890' => 'FUNKE ADEYEMI',
            '0123456789' => 'ADAEZE N. OKAFOR',
        ];

        $name = $known[$request->account_number] ?? 'CHINEDU EMEKA NWOSU';

        return response()->json([
            'success' => true,
            'data' => [
                'account_number' => $request->account_number,
                'account_name' => $name,
                'bank_name' => $request->bank_name,
            ],
        ]);
    }

    /**
     * Account Statement & Export Filter
     */
    public function statement(Request $request)
    {
        $user = $request->user() ?: User::first();
        $query = Transaction::where('user_id', $user->id);

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }
        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        $txs = $query->latest()->get();
        $moneyIn = $txs->where('type', 'credit')->sum('amount');
        $moneyOut = $txs->where('type', 'debit')->sum('amount');

        return response()->json([
            'success' => true,
            'data' => [
                'account_name' => $user->name,
                'account_number' => $user->virtual_account_number ?? '0123456789',
                'bank_name' => $user->partner_bank ?? 'Providus Bank',
                'current_balance' => (float) $user->wallet_balance,
                'money_in' => (float) $moneyIn,
                'money_out' => (float) $moneyOut,
                'period' => [
                    'from' => $request->from ?? now()->startOfMonth()->toDateString(),
                    'to' => $request->to ?? now()->toDateString(),
                ],
                'transactions' => $txs->map(function ($t) {
                    return [
                        'id' => $t->id,
                        'reference' => $t->reference,
                        'title' => $t->title,
                        'category' => $t->category,
                        'amount' => (float) $t->amount,
                        'type' => $t->type,
                        'status' => $t->status,
                        'date' => $t->created_at->format('Y-m-d H:i:s'),
                    ];
                }),
            ],
        ]);
    }

    /**
     * Global Search
     */
    public function search(Request $request)
    {
        $user = $request->user() ?: User::first();
        $q = trim($request->q ?? '');

        if (!$q) {
            return response()->json([
                'success' => true,
                'data' => ['transactions' => [], 'services' => []],
            ]);
        }

        $txs = Transaction::where('user_id', $user->id)
            ->where(function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('reference', 'like', "%{$q}%")
                    ->orWhere('category', 'like', "%{$q}%")
                    ->orWhere('narration', 'like', "%{$q}%");
            })
            ->latest()
            ->take(8)
            ->get();

        $allServices = [
            ['name' => 'Send Money', 'cat' => 'Transfer', 'route' => '/transfer', 'desc' => 'Instant transfer to any bank'],
            ['name' => 'Buy Airtime', 'cat' => 'Bills', 'route' => '/services/airtime', 'desc' => 'MTN, Airtel, Glo, 9mobile'],
            ['name' => 'Buy Data', 'cat' => 'Bills', 'route' => '/services/data', 'desc' => 'Daily, weekly and monthly data'],
            ['name' => 'Electricity Bill', 'cat' => 'Bills', 'route' => '/services/electricity', 'desc' => 'IKEDC, EKEDC, AEDC and more'],
            ['name' => 'Cable TV', 'cat' => 'Bills', 'route' => '/services/cable', 'desc' => 'DStv, GOtv, StarTimes'],
            ['name' => 'Virtual Cards', 'cat' => 'Cards', 'route' => '/cards', 'desc' => 'USD & NGN virtual debit cards'],
            ['name' => 'Virtual Numbers', 'cat' => 'Digital', 'route' => '/numbers', 'desc' => 'US, UK, CA disposable SMS numbers'],
            ['name' => 'Exam PINs', 'cat' => 'Education', 'route' => '/products', 'desc' => 'WAEC, NECO, JAMB, NABTEB'],
            ['name' => 'Gift Cards', 'cat' => 'Digital', 'route' => '/products', 'desc' => 'Apple, Amazon, Google Play, Steam'],
            ['name' => 'Social Boost', 'cat' => 'Promotion', 'route' => '/services/social', 'desc' => 'Instagram, TikTok, YouTube growth'],
            ['name' => 'Flight Tickets', 'cat' => 'Travel', 'route' => '/services/flights', 'desc' => 'Local and international flights'],
            ['name' => 'Bus Tickets', 'cat' => 'Travel', 'route' => '/services/bus', 'desc' => 'Intercity interstate bus travel'],
        ];

        $matchedServices = array_values(array_filter($allServices, function ($s) use ($q) {
            return stripos($s['name'], $q) !== false ||
                stripos($s['cat'], $q) !== false ||
                stripos($s['desc'], $q) !== false;
        }));

        return response()->json([
            'success' => true,
            'data' => [
                'transactions' => $txs->map(function ($t) {
                    return [
                        'id' => $t->id,
                        'reference' => $t->reference,
                        'title' => $t->title,
                        'category' => $t->category,
                        'amount' => (float) $t->amount,
                        'type' => $t->type,
                        'status' => $t->status,
                        'date' => $t->created_at->format('d M · H:i'),
                    ];
                }),
                'services' => $matchedServices,
            ],
        ]);
    }

    /**
     * Rewards & Referrals Overview
     */
    public function rewards(Request $request)
    {
        $user = $request->user() ?: User::first();
        $code = 'PTR-' . strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $user->first_name ?: 'USER'), 0, 4)) . $user->id;

        return response()->json([
            'success' => true,
            'data' => [
                'referral_code' => $code,
                'referral_link' => "https://ledgerpay.example/join/{$code}",
                'total_referred' => 4,
                'total_earned' => 8500.00,
                'cashback_balance' => 1250.00,
                'active_promos' => [
                    ['code' => 'PAYTREL500', 'discount' => '₦500 bonus', 'desc' => 'On your first electricity bill'],
                    ['code' => 'AIRTIME10', 'discount' => '10% Cashback', 'desc' => 'On airtime recharge over ₦2,000'],
                    ['code' => 'BOOST20', 'discount' => '20% Off', 'desc' => 'On all TikTok & IG Social Boost orders'],
                ],
                'referral_history' => [
                    ['name' => 'Chinedu N.', 'reward' => '+₦2,000', 'status' => 'Rewarded', 'date' => '12 Nov'],
                    ['name' => 'Tunde B.', 'reward' => '+₦2,000', 'status' => 'Rewarded', 'date' => '05 Nov'],
                    ['name' => 'Ngozi A.', 'reward' => '+₦2,500', 'status' => 'Rewarded', 'date' => '28 Oct'],
                    ['name' => 'Funke A.', 'reward' => '+₦2,000', 'status' => 'Rewarded', 'date' => '14 Oct'],
                ],
            ],
        ]);
    }

    /**
     * Redeem Promo Code
     */
    public function redeemPromo(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $user = $request->user() ?: User::first();
        $bonus = 500.00;
        $user->increment('wallet_balance', $bonus);

        return response()->json([
            'success' => true,
            'message' => "Promo code {$request->code} redeemed successfully! ₦500 added to your wallet.",
            'bonus' => $bonus,
            'new_balance' => (float) $user->fresh()->wallet_balance,
        ]);
    }

    /**
     * Submit Support Ticket
     */
    public function submitSupport(Request $request)
    {
        $request->validate([
            'subject' => 'required|string',
            'message' => 'required|string',
            'transaction_ref' => 'nullable|string',
        ]);

        $user = $request->user() ?: User::first();
        $ticketNo = 'TKT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));

        \App\Models\TransactionIssue::create([
            'ticket_number' => $ticketNo,
            'full_name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone ?? '08035550142',
            'transaction_ref' => $request->transaction_ref,
            'transaction_type' => 'App Support',
            'amount' => 0.00,
            'transaction_date' => now(),
            'description' => "[{$request->subject}] {$request->message}",
            'status' => 'open',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Support ticket created. Our team will respond shortly.',
            'ticket_number' => $ticketNo,
        ]);
    }

    /**
     * FAQ Knowledge Base
     */
    public function faqs()
    {
        return response()->json([
            'success' => true,
            'data' => [
                [
                    'category' => 'Transfers & Funding',
                    'items' => [
                        ['q' => 'How long does a bank transfer take?', 'a' => 'Most bank transfers arrive within seconds. If a bank network is delayed, the transaction status will be marked Pending and settled within 10 minutes.'],
                        ['q' => 'How do I fund my wallet?', 'a' => 'You have an assigned Providus Bank virtual account. Simply make an electronic bank transfer from any Nigerian banking app directly to your account number.'],
                    ],
                ],
                [
                    'category' => 'Bills & Services',
                    'items' => [
                        ['q' => 'Where do I find my electricity token?', 'a' => 'Tokens are displayed immediately upon payment and are permanently saved in your transaction receipts.'],
                        ['q' => 'What happens if a bill payment fails?', 'a' => 'If a biller service fails to process your payment, the funds are instantly refunded to your LedgerPay wallet balance.'],
                    ],
                ],
                [
                    'category' => 'Virtual Cards & Numbers',
                    'items' => [
                        ['q' => 'Can I use virtual cards for international payments?', 'a' => 'Yes, LedgerPay USD virtual cards are accepted worldwide for Netflix, Apple, Spotify, Amazon, Google, and online shopping.'],
                        ['q' => 'How long are virtual numbers active?', 'a' => 'Temporary virtual phone numbers are active for 20 minutes to receive your SMS OTP verification codes.'],
                    ],
                ],
            ],
        ]);
    }
}
