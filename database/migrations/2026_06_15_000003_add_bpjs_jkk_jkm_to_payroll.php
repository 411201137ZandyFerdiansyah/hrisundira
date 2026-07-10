<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payroll', function (Blueprint $table) {
            $table->decimal('bpjs_tk_jkk_perusahaan', 15, 2)->default(0)->after('bpjs_tk_jp_perusahaan');
            $table->decimal('bpjs_tk_jkm_perusahaan', 15, 2)->default(0)->after('bpjs_tk_jkk_perusahaan');
        });
    }

    public function down(): void
    {
        Schema::table('payroll', function (Blueprint $table) {
            $table->dropColumn(['bpjs_tk_jkk_perusahaan', 'bpjs_tk_jkm_perusahaan']);
        });
    }
};
