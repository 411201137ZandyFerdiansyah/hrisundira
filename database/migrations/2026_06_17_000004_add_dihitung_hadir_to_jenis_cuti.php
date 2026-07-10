<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jenis_cuti', function (Blueprint $table) {
            // Jika true: hari cuti ini dihitung sebagai hadir → tunjangan kehadiran tidak dipotong
            // Berlaku untuk: Cuti Tahunan, Izin Sakit, Cuti Melahirkan, Cuti Bersama, Perbaikan Jam Kerja
            // Tidak berlaku untuk: Izin Lainnya (dihitung_hadir = false)
            $table->boolean('dihitung_hadir')->default(false)->after('potong_gaji');
        });

        // Auto-set default berdasarkan nama jenis cuti yang umum
        DB::table('jenis_cuti')->whereIn('nama_cuti', [
            'Cuti Tahunan',
            'Izin Sakit',
            'Cuti Melahirkan',
            'Cuti Bersama',
            'Perbaikan Jam Kerja',
            'Cuti Sakit',
            'Sakit',
        ])->update(['dihitung_hadir' => true]);
    }

    public function down(): void
    {
        Schema::table('jenis_cuti', function (Blueprint $table) {
            $table->dropColumn('dihitung_hadir');
        });
    }
};
