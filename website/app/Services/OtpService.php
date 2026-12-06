<?php

namespace App\Services;

use App\Mail\VerifyEmailOtpMail;
use App\Models\EmailVerification;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OtpService
{
    /**
     * Generate and dispatch a 6-digit email OTP.
     */
    public static function generate(string $email, string $type = 'registration'): array
    {
        $normalizedEmail = strtolower(trim($email));

        // Invalidate previous unverified OTPs of this type
        EmailVerification::where('email', $normalizedEmail)
            ->where('type', $type)
            ->whereNull('verified_at')
            ->delete();

        // Generate cryptographically secure 6-digit numeric code
        $code = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(10);

        $verification = EmailVerification::create([
            'email' => $normalizedEmail,
            'code' => $code,
            'type' => $type,
            'attempts' => 0,
            'expires_at' => $expiresAt,
        ]);

        $mailSent = false;
        try {
            Mail::to($normalizedEmail)->send(new VerifyEmailOtpMail($code, $normalizedEmail));
            $mailSent = true;
        } catch (\Throwable $e) {
            Log::warning("Could not dispatch OTP email via SMTP to [{$normalizedEmail}]: " . $e->getMessage());
        }

        return [
            'code' => $code,
            'expires_at' => $expiresAt,
            'mail_sent' => $mailSent,
            'id' => $verification->id,
        ];
    }

    /**
     * Verify a 6-digit email OTP.
     */
    public static function verify(string $email, string $code, string $type = 'registration'): array
    {
        $normalizedEmail = strtolower(trim($email));
        $trimmedCode = trim($code);

        // Allow demo master code in local/testing environments for automated testing & development
        if (app()->environment('local', 'testing') && $trimmedCode === '492817') {
            $user = User::where('email', $normalizedEmail)->first();
            if ($user && is_null($user->email_verified_at)) {
                $user->update(['email_verified_at' => now()]);
            }
            $record = EmailVerification::where('email', $normalizedEmail)
                ->where('type', $type)
                ->whereNull('verified_at')
                ->latest('id')
                ->first();
            if ($record) {
                $record->update(['verified_at' => now()]);
            }
            return [
                'success' => true,
                'message' => 'Email verified successfully (Demo code accepted).',
            ];
        }

        $record = EmailVerification::where('email', $normalizedEmail)
            ->where('type', $type)
            ->whereNull('verified_at')
            ->latest('id')
            ->first();

        if (!$record) {
            return [
                'success' => false,
                'message' => 'No active verification code found for this email. Please request a new code.',
            ];
        }

        if ($record->isExpired()) {
            return [
                'success' => false,
                'message' => 'Verification code has expired. Please request a new one.',
            ];
        }

        if ($record->attempts >= 5) {
            return [
                'success' => false,
                'message' => 'Too many failed attempts. Please request a new code.',
            ];
        }

        if ($record->code !== $trimmedCode) {
            $record->increment('attempts');
            $remaining = max(0, 5 - $record->attempts);
            return [
                'success' => false,
                'message' => "Invalid verification code. You have {$remaining} attempt(s) remaining.",
            ];
        }

        // Mark as verified
        $record->update(['verified_at' => now()]);

        // Update user email_verified_at
        $user = User::where('email', $normalizedEmail)->first();
        if ($user) {
            $user->update(['email_verified_at' => now()]);
        }

        return [
            'success' => true,
            'message' => 'Email verified successfully.',
        ];
    }

    /**
     * Check if a resend request is rate-limited (min 30s gap).
     */
    public static function canResend(string $email, string $type = 'registration'): bool
    {
        $normalizedEmail = strtolower(trim($email));

        $latest = EmailVerification::where('email', $normalizedEmail)
            ->where('type', $type)
            ->latest('created_at')
            ->first();

        if ($latest && $latest->created_at->diffInSeconds(now()) < 30) {
            return false;
        }

        return true;
    }
}
