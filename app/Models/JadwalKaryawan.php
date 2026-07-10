<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKaryawan extends Model
{
    protected $table = 'jadwal_karyawan';

    protected $fillable = [
        'karyawan_id', 'shift_id', 'tanggal', 'status', 'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function shift()
    {
        return $this->belongsTo(ShiftKerja::class, 'shift_id');
    }
}
