<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cuti extends Model
{
    protected $table = 'cuti';
    protected $fillable = [
        'no_cuti', 'karyawan_id', 'atasan_id', 'current_approval_level', 'jenis_cuti_id', 'tanggal_mulai', 'tanggal_selesai',
        'jumlah_hari', 'alasan', 'dokumen_pendukung', 'status', 'atasan_status', 'atasan_approved_at', 'atasan_catatan',
        'hrd_id', 'hrd_approved_at', 'catatan_atasan',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'atasan_approved_at' => 'datetime',
        'hrd_approved_at' => 'datetime',
    ];

    public function karyawan() { return $this->belongsTo(Karyawan::class); }
    public function atasan() { return $this->belongsTo(Karyawan::class, 'atasan_id'); }
    public function jenisCuti() { return $this->belongsTo(JenisCuti::class, 'jenis_cuti_id'); }
    public function hrd() { return $this->belongsTo(User::class, 'hrd_id'); }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending'    => '<span class="badge" style="background:#dbeafe;color:#1e40af;">Menunggu Persetujuan</span>',
            'disetujui'  => '<span class="badge bg-success">Disetujui</span>',
            'ditolak'    => '<span class="badge bg-danger">Ditolak</span>',
            'dibatalkan' => '<span class="badge bg-secondary">Dibatalkan</span>',
            default      => '<span class="badge bg-secondary">-</span>',
        };
    }
}
