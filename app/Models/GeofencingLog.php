<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeofencingLog extends Model
{
    use HasFactory;

    protected $table = 'geofencing_logs';

    protected $fillable = [
        'absensi_id',
        'karyawan_id',
        'latitude',
        'longitude',
        'tipe_validasi',
        'status',
        'distance_to_zone',
        'geofencing_zone_id',
        'pesan_validasi',
        'waktu_validasi',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'distance_to_zone' => 'decimal:2',
        'waktu_validasi' => 'datetime',
    ];

    // Relations
    public function absensi()
    {
        return $this->belongsTo(Absensi::class);
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function geofencingZone()
    {
        return $this->belongsTo(GeofencingZone::class);
    }

    // Scopes
    public function scopeByKaryawan($query, $karyawanId)
    {
        return $query->where('karyawan_id', $karyawanId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByTipeValidasi($query, $tipe)
    {
        return $query->where('tipe_validasi', $tipe);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('waktu_validasi', today());
    }

    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('waktu_validasi', [$startDate, $endDate]);
    }

    public function scopeInsideZone($query)
    {
        return $query->where('status', 'inside_zone');
    }

    public function scopeOutsideZone($query)
    {
        return $query->where('status', 'outside_zone');
    }

    // Methods
    public function getStatusLabelAttribute()
    {
        $labels = [
            'inside_zone' => 'Di Dalam Area',
            'outside_zone' => 'Di Luar Area',
            'no_geofencing' => 'Tanpa Geofencing',
            'wfh_wfa' => 'WFH/WFA',
            'error' => 'Error',
        ];

        return $labels[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute()
    {
        $colors = [
            'inside_zone' => 'success',
            'outside_zone' => 'danger',
            'no_geofencing' => 'warning',
            'wfh_wfa' => 'info',
            'error' => 'secondary',
        ];

        return $colors[$this->status] ?? 'secondary';
    }

    public function getTipeValidasiLabelAttribute()
    {
        $labels = [
            'check_in' => 'Check-In',
            'check_out' => 'Check-Out',
        ];

        return $labels[$this->tipe_validasi] ?? $this->tipe_validasi;
    }

    public function getCoordinateAttribute()
    {
        return "{$this->latitude}, {$this->longitude}";
    }

    public function getDistanceTextAttribute()
    {
        if ($this->distance_to_zone === null) {
            return '-';
        }

        if ($this->distance_to_zone < 1000) {
            return round($this->distance_to_zone, 0) . ' m';
        } else {
            return round($this->distance_to_zone / 1000, 2) . ' km';
        }
    }

    public function isValid()
    {
        return in_array($this->status, ['inside_zone', 'no_geofencing', 'wfh_wfa']);
    }

    public function isInvalid()
    {
        return $this->status === 'outside_zone';
    }

    public static function createLog($karyawanId, $lat, $lng, $tipeValidasi, $status, $absensiId = null, $zoneId = null, $distance = null, $pesan = null)
    {
        return static::create([
            'karyawan_id' => $karyawanId,
            'absensi_id' => $absensiId,
            'latitude' => $lat,
            'longitude' => $lng,
            'tipe_validasi' => $tipeValidasi,
            'status' => $status,
            'geofencing_zone_id' => $zoneId,
            'distance_to_zone' => $distance,
            'pesan_validasi' => $pesan,
            'waktu_validasi' => now(),
        ]);
    }

    public static function getTodayLogsForKaryawan($karyawanId)
    {
        return static::byKaryawan($karyawanId)->today()->get();
    }

    public static function getViolationCount($karyawanId, $startDate = null, $endDate = null)
    {
        $query = static::byKaryawan($karyawanId)->outsideZone();
        
        if ($startDate && $endDate) {
            $query->dateRange($startDate, $endDate);
        }
        
        return $query->count();
    }
}
