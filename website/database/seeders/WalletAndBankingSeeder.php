<?php

namespace Database\Seeders;

use App\Models\BankAccount;
use App\Models\Beneficiary;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Database\Seeder;

class WalletAndBankingSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        if ($users->isEmpty()) {
            $user = User::create([
                'name' => 'Adaeze Okafor',
                'first_name' => 'Adaeze',
                'last_name' => 'Okafor',
                'email' => 'adaeze@ledgerpay.example',
                'password' => bcrypt('SecurePassword123!'),
                'phone' => '08035550142',
                'wallet_balance' => 184250.00,
                'virtual_account_number' => '8035550142',
                'partner_bank' => 'Providus Bank',
                'kyc_tier' => 2,
                'kyc_status' => 'verified',
                'email_verified_at' => now(),
            ]);
            $users = collect([$user]);
        }

        foreach ($users as $user) {
            // Ensure wallet balance and virtual account
            if (!$user->virtual_account_number) {
                $user->update([
                    'virtual_account_number' => '803' . str_pad((string) $user->id, 7, '0', STR_PAD_LEFT),
                    'partner_bank' => 'Providus Bank',
                    'wallet_balance' => $user->wallet_balance ?: 184250.00,
                ]);
            }

            // Seed Bank Accounts if empty
            if ($user->bankAccounts()->count() === 0) {
                BankAccount::create([
                    'user_id' => $user->id,
                    'bank_name' => 'Guaranty Trust Bank',
                    'bank_code' => '058',
                    'account_number' => '0234567891',
                    'account_name' => $user->name,
                    'is_primary' => true,
                ]);

                BankAccount::create([
                    'user_id' => $user->id,
                    'bank_name' => 'Zenith Bank',
                    'bank_code' => '057',
                    'account_number' => '1019948231',
                    'account_name' => $user->name,
                    'is_primary' => false,
                ]);
            }

            // Seed Beneficiaries if empty
            if ($user->beneficiaries()->count() === 0) {
                $bens = [
                    ['name' => 'Chinedu Emeka Nwosu', 'account_number' => '0234567891', 'bank_name' => 'Guaranty Trust Bank', 'type' => 'bank'],
                    ['name' => 'Emeka Eze', 'account_number' => '2089445120', 'bank_name' => 'Access Bank', 'type' => 'bank'],
                    ['name' => 'Babatunde Adeleke', 'account_number' => '8031122334', 'bank_name' => 'LedgerPay', 'type' => 'ledgerpay', 'ledgerpay_tag' => 'babatunde'],
                    ['name' => 'Halima Bello', 'account_number' => '0112348899', 'bank_name' => 'Zenith Bank', 'type' => 'bank'],
                    ['name' => 'Folashade Alabi', 'account_number' => '5512009841', 'bank_name' => 'Kuda Bank', 'type' => 'bank'],
                ];
                foreach ($bens as $b) {
                    Beneficiary::create(array_merge($b, ['user_id' => $user->id]));
                }
            }

            // Seed Transactions if empty
            if ($user->transactions()->count() === 0) {
                $uid = $user->id;
                $txs = [
                    [
                        'reference' => 'PT-' . date('Ymd') . '-' . $uid . '0921',
                        'title' => 'Chinedu Emeka Nwosu',
                        'category' => 'Bank Transfer',
                        'amount' => 45000.00,
                        'fee' => 10.00,
                        'type' => 'debit',
                        'status' => 'successful',
                        'recipient_name' => 'Chinedu Emeka Nwosu',
                        'recipient_account' => '0234567891',
                        'recipient_bank' => 'Guaranty Trust Bank',
                        'sender_name' => $user->name,
                        'narration' => 'November rent contribution',
                        'created_at' => now()->subHours(2),
                    ],
                    [
                        'reference' => 'PT-' . date('Ymd') . '-' . $uid . '4412',
                        'title' => 'MTN 10GB Monthly Data',
                        'category' => 'Airtime & Data',
                        'amount' => 3500.00,
                        'fee' => 0.00,
                        'type' => 'debit',
                        'status' => 'successful',
                        'recipient_name' => 'MTN Nigeria',
                        'recipient_account' => '08035550142',
                        'recipient_bank' => null,
                        'sender_name' => $user->name,
                        'narration' => 'Monthly internet data renewal',
                        'created_at' => now()->subHours(6),
                    ],
                    [
                        'reference' => 'PT-' . date('Ymd', strtotime('-1 day')) . '-' . $uid . '1109',
                        'title' => 'Wallet Funding · Providus',
                        'category' => 'Wallet Funding',
                        'amount' => 120000.00,
                        'fee' => 0.00,
                        'type' => 'credit',
                        'status' => 'successful',
                        'recipient_name' => $user->name,
                        'recipient_account' => $user->virtual_account_number,
                        'recipient_bank' => 'Providus Bank',
                        'sender_name' => 'Direct Inflow',
                        'narration' => 'Inflow transfer from Kuda Bank',
                        'created_at' => now()->subDay(),
                    ],
                    [
                        'reference' => 'PT-' . date('Ymd', strtotime('-2 days')) . '-' . $uid . '8821',
                        'title' => 'Ikeja Electric (IKEDC)',
                        'category' => 'Electricity',
                        'amount' => 12000.00,
                        'fee' => 100.00,
                        'type' => 'debit',
                        'status' => 'successful',
                        'recipient_name' => 'IKEDC Prepaid',
                        'recipient_account' => '4512-9908-1234',
                        'recipient_bank' => null,
                        'sender_name' => $user->name,
                        'narration' => 'Prepaid token: 8912-3341-9981-2241',
                        'created_at' => now()->subDays(2),
                    ],
                    [
                        'reference' => 'PT-' . date('Ymd', strtotime('-3 days')) . '-' . $uid . '3301',
                        'title' => 'Babatunde Adeleke',
                        'category' => 'LedgerPay Transfer',
                        'amount' => 50000.00,
                        'fee' => 0.00,
                        'type' => 'credit',
                        'status' => 'successful',
                        'recipient_name' => $user->name,
                        'recipient_account' => '@' . ($user->first_name ? strtolower($user->first_name) : 'ledgerpay'),
                        'recipient_bank' => 'LedgerPay Internal',
                        'sender_name' => 'Babatunde Adeleke (@babatunde)',
                        'narration' => 'Freelance design project milestone',
                        'created_at' => now()->subDays(3),
                    ],
                    [
                        'reference' => 'PT-' . date('Ymd', strtotime('-5 days')) . '-' . $uid . '6712',
                        'title' => 'DSTV Premium Monthly',
                        'category' => 'Cable TV',
                        'amount' => 29500.00,
                        'fee' => 0.00,
                        'type' => 'debit',
                        'status' => 'successful',
                        'recipient_name' => 'MultiChoice DSTV',
                        'recipient_account' => '1029384756',
                        'recipient_bank' => null,
                        'sender_name' => $user->name,
                        'narration' => 'Smartcard: 1029384756 renewal',
                        'created_at' => now()->subDays(5),
                    ],
                    [
                        'reference' => 'PT-' . date('Ymd', strtotime('-7 days')) . '-' . $uid . '5510',
                        'title' => 'Emeka Eze',
                        'category' => 'Bank Transfer',
                        'amount' => 15000.00,
                        'fee' => 10.00,
                        'type' => 'debit',
                        'status' => 'successful',
                        'recipient_name' => 'Emeka Eze',
                        'recipient_account' => '2089445120',
                        'recipient_bank' => 'Access Bank',
                        'sender_name' => $user->name,
                        'narration' => 'Weekly team lunch reimbursement',
                        'created_at' => now()->subDays(7),
                    ],
                ];
                foreach ($txs as $t) {
                    Transaction::create(array_merge($t, ['user_id' => $user->id]));
                }
            }

            // Seed Notifications if empty
            if ($user->notifications()->count() === 0) {
                $notifs = [
                    [
                        'title' => 'Transfer Successful',
                        'message' => 'Your transfer of ₦45,000.00 to Chinedu Emeka Nwosu (Guaranty Trust Bank) was successful.',
                        'category' => 'transfers',
                        'action_url' => '/app/banking/receipt/PT-' . date('Ymd') . '-0921',
                        'read_at' => null,
                        'created_at' => now()->subHours(2),
                    ],
                    [
                        'title' => 'Security Alert: New Sign-In',
                        'message' => 'Your account was accessed from Chrome on Windows at ' . now()->subDay()->format('h:i A') . '. If this wasn\'t you, lock your account immediately.',
                        'category' => 'security',
                        'action_url' => '/app/security/sessions',
                        'read_at' => null,
                        'created_at' => now()->subDay(),
                    ],
                    [
                        'title' => 'Wallet Inflow Received',
                        'message' => 'Your Providus virtual account received a credit of ₦120,000.00. Available balance updated.',
                        'category' => 'wallet',
                        'action_url' => '/app/wallet/overview',
                        'read_at' => now()->subDay(),
                        'created_at' => now()->subDay(),
                    ],
                    [
                        'title' => 'Zero Fees on LedgerPay Tags',
                        'message' => 'Send money to any friends on LedgerPay using their @tag for free with instant settlement.',
                        'category' => 'promo',
                        'action_url' => '/app/banking/ledgerpay-transfer',
                        'read_at' => now()->subDays(2),
                        'created_at' => now()->subDays(3),
                    ],
                ];
                foreach ($notifs as $n) {
                    UserNotification::create(array_merge($n, ['user_id' => $user->id]));
                }
            }
        }
    }
}
