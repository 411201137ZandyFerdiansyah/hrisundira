<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SetupKerjaFleksibel extends Model
{
    use HasFactory;

    protected $table = 'setup_kerja_fleksibel';

    protected $fillable = [
        'karyawan_id',
        'tipe_kerja',
        'tanggal_mulai',
        'tanggal_selesai',
        'lokasi_khusus',
        'latitude_khusus',
        'longitude_khusus',
        'radius_khusus',
        'geofencing_disabled',
        'keterangan',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'latitude_khusus' => 'decimal:8',
        'longitude_khusus' => 'decimal:8',
        'radius_khusus' => 'integer',
        'geofencing_disabled' => 'boolean',
        'approved_at' => 'datetime',
    ];

    // Relations
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Scopes
    public function scopeActive($query, $date = null)
    {
        $date = $date ?: now();
        
        return $query->where('tanggal_mulai', '<=', $date)
            ->where(function ($q) use ($date) {
                $q->whereNull('tanggal_selesai')
                    ->orWhere('tanggal_selesai', '>=', $date);
            });
    }

    public function scopeByKaryawan($query, $karyawanId)
    {
        return $query->where('karyawan_id', $karyawanId);
    }

    public function scopeByTipe($query, $tipe)
    {
        return $query->where('tipe_kerja', $tipe);
    }

    public function scopeWfh($query)
    {
        return $query->where('tipe_kerja', 'wfh');
    }

    public function scopeWfa($query)
    {
        return $query->where('tipe_kerja', 'wfa');
    }

    public function scopeDinasLuar($query)
    {
        return $query->where('tipe_kerja', 'dinas_luar');
    }

    public function scopeGeofencingDisabled($query)
    {
        return $query->where('geofencing_disabled', true);
    }

    // Methods
    public function isActive($date = null)
    {
        $date = $date ?: now();
        
        return $this->tanggal_mulai <= $date &&
               (!$this->tanggal_selesai || $this->tanggal_selesai >= $date);
    }

    public function isExpired($date = null)
    {
        $date = $date ?: now();
        
        return $this->tanggal_selesai && $this->tanggal_selesai < $date;
    }

    public function isFuture($date = null)
    {
        $date = $date ?: now();
        
        return $this->tanggal_mulai > $date;
    }

    public function getTipeKerjaLabelAttribute()
    {
        $labels = [
            'wfo' => 'Work From Office',
            'wfh' => 'Work From Home',
            'wfa' => 'Work From Anywhere',
            'dinas_luar' => 'Dinas Luar',
        ];

        return $labels[$this->tipe_kerja] ?? $this->tipe_kerja;
    }

    public function getDurationDaysAttribute()
    {
        if (!$this->tanggal_selesai) {
            return null;
        }
        
        return $this->tanggal_mulai->diffInDays($this->tanggal_selesai);
    }

    public function getRemainingDaysAttribute()
    {
        if (!$this->tanggal_selesai) {
            return null;
        }
        
        $remaining = now()->diffInDays($this->tanggal_selesai, false);
        return $remaining > 0 ? $remaining : 0;
    }

    public function hasSpecialLocation()
    {
        return $this->tipe_kerja === 'dinas_luar' &&
               $this->latitude_khusus &&
               $this->longitude_khusus;
    }

    public function isPointInSpecialLocation($lat, $lng)
    {
        if (!$this->hasSpecialLocation()) {
            return false;
        }

        $earthRadius = 6371000; // Earth's radius in meters

        $latFrom = deg2rad($this->latitude_khusus);
        $lonFrom = deg2rad($this->longitude_khusus);
        $latTo = deg2rad($lat);
        $lonTo = deg2rad($lng);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos($latFrom) * cos($latTo) *
             sin($lonDelta / 2) * sin($lonDelta / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        $distance = $earthRadius * $c;
        $radius = $this->radius_khusus ?: 100; // Default 100m

        return $distance <= $radius;
    }

    public static function getActiveSetupForKaryawan($karyawanId, $date = null)
    {
        $date = $date ?: now();
        
        return static::where('karyawan_id', $karyawanId)
            ->where('tanggal_mulai', '<=', $date)
            ->where(function ($query) use ($date) {
                $query->whereNull('tanggal_selesai')
                    ->orWhere('tanggal_selesai', '>=', $date);
            })
            ->first();
    }

    public static function isKaryawanWfhOrWfa($karyawanId, $date = null)
    {
        $setup = static::getActiveSetupForKaryawan($karyawanId, $date);
        
        return $setup && in_array($setup->tipe_kerja, ['wfh', 'wfa']);
    }

    public static function isGeofencingDisabledForKaryawan($karyawanId, $date = null)
    {
        $setup = static::getActiveSetupForKaryawan($karyawanId, $date);
        
        return $setup && $setup->geofencing_disabled;
    }
}
