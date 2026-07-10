<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Backfill periode_cutoff for existing payroll records
        DB::statement("UPDATE payroll SET periode_cutoff = CONCAT(tahun, '-', LPAD(bulan, 2, '0')) WHERE periode_cutoff IS NULL");
    }

    public function down(): void
    {
        // No rollback needed as this is just a data fix
    }
};
