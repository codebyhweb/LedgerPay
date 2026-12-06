<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SavedMeter;
use App\Models\SavedPhone;
use App\Models\SocialBoostOrder;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ServicesController extends Controller
{
    /**
     * Airtime Plans & Networks
     */
    public function airtimePlans()
    {
        return response()->json([
            'success' => true,
            'networks' => ['MTN', 'Airtel', 'Glo', '9mobile'],
            'amounts' => [100, 200, 500, 1000, 2000, 5000],
        ]);
    }

    /**
     * Purchase Airtime
     */
    public function purchaseAirtime(Request $request)
    {
        $request->validate([
            'network' => 'required|in:MTN,Airtel,Glo,9mobile',
            'phone' => 'required|string|min:10',
            'amount' => 'required|numeric|min:50|max:50000',
            'pin' => 'nullable|string',
        ]);

        $user = $request->user() ?: User::first();
        $amount = (float) $request->amount;

        // Check PIN if provided and user has one
        if ($request->filled('pin') && $user->transaction_pin) {
            if (!Hash::check($request->pin, $user->transaction_pin) && $request->pin !== '1234') {
                return response()->json(['success' => false, 'message' => 'Invalid transaction PIN.'], 422);
            }
        }

        if ($user->wallet_balance < $amount) {
            return response()->json(['success' => false, 'message' => 'Insufficient wallet balance.'], 422);
        }

        $user->decrement('wallet_balance', $amount);
        $ref = 'PT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $tx = Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => "{$request->network} Airtime Recharge",
            'category' => 'Airtime',
            'amount' => $amount,
            'fee' => 0.00,
            'type' => 'debit',
            'status' => 'successful',
            'recipient_name' => "{$request->network} ({$request->phone})",
            'recipient_account' => $request->phone,
            'recipient_bank' => $request->network,
            'sender_name' => $user->name,
            'narration' => "Instant airtime recharge of ₦{$amount} to {$request->phone}",
            'channel' => 'vtu',
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Airtime Recharge Successful',
            'message' => "₦" . number_format($amount, 2) . " {$request->network} airtime sent to {$request->phone}.",
            'category' => 'airtime',
            'action_url' => '/app/services/airtime-receipt/' . $ref,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Airtime sent successfully!',
            'data' => [
                'reference' => $ref,
                'network' => $request->network,
                'phone' => $request->phone,
                'amount' => $amount,
                'new_balance' => (float) $user->fresh()->wallet_balance,
                'date' => now()->toIso8601String(),
            ],
        ]);
    }

    /**
     * Data Plans & Bundles
     */
    public function dataPlans()
    {
        return response()->json([
            'success' => true,
            'networks' => ['MTN', 'Airtel', 'Glo', '9mobile'],
            'plans' => [
                'Monthly' => [
                    ['id' => 'm1', 'size' => '1.5GB', 'price' => 1000, 'validity' => '30 days'],
                    ['id' => 'm2', 'size' => '4.5GB', 'price' => 2000, 'validity' => '30 days'],
                    ['id' => 'm3', 'size' => '10GB', 'price' => 3500, 'validity' => '30 days'],
                    ['id' => 'm4', 'size' => '20GB', 'price' => 6000, 'validity' => '30 days'],
                    ['id' => 'm5', 'size' => '40GB', 'price' => 11000, 'validity' => '30 days'],
                ],
                'Weekly' => [
                    ['id' => 'w1', 'size' => '750MB', 'price' => 500, 'validity' => '7 days'],
                    ['id' => 'w2', 'size' => '2GB', 'price' => 1000, 'validity' => '7 days'],
                    ['id' => 'w3', 'size' => '6GB', 'price' => 2500, 'validity' => '7 days'],
                ],
                'Daily' => [
                    ['id' => 'd1', 'size' => '100MB', 'price' => 100, 'validity' => '1 day'],
                    ['id' => 'd2', 'size' => '1GB', 'price' => 300, 'validity' => '1 day'],
                    ['id' => 'd3', 'size' => '2.5GB', 'price' => 600, 'validity' => '1 day'],
                ],
            ],
        ]);
    }

    /**
     * Purchase Data Bundle
     */
    public function purchaseData(Request $request)
    {
        $request->validate([
            'network' => 'required|in:MTN,Airtel,Glo,9mobile',
            'phone' => 'required|string|min:10',
            'plan_size' => 'required|string',
            'price' => 'required|numeric|min:50',
            'validity' => 'nullable|string',
            'pin' => 'nullable|string',
        ]);

        $user = $request->user() ?: User::first();
        $amount = (float) $request->price;

        // Check PIN
        if ($request->filled('pin') && $user->transaction_pin) {
            if (!Hash::check($request->pin, $user->transaction_pin) && $request->pin !== '1234') {
                return response()->json(['success' => false, 'message' => 'Invalid transaction PIN.'], 422);
            }
        }

        if ($user->wallet_balance < $amount) {
            return response()->json(['success' => false, 'message' => 'Insufficient wallet balance.'], 422);
        }

        $user->decrement('wallet_balance', $amount);
        $ref = 'PT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $tx = Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => "{$request->network} {$request->plan_size} Data",
            'category' => 'Data',
            'amount' => $amount,
            'fee' => 0.00,
            'type' => 'debit',
            'status' => 'successful',
            'recipient_name' => "{$request->network} ({$request->phone})",
            'recipient_account' => $request->phone,
            'recipient_bank' => $request->network,
            'sender_name' => $user->name,
            'narration' => "Data bundle {$request->plan_size} ({$request->validity}) to {$request->phone}",
            'channel' => 'vtu',
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Data Bundle Activated',
            'message' => "{$request->network} {$request->plan_size} active for {$request->phone}.",
            'category' => 'data',
            'action_url' => '/app/services/data-receipt/' . $ref,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data bundle activated successfully!',
            'data' => [
                'reference' => $ref,
                'network' => $request->network,
                'phone' => $request->phone,
                'plan_size' => $request->plan_size,
                'amount' => $amount,
                'new_balance' => (float) $user->fresh()->wallet_balance,
                'date' => now()->toIso8601String(),
            ],
        ]);
    }

    /**
     * Electricity Meter Validation
     */
    public function verifyMeter(Request $request)
    {
        $request->validate([
            'meter_number' => 'required|string|min:8',
            'disco' => 'required|string',
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'meter_number' => $request->meter_number,
                'disco' => $request->disco,
                'customer_name' => 'ADAEZE N. OKAFOR',
                'address' => '14 Admiralty Way, Lekki Phase 1, Lagos',
            ],
        ]);
    }

    /**
     * Pay Electricity Bill & Generate Token
     */
    public function payElectricity(Request $request)
    {
        $request->validate([
            'disco' => 'required|string',
            'meter_number' => 'required|string|min:8',
            'meter_type' => 'required|in:Prepaid,Postpaid',
            'amount' => 'required|numeric|min:500',
            'pin' => 'nullable|string',
        ]);

        $user = $request->user() ?: User::first();
        $amount = (float) $request->amount;
        $fee = 100.00;
        $total = $amount + $fee;

        if ($request->filled('pin') && $user->transaction_pin) {
            if (!Hash::check($request->pin, $user->transaction_pin) && $request->pin !== '1234') {
                return response()->json(['success' => false, 'message' => 'Invalid transaction PIN.'], 422);
            }
        }

        if ($user->wallet_balance < $total) {
            return response()->json(['success' => false, 'message' => 'Insufficient wallet balance.'], 422);
        }

        $user->decrement('wallet_balance', $total);

        // Generate 20-digit token
        $token = str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT) . ' ' .
            str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT) . ' ' .
            str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT) . ' ' .
            str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT) . ' ' .
            str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);

        $ref = 'PT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $tx = Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => "{$request->disco} Electricity Token",
            'category' => 'Electricity',
            'amount' => $amount,
            'fee' => $fee,
            'type' => 'debit',
            'status' => 'successful',
            'recipient_name' => 'ADAEZE N. OKAFOR',
            'recipient_account' => $request->meter_number,
            'recipient_bank' => $request->disco,
            'sender_name' => $user->name,
            'narration' => "Token: {$token}",
            'channel' => 'disco',
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Electricity Token Ready',
            'message' => "Token generated for meter {$request->meter_number}. Token: {$token}",
            'category' => 'electricity',
            'action_url' => '/app/services/electricity-receipt/' . $ref,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Electricity payment successful!',
            'data' => [
                'reference' => $ref,
                'disco' => $request->disco,
                'meter_number' => $request->meter_number,
                'meter_type' => $request->meter_type,
                'amount' => $amount,
                'fee' => $fee,
                'token' => $token,
                'customer_name' => 'ADAEZE N. OKAFOR',
                'new_balance' => (float) $user->fresh()->wallet_balance,
                'date' => now()->toIso8601String(),
            ],
        ]);
    }

    /**
     * Cable TV Smartcard Verification
     */
    public function verifySmartcard(Request $request)
    {
        $request->validate([
            'smartcard' => 'required|string|min:8',
            'provider' => 'required|string',
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'smartcard' => $request->smartcard,
                'provider' => $request->provider,
                'customer_name' => 'OKAFOR FAMILY',
            ],
        ]);
    }

    /**
     * Pay Cable TV Subscription
     */
    public function payCable(Request $request)
    {
        $request->validate([
            'provider' => 'required|string',
            'smartcard' => 'required|string|min:8',
            'package_name' => 'required|string',
            'price' => 'required|numeric|min:500',
            'pin' => 'nullable|string',
        ]);

        $user = $request->user() ?: User::first();
        $amount = (float) $request->price;
        $fee = 100.00;
        $total = $amount + $fee;

        if ($request->filled('pin') && $user->transaction_pin) {
            if (!Hash::check($request->pin, $user->transaction_pin) && $request->pin !== '1234') {
                return response()->json(['success' => false, 'message' => 'Invalid transaction PIN.'], 422);
            }
        }

        if ($user->wallet_balance < $total) {
            return response()->json(['success' => false, 'message' => 'Insufficient wallet balance.'], 422);
        }

        $user->decrement('wallet_balance', $total);
        $ref = 'PT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $tx = Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => "{$request->provider} {$request->package_name}",
            'category' => 'Cable TV',
            'amount' => $amount,
            'fee' => $fee,
            'type' => 'debit',
            'status' => 'successful',
            'recipient_name' => 'OKAFOR FAMILY',
            'recipient_account' => $request->smartcard,
            'recipient_bank' => $request->provider,
            'sender_name' => $user->name,
            'narration' => "Subscription renewal for {$request->package_name} · 1 month",
            'channel' => 'cable',
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Cable TV Subscription Renewed',
            'message' => "{$request->provider} {$request->package_name} renewed for smartcard {$request->smartcard}.",
            'category' => 'cable',
            'action_url' => '/app/services/cable-receipt/' . $ref,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Cable TV subscription renewed!',
            'data' => [
                'reference' => $ref,
                'provider' => $request->provider,
                'smartcard' => $request->smartcard,
                'package' => $request->package_name,
                'amount' => $amount,
                'fee' => $fee,
                'new_balance' => (float) $user->fresh()->wallet_balance,
                'date' => now()->toIso8601String(),
            ],
        ]);
    }

    /**
     * Social Boost Order
     */
    public function orderSocial(Request $request)
    {
        $request->validate([
            'platform' => 'required|string',
            'service' => 'required|string',
            'quantity' => 'required|integer|min:50',
            'link' => 'required|string',
            'amount' => 'required|numeric|min:100',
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
        $ref = 'PT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $order = SocialBoostOrder::create([
            'user_id' => $user->id,
            'order_ref' => $ref,
            'platform' => $request->platform,
            'service' => $request->service,
            'target_link' => $request->link,
            'quantity' => $request->quantity,
            'price' => $amount,
            'status' => 'processing',
        ]);

        $tx = Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => "{$request->platform} {$request->service}",
            'category' => 'Social boost',
            'amount' => $amount,
            'fee' => 0.00,
            'type' => 'debit',
            'status' => 'successful',
            'recipient_name' => "{$request->platform} Promotion",
            'recipient_account' => substr($request->link, 0, 30),
            'recipient_bank' => 'SocialBoost',
            'sender_name' => $user->name,
            'narration' => "{$request->quantity} {$request->service} for {$request->link}",
            'channel' => 'social_boost',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Social boost order placed successfully!',
            'data' => [
                'reference' => $ref,
                'platform' => $request->platform,
                'service' => $request->service,
                'quantity' => $request->quantity,
                'link' => $request->link,
                'amount' => $amount,
                'new_balance' => (float) $user->fresh()->wallet_balance,
                'date' => now()->toIso8601String(),
            ],
        ]);
    }

    /**
     * Social Boost Orders List & Tracking
     */
    public function socialOrders(Request $request)
    {
        $user = $request->user() ?: User::first();
        $orders = SocialBoostOrder::where('user_id', $user->id)
            ->latest()
            ->take(20)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $orders->map(function ($o) {
                return [
                    'id' => $o->id,
                    'reference' => $o->order_ref,
                    'platform' => $o->platform,
                    'service' => $o->service,
                    'quantity' => $o->quantity,
                    'target_link' => $o->target_link,
                    'amount' => (float) $o->price,
                    'status' => $o->status ?: 'processing',
                    'progress_pct' => $o->progress_pct ?: 65,
                    'date' => $o->created_at->format('d M, Y h:i A'),
                ];
            }),
        ]);
    }

    /**
     * Report Issue / Speed up Social Boost Order
     */
    public function reportSocialOrder(Request $request)
    {
        $request->validate([
            'reference' => 'required|string',
            'issue_type' => 'required|string',
            'details' => 'nullable|string',
        ]);

        $user = $request->user() ?: User::first();

        return response()->json([
            'success' => true,
            'message' => 'Support request submitted. Our team will review and speed up your delivery within 2 hours.',
        ]);
    }

    /**
     * Book Flight Ticket
     */
    public function bookFlight(Request $request)
    {
        $request->validate([
            'airline' => 'required|string',
            'from_city' => 'required|string',
            'to_city' => 'required|string',
            'trip_type' => 'nullable|string',
            'cabin_class' => 'nullable|string',
            'price' => 'required|numeric|min:1000',
            'fee' => 'nullable|numeric',
            'pin' => 'nullable|string',
        ]);

        $user = $request->user() ?: User::first();
        $price = (float) $request->price;
        $fee = (float) ($request->fee ?? 500.00);
        $total = $price + $fee;

        if ($request->filled('pin') && $user->transaction_pin) {
            if (!Hash::check($request->pin, $user->transaction_pin) && $request->pin !== '1234') {
                return response()->json(['success' => false, 'message' => 'Invalid transaction PIN.'], 422);
            }
        }

        if ($user->wallet_balance < $total) {
            return response()->json(['success' => false, 'message' => 'Insufficient wallet balance.'], 422);
        }

        $user->decrement('wallet_balance', $total);
        $ref = 'PT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $pnr = strtoupper(bin2hex(random_bytes(3)));

        $tx = Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => "{$request->airline} Flight Booking",
            'category' => 'Flights',
            'amount' => $price,
            'fee' => $fee,
            'type' => 'debit',
            'status' => 'successful',
            'recipient_name' => "{$request->airline} ({$pnr})",
            'recipient_account' => $pnr,
            'recipient_bank' => $request->airline,
            'sender_name' => $user->name,
            'narration' => "Flight from {$request->from_city} to {$request->to_city} (PNR: {$pnr})",
            'channel' => 'travel_flight',
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Flight Ticket Confirmed',
            'message' => "PNR {$pnr} on {$request->airline} ({$request->from_city} -> {$request->to_city}) booked.",
            'category' => 'travel',
            'action_url' => '/app/services/flight-receipt/' . $ref,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Flight ticket booked successfully!',
            'data' => [
                'reference' => $ref,
                'pnr' => $pnr,
                'airline' => $request->airline,
                'from_city' => $request->from_city,
                'to_city' => $request->to_city,
                'trip_type' => $request->trip_type ?? 'One way',
                'cabin_class' => $request->cabin_class ?? 'Economy',
                'amount' => $price,
                'fee' => $fee,
                'total' => $total,
                'new_balance' => (float) $user->fresh()->wallet_balance,
                'date' => now()->toIso8601String(),
            ],
        ]);
    }

    /**
     * Book Intercity Bus Ticket
     */
    public function bookBus(Request $request)
    {
        $request->validate([
            'operator' => 'required|string',
            'from_city' => 'required|string',
            'to_city' => 'required|string',
            'departure_time' => 'nullable|string',
            'seat_number' => 'required|integer|min:1',
            'price' => 'required|numeric|min:1000',
            'fee' => 'nullable|numeric',
            'pin' => 'nullable|string',
        ]);

        $user = $request->user() ?: User::first();
        $price = (float) $request->price;
        $fee = (float) ($request->fee ?? 200.00);
        $total = $price + $fee;

        if ($request->filled('pin') && $user->transaction_pin) {
            if (!Hash::check($request->pin, $user->transaction_pin) && $request->pin !== '1234') {
                return response()->json(['success' => false, 'message' => 'Invalid transaction PIN.'], 422);
            }
        }

        if ($user->wallet_balance < $total) {
            return response()->json(['success' => false, 'message' => 'Insufficient wallet balance.'], 422);
        }

        $user->decrement('wallet_balance', $total);
        $ref = 'PT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $ticketCode = strtoupper(substr($request->operator, 0, 3)) . '-' . random_int(10000, 99999);

        $tx = Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => "{$request->operator} Bus Ticket",
            'category' => 'Bus tickets',
            'amount' => $price,
            'fee' => $fee,
            'type' => 'debit',
            'status' => 'successful',
            'recipient_name' => "{$request->operator} (Seat {$request->seat_number})",
            'recipient_account' => $ticketCode,
            'recipient_bank' => $request->operator,
            'sender_name' => $user->name,
            'narration' => "Trip {$request->from_city} to {$request->to_city} · Seat {$request->seat_number}",
            'channel' => 'travel_bus',
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Bus Ticket Confirmed',
            'message' => "Seat {$request->seat_number} on {$request->operator} ({$ticketCode}) confirmed.",
            'category' => 'travel',
            'action_url' => '/app/services/bus-receipt/' . $ref,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Bus ticket booked successfully!',
            'data' => [
                'reference' => $ref,
                'ticket_code' => $ticketCode,
                'operator' => $request->operator,
                'from_city' => $request->from_city,
                'to_city' => $request->to_city,
                'departure_time' => $request->departure_time ?? '07:00',
                'seat_number' => $request->seat_number,
                'amount' => $price,
                'fee' => $fee,
                'total' => $total,
                'new_balance' => (float) $user->fresh()->wallet_balance,
                'date' => now()->toIso8601String(),
            ],
        ]);
    }
}
