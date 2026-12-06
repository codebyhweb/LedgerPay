<?php

namespace Tests\Feature;

use App\Models\SavedDecoder;
use App\Models\SavedMeter;
use App\Models\SavedPhone;
use App\Models\SocialBoostOrder;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServicesAndSocialBoostTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'email' => 'testuser@ledgerpay.example',
            'wallet_balance' => 150000.00,
            'email_verified_at' => now(),
        ]);
    }

    /**
     * Section D: Airtime and Data (Pages 30 - 37)
     */
    public function test_page_30_airtime_dashboard()
    {
        $response = $this->actingAs($this->user)->get('/app/services/airtime');
        $response->assertStatus(200);
        $response->assertSee('Airtime Dashboard');
    }

    public function test_page_31_buy_airtime()
    {
        $response = $this->actingAs($this->user)->get('/app/services/airtime/buy');
        $response->assertStatus(200);
        $response->assertSee('Buy Airtime');
    }

    public function test_page_32_data_dashboard()
    {
        $response = $this->actingAs($this->user)->get('/app/services/data');
        $response->assertStatus(200);
        $response->assertSee('Data Dashboard');
    }

    public function test_page_33_buy_data()
    {
        $response = $this->actingAs($this->user)->get('/app/services/data/buy');
        $response->assertStatus(200);
        $response->assertSee('Buy Data Bundle');
    }

    public function test_page_34_data_plan_details()
    {
        $response = $this->actingAs($this->user)->get('/app/services/data/details/mtn-1');
        $response->assertStatus(200);
        $response->assertSee('Data Plan Details');
    }

    public function test_page_35_airtime_confirm()
    {
        $response = $this->actingAs($this->user)->post('/app/services/airtime/confirm', [
            'network' => 'MTN',
            'phone' => '08035550142',
            'amount' => 1000,
            'save_phone' => 1,
        ]);

        $response->assertStatus(200);
        $response->assertSee('Review Transaction Details');
    }

    public function test_airtime_process_and_page_36_receipt()
    {
        $response = $this->actingAs($this->user)->post('/app/services/airtime/process', [
            'network' => 'MTN',
            'phone' => '08035550142',
            'amount' => 1000,
            'save_phone' => 1,
        ]);

        $response->assertRedirect();
        $this->assertEquals(149000.00, $this->user->fresh()->wallet_balance);

        $tx = Transaction::where('user_id', $this->user->id)->first();
        $this->assertNotNull($tx);

        $receiptResponse = $this->actingAs($this->user)->get('/app/services/airtime/receipt/' . $tx->reference);
        $receiptResponse->assertStatus(200);
        $receiptResponse->assertSee('Transaction Receipt');
    }

    public function test_page_37_saved_phones()
    {
        $response = $this->actingAs($this->user)->get('/app/services/saved-phones');
        $response->assertStatus(200);
        $response->assertSee('Saved Phone Numbers');

        $storeResponse = $this->actingAs($this->user)->post('/app/services/saved-phones', [
            'network' => 'MTN',
            'phone' => '08035550142',
            'label' => 'Primary Sim',
        ]);
        $storeResponse->assertRedirect();
        $this->assertDatabaseHas('saved_phones', [
            'user_id' => $this->user->id,
            'phone_number' => '08035550142',
        ]);
    }

    /**
     * Section E: Electricity and Cable TV (Pages 38 - 46)
     */
    public function test_page_38_electricity_dashboard()
    {
        $response = $this->actingAs($this->user)->get('/app/services/electricity');
        $response->assertStatus(200);
        $response->assertSee('Electricity Dashboard');
    }

    public function test_page_39_electricity_payment()
    {
        $response = $this->actingAs($this->user)->get('/app/services/electricity/pay');
        $response->assertStatus(200);
        $response->assertSee('Pay Electricity Bill');
    }

    public function test_page_40_meter_verification()
    {
        $response = $this->actingAs($this->user)->get('/app/services/electricity/verify?disco=IKEDC&meter=451299081234');
        $response->assertStatus(200);
        $response->assertSee('Meter Verification Details');
    }

    public function test_electricity_process_and_page_41_receipt()
    {
        $response = $this->actingAs($this->user)->post('/app/services/electricity/process', [
            'disco' => 'IKEDC',
            'meter_number' => '451299081234',
            'meter_type' => 'prepaid',
            'amount' => 5000,
            'customer_name' => 'ADAEZE N. OKAFOR',
            'save_meter' => 1,
        ]);

        $response->assertRedirect();
        // 5000 + 100 fee = 5100
        $this->assertEquals(144900.00, $this->user->fresh()->wallet_balance);

        $tx = Transaction::where('user_id', $this->user->id)->where('category', 'Electricity')->first();
        $this->assertNotNull($tx);

        $receiptResponse = $this->actingAs($this->user)->get('/app/services/electricity/receipt/' . $tx->reference);
        $receiptResponse->assertStatus(200);
        $receiptResponse->assertSee('Electricity Token Receipt');
    }

    public function test_page_42_cable_dashboard()
    {
        $response = $this->actingAs($this->user)->get('/app/services/cable');
        $response->assertStatus(200);
        $response->assertSee('Cable TV Dashboard');
    }

    public function test_page_43_tv_subscription()
    {
        $response = $this->actingAs($this->user)->get('/app/services/cable/subscribe?provider=DStv');
        $response->assertStatus(200);
        $response->assertSee('TV Subscription');
    }

    public function test_page_44_decoder_verification()
    {
        $response = $this->actingAs($this->user)->get('/app/services/cable/verify?provider=DStv&smartcard=7023441985');
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'data' => [
                'provider' => 'DStv',
                'customer_name' => 'OKAFOR FAMILY',
            ],
        ]);
    }

    public function test_page_45_cable_confirm()
    {
        $response = $this->actingAs($this->user)->post('/app/services/cable/confirm', [
            'provider' => 'DStv',
            'smartcard_number' => '7023441985',
            'package_name' => 'DStv Compact',
            'amount' => 15700,
            'customer_name' => 'OKAFOR FAMILY',
        ]);

        $response->assertStatus(200);
        $response->assertSee('Review TV Subscription');
    }

    public function test_cable_process_and_page_46_receipt()
    {
        $response = $this->actingAs($this->user)->post('/app/services/cable/process', [
            'provider' => 'DStv',
            'smartcard_number' => '7023441985',
            'package_name' => 'DStv Compact',
            'amount' => 15700,
            'customer_name' => 'OKAFOR FAMILY',
            'save_decoder' => 1,
        ]);

        $response->assertRedirect();
        // 15700 + 100 fee = 15800
        $this->assertEquals(134200.00, $this->user->fresh()->wallet_balance);

        $tx = Transaction::where('user_id', $this->user->id)->where('category', 'Cable TV')->first();
        $this->assertNotNull($tx);

        $receiptResponse = $this->actingAs($this->user)->get('/app/services/cable/receipt/' . $tx->reference);
        $receiptResponse->assertStatus(200);
        $receiptResponse->assertSee('Subscription Receipt');
    }

    /**
     * Section F: Social Boost (Pages 47 - 56)
     */
    public function test_page_47_social_dashboard()
    {
        $response = $this->actingAs($this->user)->get('/app/social-boost');
        $response->assertStatus(200);
        $response->assertSee('Social Boost Dashboard');
    }

    public function test_page_48_social_platforms()
    {
        $response = $this->actingAs($this->user)->get('/app/social-boost/platforms');
        $response->assertStatus(200);
        $response->assertSee('Supported Social Platforms');
    }

    public function test_page_49_social_catalogue()
    {
        $response = $this->actingAs($this->user)->get('/app/social-boost/catalogue');
        $response->assertStatus(200);
        $response->assertSee('Service Catalogue');
    }

    public function test_page_50_social_service_details()
    {
        $response = $this->actingAs($this->user)->get('/app/social-boost/service?platform=Instagram&service=profile_discovery');
        $response->assertStatus(200);
        $response->assertSee('Profile Discovery & Followers');
    }

    public function test_page_51_social_create_order()
    {
        $response = $this->actingAs($this->user)->get('/app/social-boost/create');
        $response->assertStatus(200);
        $response->assertSee('Create Boost Campaign');
    }

    public function test_page_52_social_order_confirm()
    {
        $response = $this->actingAs($this->user)->post('/app/social-boost/confirm', [
            'platform' => 'Instagram',
            'service' => 'profile_discovery',
            'target_url' => 'https://instagram.com/ledgerpay',
            'quantity' => 1000,
            'notes' => 'Test campaign notes',
        ]);

        $response->assertStatus(200);
        $response->assertSee('Confirm Campaign Order');
    }

    public function test_social_order_process_and_page_53_tracking()
    {
        $response = $this->actingAs($this->user)->post('/app/social-boost/process', [
            'platform' => 'Instagram',
            'service' => 'profile_discovery',
            'target_url' => 'https://instagram.com/ledgerpay',
            'quantity' => 1000,
            'amount' => 4500.00,
            'notes' => 'Test launch',
        ]);

        $response->assertRedirect();
        $this->assertEquals(145500.00, $this->user->fresh()->wallet_balance);

        $order = SocialBoostOrder::where('user_id', $this->user->id)->first();
        $this->assertNotNull($order);
        $this->assertEquals('processing', $order->status);

        $trackingResponse = $this->actingAs($this->user)->get('/app/social-boost/tracking/' . $order->order_ref);
        $trackingResponse->assertStatus(200);
        $trackingResponse->assertSee('Campaign Delivery Tracker');
    }

    public function test_page_54_social_order_history()
    {
        $response = $this->actingAs($this->user)->get('/app/social-boost/history');
        $response->assertStatus(200);
        $response->assertSee('Campaign Order History');
    }

    public function test_page_55_social_wallet()
    {
        $response = $this->actingAs($this->user)->get('/app/social-boost/wallet');
        $response->assertStatus(200);
        $response->assertSee('Campaign Wallet');
    }

    public function test_page_56_social_support_and_submission()
    {
        $response = $this->actingAs($this->user)->get('/app/social-boost/support');
        $response->assertStatus(200);
        $response->assertSee('Campaign Support Desk');

        $submitResponse = $this->actingAs($this->user)->post('/app/social-boost/support', [
            'issue_type' => 'delivery_delay',
            'subject' => 'Delayed delivery test',
            'message' => 'My followers count is taking longer than 24 hours to begin updating.',
        ]);

        $submitResponse->assertRedirect();
        $submitResponse->assertSessionHas('success');
    }
}
