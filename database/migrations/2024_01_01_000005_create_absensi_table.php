<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawan')->cascadeOnDelete();
            $table->foreignId('shift_id')->nullable()->constrained('shift_kerja')->nullOnDelete();
            $table->date('tanggal');
            $table->time('jam_masuk')->nullable();
            $table->time('jam_keluar')->nullable();
            $table->enum('status', ['hadir', 'terlambat', 'alpha', 'izin', 'sakit', 'libur', 'cuti'])->default('hadir');
            $table->decimal('lokasi_lat_masuk', 10, 8)->nullable();
            $table->decimal('lokasi_lng_masuk', 11, 8)->nullable();
            $table->decimal('lokasi_lat_keluar', 10, 8)->nullable();
            $table->decimal('lokasi_lng_keluar', 11, 8)->nullable();
            $table->string('foto_masuk')->nullable();
            $table->string('foto_keluar')->nullable();
            $table->integer('menit_terlambat')->default(0);
            $table->integer('jam_kerja')->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['karyawan_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};
