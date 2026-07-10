<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    protected $table = 'jabatan';
    protected $fillable = ['kode', 'nama_jabatan', 'departemen_id', 'level', 'gaji_min', 'gaji_max', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'gaji_min' => 'decimal:2', 'gaji_max' => 'decimal:2'];

    public function departemen() { return $this->belongsTo(Departemen::class); }
    public function karyawan() { return $this->hasMany(Karyawan::class); }
    public function rekrutmen() { return $this->hasMany(Rekrutmen::class); }
}
