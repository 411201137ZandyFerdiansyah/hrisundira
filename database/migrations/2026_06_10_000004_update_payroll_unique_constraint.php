<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payroll', function (Blueprint $table) {
            // Add new unique constraint based on periode_cutoff
            // We'll keep the old constraint for now to avoid FK issues
            $table->unique(['karyawan_id', 'periode_cutoff'], 'payroll_karyawan_id_periode_cutoff_unique');
        });
    }

    public function down(): void
    {
        Schema::table('payroll', function (Blueprint $table) {
            // Drop new unique constraint
            $table->dropUnique('payroll_karyawan_id_periode_cutoff_unique');
        });
    }
};
