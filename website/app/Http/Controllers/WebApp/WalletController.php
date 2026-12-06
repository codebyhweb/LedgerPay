<?php

namespace App\Http\Controllers\WebApp;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\Transaction;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    /**
     * Page 17: Wallet
     * Main wallet balance and available actions.
     */
    public function index()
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

        $recentTransactions = Transaction::where('user_id', $user->id)
            ->latest()
            ->take(6)
            ->get();

        $savedBanks = BankAccount::where('user_id', $user->id)->get();

        return view('webapp.wallet.index', [
            'user' => $user,
            'currentLimit' => $currentLimit,
            'todaySpent' => $todaySpent,
            'recentTransactions' => $recentTransactions,
            'savedBanks' => $savedBanks,
        ]);
    }

    /**
     * Page 18: Add Money
     * Funding methods and payment instructions.
     */
    public function addMoney()
    {
        $user = Auth::user();
        return view('webapp.wallet.add-money', [
            'user' => $user,
        ]);
    }

    /**
     * Page 19: Bank Transfer Funding
     * Customer's assigned virtual account details and transfer instructions.
     */
    public function bankTransferFunding()
    {
        $user = Auth::user();
        return view('webapp.wallet.bank-transfer', [
            'user' => $user,
        ]);
    }

    /**
     * Page 20: Card Funding
     * Add money through supported debit/credit cards.
     */
    public function cardFunding()
    {
        $user = Auth::user();
        return view('webapp.wallet.card-funding', [
            'user' => $user,
        ]);
    }

    /**
     * Process Card Funding (Simulated Instant Top-up)
     */
    public function processCardFunding(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100|max:500000',
            'card_number' => 'required|string|min:15',
            'expiry' => 'required|string',
            'cvv' => 'required|string|min:3|max:4',
        ]);

        $user = Auth::user();
        $amount = (float) $request->amount;
        $fee = 0.00; // LedgerPay card promo: zero card top-up fees

        // Update balance
        $user->increment('wallet_balance', $amount);

        // Record transaction
        $ref = 'PT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $last4 = substr(preg_replace('/\D/', '', $request->card_number), -4) ?: '4242';

        $tx = Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => "Debit Card Top-up (•••• {$last4})",
            'category' => 'Wallet Funding',
            'amount' => $amount,
            'fee' => $fee,
            'type' => 'credit',
            'status' => 'successful',
            'recipient_name' => $user->name,
            'recipient_account' => $user->virtual_account_number,
            'recipient_bank' => 'LedgerPay Card Switch',
            'sender_name' => "Card ending in {$last4}",
            'narration' => 'Instant wallet card funding',
            'channel' => 'card',
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Wallet Funded via Card',
            'message' => "₦" . number_format($amount, 2) . " has been credited to your LedgerPay wallet from card ending in {$last4}.",
            'category' => 'wallet',
            'action_url' => route('app.banking.receipt', $ref),
        ]);

        return redirect()->route('app.banking.receipt', $ref)->with('flash_success', 'Wallet funded successfully!');
    }

    /**
     * Page 21: Withdraw Money
     * Withdrawal amount and destination account.
     */
    public function withdraw()
    {
        $user = Auth::user();
        $savedBanks = BankAccount::where('user_id', $user->id)->get();

        return view('webapp.wallet.withdraw', [
            'user' => $user,
            'savedBanks' => $savedBanks,
        ]);
    }

    /**
     * Process Withdrawal
     */
    public function processWithdraw(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'amount' => 'required|numeric|min:500|max:' . ($user->wallet_balance ?? 0),
            'bank_account_id' => 'required|exists:bank_accounts,id',
        ]);

        $bankAccount = BankAccount::where('user_id', $user->id)->findOrFail($request->bank_account_id);
        $amount = (float) $request->amount;
        $fee = 10.00; // Flat ₦10 settlement fee
        $totalDebit = $amount + $fee;

        if ($user->wallet_balance < $totalDebit) {
            return back()->withInput()->with('flash_error', 'Insufficient wallet balance to cover withdrawal amount and ₦10.00 transfer fee.');
        }

        // Deduct balance
        $user->decrement('wallet_balance', $totalDebit);

        $ref = 'PT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $tx = Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => $bankAccount->account_name,
            'category' => 'Bank Transfer',
            'amount' => $amount,
            'fee' => $fee,
            'type' => 'debit',
            'status' => 'successful',
            'recipient_name' => $bankAccount->account_name,
            'recipient_account' => $bankAccount->account_number,
            'recipient_bank' => $bankAccount->bank_name,
            'sender_name' => $user->name,
            'narration' => 'Wallet balance withdrawal to personal bank account',
            'channel' => 'transfer',
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Withdrawal Successful',
            'message' => "₦" . number_format($amount, 2) . " was withdrawn to {$bankAccount->bank_name} ({$bankAccount->account_number}).",
            'category' => 'transfers',
            'action_url' => route('app.banking.receipt', $ref),
        ]);

        return redirect()->route('app.banking.receipt', $ref)->with('flash_success', 'Withdrawal completed successfully!');
    }

    /**
     * Page 28: Wallet Statements
     * Downloadable wallet statements and transaction history.
     */
    public function statements()
    {
        $user = Auth::user();
        $transactions = Transaction::where('user_id', $user->id)->latest()->take(20)->get();

        return view('webapp.wallet.statements', [
            'user' => $user,
            'transactions' => $transactions,
        ]);
    }

    /**
     * Download CSV Statement
     */
    public function downloadStatement(Request $request)
    {
        $user = Auth::user();
        $period = $request->query('period', '30days');

        $query = Transaction::where('user_id', $user->id)->latest();
        if ($period === 'this_month') {
            $query->where('created_at', '>=', now()->startOfMonth());
        } elseif ($period === 'last_month') {
            $query->whereBetween('created_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()]);
        } else {
            $query->where('created_at', '>=', now()->subDays(30));
        }

        $records = $query->get();

        $filename = "LedgerPay_Statement_{$user->id}_" . date('Ymd_His') . ".csv";
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($records, $user) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['LedgerPay Customer Account Statement']);
            fputcsv($file, ['Account Holder', $user->name]);
            fputcsv($file, ['Virtual Account', $user->virtual_account_number . ' (' . ($user->partner_bank ?? 'Providus Bank') . ')']);
            fputcsv($file, ['Generated On', now()->toDateTimeString()]);
            fputcsv($file, []);
            fputcsv($file, ['Date', 'Reference', 'Description', 'Category', 'Type', 'Amount (NGN)', 'Fee (NGN)', 'Status']);

            foreach ($records as $r) {
                fputcsv($file, [
                    $r->created_at->format('Y-m-d H:i:s'),
                    $r->reference,
                    $r->title,
                    $r->category,
                    strtoupper($r->type),
                    $r->amount,
                    $r->fee,
                    strtoupper($r->status),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Page 29: Transaction Limits
     * Applicable daily, monthly and per-transaction limits.
     */
    public function limits()
    {
        $user = Auth::user();

        $tier = $user->kyc_tier ?? 1;
        $tierLimits = [
            1 => [
                'name' => 'Tier 1 — Basic',
                'daily' => 50000.00,
                'single' => 20000.00,
                'max_balance' => 300000.00,
                'requirements' => 'Verified phone number and full name',
            ],
            2 => [
                'name' => 'Tier 2 — Standard',
                'daily' => 500000.00,
                'single' => 200000.00,
                'max_balance' => 5000000.00,
                'requirements' => 'Bank Verification Number (BVN) verified',
            ],
            3 => [
                'name' => 'Tier 3 — Premium',
                'daily' => 5000000.00,
                'single' => 2000000.00,
                'max_balance' => 50000000.00,
                'requirements' => 'National Identity Number (NIN) & Proof of address verified',
            ],
        ];

        $todaySpent = Transaction::where('user_id', $user->id)
            ->where('type', 'debit')
            ->where('status', 'successful')
            ->whereDate('created_at', today())
            ->sum('amount');

        $activeLimit = $tierLimits[$tier] ?? $tierLimits[1];
        $remainingLimit = max(0, $activeLimit['daily'] - $todaySpent);

        return view('webapp.wallet.limits', [
            'user' => $user,
            'tier' => $tier,
            'tierLimits' => $tierLimits,
            'todaySpent' => $todaySpent,
            'activeLimit' => $activeLimit,
            'remainingLimit' => $remainingLimit,
        ]);
    }
}
