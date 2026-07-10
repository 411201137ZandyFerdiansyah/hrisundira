<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiKaryawan extends Model
{
    protected $table = 'kpi_karyawan';
    protected $fillable = [
        'karyawan_id', 'kpi_template_id', 'periode', 'tahun', 'kuartal',
        'status', 'catatan_karyawan', 'catatan_penilai',
        'penilai_id', 'submitted_at', 'dinilai_at',
        'nilai_total', 'predikat',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'dinilai_at'   => 'datetime',
        'nilai_total'  => 'decimal:2',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function template()
    {
        return $this->belongsTo(KpiTemplate::class, 'kpi_template_id');
    }

    public function penilai()
    {
        return $this->belongsTo(User::class, 'penilai_id');
    }

    public function items()
    {
        return $this->hasMany(KpiKaryawanItem::class);
    }

    public function getPredikatBadgeAttribute(): string
    {
        return match($this->predikat) {
            'sangat_baik'   => '<span class="badge bg-success">Sangat Baik</span>',
            'baik'          => '<span class="badge bg-primary">Baik</span>',
            'cukup'         => '<span class="badge bg-warning text-dark">Cukup</span>',
            'kurang'        => '<span class="badge bg-orange">Kurang</span>',
            'sangat_kurang' => '<span class="badge bg-danger">Sangat Kurang</span>',
            default         => '<span class="badge bg-secondary">-</span>',
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'draft'     => '<span class="badge bg-secondary">Draft</span>',
            'submitted' => '<span class="badge" style="background:#dbeafe;color:#1e40af;">Menunggu Penilaian</span>',
            'dinilai'   => '<span class="badge bg-success">Sudah Dinilai</span>',
            default     => '<span class="badge bg-secondary">-</span>',
        };
    }

    public static function getPredikatFromNilai(float $nilai): string
    {
        if ($nilai >= 90) return 'sangat_baik';
        if ($nilai >= 75) return 'baik';
        if ($nilai >= 60) return 'cukup';
        if ($nilai >= 40) return 'kurang';
        return 'sangat_kurang';
    }
}
