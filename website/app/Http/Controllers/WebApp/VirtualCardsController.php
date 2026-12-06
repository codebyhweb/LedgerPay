<?php

namespace App\Http\Controllers\WebApp;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\VirtualCard;
use App\Models\VirtualCardTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class VirtualCardsController extends Controller
{
    protected float $usdExchangeRate = 1500.00; // ₦1,500 per $1 USD
    protected float $cardIssuanceFeeNgn = 2000.00; // ₦2,000 issuance fee

    /**
     * Page 57: Virtual Cards Dashboard
     * Card overview and available card actions.
     */
    public function dashboard()
    {
        /** @var User $user */
        $user = Auth::user();

        $cards = VirtualCard::where('user_id', $user->id)
            ->where('status', '!=', 'terminated')
            ->latest()
            ->get();

        $activeCard = $cards->first();

        $totalUsdBalance = $cards->where('currency', 'USD')->sum('balance');
        $totalNgnBalance = $cards->where('currency', 'NGN')->sum('balance');

        $cardIds = $cards->pluck('id')->toArray();
        $recentTransactions = VirtualCardTransaction::whereIn('virtual_card_id', $cardIds)
            ->latest()
            ->take(6)
            ->get();

        $monthlySpend = VirtualCardTransaction::whereIn('virtual_card_id', $cardIds)
            ->where('status', 'successful')
            ->where('created_at', '>=', now()->startOfMonth())
            ->sum('billing_amount');

        return view('webapp.cards.dashboard', [
            'user' => $user,
            'cards' => $cards,
            'activeCard' => $activeCard,
            'totalUsdBalance' => $totalUsdBalance,
            'totalNgnBalance' => $totalNgnBalance,
            'usdExchangeRate' => $this->usdExchangeRate,
            'recentTransactions' => $recentTransactions,
            'monthlySpend' => $monthlySpend,
        ]);
    }

    /**
     * Page 58: Create Virtual Card
     * Select supported card type and currency.
     */
    public function create()
    {
        $user = Auth::user();

        return view('webapp.cards.create', [
            'user' => $user,
            'usdExchangeRate' => $this->usdExchangeRate,
            'issuanceFee' => $this->cardIssuanceFeeNgn,
        ]);
    }

    /**
     * Store a newly created Virtual Card
     */
    public function store(Request $request)
    {
        $request->validate([
            'brand' => 'required|in:VISA,Mastercard',
            'currency' => 'required|in:USD,NGN',
            'cardholder_name' => 'required|string|max:100',
            'initial_funding' => 'required|numeric|min:0|max:5000',
            'transaction_pin' => 'required|digits:4',
        ]);

        /** @var User $user */
        $user = Auth::user();

        // Verify PIN if user has one set
        if ($user->transaction_pin && !Hash::check($request->transaction_pin, $user->transaction_pin)) {
            return back()->withInput()->withErrors(['transaction_pin' => 'Incorrect transaction PIN entered.']);
        }

        // Calculate total cost in NGN
        $initialAmount = (float)$request->initial_funding;
        $currency = $request->currency;
        $fundingCostNgn = $currency === 'USD' ? ($initialAmount * $this->usdExchangeRate) : $initialAmount;
        $totalCostNgn = $this->cardIssuanceFeeNgn + $fundingCostNgn;

        if ($user->wallet_balance < $totalCostNgn) {
            return back()->withInput()->withErrors([
                'initial_funding' => 'Insufficient wallet balance. You need ₦' . number_format($totalCostNgn, 2) . ' (Fee: ₦' . number_format($this->cardIssuanceFeeNgn, 2) . ' + Initial Funding: ₦' . number_format($fundingCostNgn, 2) . ').'
            ]);
        }

        // Deduct wallet balance
        $user->wallet_balance -= $totalCostNgn;
        $user->save();

        // Record issuance transaction
        Transaction::create([
            'user_id' => $user->id,
            'reference' => 'TX-VCARD-' . strtoupper(Str::random(10)),
            'title' => "Virtual {$request->brand} {$currency} Card Creation",
            'type' => 'debit',
            'category' => 'card_issuance',
            'amount' => $totalCostNgn,
            'fee' => $this->cardIssuanceFeeNgn,
            'status' => 'successful',
            'narration' => "Virtual {$request->brand} {$currency} Card Creation (" . ($currency === 'USD' ? "\${$initialAmount}" : "₦{$initialAmount}") . " initial funding)",
        ]);

        // Generate synthetic card attributes
        $cardId = 'VC-' . rand(1000, 9999);
        $binPrefix = $request->brand === 'VISA' ? '4182' : '5399';
        $fullPan = $binPrefix . ' ' . rand(1000, 9999) . ' ' . rand(1000, 9999) . ' ' . rand(1000, 9999);
        $maskedPan = '•••• •••• •••• ' . substr(str_replace(' ', '', $fullPan), -4);
        $expiryMonth = str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT);
        $expiryYear = (string)(date('Y') + 3);
        $cvv = (string)rand(100, 999);

        $billingAddress = $currency === 'USD' ? [
            'street' => '1201 N Orange St, Suite 7100',
            'city' => 'Wilmington',
            'state' => 'Delaware (DE)',
            'postal_code' => '19801',
            'country' => 'United States'
        ] : [
            'street' => 'Plot 14 Admiralty Way, Lekki Phase 1',
            'city' => 'Lagos',
            'state' => 'Lagos State',
            'postal_code' => '105102',
            'country' => 'Nigeria'
        ];

        $card = VirtualCard::create([
            'user_id' => $user->id,
            'card_id' => $cardId,
            'brand' => $request->brand,
            'card_type' => 'virtual',
            'currency' => $currency,
            'cardholder_name' => strtoupper($request->cardholder_name),
            'masked_pan' => $maskedPan,
            'encrypted_pan' => encrypt($fullPan),
            'expiry_month' => $expiryMonth,
            'expiry_year' => $expiryYear,
            'encrypted_cvv' => encrypt($cvv),
            'billing_address' => $billingAddress,
            'balance' => $initialAmount,
            'status' => 'active',
            'daily_limit' => $currency === 'USD' ? 2500.00 : 2500000.00,
            'monthly_limit' => $currency === 'USD' ? 15000.00 : 15000000.00,
            'online_payments_enabled' => true,
            'international_enabled' => true,
            'notifications_enabled' => true,
        ]);

        if ($initialAmount > 0) {
            VirtualCardTransaction::create([
                'virtual_card_id' => $card->id,
                'user_id' => $user->id,
                'reference' => 'VCT-' . strtoupper(Str::random(10)),
                'merchant_name' => 'LedgerPay Wallet Initial Top-Up',
                'merchant_category' => 'Card Funding',
                'merchant_city' => 'LedgerPay Systems',
                'amount' => $initialAmount,
                'currency' => $currency,
                'billing_amount' => $initialAmount,
                'billing_currency' => $currency,
                'status' => 'successful',
            ]);
        }

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Virtual Card Created',
            'message' => "Your new {$request->brand} {$currency} virtual card ({$cardId}) is active and ready for online payments.",
            'type' => 'transaction',
        ]);

        return redirect()->route('app.cards.details', $card->id)->with('success', "Virtual {$card->brand} {$card->currency} card created successfully!");
    }

    /**
     * Page 59: Card Details
     * Cardholder information and issuance details.
     */
    public function details($id)
    {
        $user = Auth::user();
        $card = VirtualCard::where('user_id', $user->id)->findOrFail($id);
        $transactions = $card->transactions()->take(10)->get();

        return view('webapp.cards.details', [
            'user' => $user,
            'card' => $card,
            'transactions' => $transactions,
            'usdExchangeRate' => $this->usdExchangeRate,
        ]);
    }

    /**
     * Page 60: Card Management
     * Active, frozen, blocked and expired cards.
     */
    public function manage(Request $request)
    {
        $user = Auth::user();
        $status = $request->query('status', 'all');

        $query = VirtualCard::where('user_id', $user->id);
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        $cards = $query->latest()->get();

        return view('webapp.cards.manage', [
            'user' => $user,
            'cards' => $cards,
            'currentStatus' => $status,
        ]);
    }

    /**
     * Page 61: View Card Details (Secure Reveal)
     * Securely reveal card number, expiry and CVV where permitted.
     */
    public function reveal(Request $request, $id)
    {
        $request->validate([
            'transaction_pin' => 'required|digits:4',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $card = VirtualCard::where('user_id', $user->id)->findOrFail($id);

        if ($user->transaction_pin && !Hash::check($request->transaction_pin, $user->transaction_pin)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid transaction PIN. Details kept hidden for your security.'
            ], 422);
        }

        try {
            $pan = decrypt($card->encrypted_pan);
            $cvv = decrypt($card->encrypted_cvv);
        } catch (\Exception $e) {
            $pan = $card->masked_pan;
            $cvv = '•••';
        }

        return response()->json([
            'success' => true,
            'card_id' => $card->card_id,
            'pan' => $pan,
            'expiry' => "{$card->expiry_month}/{$card->expiry_year}",
            'cvv' => $cvv,
            'cardholder' => $card->cardholder_name,
            'billing_address' => $card->billing_address,
        ]);
    }

    /**
     * Page 62: Fund Virtual Card
     * Add funds from an eligible LedgerPay balance.
     */
    public function fund($id)
    {
        $user = Auth::user();
        $card = VirtualCard::where('user_id', $user->id)->findOrFail($id);

        if ($card->status !== 'active') {
            return redirect()->route('app.cards.details', $card->id)->with('error', 'Cannot fund a non-active card. Please unfreeze it first.');
        }

        return view('webapp.cards.fund', [
            'user' => $user,
            'card' => $card,
            'usdExchangeRate' => $this->usdExchangeRate,
        ]);
    }

    /**
     * Process Virtual Card Funding
     */
    public function processFund(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'transaction_pin' => 'required|digits:4',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $card = VirtualCard::where('user_id', $user->id)->findOrFail($id);

        if ($card->status !== 'active') {
            return back()->with('error', 'Card must be active to receive funds.');
        }

        if ($user->transaction_pin && !Hash::check($request->transaction_pin, $user->transaction_pin)) {
            return back()->withErrors(['transaction_pin' => 'Incorrect transaction PIN entered.']);
        }

        $fundingAmount = (float)$request->amount;
        $costInNgn = $card->currency === 'USD' ? ($fundingAmount * $this->usdExchangeRate) : $fundingAmount;

        if ($user->wallet_balance < $costInNgn) {
            return back()->withErrors(['amount' => "Insufficient wallet balance. Total required: ₦" . number_format($costInNgn, 2)]);
        }

        // Deduct wallet & credit card
        $user->wallet_balance -= $costInNgn;
        $user->save();

        $card->balance += $fundingAmount;
        $card->save();

        // Record main wallet transaction
        Transaction::create([
            'user_id' => $user->id,
            'reference' => 'TX-FUND-' . strtoupper(Str::random(10)),
            'title' => "Funded {$card->brand} Virtual Card",
            'type' => 'debit',
            'category' => 'card_funding',
            'amount' => $costInNgn,
            'fee' => 0.00,
            'status' => 'successful',
            'narration' => "Funded {$card->brand} Virtual Card ({$card->card_id}) with " . ($card->currency === 'USD' ? "\${$fundingAmount}" : "₦{$fundingAmount}"),
        ]);

        // Record virtual card transaction
        VirtualCardTransaction::create([
            'virtual_card_id' => $card->id,
            'user_id' => $user->id,
            'reference' => 'VCT-FND-' . strtoupper(Str::random(10)),
            'merchant_name' => 'LedgerPay Wallet Funding',
            'merchant_category' => 'Wallet Top-Up',
            'merchant_city' => 'Lagos',
            'amount' => $fundingAmount,
            'currency' => $card->currency,
            'billing_amount' => $fundingAmount,
            'billing_currency' => $card->currency,
            'status' => 'successful',
        ]);

        return redirect()->route('app.cards.details', $card->id)->with('success', "Card funded successfully with " . ($card->currency === 'USD' ? "\${$fundingAmount}" : "₦{$fundingAmount}") . "!");
    }

    /**
     * Page 63: Withdraw Card Balance
     * Supported card-to-wallet withdrawals, if permitted.
     */
    public function withdraw($id)
    {
        $user = Auth::user();
        $card = VirtualCard::where('user_id', $user->id)->findOrFail($id);

        return view('webapp.cards.withdraw', [
            'user' => $user,
            'card' => $card,
            'usdExchangeRate' => $this->usdExchangeRate,
        ]);
    }

    /**
     * Process Card-to-Wallet Withdrawal
     */
    public function processWithdraw(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'transaction_pin' => 'required|digits:4',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $card = VirtualCard::where('user_id', $user->id)->findOrFail($id);

        if ($user->transaction_pin && !Hash::check($request->transaction_pin, $user->transaction_pin)) {
            return back()->withErrors(['transaction_pin' => 'Incorrect transaction PIN entered.']);
        }

        $withdrawAmount = (float)$request->amount;
        if ($card->balance < $withdrawAmount) {
            return back()->withErrors(['amount' => "Amount exceeds available card balance (" . ($card->currency === 'USD' ? "\${$card->balance}" : "₦{$card->balance}") . ")."]);
        }

        $payoutNgn = $card->currency === 'USD' ? ($withdrawAmount * $this->usdExchangeRate) : $withdrawAmount;

        // Debit card, credit wallet
        $card->balance -= $withdrawAmount;
        $card->save();

        $user->wallet_balance += $payoutNgn;
        $user->save();

        // Record main wallet credit
        Transaction::create([
            'user_id' => $user->id,
            'reference' => 'TX-CRDWTH-' . strtoupper(Str::random(10)),
            'title' => "Card Withdrawal Sweep",
            'type' => 'credit',
            'category' => 'card_withdrawal',
            'amount' => $payoutNgn,
            'fee' => 0.00,
            'status' => 'successful',
            'narration' => "Card withdrawal sweep from {$card->brand} ({$card->card_id})",
        ]);

        // Record virtual card debit
        VirtualCardTransaction::create([
            'virtual_card_id' => $card->id,
            'user_id' => $user->id,
            'reference' => 'VCT-WTH-' . strtoupper(Str::random(10)),
            'merchant_name' => 'LedgerPay Wallet Sweep',
            'merchant_category' => 'Card Withdrawal',
            'merchant_city' => 'Lagos',
            'amount' => -$withdrawAmount,
            'currency' => $card->currency,
            'billing_amount' => $withdrawAmount,
            'billing_currency' => $card->currency,
            'status' => 'successful',
        ]);

        return redirect()->route('app.cards.details', $card->id)->with('success', "Successfully swept " . ($card->currency === 'USD' ? "\${$withdrawAmount}" : "₦{$withdrawAmount}") . " to your main LedgerPay wallet (credited ₦" . number_format($payoutNgn, 2) . ")!");
    }

    /**
     * Page 64: Freeze / Unfreeze Card
     * Temporarily disable and reactivate a card.
     */
    public function toggleFreeze(Request $request, $id)
    {
        $user = Auth::user();
        $card = VirtualCard::where('user_id', $user->id)->findOrFail($id);

        if ($card->status === 'terminated') {
            return back()->with('error', 'Terminated cards cannot be unfrozen.');
        }

        if ($card->status === 'active') {
            $card->status = 'frozen';
            $message = 'Card frozen successfully. All pending and new online charges will be declined.';
        } else {
            $card->status = 'active';
            $message = 'Card unfrozen successfully. Online and POS payments are now active.';
        }

        $card->save();

        return back()->with('success', $message);
    }

    /**
     * Page 65: Card Transactions
     * View card spending and merchant information.
     */
    public function transactions(Request $request, $id = null)
    {
        $user = Auth::user();
        $cards = VirtualCard::where('user_id', $user->id)->get();

        $selectedCard = $id ? VirtualCard::where('user_id', $user->id)->find($id) : null;

        $query = VirtualCardTransaction::where('user_id', $user->id);
        if ($selectedCard) {
            $query->where('virtual_card_id', $selectedCard->id);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('merchant_name', 'like', "%{$s}%")
                  ->orWhere('merchant_category', 'like', "%{$s}%")
                  ->orWhere('reference', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query->latest()->paginate(15)->withQueryString();

        return view('webapp.cards.transactions', [
            'user' => $user,
            'cards' => $cards,
            'selectedCard' => $selectedCard,
            'transactions' => $transactions,
        ]);
    }

    /**
     * Page 66: Card Settings
     * Limits, notifications and security controls.
     */
    public function settings($id)
    {
        $user = Auth::user();
        $card = VirtualCard::where('user_id', $user->id)->findOrFail($id);

        return view('webapp.cards.settings', [
            'user' => $user,
            'card' => $card,
        ]);
    }

    /**
     * Update Card Settings
     */
    public function updateSettings(Request $request, $id)
    {
        $request->validate([
            'daily_limit' => 'required|numeric|min:10|max:10000000',
            'monthly_limit' => 'required|numeric|min:50|max:50000000',
        ]);

        $user = Auth::user();
        $card = VirtualCard::where('user_id', $user->id)->findOrFail($id);

        $card->update([
            'daily_limit' => $request->daily_limit,
            'monthly_limit' => $request->monthly_limit,
            'online_payments_enabled' => $request->has('online_payments_enabled'),
            'international_enabled' => $request->has('international_enabled'),
            'notifications_enabled' => $request->has('notifications_enabled'),
        ]);

        return back()->with('success', 'Card security settings and spending limits updated successfully.');
    }

    /**
     * Page 67: Card Termination
     * Permanently close a card.
     */
    public function terminate($id)
    {
        $user = Auth::user();
        $card = VirtualCard::where('user_id', $user->id)->findOrFail($id);

        return view('webapp.cards.terminate', [
            'user' => $user,
            'card' => $card,
            'usdExchangeRate' => $this->usdExchangeRate,
        ]);
    }

    /**
     * Confirm Card Termination & Sweep Balance
     */
    public function confirmTerminate(Request $request, $id)
    {
        $request->validate([
            'transaction_pin' => 'required|digits:4',
            'confirm_termination' => 'accepted',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $card = VirtualCard::where('user_id', $user->id)->findOrFail($id);

        if ($user->transaction_pin && !Hash::check($request->transaction_pin, $user->transaction_pin)) {
            return back()->withErrors(['transaction_pin' => 'Incorrect transaction PIN entered.']);
        }

        $remainingBalance = (float)$card->balance;
        $payoutNgn = $card->currency === 'USD' ? ($remainingBalance * $this->usdExchangeRate) : $remainingBalance;

        if ($remainingBalance > 0) {
            $user->wallet_balance += $payoutNgn;
            $user->save();

            Transaction::create([
                'user_id' => $user->id,
                'reference' => 'TX-TERM-' . strtoupper(Str::random(10)),
                'title' => "Terminated Card Balance Sweep",
                'type' => 'credit',
                'category' => 'card_closure_sweep',
                'amount' => $payoutNgn,
                'fee' => 0.00,
                'status' => 'successful',
                'narration' => "Balance sweep from terminated {$card->brand} Virtual Card ({$card->card_id})",
            ]);
        }

        $card->update([
            'balance' => 0.00,
            'status' => 'terminated',
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Virtual Card Terminated',
            'message' => "Your {$card->brand} card {$card->card_id} has been permanently terminated. Swept remaining balance: ₦" . number_format($payoutNgn, 2),
            'type' => 'security',
        ]);

        return redirect()->route('app.cards.dashboard')->with('success', "Card {$card->card_id} has been permanently terminated. " . ($remainingBalance > 0 ? "Remaining balance of ₦" . number_format($payoutNgn, 2) . " was swept back to your wallet." : ""));
    }
}
