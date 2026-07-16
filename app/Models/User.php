<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'is_active',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function karyawan()
    {
        return $this->hasOne(Karyawan::class, 'user_id');
    }

    // Daftar semua role yang bisa approve (atasan struktural)
    public const ATASAN_ROLES = [
        'kepala_sub_bagian', 'kepala_bagian', 'kepala_biro',
        'direktur', 'kepala_lab', 'kepala_pusat',
        'wakil_rektor', 'rektor', 'sekretaris_rektor',
        'ketua_prodi', 'sekretaris_prodi',
    ];

    // Updated methods to use Spatie roles while maintaining backward compatibility
    public function isSuperadmin(): bool { return $this->hasRole('superadmin'); }
    public function isAdmin(): bool { return $this->hasAnyRole(['superadmin', 'admin']); }
    public function isHrd(): bool { return $this->hasRole('hrd'); }
    public function isHR(): bool { return $this->isHrd(); } // Alias untuk backward compatibility
    public function isManager(): bool { return $this->hasRole('manager'); }
    public function isKaryawan(): bool { return $this->hasRole('karyawan'); }
    public function isStaffRole(): bool { return $this->hasRole('staff'); }
    public function isPelamar(): bool { return $this->hasRole('pelamar'); }
    public function isDosenTetap(): bool { return $this->hasRole('dosen_tetap'); }
    public function isAdminOrHrd(): bool { return $this->hasAnyRole(['superadmin', 'admin', 'hrd']); }
    public function isAtasan(): bool { return $this->hasAnyRole(self::ATASAN_ROLES); }
    public function canApprove(): bool { return $this->hasAnyRole(['superadmin', 'hrd', 'manager']) || $this->isAtasan(); }
    public function isKaryawanOrStaff(): bool { return $this->hasAnyRole(['karyawan', 'staff', 'dosen_tetap']); }
    public function isKaryawanOrStaffOrAtasan(): bool { 
        return $this->hasAnyRole(['karyawan', 'staff', 'dosen_tetap']) || $this->isAtasan(); 
    }

    /**
     * Cek apakah user bisa approve lembur/cuti sebagai atasan
     * Role atasan struktural bisa approve, staff/karyawan tidak bisa
     */
    public function canApproveByJabatan(): bool
    {
        if ($this->hasAnyRole(['superadmin', 'hrd'])) return true;
        return $this->isAtasan();
    }

    /**
     * Cek apakah user adalah direktur dari direktorat tempat karyawan pemohon lembur bekerja
     */
    public function isDirekturOfLembur(Lembur $lembur): bool
    {
        if (!$this->hasRole('direktur')) {
            return false;
        }

        $karyawan = Karyawan::with('departemen.direktorat')->find($lembur->karyawan_id);
        if (!$karyawan || !$karyawan->departemen || !$karyawan->departemen->direktorat) {
            return false;
        }

        return $karyawan->departemen->direktorat->direktor_id === $this->id;
    }

    // ─── Role Hierarchy for Approval ───
    public const ROLE_HIERARCHY = [
        'karyawan'          => 1,
        'staff'             => 1,
        'dosen_tetap'       => 1,
        'kepala_sub_bagian' => 2,
        'kepala_bagian'     => 3,
        'kepala_biro'       => 4,
        'direktur'          => 5,
    ];

    public function getRoleLevel(): int
    {
        // Use Spatie roles instead of role column
        foreach ($this->roles as $role) {
            if (isset(self::ROLE_HIERARCHY[$role->name])) {
                return self::ROLE_HIERARCHY[$role->name];
            }
        }
        return 0;
    }

    /**
     * Check if user has higher role level than another user
     */
    public function hasHigherRoleThan(User $otherUser): bool
    {
        return $this->getRoleLevel() > $otherUser->getRoleLevel();
    }

    // Role di atas role user (untuk atasan langsung)
    public function getNextApproverRole(): ?string
    {
        $level = $this->getRoleLevel();
        foreach (self::ROLE_HIERARCHY as $role => $roleLevel) {
            if ($roleLevel > $level) {
                return $role;
            }
        }
        return null;
    }

    // Level berikutnya yang perlu approve
    public function getNextApproverLevel(): ?int
    {
        $level = $this->getRoleLevel();
        foreach (self::ROLE_HIERARCHY as $role => $roleLevel) {
            if ($roleLevel > $level) {
                return $roleLevel;
            }
        }
        return null;
    }

    // Ambil nama role berdasarkan level
    public static function getRoleByLevel(int $level): ?string
    {
        return array_search($level, self::ROLE_HIERARCHY) ?: null;
    }

    // Label role yang readable
    public static function getRoleLabel(string $role): string
    {
        return match($role) {
            'karyawan' => 'Karyawan',
            'staff' => 'Staff',
            'kepala_sub_bagian' => 'Kepala Sub Bagian',
            'kepala_bagian' => 'Kepala Bagian',
            'kepala_biro' => 'Kepala Biro',
            'direktur' => 'Direktur',
            default => ucwords(str_replace('_', ' ', $role)),
        };
    }

    // Apakah user bisa mengajukan lembur (hanya staff/karyawan & kepala sub bagian)
    // Dosen Tetap dan Pejabat Struktural (kecuali Kepala Sub Bagian) tidak bisa mengajukan lembur
    public function canSubmitLembur(): bool
    {
        return $this->hasAnyRole(['staff', 'karyawan', 'kepala_sub_bagian']);
    }

    // Apakah user bisa mengajukan cuti (karyawan/staff sampai direktur)
    public function canSubmitCuti(): bool
    {
        return $this->hasAnyRole(['staff', 'karyawan', 'dosen_tetap', 'kepala_sub_bagian', 'kepala_bagian', 'kepala_biro', 'direktur']);
    }

    // Cek apakah user adalah approver untuk level tertentu (cascading approval)
    public function isCurrentApproverFor(Karyawan $karyawan, int $currentLevel): bool
    {
        if ($this->isAdminOrHrd()) return true;

        $myKaryawan = $this->karyawan;
        if (!$myKaryawan) return false;

        $myLevel = $this->getRoleLevel();
        $targetLevel = $karyawan->user?->getRoleLevel() ?? 1;

        // User harus di level yang diminta saat ini
        if ($myLevel !== $currentLevel) return false;
        // User harus lebih tinggi dari pengaju
        if ($myLevel <= $targetLevel) return false;

        // Harus di departemen atau direktorat yang sama
        return $myKaryawan->departemen_id === $karyawan->departemen_id
            || ($myKaryawan->departemen?->direktorat_id && $myKaryawan->departemen->direktorat_id === $karyawan->departemen?->direktorat_id);
    }

    // Cek apakah user adalah atasan yang berhak approve pengajuan dari karyawan tertentu berdasarkan hierarki
    public function isApproverFor(Karyawan $karyawan): bool
    {
        if ($this->isAdminOrHrd()) return true;

        // Direktur: bisa approve semua di direktoratnya
        if ($this->role === 'direktur') {
            $direktorat = $karyawan->departemen?->direktorat;
            return $direktorat && $direktorat->direktur_id === $this->id;
        }

        // Atasan lain: bisa approve jika level lebih tinggi dan di departemen/direktorat yang sama
        $myKaryawan = $this->karyawan;
        if (!$myKaryawan) return false;

        if ($this->getRoleLevel() <= $karyawan->user?->getRoleLevel()) return false;

        // Harus di departemen atau direktorat yang sama
        return $myKaryawan->departemen_id === $karyawan->departemen_id
            || ($myKaryawan->departemen?->direktorat_id && $myKaryawan->departemen->direktorat_id === $karyawan->departemen?->direktorat_id);
    }

    /**
     * Cek apakah user adalah Staff (tidak bisa approve)
     */
    public function isStaff(): bool
    {
        return in_array($this->role, ['staff', 'karyawan', 'dosen_tetap']);
    }

    public function getRoleLabelAttribute(): string
    {
        return self::getRoleLabelByName($this->role);
    }

    public static function getRoleLabelByName(string $role): string
    {
        return match($role) {
            'superadmin'         => 'Super Admin',
            'hrd'                => 'HRD',
            'manager'            => 'Manager',
            'karyawan'           => 'Karyawan',
            'staff'              => 'Staff',
            'kepala_sub_bagian'  => 'Kepala Sub Bagian',
            'kepala_bagian'      => 'Kepala Bagian',
            'kepala_biro'        => 'Kepala Biro',
            'direktur'           => 'Direktur / Dekan',
            'kepala_lab'         => 'Kepala Lab',
            'kepala_pusat'       => 'Kepala Pusat',
            'wakil_rektor'       => 'Wakil Rektor',
            'rektor'             => 'Rektor',
            'sekretaris_rektor'  => 'Sekretaris Rektor',
            'ketua_prodi'        => 'Ketua Program Studi',
            'sekretaris_prodi'   => 'Sekretaris Program Studi',
            'dosen_tetap'        => 'Dosen Tetap',
            'pelamar'            => 'Pelamar',
            default              => ucwords(str_replace('_', ' ', $role)),
        };
    }

    public static function getRoleOptions(): array
    {
        return [
            'karyawan'           => 'Karyawan',
            'staff'              => 'Staff',
            'kepala_sub_bagian'  => 'Kepala Sub Bagian',
            'kepala_bagian'      => 'Kepala Bagian',
            'kepala_biro'        => 'Kepala Biro',
            'direktur'           => 'Direktur / Dekan',
            'kepala_lab'         => 'Kepala Lab',
            'kepala_pusat'       => 'Kepala Pusat',
            'ketua_prodi'        => 'Ketua Program Studi',
            'sekretaris_prodi'   => 'Sekretaris Program Studi',
            'wakil_rektor'       => 'Wakil Rektor',
            'rektor'             => 'Rektor',
            'sekretaris_rektor'  => 'Sekretaris Rektor',
            'dosen_tetap'        => 'Dosen Tetap',
            'hrd'                => 'HRD',
            'manager'            => 'Manager',
        ];
    }
}
