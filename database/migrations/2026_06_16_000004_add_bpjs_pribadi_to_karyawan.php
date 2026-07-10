<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('karyawan', function (Blueprint $table) {
            $table->decimal('bpjs_kesehatan_pribadi', 15, 2)->default(0)->after('bpjs_kesehatan_perusahaan');
            $table->decimal('bpjs_tk_pribadi', 15, 2)->default(0)->after('bpjs_kesehatan_pribadi');
        });
    }

    public function down(): void
    {
        Schema::table('karyawan', function (Blueprint $table) {
            $table->dropColumn(['bpjs_kesehatan_pribadi', 'bpjs_tk_pribadi']);
        });
    }
};
