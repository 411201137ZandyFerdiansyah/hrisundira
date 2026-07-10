<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('karyawan', function (Blueprint $table) {
            // Tunjangan Pendidikan
            $table->decimal('tunjangan_pendidikan', 15, 2)->default(0)->after('tunjangan_jabatan');
            
            // BPJS Ditanggung Yayasan
            $table->decimal('bpjs_tk_perusahaan', 15, 2)->default(0)->after('tunjangan_pendidikan');
            $table->decimal('bpjs_kesehatan_perusahaan', 15, 2)->default(0)->after('bpjs_tk_perusahaan');
        });
    }

    public function down(): void
    {
        Schema::table('karyawan', function (Blueprint $table) {
            $table->dropColumn(['tunjangan_pendidikan', 'bpjs_tk_perusahaan', 'bpjs_kesehatan_perusahaan']);
        });
    }
};
