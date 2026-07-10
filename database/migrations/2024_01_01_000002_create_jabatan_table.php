<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jabatan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();
            $table->string('nama_jabatan');
            $table->foreignId('departemen_id')->constrained('departemen')->cascadeOnDelete();
            $table->enum('level', ['staff', 'Staff','Kepala Sub Bagian', 'Kepala Bagian', 'Kepala Biro', 'Direktur','Wakil Rektor','Rektor'])->default('-');
            $table->decimal('gaji_min', 15, 2)->default(0);
            $table->decimal('gaji_max', 15, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jabatan');
    }
};
