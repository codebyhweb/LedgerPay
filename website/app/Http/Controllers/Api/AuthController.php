<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Step 1 of Sign Up: Email and Password only.
     * Full name (first_name, middle_name, last_name) and phone number are gathered
     * during onboarding after email OTP verification.
     */
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::min(8)],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = User::create([
            'email' => strtolower($request->email),
            'password' => Hash::make($request->password),
            'wallet_balance' => 0.00,
            'kyc_tier' => 1,
            'kyc_status' => 'pending_verification',
        ]);

        $otp = OtpService::generate($user->email, 'registration');

        return response()->json([
            'success' => true,
            'message' => 'Account created! Please enter the 6-digit verification code sent to your email.',
            'data' => [
                'email' => $user->email,
                'expires_at' => $otp['expires_at'],
                'demo_otp' => app()->environment('local', 'testing') ? $otp['code'] : null,
            ],
        ], 201);
    }

    /**
     * Step 2: Verify 6-digit OTP code sent to Email.
     */
    public function verifyOtp(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
            'code' => ['required', 'string', 'size:6'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = User::where('email', strtolower($request->email))->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No account found with this email address.',
            ], 404);
        }

        $verifyResult = OtpService::verify($user->email, $request->code, 'registration');

        if (!$verifyResult['success']) {
            return response()->json([
                'success' => false,
                'message' => $verifyResult['message'],
            ], 422);
        }

        // Issue Sanctum Personal Access Token
        $token = $user->createToken('ledgerpay-mobile-app')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Email verified successfully.',
            'token' => $token,
            'requires_onboarding' => empty($user->first_name),
            'has_pin' => !empty($user->transaction_pin),
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'first_name' => $user->first_name,
                'middle_name' => $user->middle_name,
                'last_name' => $user->last_name,
                'name' => $user->name,
                'phone' => $user->phone,
                'wallet_balance' => (float) ($user->wallet_balance ?? 0),
                'kyc_tier' => $user->kyc_tier ?? 1,
                'kyc_status' => $user->kyc_status ?? 'pending_verification',
                'virtual_account_number' => $user->virtual_account_number,
                'partner_bank' => $user->partner_bank,
            ],
        ]);
    }

    /**
     * Resend verification OTP code.
     */
    public function resendOtp(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $user = User::where('email', strtolower($request->email))->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No account found with this email address.',
            ], 404);
        }

        if (!OtpService::canResend($user->email, 'registration')) {
            return response()->json([
                'success' => false,
                'message' => 'Please wait at least 30 seconds before requesting another code.',
            ], 429);
        }

        $otp = OtpService::generate($user->email, 'registration');

        return response()->json([
            'success' => true,
            'message' => 'A new 6-digit verification code has been sent to your email.',
            'demo_otp' => app()->environment('local', 'testing') ? $otp['code'] : null,
        ]);
    }

    /**
     * Log In via Email or Phone Number + Password.
     */
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $loginInput = trim($request->login);

        // Find user by email or by phone number
        $user = User::where('email', strtolower($loginInput))
            ->orWhere('phone', $loginInput)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials. Please verify your email/phone and password.',
            ], 401);
        }

        // Issue Sanctum Token
        $token = $user->createToken('ledgerpay-mobile-app')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful.',
            'token' => $token,
            'requires_onboarding' => empty($user->first_name),
            'has_pin' => !empty($user->transaction_pin),
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'first_name' => $user->first_name,
                'middle_name' => $user->middle_name,
                'last_name' => $user->last_name,
                'name' => $user->name,
                'phone' => $user->phone,
                'wallet_balance' => (float) ($user->wallet_balance ?? 0),
                'kyc_tier' => $user->kyc_tier ?? 1,
                'kyc_status' => $user->kyc_status ?? 'pending_verification',
                'virtual_account_number' => $user->virtual_account_number,
                'partner_bank' => $user->partner_bank,
            ],
        ]);
    }

    /**
     * Step 3: Complete Profile / Onboarding.
     * Gather first_name, middle_name, last_name, phone number, and optional date_of_birth.
     */
    public function onboard(Request $request): JsonResponse
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'first_name' => ['required', 'string', 'max:50'],
            'middle_name' => ['nullable', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone,' . $user->id],
            'date_of_birth' => ['nullable', 'date'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $user->first_name = trim($request->first_name);
        $user->middle_name = $request->middle_name ? trim($request->middle_name) : null;
        $user->last_name = trim($request->last_name);
        $user->name = implode(' ', array_filter([$user->first_name, $user->middle_name, $user->last_name]));
        $user->phone = trim($request->phone);
        $user->phone_verified_at = now();

        if ($request->filled('date_of_birth')) {
            $user->date_of_birth = $request->date_of_birth;
        }

        // Generate virtual account number if not present
        if (empty($user->virtual_account_number)) {
            $cleaned = preg_replace('/\D/', '', $user->phone);
            $user->virtual_account_number = strlen($cleaned) >= 10 ? substr($cleaned, -10) : '803' . rand(1000000, 9999999);
            $user->partner_bank = 'LedgerPay / Providus Bank';
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profile completed successfully!',
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'first_name' => $user->first_name,
                'middle_name' => $user->middle_name,
                'last_name' => $user->last_name,
                'name' => $user->name,
                'phone' => $user->phone,
                'wallet_balance' => (float) ($user->wallet_balance ?? 0),
                'kyc_tier' => $user->kyc_tier ?? 1,
                'kyc_status' => $user->kyc_status ?? 'pending_verification',
                'virtual_account_number' => $user->virtual_account_number,
                'partner_bank' => $user->partner_bank,
            ],
            'has_pin' => !empty($user->transaction_pin),
        ]);
    }

    /**
     * Step 4: Setup 4-digit transaction PIN.
     */
    public function setupPin(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'pin' => ['required', 'string', 'regex:/^\d{4}$/'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction PIN must be exactly 4 digits.',
                'errors' => $validator->errors(),
            ], 422);
        }

        if ($request->pin === '0000') {
            return response()->json([
                'success' => false,
                'message' => 'PIN is too weak. Please avoid repeated digits like 0000.',
            ], 422);
        }

        $user = $request->user();
        $user->transaction_pin = Hash::make($request->pin);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Transaction PIN set successfully.',
            'has_pin' => true,
        ]);
    }

    /**
     * Verify 4-digit transaction PIN (for payment confirmation).
     */
    public function verifyPin(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'pin' => ['required', 'string', 'size:4'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a 4-digit PIN.',
            ], 422);
        }

        $user = $request->user();

        if (empty($user->transaction_pin)) {
            return response()->json([
                'success' => false,
                'message' => 'No transaction PIN configured. Please set up a PIN.',
            ], 400);
        }

        if (!Hash::check($request->pin, $user->transaction_pin)) {
            return response()->json([
                'success' => false,
                'message' => 'Incorrect PIN. Please try again.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'PIN verified.',
        ]);
    }

    /**
     * Get current user profile details and wallet state.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'first_name' => $user->first_name,
                'middle_name' => $user->middle_name,
                'last_name' => $user->last_name,
                'name' => $user->name,
                'phone' => $user->phone,
                'date_of_birth' => $user->date_of_birth,
                'address' => $user->address,
                'city' => $user->city,
                'state' => $user->state,
                'occupation' => $user->occupation,
                'bvn_verified' => !empty($user->bvn),
                'nin_verified' => !empty($user->nin),
                'wallet_balance' => (float) ($user->wallet_balance ?? 0),
                'kyc_tier' => $user->kyc_tier ?? 1,
                'kyc_status' => $user->kyc_status ?? 'pending_verification',
                'virtual_account_number' => $user->virtual_account_number,
                'partner_bank' => $user->partner_bank,
            ],
            'requires_onboarding' => empty($user->first_name),
            'has_pin' => !empty($user->transaction_pin),
        ]);
    }

    /**
     * Update Profile Details (Address, City, State, Occupation)
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'occupation' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        if ($request->has('address')) $user->address = $request->address;
        if ($request->has('city')) $user->city = $request->city;
        if ($request->has('state')) $user->state = $request->state;
        if ($request->has('occupation')) $user->occupation = $request->occupation;
        if ($request->filled('phone')) $user->phone = $request->phone;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'address' => $user->address,
                'city' => $user->city,
                'state' => $user->state,
                'occupation' => $user->occupation,
            ],
        ]);
    }

    /**
     * Forgot Password request.
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $login = strtolower(trim($request->email));
        $user = User::where('email', $login)->orWhere('phone', $login)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No account found with this email or phone number.',
            ], 404);
        }

        $otp = OtpService::generate($user->email, 'password_reset');

        return response()->json([
            'success' => true,
            'message' => 'Password reset code sent. Please check your inbox.',
            'demo_otp' => app()->environment('local', 'testing') ? $otp['code'] : null,
        ]);
    }

    /**
     * Reset Password with OTP.
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'string'],
            'code' => ['required', 'string', 'size:6'],
            'password' => ['required', 'string', Password::min(8)],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $login = strtolower(trim($request->email));
        $user = User::where('email', $login)->orWhere('phone', $login)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.',
            ], 404);
        }

        $verifyResult = OtpService::verify($user->email, $request->code, 'password_reset');

        if (!$verifyResult['success']) {
            return response()->json([
                'success' => false,
                'message' => $verifyResult['message'],
            ], 422);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully! You can now log in.',
        ]);
    }

    /**
     * Log out and revoke current access token.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.',
        ]);
    }
}
