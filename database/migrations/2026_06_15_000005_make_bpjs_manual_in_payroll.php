<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payroll', function (Blueprint $table) {
            // Add manual input flag for BPJS (to track if auto or manual)
            $table->boolean('bpjs_manual_input')->default(false)->after('catatan');
            
            // Add notes for BPJS entries
            $table->text('bpjs_keterangan')->nullable()->after('bpjs_manual_input');
        });
    }

    public function down(): void
    {
        Schema::table('payroll', function (Blueprint $table) {
            $table->dropColumn(['bpjs_manual_input', 'bpjs_keterangan']);
        });
    }
};
