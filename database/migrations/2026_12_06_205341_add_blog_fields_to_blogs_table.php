<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            if (! Schema::hasColumn('blogs', 'title')) {
                $table->string('title');
            }
            if (! Schema::hasColumn('blogs', 'description')) {
                $table->text('description')->nullable();
            }
            if (! Schema::hasColumn('blogs', 'body')) {
                $table->text('body')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            
        });
    }
};