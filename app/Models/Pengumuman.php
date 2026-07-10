<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';
    protected $fillable = ['judul', 'konten', 'prioritas', 'target_role', 'author_id', 'tanggal_mulai', 'tanggal_selesai', 'is_active'];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_active' => 'boolean',
    ];

    public function author() { return $this->belongsTo(User::class, 'author_id'); }

    public function getPrioritasBadgeAttribute(): string
    {
        return match($this->prioritas) {
            'urgent' => '<span class="badge bg-danger">Urgent</span>',
            'tinggi' => '<span class="badge bg-warning">Tinggi</span>',
            'normal' => '<span class="badge bg-primary">Normal</span>',
            'rendah' => '<span class="badge bg-secondary">Rendah</span>',
            default => '<span class="badge bg-secondary">-</span>',
        };
    }
}
