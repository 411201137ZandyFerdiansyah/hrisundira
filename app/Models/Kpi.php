<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kpi extends Model
{
    protected $table = 'kpi';
    protected $fillable = [
        'karyawan_id', 'periode', 'tahun', 'kuartal', 'indikator',
        'target', 'satuan', 'realisasi', 'bobot', 'nilai', 'nilai_akhir',
        'predikat', 'catatan', 'penilai_id', 'status',
    ];

    protected $casts = [
        'target' => 'decimal:2',
        'realisasi' => 'decimal:2',
        'nilai' => 'decimal:2',
        'nilai_akhir' => 'decimal:2',
        'bobot' => 'decimal:2',
    ];

    public function karyawan() { return $this->belongsTo(Karyawan::class); }
    public function penilai() { return $this->belongsTo(User::class, 'penilai_id'); }

    public function getPredikatBadgeAttribute(): string
    {
        return match($this->predikat) {
            'sangat_baik' => '<span class="badge bg-success">Sangat Baik</span>',
            'baik' => '<span class="badge bg-primary">Baik</span>',
            'cukup' => '<span class="badge bg-warning">Cukup</span>',
            'kurang' => '<span class="badge bg-orange">Kurang</span>',
            'sangat_kurang' => '<span class="badge bg-danger">Sangat Kurang</span>',
            default => '<span class="badge bg-secondary">-</span>',
        };
    }
}
