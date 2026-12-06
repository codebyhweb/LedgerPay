<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->unique()->after('email');
            $table->timestamp('phone_verified_at')->nullable()->after('email_verified_at');
            $table->date('date_of_birth')->nullable()->after('phone_verified_at');
            $table->string('address')->nullable()->after('date_of_birth');
            $table->string('city')->nullable()->after('address');
            $table->string('state')->nullable()->after('city');
            $table->string('occupation')->nullable()->after('state');
            $table->string('bvn')->nullable()->after('occupation');
            $table->string('nin')->nullable()->after('bvn');
            $table->string('kyc_status')->default('tier_1')->after('nin'); // tier_1, pending, approved, rejected
            $table->integer('kyc_tier')->default(1)->after('kyc_status');
            $table->text('kyc_rejection_reason')->nullable()->after('kyc_tier');
            $table->boolean('two_factor_enabled')->default(false)->after('kyc_rejection_reason');
            $table->string('two_factor_method')->default('sms')->after('two_factor_enabled');
            $table->string('virtual_account_number')->nullable()->after('two_factor_method');
            $table->string('partner_bank')->default('Providus Bank')->after('virtual_account_number');
            $table->decimal('wallet_balance', 14, 2)->default(0.00)->after('partner_bank');
            $table->string('transaction_pin')->nullable()->after('wallet_balance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'phone_verified_at',
                'date_of_birth',
                'address',
                'city',
                'state',
                'occupation',
                'bvn',
                'nin',
                'kyc_status',
                'kyc_tier',
                'kyc_rejection_reason',
                'two_factor_enabled',
                'two_factor_method',
                'virtual_account_number',
                'partner_bank',
                'wallet_balance',
                'transaction_pin',
            ]);
        });
    }
};
