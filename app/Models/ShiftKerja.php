<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShiftKerja extends Model
{
    protected $table = 'shift_kerja';
    protected $fillable = [
        'kode_shift',
        'nama_shift',
        'warna',
        'jam_masuk_normal',
        'jam_pulang_normal',
        'jam_masuk_khusus',
        'jam_pulang_khusus',
        'durasi_normal',
        'durasi_khusus',
        'toleransi_terlambat',
        'batas_terlambat',
        'is_fleksibel',
        'is_active',
        'status'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_fleksibel' => 'boolean',
        'durasi_normal' => 'integer',
        'durasi_khusus' => 'integer',
        'toleransi_terlambat' => 'integer',
        'batas_terlambat' => 'integer',
    ];

    // For backward compatibility, provide accessors for old column names
    public function getJamMasukAttribute()
    {
        return $this->jam_masuk_normal;
    }

    public function getJamKeluarAttribute()
    {
        return $this->jam_pulang_normal;
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'shift_id');
    }

    /**
     * Get tolerance from settings if not set in shift
     */
    public function getToleransiTerkini(): int
    {
        return $this->toleransi_terlambat ?? PengaturanAbsensi::getValue('toleransi_terlambat', 15);
    }

    /**
     * Get max late limit from settings if not set in shift
     */
    public function getBatasTerkini(): int
    {
        return $this->batas_terlambat ?? PengaturanAbsensi::getValue('batas_terlambat', 120);
    }

    /**
     * Check if this is a regular shift (for dosen/structural roles)
     */
    public function isRegularShift(): bool
    {
        return str_contains(strtolower($this->nama_shift), 'reguler');
    }
}

