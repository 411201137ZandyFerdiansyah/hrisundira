<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AturanJamKerja extends Model
{
    protected $table = 'aturan_jam_kerja';

    protected $fillable = [
        'departemen_id',
        'hari_kerja',
        'status_akademik',
        'jam_masuk',
        'jam_pulang',
        'durasi',
        'is_khusus',
        'keterangan',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'jam_masuk' => 'datetime:H:i:s',
        'jam_pulang' => 'datetime:H:i:s',
        'durasi' => 'integer',
        'is_khusus' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function departemen()
    {
        return $this->belongsTo(Departemen::class);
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
