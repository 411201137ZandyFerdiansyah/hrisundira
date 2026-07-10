<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pelamar', function (Blueprint $table) {
            $table->string('link_meet', 500)->nullable()->after('tanggal_interview');
            $table->string('link_offering', 500)->nullable()->after('file_offering_letter');
        });
    }

    public function down(): void
    {
        Schema::table('pelamar', function (Blueprint $table) {
            $table->dropColumn(['link_meet', 'link_offering']);
        });
    }
};
