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
        Schema::table('karyawan', function (Blueprint $table) {
            $table->string('no_bpjs_kesehatan', 30)->nullable()->change();
            $table->string('no_bpjs_tk', 30)->nullable()->change();
            $table->string('npwp', 30)->nullable()->change();
            $table->string('no_rekening', 30)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('karyawan', function (Blueprint $table) {
            $table->string('no_bpjs_kesehatan', 20)->nullable()->change();
            $table->string('no_bpjs_tk', 20)->nullable()->change();
            $table->string('npwp', 20)->nullable()->change();
            $table->string('no_rekening', 20)->nullable()->change();
        });
    }
};
