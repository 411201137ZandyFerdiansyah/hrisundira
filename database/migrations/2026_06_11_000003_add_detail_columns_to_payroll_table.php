<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payroll', function (Blueprint $table) {
            if (!Schema::hasColumn('payroll', 'tunjangan_kehadiran')) {
                $table->decimal('tunjangan_kehadiran', 15, 2)->default(0)->after('tunjangan_lainnya');
            }
            if (!Schema::hasColumn('payroll', 'jumlah_terlambat')) {
                $table->integer('jumlah_terlambat')->default(0)->after('hari_izin');
            }
            if (!Schema::hasColumn('payroll', 'total_menit_terlambat')) {
                $table->integer('total_menit_terlambat')->default(0)->after('jumlah_terlambat');
            }
            if (!Schema::hasColumn('payroll', 'potongan_cuti')) {
                $table->decimal('potongan_cuti', 15, 2)->default(0)->after('potongan_terlambat');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payroll', function (Blueprint $table) {
            $table->dropColumn(array_filter([
                Schema::hasColumn('payroll', 'tunjangan_kehadiran') ? 'tunjangan_kehadiran' : null,
                Schema::hasColumn('payroll', 'jumlah_terlambat') ? 'jumlah_terlambat' : null,
                Schema::hasColumn('payroll', 'total_menit_terlambat') ? 'total_menit_terlambat' : null,
                Schema::hasColumn('payroll', 'potongan_cuti') ? 'potongan_cuti' : null,
            ]));
        });
    }
};
