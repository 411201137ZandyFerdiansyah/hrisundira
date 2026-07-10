<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    protected $table = 'payroll';
    protected $fillable = [
        'no_slip', 'karyawan_id', 'bulan', 'tahun', 'periode_cutoff',
        'gaji_pokok', 'tunjangan_transport', 'tunjangan_makan', 'tunjangan_jabatan',
        'tunjangan_pendidikan', 'tunjangan_jabatan_struktural', 'tunjangan_jabatan_fungsional',
        'tunjangan_kehadiran', 'tunjangan_lainnya',
        'hari_kerja', 'hari_hadir', 'hari_hadir_efektif', 'hari_cuti_dihitung_hadir', 'hari_alpha', 'hari_izin',
        'jumlah_terlambat', 'total_menit_terlambat',
        'jam_lembur', 'upah_lembur', 'bonus',
        'potongan_alpha', 'potongan_terlambat', 'potongan_cuti', 'potongan_pinjaman', 'potongan_lainnya',
        'bpjs_kesehatan_karyawan', 'bpjs_kesehatan_perusahaan',
        'bpjs_tk_jht_karyawan', 'bpjs_tk_jht_perusahaan',
        'bpjs_tk_jp_karyawan', 'bpjs_tk_jp_perusahaan',
        'bpjs_tk_jkk_perusahaan', 'bpjs_tk_jkm_perusahaan',
        'pph21', 'total_pendapatan', 'total_potongan', 'total_potongan_tampil', 'total_bpjs_yayasan', 'gaji_bersih',
        'status', 'tanggal_bayar', 'dibuat_oleh', 'disetujui_oleh', 'catatan',
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'gaji_pokok' => 'decimal:2',
        'gaji_bersih' => 'decimal:2',
        'total_pendapatan' => 'decimal:2',
        'total_potongan' => 'decimal:2',
    ];

    public function karyawan() { return $this->belongsTo(Karyawan::class); }
    public function dibuatOleh() { return $this->belongsTo(User::class, 'dibuat_oleh'); }
    public function disetujuiOleh() { return $this->belongsTo(User::class, 'disetujui_oleh'); }

    public function getNamaBulanAttribute(): string
    {
        $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                  'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        return $bulan[$this->bulan] ?? '';
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'draft' => '<span class="badge bg-secondary">Draft</span>',
            'diproses' => '<span class="badge bg-info">Diproses</span>',
            'disetujui' => '<span class="badge bg-primary">Disetujui</span>',
            'dibayar' => '<span class="badge bg-success">Dibayar</span>',
            default => '<span class="badge bg-secondary">-</span>',
        };
    }
}
