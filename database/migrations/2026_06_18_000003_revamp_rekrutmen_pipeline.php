<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Ubah enum status pelamar — hapus 'test', tambah 'approved', 'sk_pengangkatan'
        Schema::table('pelamar', function (Blueprint $table) {
            $table->enum('status', [
                'applied', 'screening', 'test_invitation', 'interview',
                'offering', 'approved', 'sk_pengangkatan', 'hired', 'rejected',
            ])->default('applied')->change();
        });

        // 2. Tambah kolom baru di pelamar
        Schema::table('pelamar', function (Blueprint $table) {
            // Konfirmasi wawancara (ganti dari test_confirmation yang kini untuk wawancara)
            $table->enum('interview_confirmation', ['pending','accepted','declined'])
                  ->default('pending')->after('tanggal_interview');
            // Offering letter
            $table->string('file_offering_letter')->nullable()->after('link_hasil_lainnya');
            $table->enum('offering_status', ['pending','signed','rejected'])
                  ->default('pending')->after('file_offering_letter');
            // SK Pengangkatan
            $table->string('file_sk_pengangkatan')->nullable()->after('offering_status');
        });

        // 3. Buat tabel rekrutmen_tugas (tugas dari HR per rekrutmen)
        Schema::create('rekrutmen_tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rekrutmen_id')->constrained('rekrutmen')->cascadeOnDelete();
            $table->integer('urutan')->default(1);
            $table->string('judul_tugas');
            $table->text('deskripsi_tugas')->nullable();
            $table->timestamps();
        });

        // 4. Buat tabel pelamar_jawaban_tugas (jawaban per pelamar per tugas)
        Schema::create('pelamar_jawaban_tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelamar_id')->constrained('pelamar')->cascadeOnDelete();
            $table->foreignId('tugas_id')->constrained('rekrutmen_tugas')->cascadeOnDelete();
            $table->text('jawaban')->nullable();
            $table->string('file_jawaban')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelamar_jawaban_tugas');
        Schema::dropIfExists('rekrutmen_tugas');

        Schema::table('pelamar', function (Blueprint $table) {
            $table->dropColumn(['interview_confirmation','file_offering_letter','offering_status','file_sk_pengangkatan']);
        });

        Schema::table('pelamar', function (Blueprint $table) {
            $table->enum('status', [
                'applied', 'screening', 'test_invitation', 'test', 'interview',
                'offering', 'hired', 'rejected',
            ])->default('applied')->change();
        });
    }
};
