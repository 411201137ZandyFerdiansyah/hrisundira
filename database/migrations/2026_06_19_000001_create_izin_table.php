<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('izin', function (Blueprint $table) {
            $table->id();
            $table->string('no_izin')->unique();
            $table->foreignId('karyawan_id')->constrained('karyawan')->onDelete('cascade');
            $table->enum('jenis_izin', ['sakit', 'dinas', 'pribadi', 'keluarga', 'lainnya']);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->integer('jumlah_hari')->default(1);
            $table->text('alasan');
            $table->string('dokumen_pendukung')->nullable();
            $table->foreignId('atasan_id')->nullable()->constrained('karyawan')->onDelete('set null');
            $table->enum('status', ['pending', 'disetujui_atasan', 'disetujui', 'ditolak', 'dibatalkan'])->default('pending');
            $table->enum('atasan_status', ['pending_atasan', 'disetujui_atasan', 'ditolak_atasan'])->default('pending_atasan');
            $table->timestamp('atasan_approved_at')->nullable();
            $table->text('atasan_catatan')->nullable();
            $table->foreignId('hrd_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('hrd_approved_at')->nullable();
            $table->text('catatan_hrd')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('izin');
    }
};
