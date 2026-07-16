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
            $table->integer('toleransi_terlambat')->nullable()->change();
            $table->integer('batas_terlambat')->nullable()->change();
            $table->integer('durasi_normal')->nullable()->change();
            $table->integer('durasi_khusus')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shift_kerja', function (Blueprint $table) {
            $table->integer('toleransi_terlambat')->nullable(false)->change();
            $table->integer('batas_terlambat')->nullable(false)->change();
            $table->integer('durasi_normal')->nullable(false)->change();
            $table->integer('durasi_khusus')->nullable(false)->change();
        });
    }
};
