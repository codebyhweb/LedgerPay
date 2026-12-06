<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        // 1. Handle tables known to lack 'id' originally (e.g. cache, password_reset_tokens, cache_locks)
        if (!Schema::hasColumn('password_reset_tokens', 'id')) {
            Schema::dropIfExists('password_reset_tokens');
            Schema::create('password_reset_tokens', function (Blueprint $t) {
                $t->id();
                $t->uuid('uuid')->nullable()->index();
                $t->string('email')->index();
                $t->string('token');
                $t->timestamp('created_at')->nullable();
            });
        }

        if (!Schema::hasColumn('cache', 'id')) {
            Schema::dropIfExists('cache');
            Schema::create('cache', function (Blueprint $t) {
                $t->id();
                $t->uuid('uuid')->nullable()->index();
                $t->string('key')->unique();
                $t->mediumText('value');
                $t->bigInteger('expiration')->index();
            });
        }

        if (!Schema::hasColumn('cache_locks', 'id')) {
            Schema::dropIfExists('cache_locks');
            Schema::create('cache_locks', function (Blueprint $t) {
                $t->id();
                $t->uuid('uuid')->nullable()->index();
                $t->string('key')->unique();
                $t->string('owner');
                $t->bigInteger('expiration')->index();
            });
        }

        // 2. Fetch all tables
        $tables = [];
        if ($driver === 'sqlite') {
            $results = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
            foreach ($results as $row) {
                $tables[] = $row->name;
            }
        } elseif ($driver === 'mysql') {
            $results = DB::select('SHOW TABLES');
            foreach ($results as $row) {
                $tables[] = array_values((array)$row)[0];
            }
        } elseif ($driver === 'pgsql') {
            $results = DB::select("SELECT table_name FROM information_schema.tables WHERE table_schema='public'");
            foreach ($results as $row) {
                $tables[] = $row->table_name;
            }
        }

        $allTables = array_unique(array_merge($tables, [
            'users',
            'password_reset_tokens',
            'sessions',
            'cache',
            'cache_locks',
            'jobs',
            'job_batches',
            'failed_jobs',
            'personal_access_tokens',
            'contact_messages',
            'transaction_issues',
            'waitlist_entries',
            'email_verifications',
            'transactions',
            'beneficiaries',
            'bank_accounts',
            'user_notifications',
            'saved_phones',
            'saved_meters',
            'saved_decoders',
            'social_boost_orders',
            'virtual_cards',
            'virtual_card_transactions',
            'virtual_numbers',
            'virtual_number_messages',
            'digital_products',
            'product_orders',
            'product_waitlists',
        ]));

        foreach ($allTables as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            // Ensure id exists
            if (!Schema::hasColumn($table, 'id')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->id();
                });
            }

            // Ensure uuid exists
            if (!Schema::hasColumn($table, 'uuid')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->uuid('uuid')->nullable()->index();
                });
            }

            // Populate uuid for existing records
            try {
                $rows = DB::table($table)->whereNull('uuid')->orWhere('uuid', '')->get();
                foreach ($rows as $r) {
                    $idCol = isset($r->id) ? 'id' : (isset($r->email) ? 'email' : (isset($r->key) ? 'key' : null));
                    if ($idCol && isset($r->{$idCol})) {
                        DB::table($table)
                            ->where($idCol, $r->{$idCol})
                            ->update(['uuid' => (string) Str::uuid()]);
                    }
                }
            } catch (\Throwable $e) {
                // Ignore if empty or table does not match
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
