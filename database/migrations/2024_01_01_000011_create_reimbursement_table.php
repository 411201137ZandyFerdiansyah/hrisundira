<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reimbursement', function (Blueprint $table) {
            $table->id();
            $table->string('no_reimbursement', 20)->unique();
            $table->foreignId('karyawan_id')->constrained('karyawan')->cascadeOnDelete();
            $table->enum('kategori', ['transportasi', 'makan', 'akomodasi', 'kesehatan', 'perjalanan_dinas', 'lainnya']);
            $table->date('tanggal_pengeluaran');
            $table->decimal('jumlah', 15, 2);
            $table->text('keterangan');
            $table->string('bukti_path')->nullable();
            $table->enum('status', ['pending', 'disetujui', 'ditolak', 'dibayar'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('catatan_atasan')->nullable();
            $table->date('tanggal_bayar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reimbursement');
    }
};
