<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    protected $table = 'jabatan';
    protected $fillable = ['kode', 'nama_jabatan', 'departemen_id', 'level', 'gaji_min', 'gaji_max', 'is_active', 'gunakan_shift'];

    protected $casts = ['is_active' => 'boolean', 'gunakan_shift' => 'boolean', 'gaji_min' => 'decimal:2', 'gaji_max' => 'decimal:2'];

    /** Jabatan dosen yang otomatis mendapat role dosen_tetap */
    public const DOSEN_JABATAN_NAMES = [
        'Dosen Tetap A',
        'Dosen Tetap B',
        'Dosen Tetap Homebase',
        'Dosen Homebase',
        'Dosen PNS DPK',
    ];

    public const DOSEN_TIPE_MAP = [
        'Dosen Tetap A'        => 'tetap_a',
        'Dosen Tetap B'        => 'tetap_b',
        'Dosen Tetap Homebase' => 'homebase',
        'Dosen PNS DPK'        => null,
    ];

    public static function isDosenJabatan(?string $namaJabatan): bool
    {
        return in_array($namaJabatan, self::DOSEN_JABATAN_NAMES, true);
    }

    public static function getTipeDosenFromJabatan(?string $namaJabatan): ?string
    {
        if (!$namaJabatan || !self::isDosenJabatan($namaJabatan)) {
            return null;
        }

        return self::DOSEN_TIPE_MAP[$namaJabatan] ?? null;
    }

    public function departemen() { return $this->belongsTo(Departemen::class); }
    public function karyawan() { return $this->hasMany(Karyawan::class); }
    public function rekrutmen() { return $this->hasMany(Rekrutmen::class); }
}
