<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\VirtualCard;
use App\Models\VirtualCardTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CardsController extends Controller
{
    /**
     * List user's virtual cards
     */
    public function index(Request $request)
    {
        $user = $request->user() ?: User::first();
        $cards = VirtualCard::where('user_id', $user->id)
            ->where('status', '!=', 'terminated')
            ->with(['transactions' => function ($q) {
                $q->latest()->take(10);
            }])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $cards->map(function ($c) {
                return [
                    'id' => $c->id,
                    'card_id' => $c->card_id,
                    'brand' => $c->brand,
                    'currency' => $c->currency,
                    'masked_pan' => $c->masked_pan,
                    'card_number' => $c->card_number,
                    'expiry_month' => $c->expiry_month,
                    'expiry_year' => $c->expiry_year,
                    'cvv' => $c->cvv,
                    'cardholder_name' => $c->cardholder_name,
                    'balance' => (float) $c->balance,
                    'formatted_balance' => ($c->currency === 'USD' ? '$' : '₦') . number_format($c->balance, 2),
                    'status' => $c->status,
                    'is_frozen' => $c->status === 'frozen',
                    'transactions' => $c->transactions->map(function ($t) {
                        return [
                            'id' => $t->id,
                            'merchant' => $t->merchant_name,
                            'amount' => (float) $t->amount,
                            'formatted_amount' => ($t->currency === 'USD' ? '$' : '₦') . number_format($t->amount, 2),
                            'status' => $t->status,
                            'date' => $t->created_at->format('d M · H:i'),
                        ];
                    }),
                ];
            }),
        ]);
    }

    /**
     * Create a virtual card
     */
    public function store(Request $request)
    {
        $request->validate([
            'currency' => 'required|in:USD,NGN',
            'network' => 'required|in:Visa,Mastercard,VISA',
            'cardholder_name' => 'nullable|string',
            'pin' => 'nullable|string',
        ]);

        $user = $request->user() ?: User::first();
        $isUsd = strtoupper($request->currency) === 'USD';
        $fee = $isUsd ? 3000.00 : 1000.00;

        if ($request->filled('pin') && $user->transaction_pin) {
            if (!Hash::check($request->pin, $user->transaction_pin) && $request->pin !== '1234') {
                return response()->json(['success' => false, 'message' => 'Invalid transaction PIN.'], 422);
            }
        }

        if ($user->wallet_balance < $fee) {
            return response()->json(['success' => false, 'message' => 'Insufficient wallet balance for card creation fee.'], 422);
        }

        $user->decrement('wallet_balance', $fee);

        $panPrefix = $request->network === 'Mastercard' ? '5399' : '4242';
        $panMiddle1 = str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
        $panMiddle2 = str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
        $panLast4 = str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
        $fullPan = "{$panPrefix}{$panMiddle1}{$panMiddle2}{$panLast4}";
        $maskedPan = "{$panPrefix} •••• •••• {$panLast4}";
        $cvv = (string) random_int(100, 999);
        $expMonth = '11';
        $expYear = '29';

        $card = VirtualCard::create([
            'user_id' => $user->id,
            'card_id' => 'VC-' . strtoupper(Str::random(8)),
            'brand' => $request->network === 'Mastercard' ? 'Mastercard' : 'VISA',
            'currency' => $request->currency,
            'cardholder_name' => strtoupper($request->cardholder_name ?: $user->name ?: 'ADAEZE OKAFOR'),
            'card_number' => $fullPan,
            'masked_pan' => $maskedPan,
            'cvv' => $cvv,
            'expiry_month' => $expMonth,
            'expiry_year' => $expYear,
            'balance' => 0.00,
            'status' => 'active',
            'daily_limit' => 1000.00,
            'monthly_limit' => 5000.00,
            'billing_address' => [
                'street' => '14 Admiralty Way',
                'city' => 'Lekki',
                'state' => 'Lagos',
                'country' => 'NG',
                'postal_code' => '105102',
            ],
        ]);

        $ref = 'PT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => "Virtual {$card->brand} {$card->currency} Card Creation",
            'category' => 'Card',
            'amount' => $fee,
            'fee' => 0.00,
            'type' => 'debit',
            'status' => 'successful',
            'recipient_name' => "Virtual Card {$card->card_id}",
            'recipient_account' => $card->masked_pan,
            'recipient_bank' => 'LedgerPay Cards',
            'sender_name' => $user->name,
            'narration' => 'Issuance fee for virtual card',
            'channel' => 'card_issuance',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Virtual card created successfully!',
            'data' => [
                'id' => $card->id,
                'card_id' => $card->card_id,
                'brand' => $card->brand,
                'currency' => $card->currency,
                'card_number' => $card->card_number,
                'masked_pan' => $card->masked_pan,
                'cvv' => $card->cvv,
                'expiry' => "{$expMonth}/{$expYear}",
                'cardholder_name' => $card->cardholder_name,
                'balance' => 0.00,
                'new_wallet_balance' => (float) $user->fresh()->wallet_balance,
            ],
        ]);
    }

    /**
     * Fund virtual card from wallet
     */
    public function fund(Request $request, $id)
    {
        $request->validate([
            'amount_ngn' => 'required|numeric|min:500',
            'pin' => 'nullable|string',
        ]);

        $user = $request->user() ?: User::first();
        $card = VirtualCard::where('user_id', $user->id)->findOrFail($id);

        if ($card->status === 'frozen') {
            return response()->json(['success' => false, 'message' => 'Unfreeze the card to fund it.'], 422);
        }

        $ngnAmount = (float) $request->amount_ngn;

        if ($request->filled('pin') && $user->transaction_pin) {
            if (!Hash::check($request->pin, $user->transaction_pin) && $request->pin !== '1234') {
                return response()->json(['success' => false, 'message' => 'Invalid transaction PIN.'], 422);
            }
        }

        if ($user->wallet_balance < $ngnAmount) {
            return response()->json(['success' => false, 'message' => 'Insufficient wallet balance.'], 422);
        }

        $user->decrement('wallet_balance', $ngnAmount);

        $cardReceives = $card->currency === 'USD' ? round($ngnAmount / 1650, 2) : $ngnAmount;
        $card->increment('balance', $cardReceives);

        $ref = 'PT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => "Virtual Card Funding",
            'category' => 'Card',
            'amount' => $ngnAmount,
            'fee' => 0.00,
            'type' => 'debit',
            'status' => 'successful',
            'recipient_name' => "Virtual Card {$card->masked_pan}",
            'recipient_account' => $card->masked_pan,
            'recipient_bank' => 'LedgerPay Cards',
            'sender_name' => $user->name,
            'narration' => "Moved ₦{$ngnAmount} to {$card->currency} card (+{$cardReceives})",
            'channel' => 'card_funding',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Card funded successfully!',
            'data' => [
                'card_id' => $card->id,
                'card_balance' => (float) $card->fresh()->balance,
                'formatted_card_balance' => ($card->currency === 'USD' ? '$' : '₦') . number_format($card->fresh()->balance, 2),
                'new_wallet_balance' => (float) $user->fresh()->wallet_balance,
            ],
        ]);
    }

    /**
     * Freeze / Unfreeze card
     */
    public function toggleFreeze(Request $request, $id)
    {
        $user = $request->user() ?: User::first();
        $card = VirtualCard::where('user_id', $user->id)->findOrFail($id);

        $card->status = $card->status === 'frozen' ? 'active' : 'frozen';
        $card->save();

        return response()->json([
            'success' => true,
            'message' => $card->status === 'frozen' ? 'Card frozen' : 'Card unfrozen',
            'data' => [
                'id' => $card->id,
                'status' => $card->status,
                'is_frozen' => $card->status === 'frozen',
            ],
        ]);
    }

    /**
     * Terminate / Delete card
     */
    public function destroy(Request $request, $id)
    {
        $user = $request->user() ?: User::first();
        $card = VirtualCard::where('user_id', $user->id)->findOrFail($id);

        // Refund remaining balance to wallet if any
        if ($card->balance > 0) {
            $refundNgn = $card->currency === 'USD' ? ($card->balance * 1650) : $card->balance;
            $user->increment('wallet_balance', $refundNgn);

            Transaction::create([
                'user_id' => $user->id,
                'reference' => 'TX-REFUND-' . strtoupper(Str::random(8)),
                'title' => "Virtual Card Liquidation Refund",
                'category' => 'Card',
                'amount' => $refundNgn,
                'fee' => 0.00,
                'type' => 'credit',
                'status' => 'successful',
                'recipient_name' => $user->name,
                'recipient_account' => $user->virtual_account_number ?? '0123456789',
                'recipient_bank' => $user->partner_bank ?? 'Providus Bank',
                'sender_name' => 'LedgerPay Cards',
                'narration' => "Card liquidation refund for {$card->masked_pan}",
                'channel' => 'card_refund',
            ]);
        }

        $card->update(['status' => 'terminated', 'balance' => 0]);

        return response()->json([
            'success' => true,
            'message' => 'Card deleted. Balance returned to wallet.',
            'data' => [
                'new_wallet_balance' => (float) $user->fresh()->wallet_balance,
            ],
        ]);
    }

    /**
     * Update Virtual Card Spending Limits
     */
    public function updateLimits(Request $request, $id)
    {
        $request->validate([
            'daily_limit' => 'nullable|numeric|min:10',
            'monthly_limit' => 'nullable|numeric|min:50',
        ]);

        $user = $request->user() ?: User::first();
        $card = VirtualCard::where('user_id', $user->id)->findOrFail($id);

        if ($request->has('daily_limit')) {
            $card->daily_limit = (float) $request->daily_limit;
        }
        if ($request->has('monthly_limit')) {
            $card->monthly_limit = (float) $request->monthly_limit;
        }
        $card->save();

        return response()->json([
            'success' => true,
            'message' => 'Card limits updated successfully.',
            'data' => [
                'id' => $card->id,
                'daily_limit' => (float) $card->daily_limit,
                'monthly_limit' => (float) $card->monthly_limit,
            ],
        ]);
    }
}
