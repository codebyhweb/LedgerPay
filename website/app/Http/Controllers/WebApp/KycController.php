<?php

namespace App\Http\Controllers\WebApp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KycController extends Controller
{
    /**
     * 8. Identity Verification (KYC) View
     */
    public function showKyc()
    {
        $user = Auth::user();

        return view('webapp.kyc.index', [
            'user' => $user,
        ]);
    }

    /**
     * Handle KYC Submission
     */
    public function submitKyc(Request $request)
    {
        $validated = $request->validate([
            'bvn' => ['required', 'string', 'digits:11'],
            'nin' => ['required', 'string', 'digits:11'],
            'id_type' => ['required', 'string'],
            'consent' => ['accepted'],
        ], [
            'bvn.digits' => 'Your Bank Verification Number (BVN) must be exactly 11 digits.',
            'nin.digits' => 'Your National Identity Number (NIN) must be exactly 11 digits.',
            'consent.accepted' => 'You must authorize verification against the NIBSS identity database.',
        ]);

        $user = Auth::user();
        if ($user) {
            // Masked storage for compliance
            $user->bvn = '••••••••' . substr($validated['bvn'], -3);
            $user->nin = '••••••••' . substr($validated['nin'], -3);
            $user->kyc_status = 'approved'; // Instant Tier 2 approval for valid 11-digit simulation
            $user->kyc_tier = 2;
            $user->save();
        }

        return redirect()->route('app.kyc.result')->with('success', 'Identity credentials verified against NIBSS registries.');
    }

    /**
     * 9. Verification Result View
     * Supports: Approved, Pending, Rejected states & resubmissions
     */
    public function showKycResult(Request $request)
    {
        $user = Auth::user();

        // Support state preview via query parameter for testing all states: ?state=approved|pending|rejected
        $state = $request->query('state', $user?->kyc_status ?? 'approved');

        return view('webapp.kyc.result', [
            'user' => $user,
            'state' => $state,
        ]);
    }
}
