<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShiftKerja extends Model
{
    protected $table = 'shift_kerja';
    protected $fillable = ['nama_shift', 'jam_masuk', 'jam_keluar', 'toleransi_terlambat', 'batas_terlambat', 'is_fleksibel', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'is_fleksibel' => 'boolean'];

    public function absensi() { return $this->hasMany(Absensi::class, 'shift_id'); }
}
