<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawan';
    protected $fillable = [
        'user_id', 'nip', 'nama_lengkap', 'nik', 'jenis_kelamin', 'tempat_lahir',
        'tanggal_lahir', 'alamat', 'no_telepon', 'email', 'foto',
        'departemen_id', 'jabatan_id', 'shift_id', 'status_karyawan', 'tanggal_masuk',
        'tanggal_keluar', 'gaji_pokok', 'tunjangan_transport', 'tunjangan_makan',
        'tunjangan_jabatan_struktural', 'tunjangan_jabatan_fungsional',
        'tunjangan_kehadiran', 'indeks_tunjangan_kehadiran', 'tunjangan_lembur', 'tunjangan_pendidikan',
        'bpjs_tk_perusahaan', 'bpjs_kesehatan_perusahaan',
        'bpjs_kesehatan_pribadi', 'bpjs_tk_pribadi',
        'potongan_bpjs_kesehatan', 'potongan_bpjs_tk',
        'no_bpjs_kesehatan', 'no_bpjs_tk', 'npwp',
        'no_rekening', 'nama_bank', 'status_aktif', 'tipe_dosen',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_masuk' => 'date',
        'tanggal_keluar' => 'date',
        'gaji_pokok' => 'decimal:2',
        'tunjangan_transport' => 'decimal:2',
        'tunjangan_makan' => 'decimal:2',
        'tunjangan_jabatan_struktural' => 'decimal:2',
        'tunjangan_jabatan_fungsional' => 'decimal:2',
        'tunjangan_kehadiran' => 'decimal:2',
        'indeks_tunjangan_kehadiran' => 'decimal:2',
        'tunjangan_lembur' => 'decimal:2',
        'tunjangan_pendidikan' => 'decimal:2',
        'bpjs_tk_perusahaan' => 'decimal:2',
        'bpjs_kesehatan_perusahaan' => 'decimal:2',
        'bpjs_kesehatan_pribadi' => 'decimal:2',
        'bpjs_tk_pribadi' => 'decimal:2',
        'potongan_bpjs_kesehatan' => 'decimal:2',
        'potongan_bpjs_tk' => 'decimal:2',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function departemen() { return $this->belongsTo(Departemen::class); }
    public function jabatan() { return $this->belongsTo(Jabatan::class); }
    public function shift() { return $this->belongsTo(ShiftKerja::class); }
    public function absensi() { return $this->hasMany(Absensi::class); }
    public function cuti() { return $this->hasMany(Cuti::class); }
    public function payroll() { return $this->hasMany(Payroll::class); }
    public function kpi() { return $this->hasMany(Kpi::class); }
    public function reimbursement() { return $this->hasMany(Reimbursement::class); }

    public function getUmurAttribute(): int
    {
        return $this->tanggal_lahir ? $this->tanggal_lahir->age : 0;
    }

    public function getMasaKerjaAttribute(): string
    {
        $diff = $this->tanggal_masuk->diff(now());
        return $diff->y . ' tahun ' . $diff->m . ' bulan';
    }

    public function getTotalGajiAttribute(): float
    {
        $penghasilan = $this->gaji_pokok + $this->tunjangan_transport + $this->tunjangan_makan
            + $this->tunjangan_jabatan_struktural + $this->tunjangan_jabatan_fungsional
            + $this->tunjangan_kehadiran + $this->tunjangan_lembur;
        $potongan = $this->potongan_bpjs_kesehatan + $this->potongan_bpjs_tk;
        return $penghasilan - $potongan;
    }

    protected static function booted(): void
    {
        static::saved(function (Karyawan $karyawan) {
            $karyawan->syncFromJabatan();
        });
    }

    /**
     * Sinkronkan tipe_dosen dan role user berdasarkan jabatan karyawan.
     * Role hanya untuk hak akses, data pegawai diambil dari master karyawan.
     */
    public function syncFromJabatan(): void
    {
        $this->loadMissing('jabatan', 'user');
        $namaJabatan = $this->jabatan?->nama_jabatan;
        $isDosen = Jabatan::isDosenJabatan($namaJabatan);
        $newTipeDosen = $isDosen ? Jabatan::getTipeDosenFromJabatan($namaJabatan) : null;

        if ($this->tipe_dosen !== $newTipeDosen) {
            static::withoutEvents(fn () => $this->update(['tipe_dosen' => $newTipeDosen]));
        }

        if (!$this->user) {
            return;
        }

        // Sync Spatie role based on jabatan (role hanya untuk hak akses)
        if ($isDosen && !$this->user->hasRole('dosen_tetap')) {
            $this->user->syncRoles(['dosen_tetap']);
            // Update legacy role column for backward compatibility
            $this->user->update(['role' => 'dosen_tetap']);
        } elseif (!$isDosen && $this->user->hasRole('dosen_tetap')) {
            $this->user->removeRole('dosen_tetap');
            $this->user->assignRole('karyawan');
            // Update legacy role column for backward compatibility
            $this->user->update(['role' => 'karyawan']);
        }
    }

    public function getDefaultRoleFromJabatan(): string
    {
        $this->loadMissing('jabatan');
        return Jabatan::isDosenJabatan($this->jabatan?->nama_jabatan) ? 'dosen_tetap' : 'karyawan';
    }
}
