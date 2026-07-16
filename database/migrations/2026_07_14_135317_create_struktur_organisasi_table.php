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
        Schema::create('struktur_organisasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->nullable()->constrained('karyawan')->onDelete('cascade');
            $table->foreignId('parent_id')->nullable()->constrained('struktur_organisasi')->onDelete('set null');
            $table->foreignId('departemen_id')->nullable()->constrained('departemen')->onDelete('set null');
            $table->foreignId('jabatan_id')->nullable()->constrained('jabatan')->onDelete('set null');
            $table->string('level')->nullable(); // rektor, wakil_rektor, dekan, kaprodi, etc.
            $table->integer('urutan')->default(0); // Untuk sorting hierarchy
            $table->boolean('is_active')->default(true);
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            $table->index(['parent_id', 'level']);
            $table->index(['departemen_id', 'level']);
            $table->index(['jabatan_id', 'level']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('struktur_organisasi');
    }
};
