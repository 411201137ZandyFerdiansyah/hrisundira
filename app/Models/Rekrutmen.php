<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rekrutmen extends Model
{
    protected $table = 'rekrutmen';
    protected $fillable = [
        'judul_posisi', 'departemen_id', 'jabatan_id', 'jumlah_dibutuhkan',
        'deskripsi_pekerjaan', 'persyaratan', 'jenis_pekerjaan',
        'gaji_min', 'gaji_max', 'tanggal_buka', 'tanggal_tutup', 'status', 'dibuat_oleh',
    ];

    protected $casts = [
        'tanggal_buka' => 'date',
        'tanggal_tutup' => 'date',
    ];

    public function departemen() { return $this->belongsTo(Departemen::class); }
    public function jabatan() { return $this->belongsTo(Jabatan::class); }
    public function pelamar() { return $this->hasMany(Pelamar::class); }
    public function dibuatOleh() { return $this->belongsTo(User::class, 'dibuat_oleh'); }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'draft' => '<span class="badge bg-secondary">Draft</span>',
            'aktif' => '<span class="badge bg-success">Aktif</span>',
            'ditutup' => '<span class="badge bg-warning">Ditutup</span>',
            'selesai' => '<span class="badge bg-primary">Selesai</span>',
            default => '<span class="badge bg-secondary">-</span>',
        };
    }
}
