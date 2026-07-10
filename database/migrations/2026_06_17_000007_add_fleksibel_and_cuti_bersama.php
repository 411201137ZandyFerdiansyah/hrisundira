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
        // MySQL: ALTER COLUMN untuk enum
        DB::statement("ALTER TABLE jadwal_karyawan MODIFY COLUMN status ENUM('kerja','libur','cuti_bersama') NOT NULL DEFAULT 'kerja'");
    }

    public function down(): void
    {
        Schema::table('shift_kerja', function (Blueprint $table) {
            if (Schema::hasColumn('shift_kerja', 'is_fleksibel')) {
                $table->dropColumn('is_fleksibel');
            }
        });
        DB::statement("ALTER TABLE jadwal_karyawan MODIFY COLUMN status ENUM('kerja','libur') NOT NULL DEFAULT 'kerja'");
    }
};
