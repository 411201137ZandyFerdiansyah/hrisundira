<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeofencingAssignmentHistory extends Model
{
    use HasFactory;

    protected $table = 'geofencing_assignment_history';

    protected $fillable = [
        'geofencing_assignment_id',
        'karyawan_id',
        'lokasi_kantor_lama',
        'lokasi_kantor_baru',
        'tanggal_efektif',
        'tipe_perubahan',
        'alasan_perubahan',
        'changed_by',
    ];

    protected $casts = [
        'tanggal_efektif' => 'date',
    ];

    // Relations
    public function geofencingAssignment()
    {
        return $this->belongsTo(GeofencingAssignment::class);
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function lokasiKantorLama()
    {
        return $this->belongsTo(LokasiKantor::class, 'lokasi_kantor_lama');
    }

    public function lokasiKantorBaru()
    {
        return $this->belongsTo(LokasiKantor::class, 'lokasi_kantor_baru');
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    // Scopes
    public function scopeByKaryawan($query, $karyawanId)
    {
        return $query->where('karyawan_id', $karyawanId);
    }

    public function scopeByTipePerubahan($query, $tipe)
    {
        return $query->where('tipe_perubahan', $tipe);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('tanggal_efektif', [$startDate, $endDate]);
    }

    // Methods
    public function getTipePerubahanLabelAttribute()
    {
        $labels = [
            'assignment' => 'Penugasan Baru',
            'transfer' => 'Mutasi',
            'promotion' => 'Promosi',
            'demotion' => 'Demosi',
            'other' => 'Lainnya',
        ];

        return $labels[$this->tipe_perubahan] ?? $this->tipe_perubahan;
    }

    public function getPerpindahanTextAttribute()
    {
        $dari = $this->lokasiKantorLama?->nama_lokasi ?? 'Tidak Diketahui';
        $ke = $this->lokasiKantorBaru?->nama_lokasi ?? 'Tidak Diketahui';
        
        return "{$dari} → {$ke}";
    }
}
