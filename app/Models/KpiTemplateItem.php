<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiTemplateItem extends Model
{
    protected $table = 'kpi_template_item';
    protected $fillable = [
        'kpi_template_id', 'indikator', 'satuan',
        'bobot', 'target_default', 'keterangan', 'urutan',
    ];

    protected $casts = [
        'bobot'          => 'decimal:2',
        'target_default' => 'decimal:2',
    ];

    public function template()
    {
        return $this->belongsTo(KpiTemplate::class, 'kpi_template_id');
    }
}
