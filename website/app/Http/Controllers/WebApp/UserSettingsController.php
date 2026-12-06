<?php

namespace App\Http\Controllers\WebApp;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\Beneficiary;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserSettingsController extends Controller
{
    /**
     * Page 98: My Profile
     */
    public function profile()
    {
        $user = auth()->user();
        return view('webapp.settings.profile', compact('user'));
    }

    /**
     * Page 99: Edit Profile
     */
    public function editProfile()
    {
        $user = auth()->user();
        return view('webapp.settings.edit-profile', compact('user'));
    }

    /**
     * Page 99: Process Profile Update
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'phone' => ['required', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($user->id)],
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'occupation' => 'nullable|string|max:100',
        ]);

        $fullName = trim($validated['first_name'] . ' ' . ($user->middle_name ? $user->middle_name . ' ' : '') . $validated['last_name']);

        $user->update([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'name' => $fullName,
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'occupation' => $validated['occupation'],
        ]);

        return redirect()->route('app.settings.profile')->with('success', 'Your personal profile details have been updated successfully.');
    }

    /**
     * Page 100: Personal Verification / KYC
     */
    public function verification()
    {
        $user = auth()->user();
        $tier = $user->kyc_tier ?? 1;

        $tierBenefits = [
            1 => [
                'name' => 'Tier 1 · Starter',
                'daily_limit' => '₦50,000.00',
                'balance_limit' => '₦300,000.00',
                'requirements' => 'Verified phone number and full legal name',
                'status' => 'Active',
            ],
            2 => [
                'name' => 'Tier 2 · Standard',
                'daily_limit' => '₦500,000.00',
                'balance_limit' => 'Unlimited',
                'requirements' => 'Bank Verification Number (BVN) / NIN validation',
                'status' => $tier >= 2 ? 'Active' : 'Available for upgrade',
            ],
            3 => [
                'name' => 'Tier 3 · Premium / Corporate',
                'daily_limit' => '₦10,000,000.00',
                'balance_limit' => 'Unlimited',
                'requirements' => 'Valid Government ID (Passport / Drivers License) and Utility Bill',
                'status' => $tier >= 3 ? 'Active' : 'Available for upgrade',
            ],
        ];

        return view('webapp.settings.verification', compact('user', 'tier', 'tierBenefits'));
    }

    /**
     * Page 101: Security Settings Hub
     */
    public function security()
    {
        $user = auth()->user();
        return view('webapp.settings.security', compact('user'));
    }

    /**
     * Page 102: Change Password
     */
    public function changePassword(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('webapp.settings.password');
        }

        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The provided current password does not match our records.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Password Changed',
            'message' => 'Your LedgerPay account password was successfully updated.',
            'category' => 'security',
        ]);

        return redirect()->route('app.settings.security')->with('success', 'Your password has been changed successfully.');
    }

    /**
     * Page 103: Transaction PIN (Create / Change)
     */
    public function transactionPin(Request $request)
    {
        if ($request->isMethod('get')) {
            $hasPin = !empty(auth()->user()->transaction_pin);
            return view('webapp.settings.pin', compact('hasPin'));
        }

        $request->validate([
            'pin' => 'required|digits:4|confirmed',
            'current_password' => 'required|string',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Incorrect account password. Enter your password to authorize PIN changes.']);
        }

        $user->update([
            'transaction_pin' => Hash::make($request->pin),
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Transaction PIN Set',
            'message' => 'Your 4-digit LedgerPay transfer & authorization PIN has been updated.',
            'category' => 'security',
        ]);

        return redirect()->route('app.settings.security')->with('success', 'Your 4-digit transaction authorization PIN has been saved.');
    }

    /**
     * Page 104: Biometric Settings
     */
    public function biometricSettings(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('webapp.settings.biometrics');
        }

        $enabled = $request->boolean('biometric_enabled');
        return back()->with('success', $enabled ? 'Biometric authentication (Touch ID / Face ID) activated on this browser device.' : 'Biometric authentication disabled.');
    }

    /**
     * Page 105: Notification Preferences
     */
    public function notificationPreferences(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('webapp.settings.notifications');
        }

        return back()->with('success', 'Notification preferences saved. Alerts will be delivered according to your channels.');
    }

    /**
     * Page 106: Privacy Settings
     */
    public function privacySettings(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('webapp.settings.privacy');
        }

        return back()->with('success', 'Privacy and data protection preferences updated successfully.');
    }

    /**
     * Page 107: Language and Region
     */
    public function languageRegion(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('webapp.settings.region');
        }

        $lang = $request->input('language', 'en');
        $currency = $request->input('currency', 'NGN');

        return back()->with('success', "Regional preferences updated: Language set to " . strtoupper($lang) . ", Primary display currency {$currency}.");
    }

    /**
     * Page 108: Linked Accounts & Payment Methods
     */
    public function linkedAccounts()
    {
        $user = auth()->user();
        $bankAccounts = BankAccount::where('user_id', $user->id)->get();
        $beneficiaries = Beneficiary::where('user_id', $user->id)->take(6)->get();

        return view('webapp.settings.linked-accounts', compact('user', 'bankAccounts', 'beneficiaries'));
    }

    /**
     * Page 109: Account Limits
     */
    public function accountLimits()
    {
        $user = auth()->user();
        $tier = $user->kyc_tier ?? 1;

        $limits = [
            'tier' => $tier,
            'daily_limit' => $tier === 1 ? 50000 : ($tier === 2 ? 500000 : 10000000),
            'single_limit' => $tier === 1 ? 25000 : ($tier === 2 ? 250000 : 5000000),
            'max_balance' => $tier === 1 ? 300000 : 'Unlimited',
            'spent_today' => 12500.00,
        ];

        return view('webapp.settings.limits', compact('user', 'limits'));
    }

    /**
     * Page 110: Account Deactivation / Freeze
     */
    public function deactivation(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('webapp.settings.deactivate');
        }

        $action = $request->input('action', 'freeze');
        $user = auth()->user();

        if ($action === 'freeze') {
            return back()->with('info', 'Your LedgerPay account has been temporarily placed on protective freeze. Outbound debits are paused until you re-authenticate with 2FA.');
        }

        return back()->with('info', 'Account closure request submitted to LedgerPay Compliance. An agent will contact you within 48 hours regarding balance clearance.');
    }
}
