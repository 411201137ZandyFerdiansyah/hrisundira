<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Izin extends Model
{
    protected $table = 'izin';

    protected $fillable = [
        'no_izin', 'karyawan_id', 'jenis_izin', 'tanggal_mulai', 'tanggal_selesai',
        'jumlah_hari', 'alasan', 'dokumen_pendukung', 'atasan_id', 'current_approval_level',
        'status', 'atasan_status', 'atasan_approved_at', 'atasan_catatan',
        'hrd_id', 'hrd_approved_at', 'catatan_hrd',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'atasan_approved_at' => 'datetime',
        'hrd_approved_at' => 'datetime',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function atasan()
    {
        return $this->belongsTo(Karyawan::class, 'atasan_id');
    }

    public function hrd()
    {
        return $this->belongsTo(User::class, 'hrd_id');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending'          => '<span class="badge bg-secondary">Menunggu Atasan</span>',
            'disetujui_atasan' => '<span class="badge bg-warning text-dark">Disetujui Atasan</span>',
            'disetujui'        => '<span class="badge bg-success">Disetujui HRD</span>',
            'ditolak'          => '<span class="badge bg-danger">Ditolak</span>',
            'dibatalkan'       => '<span class="badge bg-warning">Dibatalkan</span>',
            default            => '<span class="badge bg-light text-dark">' . ucfirst($this->status) . '</span>',
        };
    }
}
