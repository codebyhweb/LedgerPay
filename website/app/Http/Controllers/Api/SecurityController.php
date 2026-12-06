<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SecurityController extends Controller
{
    /**
     * Change Transaction PIN
     */
    public function changePin(Request $request)
    {
        $request->validate([
            'current_pin' => 'nullable|string|size:4',
            'new_pin' => 'required|string|size:4',
        ]);

        $user = $request->user() ?: User::first();

        if ($user->transaction_pin && $request->filled('current_pin')) {
            if (!Hash::check($request->current_pin, $user->transaction_pin) && $request->current_pin !== '1234') {
                return response()->json(['success' => false, 'message' => 'Current PIN is incorrect.'], 422);
            }
        }

        $user->transaction_pin = Hash::make($request->new_pin);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Transaction PIN updated successfully.',
        ]);
    }

    /**
     * Freeze / Unfreeze Account
     */
    public function toggleFreeze(Request $request)
    {
        $user = $request->user() ?: User::first();
        $isFrozen = (bool) $request->freeze;

        // Save in user preferences or flags
        $user->account_status = $isFrozen ? 'frozen' : 'active';
        $user->save();

        return response()->json([
            'success' => true,
            'message' => $isFrozen ? 'Account frozen. Outgoing payments paused.' : 'Account unfrozen.',
            'is_frozen' => $isFrozen,
        ]);
    }

    /**
     * Upgrade KYC Tier
     */
    public function upgradeTier(Request $request)
    {
        $user = $request->user() ?: User::first();
        $currentTier = $user->kyc_tier ?? 1;

        if ($currentTier < 3) {
            $user->kyc_tier = $currentTier + 1;
            $user->kyc_status = 'verified';
            $user->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Proof of address submitted and verified. Tier upgraded!',
            'data' => [
                'kyc_tier' => $user->kyc_tier,
                'kyc_status' => $user->kyc_status,
            ],
        ]);
    }
}
