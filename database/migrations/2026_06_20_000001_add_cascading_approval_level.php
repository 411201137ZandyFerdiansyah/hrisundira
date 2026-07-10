<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cuti', function (Blueprint $table) {
            $table->integer('current_approval_level')->default(0)->after('atasan_id');
        });
        Schema::table('lembur', function (Blueprint $table) {
            $table->integer('current_approval_level')->default(0)->after('atasan_id');
        });
        Schema::table('izin', function (Blueprint $table) {
            $table->integer('current_approval_level')->default(0)->after('atasan_id');
        });
    }

    public function down(): void
    {
        Schema::table('cuti', function (Blueprint $table) {
            $table->dropColumn('current_approval_level');
        });
        Schema::table('lembur', function (Blueprint $table) {
            $table->dropColumn('current_approval_level');
        });
        Schema::table('izin', function (Blueprint $table) {
            $table->dropColumn('current_approval_level');
        });
    }
};
