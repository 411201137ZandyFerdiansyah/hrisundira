<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('karyawan', function (Blueprint $table) {
            $table->decimal('tunjangan_kehadiran', 15, 2)->default(0)->after('tunjangan_jabatan');
            $table->decimal('tunjangan_lembur', 15, 2)->default(0)->after('tunjangan_kehadiran');
            $table->decimal('potongan_bpjs_kesehatan', 15, 2)->default(0)->after('tunjangan_lembur');
            $table->decimal('potongan_bpjs_tk', 15, 2)->default(0)->after('potongan_bpjs_kesehatan');
        });
    }

    public function down(): void
    {
        Schema::table('karyawan', function (Blueprint $table) {
            $table->dropColumn(['tunjangan_kehadiran', 'tunjangan_lembur', 'potongan_bpjs_kesehatan', 'potongan_bpjs_tk']);
        });
    }
};
