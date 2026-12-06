<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_registration_requires_only_email_and_password(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'email' => 'adaeze@ledgerpay.example',
            'password' => 'SecurePass123',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'email' => 'adaeze@ledgerpay.example',
                ],
            ]);

        $this->assertEquals(6, strlen((string) $response->json('data.demo_otp')));

        $this->assertDatabaseHas('users', [
            'email' => 'adaeze@ledgerpay.example',
            'first_name' => null,
            'last_name' => null,
            'phone' => null,
        ]);
    }

    public function test_api_verify_otp_issues_sanctum_token(): void
    {
        $this->postJson('/api/v1/auth/register', [
            'email' => 'adaeze@ledgerpay.example',
            'password' => 'SecurePass123',
        ]);

        $response = $this->postJson('/api/v1/auth/verify-otp', [
            'email' => 'adaeze@ledgerpay.example',
            'code' => '492817',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'requires_onboarding' => true,
            ])
            ->assertJsonStructure([
                'token',
                'user' => ['id', 'email'],
            ]);
    }

    public function test_api_onboarding_updates_separate_name_columns_and_phone(): void
    {
        $user = User::factory()->create([
            'email' => 'adaeze@ledgerpay.example',
            'first_name' => null,
            'middle_name' => null,
            'last_name' => null,
            'phone' => null,
        ]);

        $token = $user->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/auth/onboard', [
                'first_name' => 'Adaeze',
                'middle_name' => 'Ngozi',
                'last_name' => 'Okafor',
                'phone' => '08035550142',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'user' => [
                    'first_name' => 'Adaeze',
                    'middle_name' => 'Ngozi',
                    'last_name' => 'Okafor',
                    'phone' => '08035550142',
                ],
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'adaeze@ledgerpay.example',
            'first_name' => 'Adaeze',
            'middle_name' => 'Ngozi',
            'last_name' => 'Okafor',
            'phone' => '08035550142',
        ]);
    }

    public function test_api_setup_and_verify_transaction_pin(): void
    {
        $user = User::factory()->create([
            'email' => 'adaeze@ledgerpay.example',
        ]);

        $token = $user->createToken('test')->plainTextToken;

        $pinResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/auth/setup-pin', [
                'pin' => '2580',
            ]);

        $pinResponse->assertStatus(200)
            ->assertJson([
                'success' => true,
                'has_pin' => true,
            ]);

        // Verify correct pin
        $verifyResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/auth/verify-pin', [
                'pin' => '2580',
            ]);
        $verifyResponse->assertStatus(200)->assertJson(['success' => true]);

        // Verify incorrect pin
        $wrongPinResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/auth/verify-pin', [
                'pin' => '9999',
            ]);
        $wrongPinResponse->assertStatus(422);
    }

    public function test_api_login_with_email_and_phone(): void
    {
        $user = User::factory()->create([
            'email' => 'adaeze@ledgerpay.example',
            'phone' => '08035550142',
            'password' => bcrypt('SecurePass123'),
        ]);

        // Login via email
        $emailLogin = $this->postJson('/api/v1/auth/login', [
            'login' => 'adaeze@ledgerpay.example',
            'password' => 'SecurePass123',
        ]);
        $emailLogin->assertStatus(200)->assertJsonStructure(['token', 'user']);

        // Login via phone
        $phoneLogin = $this->postJson('/api/v1/auth/login', [
            'login' => '08035550142',
            'password' => 'SecurePass123',
        ]);
        $phoneLogin->assertStatus(200)->assertJsonStructure(['token', 'user']);
    }

    public function test_api_me_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'adaeze@ledgerpay.example',
            'first_name' => 'Adaeze',
            'last_name' => 'Okafor',
        ]);

        $token = $user->createToken('test')->plainTextToken;

        $meResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/auth/me');

        $meResponse->assertStatus(200)
            ->assertJson([
                'success' => true,
                'user' => [
                    'email' => 'adaeze@ledgerpay.example',
                    'first_name' => 'Adaeze',
                    'last_name' => 'Okafor',
                ],
            ]);

        $logoutResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/auth/logout');

        $logoutResponse->assertStatus(200)->assertJson(['success' => true]);
    }
}
