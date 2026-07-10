<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah batas_terlambat ke shift_kerja
        // toleransi_terlambat = menit grace period (masih dihitung hadir biasa)
        // batas_terlambat     = menit maks keterlambatan sebelum potong 100% tunjangan kehadiran
        Schema::table('shift_kerja', function (Blueprint $table) {
            if (!Schema::hasColumn('shift_kerja', 'batas_terlambat')) {
                $table->integer('batas_terlambat')->default(120)->after('toleransi_terlambat');
            }
        });

        // Tambah potongan_penuh ke absensi
        // true = keterlambatan melewati batas_terlambat → potong 100% indeks tunjangan kehadiran hari itu
        Schema::table('absensi', function (Blueprint $table) {
            if (!Schema::hasColumn('absensi', 'potongan_penuh')) {
                $table->boolean('potongan_penuh')->default(false)->after('menit_terlambat');
            }
        });
    }

    public function down(): void
    {
        Schema::table('shift_kerja', function (Blueprint $table) {
            if (Schema::hasColumn('shift_kerja', 'batas_terlambat')) {
                $table->dropColumn('batas_terlambat');
            }
        });
        Schema::table('absensi', function (Blueprint $table) {
            if (Schema::hasColumn('absensi', 'potongan_penuh')) {
                $table->dropColumn('potongan_penuh');
            }
        });
    }
};
