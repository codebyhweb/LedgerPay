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
        Schema::create('saved_phones', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('phone_number');
            $table->string('network'); // MTN, Airtel, Glo, 9mobile
            $table->timestamps();

            $table->index(['user_id']);
        });

        Schema::create('saved_meters', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('disco_name'); // IKEDC, EKEDC, AEDC, etc.
            $table->string('meter_number');
            $table->enum('meter_type', ['prepaid', 'postpaid'])->default('prepaid');
            $table->string('customer_name')->nullable();
            $table->string('address')->nullable();
            $table->timestamps();

            $table->index(['user_id']);
        });

        Schema::create('saved_decoders', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('provider'); // DStv, GOtv, StarTimes, Showmax
            $table->string('smartcard_number');
            $table->string('customer_name')->nullable();
            $table->timestamps();

            $table->index(['user_id']);
        });

        Schema::create('social_boost_orders', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('order_ref')->unique();
            $table->string('platform'); // Instagram, Facebook, TikTok, YouTube, X, Spotify
            $table->string('service'); // Followers, Likes, Views, Shares
            $table->string('package_name');
            $table->string('target_url');
            $table->unsignedInteger('quantity');
            $table->decimal('amount', 12, 2);
            $table->enum('status', ['pending', 'processing', 'completed', 'partial', 'failed'])->default('pending');
            $table->unsignedTinyInteger('progress_pct')->default(0);
            $table->unsignedInteger('start_count')->nullable();
            $table->unsignedInteger('remains')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['order_ref']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_boost_orders');
        Schema::dropIfExists('saved_decoders');
        Schema::dropIfExists('saved_meters');
        Schema::dropIfExists('saved_phones');
    }
};
