<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payroll', function (Blueprint $table) {
            $table->decimal('tunjangan_pendidikan', 15, 2)->default(0)->after('tunjangan_jabatan');
            $table->decimal('tunjangan_jabatan_struktural', 15, 2)->default(0)->after('tunjangan_pendidikan');
            $table->decimal('tunjangan_jabatan_fungsional', 15, 2)->default(0)->after('tunjangan_jabatan_struktural');
        });
    }

    public function down(): void
    {
        Schema::table('payroll', function (Blueprint $table) {
            $table->dropColumn(['tunjangan_pendidikan', 'tunjangan_jabatan_struktural', 'tunjangan_jabatan_fungsional']);
        });
    }
};
