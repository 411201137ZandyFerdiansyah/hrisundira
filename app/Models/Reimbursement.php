<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reimbursement extends Model
{
    protected $table = 'reimbursement';
    protected $fillable = [
        'no_reimbursement', 'karyawan_id', 'kategori', 'tanggal_pengeluaran',
        'jumlah', 'keterangan', 'bukti_path', 'status',
        'approved_by', 'approved_at', 'catatan_atasan', 'tanggal_bayar',
    ];

    protected $casts = [
        'tanggal_pengeluaran' => 'date',
        'approved_at' => 'datetime',
        'tanggal_bayar' => 'date',
        'jumlah' => 'decimal:2',
    ];

    public function karyawan() { return $this->belongsTo(Karyawan::class); }
    public function approvedBy() { return $this->belongsTo(User::class, 'approved_by'); }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending'      => '<span class="badge bg-warning">Menunggu</span>',
            'disetujui'    => '<span class="badge bg-success">Disetujui</span>',
            'ditolak'      => '<span class="badge bg-danger">Ditolak</span>',
            'dibayar'      => '<span class="badge bg-primary">Dibayar</span>',
            'dibatalkan'   => '<span class="badge bg-secondary">Dibatalkan</span>',
            default        => '<span class="badge bg-secondary">-</span>',
        };
    }

    public function getKategoriLabelAttribute(): string
    {
        return match($this->kategori) {
            'transportasi' => 'Transportasi',
            'makan' => 'Makan',
            'akomodasi' => 'Akomodasi',
            'kesehatan' => 'Kesehatan',
            'perjalanan_dinas' => 'Perjalanan Dinas',
            'lainnya' => 'Lainnya',
            default => $this->kategori,
        };
    }
}
