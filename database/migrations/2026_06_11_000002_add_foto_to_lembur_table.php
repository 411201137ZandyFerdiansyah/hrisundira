<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lembur', function (Blueprint $table) {
            $table->string('foto_masuk_lembur')->nullable()->after('jam_masuk_aktual');
            $table->string('foto_keluar_lembur')->nullable()->after('jam_keluar_aktual');
        });
    }

    public function down(): void
    {
        Schema::table('lembur', function (Blueprint $table) {
            $table->dropColumn(['foto_masuk_lembur', 'foto_keluar_lembur']);
        });
    }
};
