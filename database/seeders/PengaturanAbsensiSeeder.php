<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PengaturanAbsensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General Settings
            [
                'key' => 'toleransi_terlambat',
                'label' => 'Toleransi Keterlambatan',
                'value' => '15',
                'type' => 'integer',
                'group' => 'general',
                'description' => 'Toleransi keterlambatan dalam menit (default: 15 menit)'
            ],
            [
                'key' => 'batas_terlambat',
                'label' => 'Batas Keterlambatan',
                'value' => '120',
                'type' => 'integer',
                'group' => 'general',
                'description' => 'Batas maksimal keterlambatan dalam menit untuk potongan 30% (default: 120 menit)'
            ],
            [
                'key' => 'potongan_terlambat_persen',
                'label' => 'Persentase Potongan Terlambat',
                'value' => '30',
                'type' => 'integer',
                'group' => 'deduction',
                'description' => 'Persentase potongan tunjangan untuk keterlambatan >15 hingga 120 menit (default: 30%)'
            ],
            [
                'key' => 'potongan_terlambat_lebih_persen',
                'label' => 'Persentase Potongan Terlambat Lebih',
                'value' => '100',
                'type' => 'integer',
                'group' => 'deduction',
                'description' => 'Persentase potongan tunjangan untuk keterlambatan >120 menit (default: 100%)'
            ],
            
            // Dosen Settings
            [
                'key' => 'dosen_min_jam_kerja',
                'label' => 'Durasi Kerja Minimal Dosen',
                'value' => '9',
                'type' => 'integer',
                'group' => 'dosen',
                'description' => 'Durasi kerja minimal dalam jam untuk Dosen Tetap sebelum bisa Check Out (default: 9 jam)'
            ],
            [
                'key' => 'dosen_fleksibel_checkin',
                'label' => 'Dosen Check In Fleksibel',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'dosen',
                'description' => 'Apakah Dosen Tetap memiliki jam masuk fleksibel (default: true)'
            ],
            
            // Shift Settings
            [
                'key' => 'shift_reguler_jam_masuk',
                'label' => 'Shift Reguler Jam Masuk',
                'value' => '08:00',
                'type' => 'time',
                'group' => 'shift',
                'description' => 'Jam masuk untuk Shift Reguler (default: 08:00)'
            ],
            [
                'key' => 'shift_reguler_jam_pulang',
                'label' => 'Shift Reguler Jam Pulang',
                'value' => '17:00',
                'type' => 'time',
                'group' => 'shift',
                'description' => 'Jam pulang untuk Shift Reguler (default: 17:00)'
            ],
        ];

        foreach ($settings as $setting) {
            \App\Models\PengaturanAbsensi::firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
