<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lembur extends Model
{
    protected $table = 'lembur';
    protected $fillable = [
        'karyawan_id', 'atasan_id', 'current_approval_level', 'tanggal', 'jam_mulai', 'jam_selesai', 'total_jam',
        'jam_masuk_aktual', 'foto_masuk_lembur', 'jam_keluar_aktual', 'foto_keluar_lembur',
        'tipe_hari', 'multiplier', 'upah_per_jam', 'total_upah',
        'periode_cutoff', 'keterangan', 'dokumen_pendukung', 'status', 'atasan_status', 'atasan_approved_at', 'atasan_catatan',
        'hrd_id', 'hrd_approved_at',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam_mulai' => 'datetime:H:i',
        'jam_selesai' => 'datetime:H:i',
        'total_jam' => 'decimal:2',
        'multiplier' => 'decimal:2',
        'upah_per_jam' => 'decimal:2',
        'total_upah' => 'decimal:2',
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
            'pending'             => '<span class="badge" style="background:#dbeafe;color:#1e40af;">Menunggu Atasan</span>',
            'disetujui_atasan'    => '<span class="badge" style="background:#fef3c7;color:#92400e;">Disetujui Atasan</span>',
            'disetujui'           => '<span class="badge bg-success">Disetujui HRD</span>',
            'ditolak'             => '<span class="badge bg-danger">Ditolak</span>',
            'dibatalkan'          => '<span class="badge bg-warning text-dark">Dibatalkan</span>',
            default               => '<span class="badge bg-secondary">-</span>',
        };
    }

    public function calculateUpah()
    {
        $karyawan = $this->karyawan;
        if (!$karyawan) return ['upah_per_jam' => 0, 'total_upah' => 0];

        // Upah per jam = Gaji Pokok / 173
        $upahPerJam = $karyawan->gaji_pokok / 173;

        // Pembulatan total jam ke atas (ceil): setiap kelebihan menit = naik 1 jam
        // Contoh: 1j30m (90 menit) = ceil(90/60) = 2 jam
        //         4j36m (276 menit) = ceil(276/60) = 5 jam
        $totalJamBulat = (int) ceil((float)$this->total_jam);

        // Perhitungan progresif per pengajuan:
        // Jam ke-1       = ×1.5
        // Jam ke-2 dst   = ×2.0
        $totalUpah = 0;
        for ($i = 1; $i <= $totalJamBulat; $i++) {
            $totalUpah += $upahPerJam * ($i === 1 ? 1.5 : 2.0);
        }

        return [
            'upah_per_jam'   => round($upahPerJam, 2),
            'total_upah'     => round($totalUpah, 2),
            'total_jam_bulat'=> $totalJamBulat,
        ];
    }

    public function getMultiplierBasedOnHours($totalJam)
    {
        // Progressive calculation: 1st hour = 1.5x, 2nd hour onwards = 2x
        if ($totalJam <= 1) {
            return 1.5;
        } else {
            // For mixed hours, we calculate weighted average
            $jamPertama = 1 * 1.5;
            $jamKedua = ($totalJam - 1) * 2;
            return ($jamPertama + $jamKedua) / $totalJam;
        }
    }

    public function scopeByPeriode($query, $periode)
    {
        return $query->where('periode_cutoff', $periode);
    }

    public function scopeByKaryawan($query, $karyawanId)
    {
        return $query->where('karyawan_id', $karyawanId);
    }

    public function scopeDisetujui($query)
    {
        return $query->where('status', 'disetujui');
    }
}
