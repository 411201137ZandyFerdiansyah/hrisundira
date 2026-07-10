<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_karyawan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawan')->cascadeOnDelete();
            $table->foreignId('shift_id')->nullable()->constrained('shift_kerja')->nullOnDelete();
            $table->date('tanggal');
            $table->enum('status', ['kerja', 'libur'])->default('kerja');
            $table->string('keterangan', 100)->nullable();
            $table->timestamps();
            $table->unique(['karyawan_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_karyawan');
    }
};
