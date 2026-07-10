<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('aturan_jam_kerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('departemen_id')->nullable()->constrained('departemen')->nullOnDelete();
            $table->enum('hari_kerja', ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu']);
            $table->enum('status_akademik', ['aktif', 'libur_semester', 'ujian', 'libur_nasional'])->default('aktif');
            $table->time('jam_masuk')->nullable();
            $table->time('jam_pulang')->nullable();
            $table->integer('durasi')->default(8); // In hours
            $table->boolean('is_khusus')->default(false); // Special condition (e.g., 5 hours)
            $table->text('keterangan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            // Unique constraint: one rule per department, day, and academic status
            $table->unique(['departemen_id', 'hari_kerja', 'status_akademik']);

            // Indexes for performance
            $table->index(['hari_kerja', 'status_akademik']);
            $table->index('departemen_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aturan_jam_kerja');
    }
};
