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
        Schema::table('shift_kerja', function (Blueprint $table) {
            $table->time('jam_masuk_normal')->nullable()->change();
            $table->time('jam_pulang_normal')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shift_kerja', function (Blueprint $table) {
            $table->time('jam_masuk_normal')->nullable(false)->change();
            $table->time('jam_pulang_normal')->nullable(false)->change();
        });
    }
};
