<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Backfill periode_cutoff for existing payroll records
        DB::table('payroll')
            ->whereNull('periode_cutoff')
            ->orderBy('id')
            ->chunk(100, function ($rows) {
                foreach ($rows as $row) {
                    DB::table('payroll')
                        ->where('id', $row->id)
                        ->update([
                            'periode_cutoff' => $row->tahun . '-' . str_pad($row->bulan, 2, '0', STR_PAD_LEFT),
                        ]);
                }
            });
    }

    public function down(): void
    {
        // No rollback needed as this is just a data fix
    }
};
