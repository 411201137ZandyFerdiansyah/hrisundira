<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel lokasi kantor (multi-kampus support)
        if (!Schema::hasTable('lokasi_kantor')) {
            Schema::create('lokasi_kantor', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lokasi', 100); // Kampus Tanjung Duren, Cibubur, Greenville
            $table->text('alamat_lengkap');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->string('kota', 50);
            $table->string('provinsi', 50);
            $table->boolean('is_active')->default(true);
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            $table->index(['latitude', 'longitude']);
            $table->index('is_active');
        });
        }

        // Tabel geofencing zones
        if (!Schema::hasTable('geofencing_zones')) {
            Schema::create('geofencing_zones', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lokasi_kantor_id')->constrained('lokasi_kantor')->cascadeOnDelete();
                $table->string('nama_zone', 100); // Area Kantor, Parkir, Lobby, dll
                $table->decimal('latitude', 10, 8);
                $table->decimal('longitude', 11, 8);
                $table->integer('radius_meter'); // Radius dalam meter
                $table->enum('tipe_zone', ['office', 'parking', 'entrance', 'special'])->default('office');
                $table->time('jam_mulai_berlaku')->nullable(); // Jam efektif zone
                $table->time('jam_selesai_berlaku')->nullable();
                $table->boolean('is_active')->default(true);
                $table->text('keterangan')->nullable();
                $table->timestamps();

                $table->index(['lokasi_kantor_id', 'is_active']);
                $table->spatialIndex('location', 'geometry'); // Untuk query spatial
            });
        }

        // Tabel assignment karyawan ke lokasi
        if (!Schema::hasTable('geofencing_assignments')) {
            Schema::create('geofencing_assignments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('karyawan_id')->constrained('karyawan')->cascadeOnDelete();
                $table->foreignId('lokasi_kantor_id')->constrained('lokasi_kantor')->cascadeOnDelete();
                $table->date('tanggal_mulai');
                $table->date('tanggal_selesai')->nullable();
                $table->enum('status_assignment', ['active', 'transferred', 'ended'])->default('active');
                $table->text('alasan_perpindahan')->nullable();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->timestamps();

                $table->unique(['karyawan_id', 'tanggal_mulai']);
                $table->index(['karyawan_id', 'status_assignment']);
                $table->index(['lokasi_kantor_id', 'status_assignment']);
            });
        }

        // Tabel riwayat perubahan lokasi (audit trail)
        if (!Schema::hasTable('geofencing_assignment_history')) {
            Schema::create('geofencing_assignment_history', function (Blueprint $table) {
                $table->id();
                $table->foreignId('geofencing_assignment_id')->constrained('geofencing_assignments')->cascadeOnDelete();
                $table->foreignId('karyawan_id')->constrained('karyawan')->cascadeOnDelete();
                $table->foreignId('lokasi_kantor_lama')->nullable()->constrained('lokasi_kantor')->nullOnDelete();
                $table->foreignId('lokasi_kantor_baru')->constrained('lokasi_kantor')->cascadeOnDelete();
                $table->date('tanggal_efektif');
                $table->enum('tipe_perubahan', ['assignment', 'transfer', 'promotion', 'demotion', 'other'])->default('transfer');
                $table->text('alasan_perubahan');
                $table->foreignId('changed_by')->constrained('users')->cascadeOnDelete();
                $table->timestamps();

                $table->index(['karyawan_id', 'tanggal_efektif']);
                $table->index(['lokasi_kantor_lama', 'lokasi_kantor_baru']);
            });
        }

        // Tabel setup WFH/WFA/Dinas Luar
        if (!Schema::hasTable('setup_kerja_fleksibel')) {
            Schema::create('setup_kerja_fleksibel', function (Blueprint $table) {
                $table->id();
                $table->foreignId('karyawan_id')->constrained('karyawan')->cascadeOnDelete();
                $table->enum('tipe_kerja', ['wfo', 'wfh', 'wfa', 'dinas_luar'])->default('wfo');
                $table->date('tanggal_mulai');
                $table->date('tanggal_selesai')->nullable();
                $table->text('lokasi_khusus')->nullable(); // Lokasi khusus untuk dinas luar
                $table->decimal('latitude_khusus', 10, 8)->nullable();
                $table->decimal('longitude_khusus', 11, 8)->nullable();
                $table->integer('radius_khusus')->nullable(); // Radius khusus untuk dinas luar
                $table->boolean('geofencing_disabled')->default(false);
                $table->text('keterangan')->nullable();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->timestamps();

                $table->index(['karyawan_id', 'tipe_kerja']);
                $table->index(['tanggal_mulai', 'tanggal_selesai']);
            });
        }

        // Tabel log geofencing untuk audit
        if (!Schema::hasTable('geofencing_logs')) {
            Schema::create('geofencing_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('absensi_id')->nullable()->constrained('absensi')->nullOnDelete();
                $table->foreignId('karyawan_id')->constrained('karyawan')->cascadeOnDelete();
                $table->decimal('latitude', 10, 8);
                $table->decimal('longitude', 11, 8);
                $table->enum('tipe_validasi', ['check_in', 'check_out']);
                $table->enum('status', ['inside_zone', 'outside_zone', 'no_geofencing', 'wfh_wfa', 'error']);
                $table->decimal('distance_to_zone', 8, 2)->nullable(); // Jarak ke zone terdekat dalam meter
                $table->foreignId('geofencing_zone_id')->nullable()->constrained('geofencing_zones')->nullOnDelete();
                $table->text('pesan_validasi')->nullable();
                $table->timestamp('waktu_validasi');
                $table->timestamps();

                $table->index(['karyawan_id', 'waktu_validasi']);
                $table->index(['status', 'waktu_validasi']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('geofencing_logs');
        Schema::dropIfExists('setup_kerja_fleksibel');
        Schema::dropIfExists('geofencing_assignment_history');
        Schema::dropIfExists('geofencing_assignments');
        Schema::dropIfExists('geofencing_zones');
        Schema::dropIfExists('lokasi_kantor');
    }
};
