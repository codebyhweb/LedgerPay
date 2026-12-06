<?php

namespace App\Http\Controllers\WebApp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * 7. Complete Profile / Onboarding View
     */
    public function showProfile()
    {
        $user = Auth::user();

        return view('webapp.profile.complete-profile', [
            'user' => $user,
        ]);
    }

    /**
     * Update Profile Details (Onboard Step)
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($user?->id)],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'occupation' => ['required', 'string', 'max:100'],
        ], [
            'first_name.required' => 'Please provide your legal first name.',
            'last_name.required' => 'Please provide your legal last name.',
            'phone.required' => 'An active phone number is required for your dedicated virtual account.',
            'phone.unique' => 'This phone number is already registered to another LedgerPay account.',
        ]);

        if ($user) {
            // Generate virtual account number from clean phone if not already generated
            $cleanPhone = preg_replace('/[^0-9]/', '', $validated['phone']);
            $virtualAccount = substr($cleanPhone, -10);
            if (strlen($virtualAccount) < 10) {
                $virtualAccount = '80' . rand(10000000, 99999999);
            }

            $fullName = trim($validated['first_name'] . ' ' . ($validated['middle_name'] ?? '') . ' ' . $validated['last_name']);

            $user->update([
                'first_name' => $validated['first_name'],
                'middle_name' => $validated['middle_name'],
                'last_name' => $validated['last_name'],
                'name' => $fullName,
                'phone' => $validated['phone'],
                'date_of_birth' => $validated['date_of_birth'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'state' => $validated['state'],
                'occupation' => $validated['occupation'],
                'virtual_account_number' => $user->virtual_account_number ?: $virtualAccount,
            ]);
        }

        return redirect()->route('app.kyc')->with('success', 'Onboarding profile saved! Proceed to verify your identity.');
    }
}
