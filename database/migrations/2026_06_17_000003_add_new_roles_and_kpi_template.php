<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Update enum role di tabel users
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('karyawan')->change();
        });

        // 2. Tambah status disetujui_atasan ke tabel lembur
        Schema::table('lembur', function (Blueprint $table) {
            $table->string('status')->default('pending')->change();
        });

        // 3. Tabel template KPI (HRD buat template indikator)
        Schema::create('kpi_template', function (Blueprint $table) {
            $table->id();
            $table->string('nama_template');
            $table->string('periode');
            $table->integer('tahun');
            $table->enum('kuartal', ['Q1', 'Q2', 'Q3', 'Q4']);
            $table->text('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('dibuat_oleh')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        // 4. Tabel indikator dalam template
        Schema::create('kpi_template_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kpi_template_id')->constrained('kpi_template')->cascadeOnDelete();
            $table->string('indikator');
            $table->string('satuan', 50)->nullable();
            $table->decimal('bobot', 5, 2)->default(0);
            $table->decimal('target_default', 10, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        // 5. Tabel KPI karyawan (berdasarkan template)
        Schema::create('kpi_karyawan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawan')->cascadeOnDelete();
            $table->foreignId('kpi_template_id')->constrained('kpi_template')->cascadeOnDelete();
            $table->string('periode', 20);
            $table->integer('tahun');
            $table->enum('kuartal', ['Q1', 'Q2', 'Q3', 'Q4']);
            $table->enum('status', ['draft', 'submitted', 'dinilai'])->default('draft');
            $table->text('catatan_karyawan')->nullable();
            $table->text('catatan_penilai')->nullable();
            $table->foreignId('penilai_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('dinilai_at')->nullable();
            $table->decimal('nilai_total', 5, 2)->default(0);
            $table->enum('predikat', ['sangat_kurang', 'kurang', 'cukup', 'baik', 'sangat_baik'])->nullable();
            $table->timestamps();
        });

        // 6. Tabel detail realisasi & nilai per indikator
        Schema::create('kpi_karyawan_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kpi_karyawan_id')->constrained('kpi_karyawan')->cascadeOnDelete();
            $table->foreignId('kpi_template_item_id')->constrained('kpi_template_item')->cascadeOnDelete();
            $table->decimal('target', 10, 2)->default(0);
            $table->decimal('realisasi', 10, 2)->default(0);
            $table->text('bukti')->nullable();
            $table->decimal('nilai', 5, 2)->default(0);
            $table->decimal('nilai_akhir', 5, 2)->default(0);
            $table->text('catatan_penilai')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_karyawan_item');
        Schema::dropIfExists('kpi_karyawan');
        Schema::dropIfExists('kpi_template_item');
        Schema::dropIfExists('kpi_template');
    }
};
