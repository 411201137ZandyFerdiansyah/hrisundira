<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pelamar', function (Blueprint $table) {
            $table->enum('status', [
                'applied',
                'screening',
                'test_invitation',
                'test',
                'interview',
                'offering',
                'hired',
                'rejected',
            ])->default('applied')->change();
        });

        // Tambah kolom tanggal_test jika belum ada
        if (!Schema::hasColumn('pelamar', 'tanggal_test')) {
            Schema::table('pelamar', function ($table) {
                $table->date('tanggal_test')->nullable()->after('tanggal_interview');
            });
        }
    }

    public function down(): void
    {
        Schema::table('pelamar', function (Blueprint $table) {
            $table->enum('status', [
                'applied',
                'screening',
                'interview',
                'test',
                'offering',
                'hired',
                'rejected',
            ])->default('applied')->change();
        });

        Schema::table('pelamar', function ($table) {
            $table->dropColumn('tanggal_test');
        });
    }
};
