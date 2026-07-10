<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LokasiKantor;
use App\Models\GeofencingZone;
use App\Models\GeofencingAssignment;
use App\Models\Karyawan;

class GeofencingSeeder extends Seeder
{
    public function run(): void
    {
        // Create lokasi kantor untuk Universitas Dian Nusantara
        $lokasiKantor = [
            [
                'nama_lokasi' => 'Kampus Tanjung Duren',
                'alamat_lengkap' => 'Jl. Tanjung Duren Raya No. 4, Grogol Petamburan, Jakarta Barat',
                'latitude' => -6.175110,
                'longitude' => 106.795950,
                'kota' => 'Jakarta Barat',
                'provinsi' => 'DKI Jakarta',
                'is_active' => true,
                'keterangan' => 'Kampus utama Universitas Dian Nusantara',
            ],
            [
                'nama_lokasi' => 'Kampus Cibubur',
                'alamat_lengkap' => 'Jl. Alternatif Cibubur KM 4, Cileungsi, Bogor',
                'latitude' => -6.393100,
                'longitude' => 106.904800,
                'kota' => 'Bogor',
                'provinsi' => 'Jawa Barat',
                'is_active' => true,
                'keterangan' => 'Kampus cabang Cibubur',
            ],
            [
                'nama_lokasi' => 'Kampus Greenville',
                'alamat_lengkap' => 'Jl. Greenville Blok A No. 15, Jakarta Barat',
                'latitude' => -6.180500,
                'longitude' => 106.770200,
                'kota' => 'Jakarta Barat',
                'provinsi' => 'DKI Jakarta',
                'is_active' => true,
                'keterangan' => 'Kampus cabang Greenville',
            ],
        ];

        $createdLokasi = [];
        foreach ($lokasiKantor as $lokasi) {
            $createdLokasi[$lokasi['nama_lokasi']] = LokasiKantor::create($lokasi);
        }

        // Create geofencing zones untuk setiap lokasi
        $zones = [
            // Kampus Tanjung Duren
            [
                'lokasi_kantor_id' => $createdLokasi['Kampus Tanjung Duren']->id,
                'nama_zone' => 'Area Kantor Utama',
                'latitude' => -6.175110,
                'longitude' => 106.795950,
                'radius_meter' => 100,
                'tipe_zone' => 'office',
                'is_active' => true,
                'keterangan' => 'Area gedung utama kampus Tanjung Duren',
            ],
            [
                'lokasi_kantor_id' => $createdLokasi['Kampus Tanjung Duren']->id,
                'nama_zone' => 'Area Parkir',
                'latitude' => -6.175200,
                'longitude' => 106.795800,
                'radius_meter' => 200,
                'tipe_zone' => 'parking',
                'is_active' => true,
                'keterangan' => 'Area parkir kampus Tanjung Duren',
            ],
            [
                'lokasi_kantor_id' => $createdLokasi['Kampus Tanjung Duren']->id,
                'nama_zone' => 'Lobby Utama',
                'latitude' => -6.175000,
                'longitude' => 106.796000,
                'radius_meter' => 50,
                'tipe_zone' => 'entrance',
                'is_active' => true,
                'keterangan' => 'Lobby masuk utama',
            ],

            // Kampus Cibubur
            [
                'lokasi_kantor_id' => $createdLokasi['Kampus Cibubur']->id,
                'nama_zone' => 'Area Kantor Cibubur',
                'latitude' => -6.393100,
                'longitude' => 106.904800,
                'radius_meter' => 150,
                'tipe_zone' => 'office',
                'is_active' => true,
                'keterangan' => 'Area gedung kampus Cibubur',
            ],
            [
                'lokasi_kantor_id' => $createdLokasi['Kampus Cibubur']->id,
                'nama_zone' => 'Area Parkir Cibubur',
                'latitude' => -6.393200,
                'longitude' => 106.904700,
                'radius_meter' => 250,
                'tipe_zone' => 'parking',
                'is_active' => true,
                'keterangan' => 'Area parkir kampus Cibubur',
            ],

            // Kampus Greenville
            [
                'lokasi_kantor_id' => $createdLokasi['Kampus Greenville']->id,
                'nama_zone' => 'Area Kantor Greenville',
                'latitude' => -6.180500,
                'longitude' => 106.770200,
                'radius_meter' => 80,
                'tipe_zone' => 'office',
                'is_active' => true,
                'keterangan' => 'Area gedung kampus Greenville',
            ],
            [
                'lokasi_kantor_id' => $createdLokasi['Kampus Greenville']->id,
                'nama_zone' => 'Area Parkir Greenville',
                'latitude' => -6.180600,
                'longitude' => 106.770100,
                'radius_meter' => 180,
                'tipe_zone' => 'parking',
                'is_active' => true,
                'keterangan' => 'Area parkir kampus Greenville',
            ],
        ];

        foreach ($zones as $zone) {
            GeofencingZone::create($zone);
        }

        // Assign karyawan ke lokasi (contoh assignment)
        // Dalam implementasi nyata, ini akan didasarkan pada data karyawan yang ada
        $this->command->info('Geofencing data seeded successfully!');
        $this->command->info('Created ' . count($lokasiKantor) . ' lokasi kantor');
        $this->command->info('Created ' . count($zones) . ' geofencing zones');
        $this->command->info('');
        $this->command->info('Next steps:');
        $this->command->info('1. Run: php artisan migrate');
        $this->command->info('2. Run: php artisan db:seed --class=GeofencingSeeder');
        $this->command->info('3. Assign karyawan ke lokasi melalui admin panel');
        $this->command->info('4. Setup WFH/WFA/Dinas Luar melalui admin panel');
    }
}
