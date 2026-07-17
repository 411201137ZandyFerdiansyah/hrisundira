<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah flag is_fleksibel ke shift_kerja
        Schema::table('shift_kerja', function (Blueprint $table) {
            if (!Schema::hasColumn('shift_kerja', 'is_fleksibel')) {
                $table->boolean('is_fleksibel')->default(false)->after('batas_terlambat');
            }
        });

        // Ubah enum status jadwal_karyawan: tambah cuti_bersama
        Schema::table('jadwal_karyawan', function (Blueprint $table) {
            $table->enum('status', ['kerja', 'libur', 'cuti_bersama'])->default('kerja')->change();
        });
    }

    public function down(): void
    {
        Schema::table('shift_kerja', function (Blueprint $table) {
            if (Schema::hasColumn('shift_kerja', 'is_fleksibel')) {
                $table->dropColumn('is_fleksibel');
            }
        });
        Schema::table('jadwal_karyawan', function (Blueprint $table) {
            $table->enum('status', ['kerja', 'libur'])->default('kerja')->change();
        });
    }
};
