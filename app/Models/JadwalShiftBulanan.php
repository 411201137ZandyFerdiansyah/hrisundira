<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JadwalShiftBulanan extends Model
{
    protected $table = 'jadwal_shift_bulanan';

    protected $fillable = [
        'karyawan_id',
        'shift_kerja_id',
        'tanggal',
        'is_khusus',
        'is_locked',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'is_khusus' => 'boolean',
        'is_locked' => 'boolean',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function shiftKerja()
    {
        return $this->belongsTo(ShiftKerja::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
