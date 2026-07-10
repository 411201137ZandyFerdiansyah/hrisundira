<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payroll', function (Blueprint $table) {
            $table->decimal('total_potongan_tampil', 15, 2)->default(0)->after('total_potongan');
            $table->decimal('total_bpjs_yayasan', 15, 2)->default(0)->after('total_potongan_tampil');
        });
    }

    public function down(): void
    {
        Schema::table('payroll', function (Blueprint $table) {
            $table->dropColumn(['total_potongan_tampil', 'total_bpjs_yayasan']);
        });
    }
};
