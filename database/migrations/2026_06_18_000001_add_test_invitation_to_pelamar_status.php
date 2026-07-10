<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL ALTER COLUMN untuk expand enum dengan urutan baru:
        // applied → screening → test_invitation → test → interview → offering → hired → rejected
        DB::statement("ALTER TABLE pelamar MODIFY COLUMN status ENUM(
            'applied',
            'screening',
            'test_invitation',
            'test',
            'interview',
            'offering',
            'hired',
            'rejected'
        ) NOT NULL DEFAULT 'applied'");

        // Tambah kolom tanggal_test jika belum ada
        if (!Schema::hasColumn('pelamar', 'tanggal_test')) {
            Schema::table('pelamar', function ($table) {
                $table->date('tanggal_test')->nullable()->after('tanggal_interview');
            });
        }
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE pelamar MODIFY COLUMN status ENUM(
            'applied',
            'screening',
            'interview',
            'test',
            'offering',
            'hired',
            'rejected'
        ) NOT NULL DEFAULT 'applied'");

        Schema::table('pelamar', function ($table) {
            $table->dropColumn('tanggal_test');
        });
    }
};
