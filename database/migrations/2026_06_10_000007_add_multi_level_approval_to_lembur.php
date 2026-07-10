<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lembur', function (Blueprint $table) {
            // Add superior approval fields
            $table->foreignId('atasan_id')->nullable()->after('karyawan_id')->constrained('karyawan')->nullOnDelete();
            $table->enum('atasan_status', ['pending_atasan', 'disetujui_atasan', 'ditolak_atasan'])->default('pending_atasan')->after('status');
            $table->timestamp('atasan_approved_at')->nullable()->after('atasan_status');
            $table->text('atasan_catatan')->nullable()->after('atasan_approved_at');
            
            // Rename existing approved_by to hrd_id for clarity
            $table->renameColumn('approved_by', 'hrd_id');
            $table->renameColumn('approved_at', 'hrd_approved_at');
        });
    }

    public function down(): void
    {
        Schema::table('lembur', function (Blueprint $table) {
            $table->dropForeign(['atasan_id']);
            $table->dropColumn(['atasan_id', 'atasan_status', 'atasan_approved_at', 'atasan_catatan']);
            $table->renameColumn('hrd_id', 'approved_by');
            $table->renameColumn('hrd_approved_at', 'approved_at');
        });
    }
};
