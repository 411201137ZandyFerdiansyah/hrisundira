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
        Schema::create('jadwal_shift_bulanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawan')->cascadeOnDelete();
            $table->foreignId('shift_kerja_id')->nullable()->constrained('shift_kerja')->nullOnDelete();
            $table->date('tanggal');
            $table->boolean('is_khusus')->default(false); // Use special hours (5 hours)
            $table->boolean('is_locked')->default(false); // Prevent editing past months
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            // Unique constraint: one shift per employee per day
            $table->unique(['karyawan_id', 'tanggal']);

            // Indexes for performance
            $table->index(['tanggal', 'karyawan_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_shift_bulanan');
    }
};
