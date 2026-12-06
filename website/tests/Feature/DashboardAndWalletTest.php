<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\WalletAndBankingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAndWalletTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(WalletAndBankingSeeder::class);
    }

    public function test_all_main_dashboard_pages_render_successfully(): void
    {
        $user = User::first();
        $this->actingAs($user);

        // Page 12: Main Dashboard
        $response = $this->get(route('app.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Wallet balance');

        // Page 13: Wallet Overview
        $response = $this->get(route('app.wallet.overview'));
        $response->assertStatus(200);
        $response->assertSee('Wallet Overview');

        // Page 14: Notifications
        $response = $this->get(route('app.notifications'));
        $response->assertStatus(200);
        $response->assertSee('Notifications');

        // Page 15: Global Search
        $response = $this->get(route('app.search'));
        $response->assertStatus(200);
        $response->assertSee('Global Search');

        // Page 16: Activity Overview
        $response = $this->get(route('app.activity'));
        $response->assertStatus(200);
        $response->assertSee('Activity Overview');
    }

    public function test_all_wallet_and_banking_pages_render_successfully(): void
    {
        $user = User::first();
        $this->actingAs($user);

        // Page 17: Wallet
        $response = $this->get(route('app.wallet'));
        $response->assertStatus(200);
        $response->assertSee('Main Wallet');

        // Page 18: Add Money
        $response = $this->get(route('app.wallet.add-money'));
        $response->assertStatus(200);
        $response->assertSee('Add Money');

        // Page 19: Bank Transfer Funding
        $response = $this->get(route('app.wallet.bank-transfer'));
        $response->assertStatus(200);
        $response->assertSee('Bank Transfer Funding');

        // Page 20: Card Funding
        $response = $this->get(route('app.wallet.card-funding'));
        $response->assertStatus(200);
        $response->assertSee('Card Funding');

        // Page 21: Withdraw Money
        $response = $this->get(route('app.wallet.withdraw'));
        $response->assertStatus(200);
        $response->assertSee('Withdraw Money');

        // Page 22: Bank Account Management
        $response = $this->get(route('app.banking.accounts'));
        $response->assertStatus(200);
        $response->assertSee('Bank Accounts');

        // Page 23: Transfer Money to Bank
        $response = $this->get(route('app.banking.transfer'));
        $response->assertStatus(200);
        $response->assertSee('Transfer to Bank Account');

        // Page 24: LedgerPay-to-LedgerPay Transfer
        $response = $this->get(route('app.banking.ledgerpay-transfer'));
        $response->assertStatus(200);
        $response->assertSee('LedgerPay @Tag Transfer');

        // Page 25: Beneficiaries
        $response = $this->get(route('app.banking.beneficiaries'));
        $response->assertStatus(200);
        $response->assertSee('Saved Beneficiaries');

        // Page 26: Transaction Confirmation
        $response = $this->get(route('app.banking.confirm', [
            'amount' => 45000,
            'bank_name' => 'Guaranty Trust Bank',
            'account_number' => '0234567891',
            'account_name' => 'CHINEDU EMEKA NWOSU',
        ]));
        $response->assertStatus(200);
        $response->assertSee('Confirm Transaction');

        // Page 27: Transaction Receipt
        $tx = $user->transactions()->first();
        $response = $this->get(route('app.banking.receipt', $tx->reference));
        $response->assertStatus(200);
        $response->assertSee('Transaction Receipt');

        // Page 28: Wallet Statements
        $response = $this->get(route('app.wallet.statements'));
        $response->assertStatus(200);
        $response->assertSee('Wallet Statements');

        // Page 29: Transaction Limits
        $response = $this->get(route('app.wallet.limits'));
        $response->assertStatus(200);
        $response->assertSee('Transaction Limits');
    }

    public function test_ledgerpay_to_ledgerpay_transfer_and_resolve_api(): void
    {
        $sender = User::first();
        $sender->update(['wallet_balance' => 50000.00, 'transaction_pin' => bcrypt('1234')]);

        // 1. Resolve recipient
        $resolveRes = $this->postJson('/api/v1/transfers/resolve-ledgerpay', [
            'identifier' => '@chinedu',
        ]);
        $resolveRes->assertStatus(200);
        $resolveRes->assertJsonPath('success', true);
        $this->assertNotEmpty($resolveRes->json('data.name'));

        // 2. Execute P2P Transfer with Zero Fee
        $transferRes = $this->actingAs($sender)->postJson('/api/v1/transfers/ledgerpay', [
            'recipient' => '@chinedu',
            'amount' => 5000,
            'pin' => '1234',
            'narration' => 'Lunch payment',
        ]);

        $transferRes->assertStatus(200);
        $transferRes->assertJsonPath('success', true);
        $transferRes->assertJsonPath('data.fee', 0);
        $this->assertEquals(45000.00, $sender->fresh()->wallet_balance);

        // 3. Update User Profile
        $profileRes = $this->actingAs($sender)->postJson('/api/v1/auth/profile', [
            'address' => '25 Lekki Phase 1',
            'city' => 'Lekki',
            'state' => 'Lagos',
            'occupation' => 'Chief Technology Officer',
        ]);
        $profileRes->assertStatus(200);
        $this->assertEquals('25 Lekki Phase 1', $sender->fresh()->address);
    }
}
