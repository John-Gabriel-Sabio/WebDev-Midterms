<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Your `user` and `statuses` tables were created by hand, so no migration
 * described them. This migration only creates a table if it is MISSING
 * (for example on a fresh computer). If the tables already exist it does
 * nothing, so your data is never touched.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('statuses')) {
            Schema::create('statuses', function (Blueprint $table) {
                $table->id();
                $table->string('display_name');
                $table->timestamps();
            });

            DB::table('statuses')->insert([
                ['display_name' => 'Active', 'created_at' => now(), 'updated_at' => now()],
                ['display_name' => 'Inactive', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        if (! Schema::hasTable('user')) {
            Schema::create('user', function (Blueprint $table) {
                $table->increments('id');
                $table->string('firstName', 45);
                $table->string('lastName', 255);
                $table->string('userName', 45);
                $table->string('city', 45);
                $table->string('zip', 4);
                // holds the statuses id (stored as text, like your existing table)
                $table->string('status', 45);
            });
        }
    }

    public function down(): void
    {
        // Intentionally empty: never drop tables that may hold real data.
    }
};
