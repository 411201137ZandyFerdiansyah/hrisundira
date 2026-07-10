<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ShiftKerja;

class ShiftKerjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shifts = [
            [
                'kode_shift' => 'S1',
                'nama_shift' => 'Shift 1',
                'warna' => '#3B82F6', // Blue
                'jam_masuk_normal' => '07:00:00',
                'jam_pulang_normal' => '15:00:00',
                'jam_masuk_khusus' => '07:00:00',
                'jam_pulang_khusus' => '12:00:00',
                'durasi_normal' => 8,
                'durasi_khusus' => 5,
                'toleransi_terlambat' => 15,
                'batas_terlambat' => 120,
                'is_fleksibel' => false,
                'is_active' => true,
                'status' => 'aktif',
            ],
            [
                'kode_shift' => 'S2',
                'nama_shift' => 'Shift 2',
                'warna' => '#10B981', // Green
                'jam_masuk_normal' => '08:00:00',
                'jam_pulang_normal' => '16:00:00',
                'jam_masuk_khusus' => '08:00:00',
                'jam_pulang_khusus' => '13:00:00',
                'durasi_normal' => 8,
                'durasi_khusus' => 5,
                'toleransi_terlambat' => 15,
                'batas_terlambat' => 120,
                'is_fleksibel' => false,
                'is_active' => true,
                'status' => 'aktif',
            ],
            [
                'kode_shift' => 'S3',
                'nama_shift' => 'Shift 3',
                'warna' => '#F59E0B', // Orange
                'jam_masuk_normal' => '10:00:00',
                'jam_pulang_normal' => '18:00:00',
                'jam_masuk_khusus' => '10:00:00',
                'jam_pulang_khusus' => '15:00:00',
                'durasi_normal' => 8,
                'durasi_khusus' => 5,
                'toleransi_terlambat' => 15,
                'batas_terlambat' => 120,
                'is_fleksibel' => false,
                'is_active' => true,
                'status' => 'aktif',
            ],
            [
                'kode_shift' => 'S4',
                'nama_shift' => 'Shift 4',
                'warna' => '#8B5CF6', // Purple
                'jam_masuk_normal' => '14:00:00',
                'jam_pulang_normal' => '22:00:00',
                'jam_masuk_khusus' => '14:00:00',
                'jam_pulang_khusus' => '19:00:00',
                'durasi_normal' => 8,
                'durasi_khusus' => 5,
                'toleransi_terlambat' => 15,
                'batas_terlambat' => 120,
                'is_fleksibel' => false,
                'is_active' => true,
                'status' => 'aktif',
            ],
            [
                'kode_shift' => 'REG',
                'nama_shift' => 'Reguler',
                'warna' => '#6B7280', // Gray
                'jam_masuk_normal' => '08:00:00',
                'jam_pulang_normal' => '16:00:00',
                'jam_masuk_khusus' => null,
                'jam_pulang_khusus' => null,
                'durasi_normal' => 8,
                'durasi_khusus' => 5,
                'toleransi_terlambat' => 15,
                'batas_terlambat' => 120,
                'is_fleksibel' => true,
                'is_active' => true,
                'status' => 'aktif',
            ],
            [
                'kode_shift' => 'LIB',
                'nama_shift' => 'Libur',
                'warna' => '#EF4444', // Red
                'jam_masuk_normal' => null,
                'jam_pulang_normal' => null,
                'jam_masuk_khusus' => null,
                'jam_pulang_khusus' => null,
                'durasi_normal' => 0,
                'durasi_khusus' => 0,
                'toleransi_terlambat' => 0,
                'batas_terlambat' => 0,
                'is_fleksibel' => false,
                'is_active' => true,
                'status' => 'aktif',
            ],
            [
                'kode_shift' => 'CB',
                'nama_shift' => 'Cuti Bersama',
                'warna' => '#EC4899', // Pink
                'jam_masuk_normal' => null,
                'jam_pulang_normal' => null,
                'jam_masuk_khusus' => null,
                'jam_pulang_khusus' => null,
                'durasi_normal' => 0,
                'durasi_khusus' => 0,
                'toleransi_terlambat' => 0,
                'batas_terlambat' => 0,
                'is_fleksibel' => false,
                'is_active' => true,
                'status' => 'aktif',
            ],
        ];

        foreach ($shifts as $shift) {
            ShiftKerja::updateOrCreate(
                ['kode_shift' => $shift['kode_shift']],
                $shift
            );
        }
    }
}
