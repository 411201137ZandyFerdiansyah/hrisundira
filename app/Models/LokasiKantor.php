<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LokasiKantor extends Model
{
    use HasFactory;

    protected $table = 'lokasi_kantor';

    protected $fillable = [
        'nama_lokasi',
        'alamat_lengkap',
        'latitude',
        'longitude',
        'kota',
        'provinsi',
        'is_active',
        'keterangan',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_active' => 'boolean',
    ];

    // Relations
    public function geofencingZones()
    {
        return $this->hasMany(GeofencingZone::class);
    }

    public function assignments()
    {
        return $this->hasMany(GeofencingAssignment::class);
    }

    public function activeAssignments()
    {
        return $this->assignments()->where('status_assignment', 'active')
            ->where(function ($query) {
                $query->whereNull('tanggal_selesai')
                    ->orWhere('tanggal_selesai', '>=', now());
            });
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByKota($query, $kota)
    {
        return $query->where('kota', $kota);
    }

    // Methods
    public function getFullAddressAttribute()
    {
        return "{$this->alamat_lengkap}, {$this->kota}, {$this->provinsi}";
    }

    public function getCoordinateAttribute()
    {
        return "{$this->latitude}, {$this->longitude}";
    }

    public function getActiveKaryawanCountAttribute()
    {
        return $this->activeAssignments()->count();
    }

    public function isWithinRadius($lat, $lng, $radiusMeter = 100)
    {
        $distance = $this->calculateDistance($lat, $lng);
        return $distance <= $radiusMeter;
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
}
