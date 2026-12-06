<?php

namespace Tests\Feature;

use App\Models\DigitalProduct;
use App\Models\ProductOrder;
use App\Models\User;
use App\Models\VirtualCard;
use App\Models\VirtualCardTransaction;
use App\Models\VirtualNumber;
use App\Models\VirtualNumberMessage;
use Database\Seeders\DigitalProductsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CardsNumbersAndProductsTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DigitalProductsSeeder::class);

        $this->user = User::factory()->create([
            'email' => 'testuser@ledgerpay.example',
            'wallet_balance' => 250000.00,
            'email_verified_at' => now(),
            'transaction_pin' => Hash::make('1234'),
        ]);
    }

    /**
     * =========================================================================
     * SECTION G: VIRTUAL CARDS (Pages 57 - 67)
     * =========================================================================
     */

    public function test_page_57_virtual_cards_dashboard()
    {
        $response = $this->actingAs($this->user)->get('/app/cards');
        $response->assertStatus(200);
        $response->assertSee('Virtual Cards Dashboard');
    }

    public function test_page_58_create_virtual_card_view()
    {
        $response = $this->actingAs($this->user)->get('/app/cards/create');
        $response->assertStatus(200);
        $response->assertSee('Create Virtual Card');
    }

    public function test_page_58_store_virtual_card_process()
    {
        $response = $this->actingAs($this->user)->post('/app/cards/create', [
            'brand' => 'VISA',
            'currency' => 'USD',
            'cardholder_name' => 'PAYTREL TEST USER',
            'initial_funding' => 20.00,
            'transaction_pin' => '1234',
        ]);

        $card = VirtualCard::where('user_id', $this->user->id)->first();
        $this->assertNotNull($card);
        $this->assertEquals('VISA', $card->brand);
        $this->assertEquals('USD', $card->currency);
        $this->assertEquals(20.00, (float)$card->balance);

        $response->assertRedirect('/app/cards/' . $card->id);
    }

    public function test_page_59_card_details()
    {
        $card = VirtualCard::create([
            'user_id' => $this->user->id,
            'card_id' => 'VC-3091',
            'brand' => 'VISA',
            'currency' => 'USD',
            'cardholder_name' => 'PAYTREL TEST USER',
            'masked_pan' => '•••• •••• •••• 4182',
            'encrypted_pan' => encrypt('4182 9012 3456 4182'),
            'expiry_month' => '11',
            'expiry_year' => '2029',
            'encrypted_cvv' => encrypt('842'),
            'balance' => 50.00,
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->user)->get('/app/cards/' . $card->id);
        $response->assertStatus(200);
        $response->assertSee('VC-3091');
        $response->assertSee('PAYTREL TEST USER');
    }

    public function test_page_60_card_management()
    {
        VirtualCard::create([
            'user_id' => $this->user->id,
            'card_id' => 'VC-1111',
            'brand' => 'Mastercard',
            'currency' => 'NGN',
            'cardholder_name' => 'PAYTREL TEST USER',
            'masked_pan' => '•••• •••• •••• 5399',
            'expiry_month' => '08',
            'expiry_year' => '2028',
            'balance' => 15000.00,
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->user)->get('/app/cards/manage');
        $response->assertStatus(200);
        $response->assertSee('Card Management');
        $response->assertSee('VC-1111');
    }

    public function test_page_61_view_card_details_reveal()
    {
        $card = VirtualCard::create([
            'user_id' => $this->user->id,
            'card_id' => 'VC-3091',
            'brand' => 'VISA',
            'currency' => 'USD',
            'cardholder_name' => 'PAYTREL TEST USER',
            'masked_pan' => '•••• •••• •••• 4182',
            'encrypted_pan' => encrypt('4182 9012 3456 4182'),
            'expiry_month' => '11',
            'expiry_year' => '2029',
            'encrypted_cvv' => encrypt('842'),
            'balance' => 50.00,
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->user)->postJson('/app/cards/' . $card->id . '/reveal', [
            'transaction_pin' => '1234',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'pan' => '4182 9012 3456 4182',
            'cvv' => '842',
        ]);
    }

    public function test_page_62_fund_virtual_card_view_and_process()
    {
        $card = VirtualCard::create([
            'user_id' => $this->user->id,
            'card_id' => 'VC-5555',
            'brand' => 'VISA',
            'currency' => 'USD',
            'cardholder_name' => 'PAYTREL TEST USER',
            'masked_pan' => '•••• •••• •••• 1234',
            'expiry_month' => '10',
            'expiry_year' => '2029',
            'balance' => 10.00,
            'status' => 'active',
        ]);

        $viewResponse = $this->actingAs($this->user)->get('/app/cards/' . $card->id . '/fund');
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Fund Virtual Card');

        $processResponse = $this->actingAs($this->user)->post('/app/cards/' . $card->id . '/fund', [
            'amount' => 30.00,
            'transaction_pin' => '1234',
        ]);

        $card->refresh();
        $this->assertEquals(40.00, (float)$card->balance);
        $processResponse->assertRedirect('/app/cards/' . $card->id);
    }

    public function test_page_63_withdraw_card_balance_view_and_process()
    {
        $card = VirtualCard::create([
            'user_id' => $this->user->id,
            'card_id' => 'VC-7777',
            'brand' => 'VISA',
            'currency' => 'USD',
            'cardholder_name' => 'PAYTREL TEST USER',
            'masked_pan' => '•••• •••• •••• 9999',
            'expiry_month' => '10',
            'expiry_year' => '2029',
            'balance' => 50.00,
            'status' => 'active',
        ]);

        $viewResponse = $this->actingAs($this->user)->get('/app/cards/' . $card->id . '/withdraw');
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Withdraw Card Balance');

        $processResponse = $this->actingAs($this->user)->post('/app/cards/' . $card->id . '/withdraw', [
            'amount' => 20.00,
            'transaction_pin' => '1234',
        ]);

        $card->refresh();
        $this->assertEquals(30.00, (float)$card->balance);
        $processResponse->assertRedirect('/app/cards/' . $card->id);
    }

    public function test_page_64_freeze_unfreeze_card()
    {
        $card = VirtualCard::create([
            'user_id' => $this->user->id,
            'card_id' => 'VC-8888',
            'brand' => 'VISA',
            'currency' => 'USD',
            'cardholder_name' => 'PAYTREL TEST USER',
            'masked_pan' => '•••• •••• •••• 8888',
            'expiry_month' => '10',
            'expiry_year' => '2029',
            'balance' => 10.00,
            'status' => 'active',
        ]);

        $this->actingAs($this->user)->post('/app/cards/' . $card->id . '/freeze');
        $card->refresh();
        $this->assertEquals('frozen', $card->status);

        $this->actingAs($this->user)->post('/app/cards/' . $card->id . '/freeze');
        $card->refresh();
        $this->assertEquals('active', $card->status);
    }

    public function test_page_65_card_transactions()
    {
        $response = $this->actingAs($this->user)->get('/app/cards/transactions');
        $response->assertStatus(200);
        $response->assertSee('Card Transactions');
    }

    public function test_page_66_card_settings_view_and_update()
    {
        $card = VirtualCard::create([
            'user_id' => $this->user->id,
            'card_id' => 'VC-9999',
            'brand' => 'VISA',
            'currency' => 'USD',
            'cardholder_name' => 'PAYTREL TEST USER',
            'masked_pan' => '•••• •••• •••• 9999',
            'expiry_month' => '10',
            'expiry_year' => '2029',
            'balance' => 10.00,
            'status' => 'active',
            'daily_limit' => 1000.00,
            'monthly_limit' => 5000.00,
        ]);

        $viewResponse = $this->actingAs($this->user)->get('/app/cards/' . $card->id . '/settings');
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Card Settings');

        $this->actingAs($this->user)->post('/app/cards/' . $card->id . '/settings', [
            'daily_limit' => 3000.00,
            'monthly_limit' => 12000.00,
            'online_payments_enabled' => '1',
            'international_enabled' => '1',
            'notifications_enabled' => '1',
        ]);

        $card->refresh();
        $this->assertEquals(3000.00, (float)$card->daily_limit);
        $this->assertEquals(12000.00, (float)$card->monthly_limit);
    }

    public function test_page_67_card_termination()
    {
        $card = VirtualCard::create([
            'user_id' => $this->user->id,
            'card_id' => 'VC-0000',
            'brand' => 'VISA',
            'currency' => 'USD',
            'cardholder_name' => 'PAYTREL TEST USER',
            'masked_pan' => '•••• •••• •••• 0000',
            'expiry_month' => '10',
            'expiry_year' => '2029',
            'balance' => 15.00,
            'status' => 'active',
        ]);

        $viewResponse = $this->actingAs($this->user)->get('/app/cards/' . $card->id . '/terminate');
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Permanently Terminate Card');

        $this->actingAs($this->user)->post('/app/cards/' . $card->id . '/terminate', [
            'transaction_pin' => '1234',
            'confirm_termination' => '1',
        ]);

        $card->refresh();
        $this->assertEquals('terminated', $card->status);
        $this->assertEquals(0.00, (float)$card->balance);
    }

    /**
     * =========================================================================
     * SECTION H: VIRTUAL PHONE NUMBERS (Pages 68 - 78)
     * =========================================================================
     */

    public function test_page_68_virtual_numbers_dashboard()
    {
        $response = $this->actingAs($this->user)->get('/app/numbers');
        $response->assertStatus(200);
        $response->assertSee('Virtual Phone Numbers');
        $response->assertSee('Authorized Communication');
    }

    public function test_page_69_browse_numbers()
    {
        $response = $this->actingAs($this->user)->get('/app/numbers/browse');
        $response->assertStatus(200);
        $response->assertSee('Browse Virtual Numbers');
        $response->assertSee('United States');
    }

    public function test_page_70_select_country()
    {
        $response = $this->actingAs($this->user)->get('/app/numbers/country/US');
        $response->assertStatus(200);
        $response->assertSee('United States Virtual Numbers');
    }

    public function test_page_71_select_number_service()
    {
        $response = $this->actingAs($this->user)->get('/app/numbers/service?country=US&service=whatsapp');
        $response->assertStatus(200);
        $response->assertSee('Configure WhatsApp & WA Business');
    }

    public function test_page_72_number_details()
    {
        $response = $this->actingAs($this->user)->get('/app/numbers/details?country=US&service=all_services');
        $response->assertStatus(200);
        $response->assertSee('Number Specifications');
        $response->assertSee('Inbound SMS Messaging');
    }

    public function test_page_73_purchase_number_confirm_and_process()
    {
        $confirmResponse = $this->actingAs($this->user)->get('/app/numbers/confirm?country=US&service=all_services');
        $confirmResponse->assertStatus(200);
        $confirmResponse->assertSee('Confirm Number Lease');

        $processResponse = $this->actingAs($this->user)->post('/app/numbers/process', [
            'country_code' => 'US',
            'service_type' => 'all_services',
            'transaction_pin' => '1234',
            'compliance_agreed' => '1',
        ]);

        $number = VirtualNumber::where('user_id', $this->user->id)->first();
        $this->assertNotNull($number);
        $this->assertEquals('US', $number->country_code);
        $this->assertEquals('active', $number->status);

        $processResponse->assertRedirect('/app/numbers/inbox/' . $number->id);
    }

    public function test_page_74_sms_inbox_and_simulation()
    {
        $number = VirtualNumber::create([
            'user_id' => $this->user->id,
            'number_ref' => 'VNUM-9912',
            'phone_number' => '+1 (202) 555-0199',
            'country_code' => 'US',
            'country_name' => 'United States',
            'flag_emoji' => '🇺🇸',
            'service_type' => 'all_services',
            'service_name' => 'Standard All Services',
            'price' => 2500.00,
            'status' => 'active',
            'expires_at' => now()->addDays(30),
        ]);

        $inboxResponse = $this->actingAs($this->user)->get('/app/numbers/inbox/' . $number->id);
        $inboxResponse->assertStatus(200);
        $inboxResponse->assertSee('Virtual SMS Inbox');

        $simResponse = $this->actingAs($this->user)->post('/app/numbers/inbox/' . $number->id . '/simulate');
        $simResponse->assertStatus(302);

        $msg = VirtualNumberMessage::where('virtual_number_id', $number->id)->first();
        $this->assertNotNull($msg);
        $this->assertNotNull($msg->code);
    }

    public function test_page_75_active_numbers()
    {
        $response = $this->actingAs($this->user)->get('/app/numbers/active');
        $response->assertStatus(200);
        $response->assertSee('Active Numbers');
    }

    public function test_page_76_number_renewal()
    {
        $number = VirtualNumber::create([
            'user_id' => $this->user->id,
            'number_ref' => 'VNUM-1122',
            'phone_number' => '+1 (202) 555-0122',
            'country_code' => 'US',
            'country_name' => 'United States',
            'flag_emoji' => '🇺🇸',
            'service_type' => 'all_services',
            'service_name' => 'Standard All Services',
            'price' => 2500.00,
            'status' => 'active',
            'expires_at' => now()->addDays(5),
        ]);

        $viewResponse = $this->actingAs($this->user)->get('/app/numbers/renew/' . $number->id);
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Extend Number Lease');

        $this->actingAs($this->user)->post('/app/numbers/renew/' . $number->id, [
            'transaction_pin' => '1234',
        ]);

        $number->refresh();
        $this->assertTrue($number->expires_at->gt(now()->addDays(30)));
    }

    public function test_page_77_number_history()
    {
        $response = $this->actingAs($this->user)->get('/app/numbers/history');
        $response->assertStatus(200);
        $response->assertSee('Number Lease History');
    }

    public function test_page_78_number_management_autorenew_and_release()
    {
        $number = VirtualNumber::create([
            'user_id' => $this->user->id,
            'number_ref' => 'VNUM-3344',
            'phone_number' => '+1 (202) 555-0344',
            'country_code' => 'US',
            'country_name' => 'United States',
            'flag_emoji' => '🇺🇸',
            'service_type' => 'all_services',
            'service_name' => 'Standard All Services',
            'price' => 2500.00,
            'status' => 'active',
            'expires_at' => now()->addDays(15),
            'auto_renew' => false,
        ]);

        $viewResponse = $this->actingAs($this->user)->get('/app/numbers/manage/' . $number->id);
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Number Management');

        // Toggle autorenew
        $this->actingAs($this->user)->post('/app/numbers/manage/' . $number->id . '/autorenew');
        $number->refresh();
        $this->assertTrue($number->auto_renew);

        // Release number
        $this->actingAs($this->user)->post('/app/numbers/manage/' . $number->id . '/release', [
            'transaction_pin' => '1234',
            'confirm_release' => '1',
        ]);
        $number->refresh();
        $this->assertEquals('released', $number->status);
    }

    /**
     * =========================================================================
     * SECTION I: FUTURE DIGITAL PRODUCTS FRAMEWORK (Pages 79 - 84)
     * =========================================================================
     */

    public function test_page_79_explore_products()
    {
        $response = $this->actingAs($this->user)->get('/app/products-hub');
        $response->assertStatus(200);
        $response->assertSee('Explore Digital Products');
        $response->assertSee('WAEC Result Checker e-PIN');
    }

    public function test_page_80_product_categories()
    {
        $response = $this->actingAs($this->user)->get('/app/products-hub/categories');
        $response->assertStatus(200);
        $response->assertSee('Product Categories');
        $response->assertSee('Digital Services & Education');
    }

    public function test_page_81_product_details()
    {
        $response = $this->actingAs($this->user)->get('/app/products-hub/item/waec-result-checker-pin');
        $response->assertStatus(200);
        $response->assertSee('WAEC Result Checker e-PIN');
        $response->assertSee('How to Redeem');
    }

    public function test_page_82_coming_soon_and_waitlist()
    {
        $viewResponse = $this->actingAs($this->user)->get('/app/products-hub/coming-soon');
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Upcoming Digital Products');

        $waitlistResponse = $this->actingAs($this->user)->post('/app/products-hub/waitlist/playstation-network-card', [
            'email' => 'waitlist@ledgerpay.example',
        ]);
        $waitlistResponse->assertStatus(302);
        $this->assertDatabaseHas('product_waitlists', [
            'product_slug' => 'playstation-network-card',
            'email' => 'waitlist@ledgerpay.example',
        ]);
    }

    public function test_page_83_product_purchase_confirm_and_process()
    {
        $confirmResponse = $this->actingAs($this->user)->get('/app/products-hub/item/waec-result-checker-pin/confirm?denomination=3800&quantity=1');
        $confirmResponse->assertStatus(200);
        $confirmResponse->assertSee('Review Order');

        $processResponse = $this->actingAs($this->user)->post('/app/products-hub/item/waec-result-checker-pin/process', [
            'denomination' => 3800,
            'quantity' => 1,
            'recipient_email' => 'candidate@ledgerpay.example',
            'transaction_pin' => '1234',
        ]);

        $order = ProductOrder::where('user_id', $this->user->id)->first();
        $this->assertNotNull($order);
        $this->assertEquals(3800, (float)$order->total_amount);
        $this->assertNotNull($order->pin_code);
        $this->assertNotNull($order->serial_number);

        $processResponse->assertRedirect('/app/products-hub/receipt/' . $order->order_ref);
    }

    public function test_page_84_product_order_history_and_receipt()
    {
        $historyResponse = $this->actingAs($this->user)->get('/app/products-hub/history');
        $historyResponse->assertStatus(200);
        $historyResponse->assertSee('Product Orders');

        $order = ProductOrder::create([
            'user_id' => $this->user->id,
            'order_ref' => 'ORD-TEST1234',
            'product_title' => 'Apple App Store Gift Card',
            'category' => 'digital',
            'denomination' => 16000.00,
            'quantity' => 1,
            'total_amount' => 16000.00,
            'recipient_email' => 'test@ledgerpay.example',
            'status' => 'completed',
            'voucher_code' => 'APPL-9921-0012-7721',
            'meta_json' => [
                'instructions' => 'Redeem in the App Store app.',
            ],
        ]);

        $receiptResponse = $this->actingAs($this->user)->get('/app/products-hub/receipt/' . $order->order_ref);
        $receiptResponse->assertStatus(200);
        $receiptResponse->assertSee('ORD-TEST1234');
        $receiptResponse->assertSee('APPL-9921-0012-7721');
    }
}
