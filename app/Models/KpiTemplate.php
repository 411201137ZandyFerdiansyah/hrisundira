<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiTemplate extends Model
{
    protected $table = 'kpi_template';
    protected $fillable = [
        'nama_template', 'periode', 'tahun', 'kuartal',
        'deskripsi', 'is_active', 'dibuat_oleh',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function items()
    {
        return $this->hasMany(KpiTemplateItem::class)->orderBy('urutan');
    }

    public function dibuatOleh()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function kpiKaryawan()
    {
        return $this->hasMany(KpiKaryawan::class);
    }
}
