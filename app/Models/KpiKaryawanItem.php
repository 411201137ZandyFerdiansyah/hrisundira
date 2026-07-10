<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiKaryawanItem extends Model
{
    protected $table = 'kpi_karyawan_item';
    protected $fillable = [
        'kpi_karyawan_id', 'kpi_template_item_id',
        'target', 'realisasi', 'bukti',
        'nilai', 'nilai_akhir', 'catatan_penilai',
    ];

    protected $casts = [
        'target'      => 'decimal:2',
        'realisasi'   => 'decimal:2',
        'nilai'       => 'decimal:2',
        'nilai_akhir' => 'decimal:2',
    ];

    public function kpiKaryawan()
    {
        return $this->belongsTo(KpiKaryawan::class);
    }

    public function templateItem()
    {
        return $this->belongsTo(KpiTemplateItem::class, 'kpi_template_item_id');
    }
}
