<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Absensi extends Model
{
    protected $table = 'absensi';
    protected $fillable = [
        'karyawan_id', 'shift_id', 'tanggal', 'jam_masuk', 'jam_keluar',
        'status', 'lokasi_lat_masuk', 'lokasi_lng_masuk', 'lokasi_lat_keluar',
        'lokasi_lng_keluar', 'foto_masuk', 'foto_keluar', 'menit_terlambat',
        'potongan_penuh', 'jam_kerja', 'keterangan', 'clock_in_at', 'clock_out_at',
        'approved_at', 'approved_by', 'device_info', 'ip_address',
    ];

    protected $casts = [
        'tanggal' => 'date', 
        'potongan_penuh' => 'boolean',
        'clock_in_at' => 'datetime',
        'clock_out_at' => 'datetime', 
        'approved_at' => 'datetime',
    ];

    public function karyawan() { return $this->belongsTo(Karyawan::class); }
    public function shift() { return $this->belongsTo(ShiftKerja::class, 'shift_id'); }
    public function approvedBy() { return $this->belongsTo(User::class, 'approved_by'); }

    // Helper methods untuk timestamp
    public function isClockedIn(): bool
    {
        return !is_null($this->clock_in_at) && is_null($this->clock_out_at);
    }

    public function isClockedOut(): bool
    {
        return !is_null($this->clock_out_at);
    }

    public function getClockInFormattedAttribute(): string
    {
        return $this->clock_in_at ? $this->clock_in_at->format('d M Y H:i:s') : '-';
    }

    public function getClockOutFormattedAttribute(): string
    {
        return $this->clock_out_at ? $this->clock_out_at->format('d M Y H:i:s') : '-';
    }

    public function getDurationAttribute(): ?string
    {
        if ($this->clock_in_at && $this->clock_out_at) {
            $duration = $this->clock_in_at->diff($this->clock_out_at);
            return $duration->format('%h jam %i menit');
        }
        return null;
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'hadir' => '<span class="badge bg-success">Hadir</span>',
            'terlambat' => '<span class="badge bg-warning">Terlambat</span>',
            'alpha' => '<span class="badge bg-danger">Alpha</span>',
            'izin' => '<span class="badge bg-info">Izin</span>',
            'sakit' => '<span class="badge bg-secondary">Sakit</span>',
            'libur' => '<span class="badge bg-light text-dark">Libur</span>',
            'cuti' => '<span class="badge bg-primary">Cuti</span>',
            default => '<span class="badge bg-secondary">-</span>',
        };
    }
}
