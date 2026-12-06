<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WebAppAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_page_renders_successfully(): void
    {
        $response = $this->get('/app');
        $response->assertStatus(200);
        $response->assertSee('Everyday money, made calm.');
    }

    public function test_register_flow_without_phone_and_full_name(): void
    {
        // 1. Show registration page - should NOT have phone or name input
        $res = $this->get('/app/register');
        $res->assertStatus(200);
        $res->assertSee('Create your account');
        $res->assertDontSee('Phone Number *');
        $res->assertDontSee('Legal Full Name *');

        // 2. Submit registration with email & password only
        $email = 'adaeze' . rand(100, 999) . '@example.com';
        $res = $this->post('/app/register', [
            'email' => $email,
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
            'terms' => '1',
        ]);

        $res->assertRedirect('/app/verify-otp');
        $this->assertDatabaseHas('users', ['email' => $email]);

        // 3. OTP Verification page
        $res = $this->get('/app/verify-otp');
        $res->assertStatus(200);

        // 4. Submit valid OTP
        $res = $this->post('/app/verify-otp', [
            'code' => '492817',
        ]);

        $res->assertRedirect('/app/complete-profile');
        $this->assertAuthenticated();
    }

    public function test_onboard_with_separate_name_columns_and_phone(): void
    {
        $user = User::create([
            'email' => 'onboarding@example.com',
            'password' => Hash::make('Password123!'),
        ]);

        $this->actingAs($user);

        // View onboarding / complete profile page
        $res = $this->get('/app/complete-profile');
        $res->assertStatus(200);
        $res->assertSee('First Name *');
        $res->assertSee('Middle Name');
        $res->assertSee('Last Name *');
        $res->assertSee('Phone Number *');

        // Submit onboarding details
        $res = $this->post('/app/complete-profile', [
            'first_name' => 'Oluwaseun',
            'middle_name' => 'Oluwatobi',
            'last_name' => 'Adeleke',
            'phone' => '08035550142',
            'date_of_birth' => '1995-06-15',
            'address' => '14 Adeola Odeku Street',
            'city' => 'Victoria Island',
            'state' => 'Lagos',
            'occupation' => 'Software Consultant',
        ]);

        $res->assertRedirect('/app/kyc');

        $user->refresh();
        $this->assertEquals('Oluwaseun', $user->first_name);
        $this->assertEquals('Oluwatobi', $user->middle_name);
        $this->assertEquals('Adeleke', $user->last_name);
        $this->assertEquals('Oluwaseun Oluwatobi Adeleke', $user->name);
        $this->assertEquals('08035550142', $user->phone);
        $this->assertNotNull($user->virtual_account_number);
    }

    public function test_login_flow(): void
    {
        $user = User::create([
            'first_name' => 'Babatunde',
            'last_name' => 'Adeleke',
            'email' => 'babatunde@example.com',
            'phone' => '08035550142',
            'password' => Hash::make('Password123!'),
            'virtual_account_number' => '8035550142',
            'wallet_balance' => 124500.00,
        ]);

        // Show login page
        $res = $this->get('/app/login');
        $res->assertStatus(200);

        // Submit login via email
        $res = $this->post('/app/login', [
            'login' => 'babatunde@example.com',
            'password' => 'Password123!',
        ]);

        $res->assertRedirect('/app/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_profile_and_kyc_verification(): void
    {
        $user = User::create([
            'first_name' => 'Chinedu',
            'last_name' => 'Eze',
            'email' => 'chinedu@example.com',
            'phone' => '08123456789',
            'password' => Hash::make('Password123!'),
            'virtual_account_number' => '8123456789',
        ]);

        $this->actingAs($user);

        // KYC Verification Submission
        $res = $this->get('/app/kyc');
        $res->assertStatus(200);

        $res = $this->post('/app/kyc', [
            'bvn' => '22210984512',
            'nin' => '70192841029',
            'id_type' => 'nin_slip',
            'consent' => '1',
        ]);

        $res->assertRedirect('/app/kyc/result');

        // KYC Result Page
        $res = $this->get('/app/kyc/result');
        $res->assertStatus(200);
        $res->assertSee('Tier 2 Account Approved!');

        // Check user tier upgraded
        $user->refresh();
        $this->assertEquals(2, $user->kyc_tier);
        $this->assertEquals('approved', $user->kyc_status);
    }

    public function test_security_settings_and_sessions(): void
    {
        $user = User::create([
            'first_name' => 'Security',
            'last_name' => 'Tester',
            'email' => 'security@example.com',
            'phone' => '08099887766',
            'password' => Hash::make('Password123!'),
            'virtual_account_number' => '8099887766',
        ]);

        $this->actingAs($user);

        // 2FA Settings
        $res = $this->get('/app/security/2fa');
        $res->assertStatus(200);

        $res = $this->post('/app/security/2fa', [
            'two_factor_enabled' => 1,
            'two_factor_method' => 'sms',
        ]);

        $res->assertSessionHas('success');
        $user->refresh();
        $this->assertTrue($user->two_factor_enabled);

        // Active Sessions Page
        $res = $this->get('/app/security/sessions');
        $res->assertStatus(200);
        $res->assertSee('Authenticated Sessions');

        // Revoke Other Sessions
        $res = $this->post('/app/security/sessions/revoke');
        $res->assertSessionHas('success');
    }

    public function test_forgot_and_reset_password_views(): void
    {
        $res = $this->get('/app/forgot-password');
        $res->assertStatus(200);

        $res = $this->post('/app/forgot-password', [
            'email' => 'recover@example.com',
        ]);
        $res->assertRedirect();

        $res = $this->get('/app/reset-password?token=sample-token&email=recover@example.com');
        $res->assertStatus(200);
        $res->assertSee('Create new password');
    }

    public function test_dashboard_overview(): void
    {
        $user = User::create([
            'first_name' => 'Dashboard',
            'last_name' => 'User',
            'email' => 'dashboard@example.com',
            'phone' => '08011223344',
            'password' => Hash::make('Password123!'),
            'virtual_account_number' => '8011223344',
            'wallet_balance' => 184250.00,
        ]);

        $this->actingAs($user);

        $res = $this->get('/app/dashboard');
        $res->assertStatus(200);
        $res->assertSee('₦184,250.00');
        $res->assertSee('8011223344');
    }
}
