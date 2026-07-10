<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payroll', function (Blueprint $table) {
            if (!Schema::hasColumn('payroll', 'hari_hadir_efektif')) {
                $table->integer('hari_hadir_efektif')->default(0)->after('hari_hadir');
            }
            if (!Schema::hasColumn('payroll', 'hari_cuti_dihitung_hadir')) {
                $table->integer('hari_cuti_dihitung_hadir')->default(0)->after('hari_hadir_efektif');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payroll', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('payroll', 'hari_hadir_efektif'))       $cols[] = 'hari_hadir_efektif';
            if (Schema::hasColumn('payroll', 'hari_cuti_dihitung_hadir')) $cols[] = 'hari_cuti_dihitung_hadir';
            if ($cols) $table->dropColumn($cols);
        });
    }
};
