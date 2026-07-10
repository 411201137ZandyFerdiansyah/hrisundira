<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawan')->cascadeOnDelete();
            $table->string('periode', 20);
            $table->integer('tahun');
            $table->enum('kuartal', ['Q1', 'Q2', 'Q3', 'Q4']);
            $table->string('indikator');
            $table->decimal('target', 10, 2);
            $table->string('satuan', 30)->nullable();
            $table->decimal('realisasi', 10, 2)->default(0);
            $table->decimal('bobot', 5, 2)->default(100);
            $table->decimal('nilai', 5, 2)->default(0);
            $table->decimal('nilai_akhir', 5, 2)->default(0);
            $table->enum('predikat', ['sangat_kurang', 'kurang', 'cukup', 'baik', 'sangat_baik'])->nullable();
            $table->text('catatan')->nullable();
            $table->foreignId('penilai_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['draft', 'submitted', 'approved'])->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi');
    }
};
