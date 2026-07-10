<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('departemen', function (Blueprint $table) {
            $table->foreignId('direktorat_id')->nullable()->after('id')->constrained('direktorat')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('departemen', function (Blueprint $table) {
            $table->dropForeign(['direktorat_id']);
            $table->dropColumn('direktorat_id');
        });
    }
};
