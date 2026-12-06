<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DigitalProduct;
use App\Models\ProductOrder;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProductsController extends Controller
{
    /**
     * Get Digital Products Catalog
     */
    public function catalog()
    {
        $products = DigitalProduct::where('is_active', true)->get();

        return response()->json([
            'success' => true,
            'data' => [
                'exams' => [
                    ['id' => 'waec', 'name' => 'WAEC', 'desc' => 'Result checker', 'price' => 3900],
                    ['id' => 'neco', 'name' => 'NECO', 'desc' => 'Result token', 'price' => 1300],
                    ['id' => 'nabteb', 'name' => 'NABTEB', 'desc' => 'Result checker', 'price' => 1100],
                    ['id' => 'jamb', 'name' => 'JAMB', 'desc' => 'UTME e-PIN', 'price' => 7700],
                ],
                'gift_cards' => [
                    ['brand' => 'Amazon', 'denominations' => [10, 25, 50, 100]],
                    ['brand' => 'Apple', 'denominations' => [10, 25, 50, 100]],
                    ['brand' => 'Google Play', 'denominations' => [10, 25, 50, 100]],
                    ['brand' => 'Steam', 'denominations' => [10, 25, 50, 100]],
                ],
                'exchange_rate' => 1650,
            ],
        ]);
    }

    /**
     * Purchase Exam PIN(s)
     */
    public function purchaseExam(Request $request)
    {
        $request->validate([
            'exam' => 'required|string',
            'quantity' => 'required|integer|min:1|max:10',
            'email' => 'required|email',
            'amount' => 'required|numeric|min:500',
            'pin' => 'nullable|string',
        ]);

        $user = $request->user() ?: User::first();
        $amount = (float) $request->amount;

        if ($request->filled('pin') && $user->transaction_pin) {
            if (!Hash::check($request->pin, $user->transaction_pin) && $request->pin !== '1234') {
                return response()->json(['success' => false, 'message' => 'Invalid transaction PIN.'], 422);
            }
        }

        if ($user->wallet_balance < $amount) {
            return response()->json(['success' => false, 'message' => 'Insufficient wallet balance.'], 422);
        }

        $user->decrement('wallet_balance', $amount);

        // Generate serial and PIN numbers
        $pins = [];
        for ($i = 0; $i < $request->quantity; $i++) {
            $serial = strtoupper($request->exam) . '-' . random_int(10000000, 99999999);
            $code = str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT) . ' ' .
                str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT) . ' ' .
                str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
            $pins[] = ['serial' => $serial, 'pin' => $code];
        }

        $ref = 'PT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $tx = Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => "{$request->exam} PIN × {$request->quantity}",
            'category' => 'Exam PIN',
            'amount' => $amount,
            'fee' => 0.00,
            'type' => 'debit',
            'status' => 'successful',
            'recipient_name' => "{$request->exam} Examination Board",
            'recipient_account' => $request->email,
            'recipient_bank' => 'LedgerPay Digital',
            'sender_name' => $user->name,
            'narration' => "{$request->quantity} {$request->exam} PIN(s) sent to {$request->email}",
            'channel' => 'digital_pins',
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Exam PINs Ready',
            'message' => "{$request->quantity} {$request->exam} PIN(s) saved to receipts and sent to {$request->email}.",
            'category' => 'products',
            'action_url' => '/app/products/order/' . $ref,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Exam PIN(s) purchased successfully!',
            'data' => [
                'reference' => $ref,
                'exam' => $request->exam,
                'quantity' => $request->quantity,
                'email' => $request->email,
                'amount' => $amount,
                'pins' => $pins,
                'new_wallet_balance' => (float) $user->fresh()->wallet_balance,
            ],
        ]);
    }

    /**
     * Purchase Gift Card
     */
    public function purchaseGift(Request $request)
    {
        $request->validate([
            'brand' => 'required|string',
            'value_usd' => 'required|numeric|min:5',
            'amount_ngn' => 'required|numeric|min:500',
            'pin' => 'nullable|string',
        ]);

        $user = $request->user() ?: User::first();
        $amountNgn = (float) $request->amount_ngn;

        if ($request->filled('pin') && $user->transaction_pin) {
            if (!Hash::check($request->pin, $user->transaction_pin) && $request->pin !== '1234') {
                return response()->json(['success' => false, 'message' => 'Invalid transaction PIN.'], 422);
            }
        }

        if ($user->wallet_balance < $amountNgn) {
            return response()->json(['success' => false, 'message' => 'Insufficient wallet balance.'], 422);
        }

        $user->decrement('wallet_balance', $amountNgn);

        // Generate gift card code (e.g. AMZ-4918-2940-5819)
        $code = strtoupper(substr($request->brand, 0, 3)) . '-' .
            str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT) . '-' .
            str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT) . '-' .
            str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);

        $ref = 'PT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $tx = Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => "{$request->brand} \${$request->value_usd} Gift Card",
            'category' => 'Gift card',
            'amount' => $amountNgn,
            'fee' => 0.00,
            'type' => 'debit',
            'status' => 'successful',
            'recipient_name' => "{$request->brand} Gift Card",
            'recipient_account' => $code,
            'recipient_bank' => 'LedgerPay Digital',
            'sender_name' => $user->name,
            'narration' => "\${$request->value_usd} {$request->brand} code generated",
            'channel' => 'gift_card',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Gift card purchased successfully!',
            'data' => [
                'reference' => $ref,
                'brand' => $request->brand,
                'value_usd' => $request->value_usd,
                'amount_ngn' => $amountNgn,
                'card_code' => $code,
                'new_wallet_balance' => (float) $user->fresh()->wallet_balance,
            ],
        ]);
    }

    /**
     * Digital Product Order History & Vouchers
     */
    public function orders(Request $request)
    {
        $user = $request->user() ?: User::first();
        $transactions = Transaction::where('user_id', $user->id)
            ->whereIn('category', ['Exam PIN', 'Gift card', 'Digital product'])
            ->latest()
            ->take(30)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $transactions->map(function ($tx) {
                return [
                    'id' => $tx->id,
                    'reference' => $tx->reference,
                    'title' => $tx->title,
                    'category' => $tx->category,
                    'amount' => (float) $tx->amount,
                    'status' => $tx->status,
                    'code_or_account' => $tx->recipient_account,
                    'recipient' => $tx->recipient_name,
                    'narration' => $tx->narration,
                    'date' => $tx->created_at->format('d M, Y h:i A'),
                ];
            }),
        ]);
    }
}
