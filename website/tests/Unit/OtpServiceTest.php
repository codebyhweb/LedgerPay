<?php

namespace Tests\Unit;

use App\Models\EmailVerification;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OtpServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_generates_and_stores_a_valid_6_digit_otp(): void
    {
        Mail::fake();

        $result = OtpService::generate('adaeze@ledgerpay.example', 'registration');

        $this->assertEquals(6, strlen($result['code']));
        $this->assertDatabaseHas('email_verifications', [
            'email' => 'adaeze@ledgerpay.example',
            'code' => $result['code'],
            'type' => 'registration',
            'verified_at' => null,
        ]);
    }

    public function test_it_verifies_correct_otp_and_marks_user_verified(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'adaeze@ledgerpay.example',
            'email_verified_at' => null,
        ]);

        $otp = OtpService::generate($user->email, 'registration');

        $verification = OtpService::verify($user->email, $otp['code'], 'registration');

        $this->assertTrue($verification['success']);
        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertNotNull(EmailVerification::where('email', $user->email)->first()->verified_at);
    }

    public function test_it_verifies_demo_code_in_testing_environment(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'demouser@ledgerpay.example',
            'email_verified_at' => null,
        ]);

        OtpService::generate($user->email, 'registration');

        $verification = OtpService::verify($user->email, '492817', 'registration');

        $this->assertTrue($verification['success']);
        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertNotNull(EmailVerification::where('email', $user->email)->first()->verified_at);
    }

    public function test_it_rejects_incorrect_otp_and_increments_attempts(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'adaeze@ledgerpay.example',
            'email_verified_at' => null,
        ]);

        OtpService::generate($user->email, 'registration');

        $verification = OtpService::verify($user->email, '999999', 'registration');

        $this->assertFalse($verification['success']);
        $this->assertNull($user->fresh()->email_verified_at);
        $this->assertEquals(1, EmailVerification::where('email', $user->email)->first()->attempts);
    }
}
