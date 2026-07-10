<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekrutmen', function (Blueprint $table) {
            $table->id();
            $table->string('judul_posisi');
            $table->foreignId('departemen_id')->nullable()->constrained('departemen')->nullOnDelete();
            $table->foreignId('jabatan_id')->nullable()->constrained('jabatan')->nullOnDelete();
            $table->integer('jumlah_dibutuhkan')->default(1);
            $table->text('deskripsi_pekerjaan');
            $table->text('persyaratan');
            $table->enum('jenis_pekerjaan', ['full_time', 'part_time', 'kontrak', 'magang'])->default('full_time');
            $table->decimal('gaji_min', 15, 2)->nullable();
            $table->decimal('gaji_max', 15, 2)->nullable();
            $table->date('tanggal_buka');
            $table->date('tanggal_tutup');
            $table->enum('status', ['draft', 'aktif', 'ditutup', 'selesai'])->default('draft');
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('pelamar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rekrutmen_id')->constrained('rekrutmen')->cascadeOnDelete();
            $table->string('nama_lengkap');
            $table->string('email');
            $table->string('no_telepon', 15)->nullable();
            $table->string('pendidikan_terakhir', 10)->nullable();
            $table->string('universitas')->nullable();
            $table->integer('pengalaman_tahun')->default(0);
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('cv_path')->nullable();
            $table->string('ktp_path')->nullable();
            $table->string('ijazah_path')->nullable();
            $table->string('transkrip_path')->nullable();
            $table->text('cover_letter')->nullable();
            $table->enum('status', ['applied', 'screening', 'interview', 'test', 'offering', 'hired', 'rejected'])->default('applied');
            $table->date('tanggal_interview')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelamar');
        Schema::dropIfExists('rekrutmen');
    }
};
