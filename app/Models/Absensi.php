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

    /**
     * Calculate attendance status based on check-in time
     * For Staff/Karyawan: Check against shift schedule with tolerance
     * For Dosen/Structural: Flexible check-in, no late status
     */
    public function calculateAttendanceStatus(): string
    {
        if (!$this->clock_in_at || !$this->karyawan) {
            return 'alpha';
        }

        // Check if user is dosen or structural role
        $user = $this->karyawan->user;
        if ($user && ($user->hasRole('dosen_tetap') || $user->isAtasan())) {
            return 'hadir'; // Dosen/structural always hadir, no late status
        }

        // For staff/karyawan, check against shift schedule
        if (!$this->shift) {
            return 'hadir';
        }

        $shiftStart = $this->shift->jam_masuk_normal;
        $tolerance = $this->shift->getToleransiTerkini();
        $maxLate = $this->shift->getBatasTerkini();

        $checkInTime = $this->clock_in_at;
        $shiftStartTime = \Carbon\Carbon::parse($shiftStart)->setDateFrom($checkInTime);
        
        $lateMinutes = $checkInTime->diffInMinutes($shiftStartTime, false);

        if ($lateMinutes <= $tolerance) {
            return 'hadir';
        } elseif ($lateMinutes <= $maxLate) {
            return 'terlambat';
        } else {
            return 'terlambat'; // Still terlambat but with 100% deduction
        }
    }

    /**
     * Calculate late minutes
     */
    public function calculateLateMinutes(): int
    {
        if (!$this->clock_in_at || !$this->shift) {
            return 0;
        }

        $user = $this->karyawan->user;
        if ($user && ($user->hasRole('dosen_tetap') || $user->isAtasan())) {
            return 0; // Dosen/structural don't have late minutes
        }

        $shiftStart = $this->shift->jam_masuk_normal;
        $tolerance = $this->shift->getToleransiTerkini();

        $checkInTime = $this->clock_in_at;
        $shiftStartTime = \Carbon\Carbon::parse($shiftStart)->setDateFrom($checkInTime);
        
        $lateMinutes = $checkInTime->diffInMinutes($shiftStartTime, false);
        
        return max(0, $lateMinutes - $tolerance);
    }

    /**
     * Calculate attendance deduction percentage
     */
    public function calculateDeductionPercentage(): int
    {
        if (!$this->clock_in_at || !$this->karyawan) {
            return 100;
        }

        $user = $this->karyawan->user;
        if ($user && ($user->hasRole('dosen_tetap') || $user->isAtasan())) {
            return 0; // Dosen/structural don't have deductions
        }

        $lateMinutes = $this->calculateLateMinutes();
        $maxLate = $this->shift ? $this->shift->getBatasTerkini() : PengaturanAbsensi::getValue('batas_terlambat', 120);

        if ($lateMinutes <= 0) {
            return 0;
        } elseif ($lateMinutes <= $maxLate) {
            return PengaturanAbsensi::getValue('potongan_terlambat_persen', 30);
        } else {
            return PengaturanAbsensi::getValue('potongan_terlambat_lebih_persen', 100);
        }
    }

    /**
     * Calculate attendance allowance percentage
     */
    public function calculateAllowancePercentage(): int
    {
        return 100 - $this->calculateDeductionPercentage();
    }

    /**
     * Get deduction description
     */
    public function getDeductionDescriptionAttribute(): string
    {
        if (!$this->clock_in_at) {
            return 'Tidak ada data check-in';
        }

        $user = $this->karyawan->user;
        if ($user && ($user->hasRole('dosen_tetap') || $user->isAtasan())) {
            return 'Dosen/Pejabat Struktural - Tidak ada potongan';
        }

        $lateMinutes = $this->calculateLateMinutes();
        $deductionPercent = $this->calculateDeductionPercentage();

        if ($lateMinutes <= 0) {
            return 'Tepat Waktu - Tunjangan Kehadiran 100%';
        } elseif ($deductionPercent < 100) {
            return "Terlambat {$lateMinutes} menit - Potongan {$deductionPercent}%";
        } else {
            return "Terlambat >120 menit - Tunjangan Kehadiran 0%";
        }
    }

    /**
     * Check if user can check out based on work duration
     * For dosen/structural: minimum 9 hours work duration
     */
    public function canCheckOut(): bool
    {
        if (!$this->clock_in_at || !$this->karyawan) {
            return false;
        }

        $user = $this->karyawan->user;
        
        // For dosen/structural, check minimum work duration
        if ($user && ($user->hasRole('dosen_tetap') || $user->isAtasan())) {
            $minWorkHours = PengaturanAbsensi::getValue('dosen_min_jam_kerja', 9);
            $workDuration = $this->clock_in_at->diffInHours(now());
            return $workDuration >= $minWorkHours;
        }

        // For staff/karyawan, can check out anytime after shift end
        if ($this->shift) {
            $shiftEnd = \Carbon\Carbon::parse($this->shift->jam_pulang_normal)->setDateFrom($this->clock_in_at);
            return now()->gte($shiftEnd);
        }

        return true;
    }

    /**
     * Get check out restriction message
     */
    public function getCheckOutRestrictionMessage(): ?string
    {
        if ($this->canCheckOut()) {
            return null;
        }

        $user = $this->karyawan->user;
        if ($user && ($user->hasRole('dosen_tetap') || $user->isAtasan())) {
            $minWorkHours = PengaturanAbsensi::getValue('dosen_min_jam_kerja', 9);
            $workDuration = $this->clock_in_at->diffInHours(now());
            return "Check Out belum dapat dilakukan karena durasi kerja minimal {$minWorkHours} jam belum terpenuhi. Saat ini: {$workDuration} jam.";
        }

        return "Check Out belum dapat dilakukan sebelum jam pulang shift.";
    }
}
