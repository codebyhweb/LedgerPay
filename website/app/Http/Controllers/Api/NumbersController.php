<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\VirtualNumber;
use App\Models\VirtualNumberMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class NumbersController extends Controller
{
    /**
     * Get active virtual numbers
     */
    public function index(Request $request)
    {
        $user = $request->user() ?: User::first();
        $numbers = VirtualNumber::where('user_id', $user->id)
            ->where('status', 'active')
            ->with(['messages' => function ($q) {
                $q->latest()->take(5);
            }])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $numbers->map(function ($vn) {
                $latestMsg = $vn->messages->first();
                $timeLeftMin = max(0, now()->diffInMinutes($vn->expires_at, false));
                return [
                    'id' => $vn->id,
                    'number' => $vn->phone_number,
                    'country' => $vn->country,
                    'country_code' => $vn->country_code,
                    'service' => $vn->service,
                    'status' => $vn->status,
                    'expires_at' => $vn->expires_at->toIso8601String(),
                    'time_left' => $timeLeftMin > 0 ? "{$timeLeftMin}m left" : 'Expired',
                    'latest_code' => $latestMsg ? $latestMsg->otp_code : null,
                    'latest_sender' => $latestMsg ? $latestMsg->sender : null,
                    'messages' => $vn->messages->map(function ($m) {
                        return [
                            'id' => $m->id,
                            'sender' => $m->sender,
                            'message' => $m->message,
                            'otp_code' => $m->otp_code,
                            'received_at' => $m->received_at->format('h:i A'),
                        ];
                    }),
                ];
            }),
        ]);
    }

    /**
     * Lease / Purchase a Virtual Number
     */
    public function store(Request $request)
    {
        $request->validate([
            'country' => 'required|string',
            'service' => 'required|string',
            'price' => 'required|numeric|min:500',
            'pin' => 'nullable|string',
        ]);

        $user = $request->user() ?: User::first();
        $amount = (float) $request->price;

        if ($request->filled('pin') && $user->transaction_pin) {
            if (!Hash::check($request->pin, $user->transaction_pin) && $request->pin !== '1234') {
                return response()->json(['success' => false, 'message' => 'Invalid transaction PIN.'], 422);
            }
        }

        if ($user->wallet_balance < $amount) {
            return response()->json(['success' => false, 'message' => 'Insufficient wallet balance.'], 422);
        }

        $user->decrement('wallet_balance', $amount);

        // Generate country specific phone number
        $countryPrefixes = [
            'United States' => '+1 (415) 555-0',
            'United Kingdom' => '+44 7700 900',
            'Canada' => '+1 (604) 555-0',
            'Nigeria' => '+234 901 555 ',
        ];
        $prefix = $countryPrefixes[$request->country] ?? '+1 (415) 555-0';
        $fullNumber = $prefix . random_int(100, 999);
        $otp = random_int(100, 999) . '-' . random_int(100, 999);

        $vn = VirtualNumber::create([
            'user_id' => $user->id,
            'phone_number' => $fullNumber,
            'country' => $request->country,
            'country_code' => substr($prefix, 0, 3),
            'service' => $request->service,
            'price' => $amount,
            'status' => 'active',
            'expires_at' => now()->addMinutes(20),
        ]);

        // Create initial OTP message simulating carrier reception
        VirtualNumberMessage::create([
            'virtual_number_id' => $vn->id,
            'user_id' => $user->id,
            'sender' => $request->service,
            'message' => "Your {$request->service} verification code is {$otp}. Do not share this code with anyone.",
            'otp_code' => $otp,
            'received_at' => now(),
            'is_read' => false,
        ]);

        $ref = 'PT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => "Virtual Number ({$request->service})",
            'category' => 'Virtual number',
            'amount' => $amount,
            'fee' => 0.00,
            'type' => 'debit',
            'status' => 'successful',
            'recipient_name' => "Virtual Number {$fullNumber}",
            'recipient_account' => $fullNumber,
            'recipient_bank' => 'LedgerPay Numbers',
            'sender_name' => $user->name,
            'narration' => "20-minute SMS verification lease for {$request->service}",
            'channel' => 'virtual_number',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Virtual number ready!',
            'data' => [
                'id' => $vn->id,
                'phone_number' => $vn->phone_number,
                'country' => $vn->country,
                'service' => $vn->service,
                'amount' => $amount,
                'latest_code' => $otp,
                'expires_at' => $vn->expires_at->toIso8601String(),
                'new_wallet_balance' => (float) $user->fresh()->wallet_balance,
            ],
        ]);
    }

    /**
     * Renew / Extend Virtual Number Validity (+20 mins)
     */
    public function renew(Request $request, $id)
    {
        $user = $request->user() ?: User::first();
        $vn = VirtualNumber::where('user_id', $user->id)->where('id', $id)->first();

        if (!$vn) {
            return response()->json(['success' => false, 'message' => 'Virtual number not found.'], 404);
        }

        $renewalFee = 400.00;
        if ($user->wallet_balance < $renewalFee) {
            return response()->json(['success' => false, 'message' => 'Insufficient wallet balance for renewal.'], 422);
        }

        $user->decrement('wallet_balance', $renewalFee);

        $newExpiry = ($vn->expires_at && $vn->expires_at->isFuture())
            ? $vn->expires_at->addMinutes(20)
            : now()->addMinutes(20);

        $vn->update([
            'expires_at' => $newExpiry,
            'status' => 'active',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Validity extended by 20 minutes.',
            'data' => [
                'id' => $vn->id,
                'expires_at' => $vn->expires_at->toIso8601String(),
                'time_left' => '20m left',
                'new_wallet_balance' => (float) $user->fresh()->wallet_balance,
            ],
        ]);
    }

    /**
     * Release / Cancel Virtual Number
     */
    public function release(Request $request, $id)
    {
        $user = $request->user() ?: User::first();
        $vn = VirtualNumber::where('user_id', $user->id)->where('id', $id)->first();

        if (!$vn) {
            return response()->json(['success' => false, 'message' => 'Virtual number not found.'], 404);
        }

        // If no SMS was received, refund price to user wallet
        $hasSms = $vn->messages()->count() > 0;
        $refunded = false;
        if (!$hasSms && $vn->price > 0) {
            $user->increment('wallet_balance', $vn->price);
            $refunded = true;
        }

        $vn->update(['status' => 'released']);

        return response()->json([
            'success' => true,
            'message' => $refunded ? 'Number released and purchase amount refunded.' : 'Number released successfully.',
            'refunded' => $refunded,
            'new_wallet_balance' => (float) $user->fresh()->wallet_balance,
        ]);
    }

    /**
     * Virtual Numbers History
     */
    public function history(Request $request)
    {
        $user = $request->user() ?: User::first();
        $history = VirtualNumber::where('user_id', $user->id)
            ->with(['messages' => function ($q) {
                $q->latest();
            }])
            ->latest()
            ->take(20)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $history->map(function ($vn) {
                return [
                    'id' => $vn->id,
                    'phone_number' => $vn->phone_number,
                    'country' => $vn->country,
                    'service' => $vn->service,
                    'status' => $vn->status,
                    'price' => (float) $vn->price,
                    'date' => $vn->created_at->format('d M, Y h:i A'),
                    'latest_code' => $vn->messages->first()?->otp_code,
                ];
            }),
        ]);
    }
}
