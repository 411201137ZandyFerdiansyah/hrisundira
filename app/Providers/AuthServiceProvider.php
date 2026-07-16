<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // === APPROVAL GATES ===
        
        // KPI Approval Gate
        Gate::define('approve-kpi', function ($user) {
            return $user->can('approve-kpi') && $user->hasAnyRole([
                'ketua_prodi', 'sekretaris_prodi', 'kepala_lab', 'kepala_pusat',
                'kepala_bagian', 'kepala_biro', 'kepala_sub_bagian', 'direktur',
                'dekan', 'wakil_rektor', 'sekretaris_rektor', 'rektor'
            ]);
        });

        // Lembur Approval Gate
        Gate::define('approve-lembur', function ($user) {
            return $user->can('approve-lembur') && $user->hasAnyRole([
                'ketua_prodi', 'sekretaris_prodi', 'kepala_lab', 'kepala_pusat',
                'kepala_bagian', 'kepala_biro', 'kepala_sub_bagian', 'direktur',
                'dekan', 'wakil_rektor', 'sekretaris_rektor', 'rektor'
            ]);
        });

        // Cuti Approval Gate
        Gate::define('approve-cuti', function ($user) {
            return $user->can('approve-cuti') && $user->hasAnyRole([
                'ketua_prodi', 'sekretaris_prodi', 'kepala_lab', 'kepala_pusat',
                'kepala_bagian', 'kepala_biro', 'kepala_sub_bagian', 'direktur',
                'dekan', 'wakil_rektor', 'sekretaris_rektor', 'rektor'
            ]);
        });

        // Izin Approval Gate
        Gate::define('approve-izin', function ($user) {
            return $user->can('approve-izin') && $user->hasAnyRole([
                'ketua_prodi', 'sekretaris_prodi', 'kepala_lab', 'kepala_pusat',
                'kepala_bagian', 'kepala_biro', 'kepala_sub_bagian', 'direktur',
                'dekan', 'wakil_rektor', 'sekretaris_rektor', 'rektor'
            ]);
        });

        // === SUBORDINATE ACCESS GATES ===
        
        // View Subordinates Gate
        Gate::define('view-bawahan', function ($user) {
            return $user->can('view-bawahan') && $user->hasAnyRole([
                'ketua_prodi', 'sekretaris_prodi', 'kepala_lab', 'kepala_pusat',
                'kepala_bagian', 'kepala_biro', 'kepala_sub_bagian', 'direktur',
                'dekan', 'wakil_rektor', 'sekretaris_rektor', 'rektor'
            ]);
        });

        // Rate Subordinates Gate
        Gate::define('rate-bawahan', function ($user) {
            return $user->can('rate-bawahan') && $user->hasAnyRole([
                'ketua_prodi', 'sekretaris_prodi', 'kepala_lab', 'kepala_pusat',
                'kepala_bagian', 'kepala_biro', 'kepala_sub_bagian', 'direktur',
                'dekan', 'wakil_rektor', 'sekretaris_rektor', 'rektor'
            ]);
        });

        // View Team Gate
        Gate::define('view-tim', function ($user) {
            return $user->can('view-tim') && $user->hasAnyRole([
                'ketua_prodi', 'sekretaris_prodi', 'kepala_lab', 'kepala_pusat',
                'kepala_bagian', 'kepala_biro', 'kepala_sub_bagian', 'direktur',
                'dekan', 'wakil_rektor', 'sekretaris_rektor', 'rektor'
            ]);
        });

        // === ORGANIZATIONAL HIERARCHY GATES ===
        
        // Check if user can approve for specific subordinate
        Gate::define('approve-for-subordinate', function ($user, $subordinateUser) {
            if (!Gate::forUser($user)->any(['approve-kpi', 'approve-lembur', 'approve-cuti', 'approve-izin'])) {
                return false;
            }

            // Get user's organizational structure
            $userStructure = \App\Models\StrukturOrganisasi::where('karyawan_id', $user->karyawan?->id)
                ->where('is_active', true)
                ->first();

            if (!$userStructure) {
                return false;
            }

            // Get subordinate's organizational structure
            $subordinateStructure = \App\Models\StrukturOrganisasi::where('karyawan_id', $subordinateUser->karyawan?->id)
                ->where('is_active', true)
                ->first();

            if (!$subordinateStructure) {
                return false;
            }

            // Check if subordinate is under user in hierarchy
            return $this->isSubordinateOf($userStructure, $subordinateStructure);
        });

        // === ADMIN GATES ===
        
        Gate::define('manage-users', function ($user) {
            return $user->hasAnyRole(['superadmin', 'hrd']);
        });

        Gate::define('manage-roles', function ($user) {
            return $user->hasRole('superadmin');
        });
    }

    /**
     * Check if subordinate structure is under user structure in hierarchy
     */
    private function isSubordinateOf($userStructure, $subordinateStructure): bool
    {
        // Direct child
        if ($subordinateStructure->parent_id === $userStructure->id) {
            return true;
        }

        // Check if they are in the same department and user has higher level
        if ($userStructure->departemen_id === $subordinateStructure->departemen_id) {
            $hierarchy = [
                'rektor' => 10,
                'wakil_rektor' => 9,
                'sekretaris_rektor' => 8,
                'dekan' => 7,
                'direktur' => 7,
                'kepala_biro' => 6,
                'kepala_bagian' => 5,
                'kepala_pusat' => 5,
                'ketua_prodi' => 4,
                'sekretaris_prodi' => 4,
                'kepala_lab' => 4,
                'kepala_sub_bagian' => 3,
            ];

            $userLevel = $hierarchy[$userStructure->level] ?? 0;
            $subordinateLevel = $hierarchy[$subordinateStructure->level] ?? 0;

            return $userLevel > $subordinateLevel;
        }

        return false;
    }
}
