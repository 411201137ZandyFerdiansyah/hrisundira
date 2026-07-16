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
                'nama_shift' => 'Shift 1 (8 Jam)',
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
                'nama_shift' => 'Shift 2 (8 Jam)',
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
                'nama_shift' => 'Shift 3 (8 Jam)',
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
                'nama_shift' => 'Shift 4 (8 Jam)',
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
                'kode_shift' => 'S5',
                'nama_shift' => 'Shift 5 (6 Jam)',
                'warna' => '#EC4899', // Pink
                'jam_masuk_normal' => '07:00:00',
                'jam_pulang_normal' => '12:00:00',
                'jam_masuk_khusus' => null,
                'jam_pulang_khusus' => null,
                'durasi_normal' => 5,
                'durasi_khusus' => null,
                'toleransi_terlambat' => 15,
                'batas_terlambat' => 90,
                'is_fleksibel' => false,
                'is_active' => true,
                'status' => 'aktif',
            ],
            [
                'kode_shift' => 'S6',
                'nama_shift' => 'Shift 6 (5 Jam)',
                'warna' => '#06B6D4', // Cyan
                'jam_masuk_normal' => '08:00:00',
                'jam_pulang_normal' => '13:00:00',
                'jam_masuk_khusus' => null,
                'jam_pulang_khusus' => null,
                'durasi_normal' => 5,
                'durasi_khusus' => null,
                'toleransi_terlambat' => 15,
                'batas_terlambat' => 90,
                'is_fleksibel' => false,
                'is_active' => true,
                'status' => 'aktif',
            ],
            [
                'kode_shift' => 'S7',
                'nama_shift' => 'Shift 7 (6 Jam)',
                'warna' => '#84CC16', // Lime
                'jam_masuk_normal' => '10:00:00',
                'jam_pulang_normal' => '16:00:00',
                'jam_masuk_khusus' => null,
                'jam_pulang_khusus' => null,
                'durasi_normal' => 6,
                'durasi_khusus' => null,
                'toleransi_terlambat' => 15,
                'batas_terlambat' => 90,
                'is_fleksibel' => false,
                'is_active' => true,
                'status' => 'aktif',
            ],
            [
                'kode_shift' => 'S8',
                'nama_shift' => 'Shift 8 (6 Jam)',
                'warna' => '#F97316', // Orange-Red
                'jam_masuk_normal' => '14:00:00',
                'jam_pulang_normal' => '20:00:00',
                'jam_masuk_khusus' => null,
                'jam_pulang_khusus' => null,
                'durasi_normal' => 6,
                'durasi_khusus' => null,
                'toleransi_terlambat' => 15,
                'batas_terlambat' => 90,
                'is_fleksibel' => false,
                'is_active' => true,
                'status' => 'aktif',
            ],
            [
                'kode_shift' => 'REG',
                'nama_shift' => 'Reguler',
                'warna' => '#6B7280', // Gray
                'jam_masuk_normal' => '00:00:00',
                'jam_pulang_normal' => '23:59:00',
                'jam_masuk_khusus' => null,
                'jam_pulang_khusus' => null,
                'durasi_normal' => 24,
                'durasi_khusus' => null,
                'toleransi_terlambat' => null,
                'batas_terlambat' => null,
                'is_fleksibel' => true,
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
