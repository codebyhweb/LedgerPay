<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Virtual Cards
        Schema::create('virtual_cards', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('card_id')->unique(); // e.g. VC-3091
            $table->string('brand')->default('VISA'); // VISA, Mastercard
            $table->string('card_type')->default('virtual'); // virtual, physical
            $table->string('currency', 3)->default('USD'); // USD, NGN
            $table->string('cardholder_name');
            $table->string('masked_pan'); // •••• •••• •••• 4182
            $table->string('encrypted_pan')->nullable();
            $table->string('expiry_month', 2);
            $table->string('expiry_year', 4);
            $table->string('encrypted_cvv')->nullable();
            $table->json('billing_address')->nullable();
            $table->decimal('balance', 14, 2)->default(0.00);
            $table->string('status')->default('active'); // active, frozen, blocked, terminated
            $table->decimal('daily_limit', 14, 2)->default(5000.00);
            $table->decimal('monthly_limit', 14, 2)->default(25000.00);
            $table->boolean('online_payments_enabled')->default(true);
            $table->boolean('international_enabled')->default(true);
            $table->boolean('notifications_enabled')->default(true);
            $table->timestamps();
        });

        // 2. Virtual Card Transactions
        Schema::create('virtual_card_transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->foreignId('virtual_card_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('reference')->unique();
            $table->string('merchant_name');
            $table->string('merchant_category')->nullable(); // e.g. SaaS, E-commerce, Travel
            $table->string('merchant_city')->nullable();
            $table->decimal('amount', 14, 2);
            $table->string('currency', 3)->default('USD');
            $table->decimal('billing_amount', 14, 2);
            $table->string('billing_currency', 3)->default('USD');
            $table->string('status')->default('successful'); // successful, declined, pending, reversed
            $table->string('decline_reason')->nullable();
            $table->timestamps();
        });

        // 3. Virtual Phone Numbers
        Schema::create('virtual_numbers', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('number_ref')->unique(); // e.g. VNUM-7819
            $table->string('phone_number'); // e.g. +1 (202) 555-0194
            $table->string('country_code', 4)->default('US');
            $table->string('country_name')->default('United States');
            $table->string('flag_emoji', 8)->default('🇺🇸');
            $table->string('service_type')->default('all_services'); // all_services, whatsapp, telegram, google, openai
            $table->string('service_name')->default('Standard All Services');
            $table->string('number_type')->default('rental_monthly'); // rental_monthly, temporary, single_verification
            $table->decimal('price', 14, 2)->default(2500.00);
            $table->string('currency', 3)->default('NGN');
            $table->string('status')->default('active'); // active, expired, released, cancelled
            $table->dateTime('expires_at');
            $table->boolean('auto_renew')->default(false);
            $table->timestamps();
        });

        // 4. Virtual Number SMS Messages (Inbox)
        Schema::create('virtual_number_messages', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->foreignId('virtual_number_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('sender'); // e.g. WhatsApp, Google, Telegram
            $table->string('code')->nullable(); // e.g. 849-201
            $table->text('message_body');
            $table->dateTime('received_at');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        // 5. Digital Products (Framework)
        Schema::create('digital_products', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('category'); // financial, digital, lifestyle
            $table->string('subcategory')->nullable(); // gift_cards, streaming, software, education, gaming
            $table->text('description');
            $table->string('provider')->nullable();
            $table->string('badge')->nullable(); // Popular, Hot, Instant Delivery
            $table->string('currency', 3)->default('NGN');
            $table->decimal('min_price', 14, 2)->default(500.00);
            $table->decimal('max_price', 14, 2)->default(250000.00);
            $table->json('denominations')->nullable();
            $table->string('delivery_type')->default('instant_pin'); // instant_pin, voucher_code, direct_topup
            $table->text('instructions')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_coming_soon')->default(false);
            $table->string('icon')->default('package');
            $table->timestamps();
        });

        // 6. Product Orders
        Schema::create('product_orders', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('digital_product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('order_ref')->unique();
            $table->string('product_title');
            $table->string('category');
            $table->decimal('denomination', 14, 2);
            $table->integer('quantity')->default(1);
            $table->decimal('total_amount', 14, 2);
            $table->decimal('fee', 14, 2)->default(0.00);
            $table->string('recipient_email')->nullable();
            $table->string('status')->default('completed'); // completed, processing, failed, refunded
            $table->string('voucher_code')->nullable();
            $table->string('pin_code')->nullable();
            $table->string('serial_number')->nullable();
            $table->json('meta_json')->nullable();
            $table->timestamps();
        });

        // 7. Product Waitlists
        Schema::create('product_waitlists', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_slug');
            $table->string('email');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_waitlists');
        Schema::dropIfExists('product_orders');
        Schema::dropIfExists('digital_products');
        Schema::dropIfExists('virtual_number_messages');
        Schema::dropIfExists('virtual_numbers');
        Schema::dropIfExists('virtual_card_transactions');
        Schema::dropIfExists('virtual_cards');
    }
};
