<?php

namespace App\Services;

use App\Models\GeofencingZone;
use App\Models\GeofencingAssignment;
use App\Models\SetupKerjaFleksibel;
use App\Models\GeofencingLog;
use App\Models\Absensi;
use Carbon\Carbon;

class GeofencingService
{
    /**
     * Validasi lokasi karyawan untuk check-in/check-out (Flexible Location)
     * Karyawan bisa absen di zone mana saja yang tersedia
     * 
     * @param int $karyawanId
     * @param float $latitude
     * @param float $longitude
     * @param string $tipeValidasi (check_in/check_out)
     * @param int|null $absensiId
     * @return array
     */
    public static function validateLocation($karyawanId, $latitude, $longitude, $tipeValidasi, $absensiId = null)
    {
        try {
            // 1. Cek setup kerja fleksibel (WFH/WFA/Dinas Luar)
            $setupFleksibel = SetupKerjaFleksibel::getActiveSetupForKaryawan($karyawanId);
            
            if ($setupFleksibel) {
                return self::validateFlexibleWorking($setupFleksibel, $karyawanId, $latitude, $longitude, $tipeValidasi, $absensiId);
            }

            // 2. Cari geofencing zone terdekat dari SEMUA lokasi kampus yang tersedia
            $nearestZone = GeofencingZone::findNearestZone($latitude, $longitude);

            if (!$nearestZone) {
                return self::createValidationResult('no_geofencing', null, null, null, 'Tidak ada geofencing zone aktif di sekitar lokasi Anda');
            }

            // 3. Validasi apakah karyawan berada dalam zone
            $zone = $nearestZone['zone'];
            $distance = $nearestZone['distance'];
            $isInside = $nearestZone['is_inside'];
            $lokasiKampus = $zone->lokasiKantor->nama_lokasi;

            $status = $isInside ? 'inside_zone' : 'outside_zone';
            $pesan = $isInside 
                ? "✅ Valid: Anda berada di {$zone->nama_zone} - {$lokasiKampus} (jarak: {$distance}m)"
                : "❌ Invalid: Anda berada {$distance}m dari zona terdekat ({$zone->nama_zone} - {$lokasiKampus}). Radius: {$zone->radius_meter}m";

            // 4. Log hasil validasi
            GeofencingLog::createLog(
                $karyawanId,
                $latitude,
                $longitude,
                $tipeValidasi,
                $status,
                $absensiId,
                $zone->id,
                $distance,
                $pesan
            );

            return self::createValidationResult($status, $zone, $distance, $isInside, $pesan);

        } catch (\Exception $e) {
            \Log::error('Geofencing validation error: ' . $e->getMessage());
            
            GeofencingLog::createLog(
                $karyawanId,
                $latitude,
                $longitude,
                $tipeValidasi,
                'error',
                $absensiId,
                null,
                null,
                'Error: ' . $e->getMessage()
            );

            return self::createValidationResult('error', null, null, null, 'Error sistem geofencing');
        }
    }

    /**
     * Validasi untuk setup kerja fleksibel
     */
    private static function validateFlexibleWorking($setup, $karyawanId, $latitude, $longitude, $tipeValidasi, $absensiId)
    {
        // Jika geofencing disabled, auto approve
        if ($setup->geofencing_disabled) {
            $pesan = "Geofencing disabled untuk {$setup->tipe_kerja_label}";
            
            GeofencingLog::createLog(
                $karyawanId,
                $latitude,
                $longitude,
                $tipeValidasi,
                'no_geofencing',
                $absensiId,
                null,
                null,
                $pesan
            );

            return self::createValidationResult('no_geofencing', null, null, true, $pesan);
        }

        // Untuk dinas luar dengan lokasi khusus
        if ($setup->tipe_kerja === 'dinas_luar' && $setup->hasSpecialLocation()) {
            $isInSpecialLocation = $setup->isPointInSpecialLocation($latitude, $longitude);
            $status = $isInSpecialLocation ? 'inside_zone' : 'outside_zone';
            
            $distance = null;
            if (!$isInSpecialLocation) {
                $distance = self::calculateDistance(
                    $setup->latitude_khusus,
                    $setup->longitude_khusus,
                    $latitude,
                    $longitude
                );
            }

            $pesan = $isInSpecialLocation
                ? "Valid: Berada di lokasi dinas luar ({$setup->lokasi_khusus})"
                : "Invalid: Berada {$distance}m dari lokasi dinas luar ({$setup->lokasi_khusus})";

            GeofencingLog::createLog(
                $karyawanId,
                $latitude,
                $longitude,
                $tipeValidasi,
                $status,
                $absensiId,
                null,
                $distance,
                $pesan
            );

            return self::createValidationResult($status, null, $distance, $isInSpecialLocation, $pesan);
        }

        // Untuk WFH/WFA, auto approve
        $pesan = "Auto approve untuk {$setup->tipe_kerja_label}";
        
        GeofencingLog::createLog(
            $karyawanId,
            $latitude,
            $longitude,
            $tipeValidasi,
            'wfh_wfa',
            $absensiId,
            null,
            null,
            $pesan
        );

        return self::createValidationResult('wfh_wfa', null, null, true, $pesan);
    }

    /**
     * Cek apakah karyawan bisa check-in berdasarkan shift + geofencing
     */
    public static function canCheckIn($karyawanId, $latitude, $longitude)
    {
        $validation = self::validateLocation($karyawanId, $latitude, $longitude, 'check_in');
        
        return [
            'can_checkin' => in_array($validation['status'], ['inside_zone', 'no_geofencing', 'wfh_wfa']),
            'validation' => $validation
        ];
    }

    /**
     * Cek apakah karyawan bisa check-out berdasarkan shift + geofencing
     */
    public static function canCheckOut($karyawanId, $latitude, $longitude)
    {
        $validation = self::validateLocation($karyawanId, $latitude, $longitude, 'check_out');
        
        return [
            'can_checkout' => in_array($validation['status'], ['inside_zone', 'no_geofencing', 'wfh_wfa']),
            'validation' => $validation
        ];
    }

    /**
     * Get lokasi kantor aktif untuk karyawan
     */
    public static function getKaryawanActiveLocation($karyawanId, $date = null)
    {
        $date = $date ?: Carbon::now();
        
        $assignment = GeofencingAssignment::getActiveAssignmentForKaryawan($karyawanId, $date);
        
        if (!$assignment) {
            return null;
        }

        return [
            'lokasi_kantor' => $assignment->lokasiKantor,
            'assignment' => $assignment,
            'zones' => $assignment->lokasiKantor->geofencingZones()->active()->get()
        ];
    }

    /**
     * Get semua geofencing zones untuk karyawan (termasuk zone khusus)
     */
    public static function getKaryawanZones($karyawanId, $date = null)
    {
        $date = $date ?: Carbon::now();
        $zones = [];
        
        // Cek assignment lokasi kantor
        $assignment = GeofencingAssignment::getActiveAssignmentForKaryawan($karyawanId, $date);
        if ($assignment) {
            $zones = array_merge($zones, $assignment->lokasiKantor->geofencingZones()->active()->get()->toArray());
        }

        // Cek setup kerja fleksibel dengan lokasi khusus
        $setupFleksibel = SetupKerjaFleksibel::getActiveSetupForKaryawan($karyawanId, $date);
        if ($setupFleksibel && $setupFleksibel->hasSpecialLocation()) {
            $zones[] = [
                'id' => 'special',
                'nama_zone' => 'Lokasi Dinas Luar',
                'latitude' => $setupFleksibel->latitude_khusus,
                'longitude' => $setupFleksibel->longitude_khusus,
                'radius_meter' => $setupFleksibel->radius_khusus ?: 100,
                'tipe_zone' => 'dinas_luar',
                'keterangan' => $setupFleksibel->lokasi_khusus,
            ];
        }

        return $zones;
    }

    /**
     * Get statistik geofencing untuk karyawan
     */
    public static function getKaryawanStats($karyawanId, $startDate = null, $endDate = null)
    {
        $startDate = $startDate ?: Carbon::now()->startOfMonth();
        $endDate = $endDate ?: Carbon::now()->endOfMonth();

        $logs = GeofencingLog::byKaryawan($karyawanId)
            ->dateRange($startDate, $endDate)
            ->get();

        return [
            'total_validations' => $logs->count(),
            'inside_zone' => $logs->where('status', 'inside_zone')->count(),
            'outside_zone' => $logs->where('status', 'outside_zone')->count(),
            'no_geofencing' => $logs->where('status', 'no_geofencing')->count(),
            'wfh_wfa' => $logs->where('status', 'wfh_wfa')->count(),
            'violations' => $logs->where('status', 'outside_zone')->count(),
            'violation_percentage' => $logs->count() > 0 
                ? round(($logs->where('status', 'outside_zone')->count() / $logs->count()) * 100, 2)
                : 0,
        ];
    }

    /**
     * Helper: Calculate distance between two points
     */
    private static function calculateDistance($lat1, $lng1, $lat2, $lng2)
    {
        $earthRadius = 6371000; // Earth's radius in meters

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lng1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lng2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos($latFrom) * cos($latTo) *
             sin($lonDelta / 2) * sin($lonDelta / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c; // Distance in meters
    }

    /**
     * Helper: Create validation result array
     */
    private static function createValidationResult($status, $zone = null, $distance = null, $isValid = null, $message = '')
    {
        if ($isValid === null) {
            $isValid = in_array($status, ['inside_zone', 'no_geofencing', 'wfh_wfa']);
        }

        return [
            'status' => $status,
            'is_valid' => $isValid,
            'zone' => $zone,
            'distance' => $distance,
            'message' => $message,
            'timestamp' => now(),
        ];
    }

    /**
     * Get nearby zones untuk UI display
     */
    public static function getNearbyZones($latitude, $longitude, $radiusKm = 5)
    {
        $zones = GeofencingZone::active()
            ->selectRaw('*, (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance', 
                [$latitude, $longitude, $latitude])
            ->having('distance', '<=', $radiusKm)
            ->orderBy('distance')
            ->with('lokasiKantor')
            ->get();

        return $zones->map(function ($zone) {
            $zone->distance_in_meters = round($zone->distance * 1000, 0);
            $zone->is_inside = $zone->distance_in_meters <= $zone->radius_meter;
            return $zone;
        });
    }
}
