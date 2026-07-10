<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeofencingZone extends Model
{
    use HasFactory;

    protected $table = 'geofencing_zones';

    protected $fillable = [
        'lokasi_kantor_id',
        'nama_zone',
        'latitude',
        'longitude',
        'radius_meter',
        'tipe_zone',
        'jam_mulai_berlaku',
        'jam_selesai_berlaku',
        'is_active',
        'keterangan',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'radius_meter' => 'integer',
        'jam_mulai_berlaku' => 'datetime:H:i:s',
        'jam_selesai_berlaku' => 'datetime:H:i:s',
        'is_active' => 'boolean',
    ];

    // Relations
    public function lokasiKantor()
    {
        return $this->belongsTo(LokasiKantor::class);
    }

    public function geofencingLogs()
    {
        return $this->hasMany(GeofencingLog::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByTipe($query, $tipe)
    {
        return $query->where('tipe_zone', $tipe);
    }

    public function scopeByLokasi($query, $lokasiKantorId)
    {
        return $query->where('lokasi_kantor_id', $lokasiKantorId);
    }

    public function scopeEffectiveNow($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('jam_mulai_berlaku')
              ->orWhere('jam_mulai_berlaku', '<=', now()->format('H:i:s'));
        })->where(function ($q) {
            $q->whereNull('jam_selesai_berlaku')
              ->orWhere('jam_selesai_berlaku', '>=', now()->format('H:i:s'));
        });
    }

    // Methods
    public function isPointInZone($lat, $lng)
    {
        $distance = $this->calculateDistance($lat, $lng);
        return $distance <= $this->radius_meter;
    }

    public function calculateDistance($lat, $lng)
    {
        $earthRadius = 6371000; // Earth's radius in meters

        $latFrom = deg2rad($this->latitude);
        $lonFrom = deg2rad($this->longitude);
        $latTo = deg2rad($lat);
        $lonTo = deg2rad($lng);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos($latFrom) * cos($latTo) *
             sin($lonDelta / 2) * sin($lonDelta / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c; // Distance in meters
    }

    public function getDistanceToPoint($lat, $lng)
    {
        return $this->calculateDistance($lat, $lng);
    }

    public function isEffectiveAtTime($time = null)
    {
        $time = $time ?: now();
        
        if ($this->jam_mulai_berlaku && $time->format('H:i:s') < $this->jam_mulai_berlaku) {
            return false;
        }
        
        if ($this->jam_selesai_berlaku && $time->format('H:i:s') > $this->jam_selesai_berlaku) {
            return false;
        }
        
        return true;
    }

    public function getCoordinateAttribute()
    {
        return "{$this->latitude}, {$this->longitude}";
    }

    public function getRadiusKmAttribute()
    {
        return round($this->radius_meter / 1000, 2);
    }

    public static function findNearestZone($lat, $lng, $lokasiKantorId = null, $tipeZone = null)
    {
        $query = static::active()->effectiveNow();
        
        if ($lokasiKantorId) {
            $query->where('lokasi_kantor_id', $lokasiKantorId);
        }
        
        if ($tipeZone) {
            $query->where('tipe_zone', $tipeZone);
        }
        
        $zones = $query->get();
        
        $nearestZone = null;
        $minDistance = PHP_FLOAT_MAX;
        
        foreach ($zones as $zone) {
            $distance = $zone->calculateDistance($lat, $lng);
            if ($distance < $minDistance) {
                $minDistance = $distance;
                $nearestZone = $zone;
            }
        }
        
        return $nearestZone ? [
            'zone' => $nearestZone,
            'distance' => $minDistance,
            'is_inside' => $minDistance <= $nearestZone->radius_meter
        ] : null;
    }
}
