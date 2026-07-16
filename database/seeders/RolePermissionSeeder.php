<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // === BASE PERMISSIONS (Dosen Tetap) ===
        $dosenTetapPermissions = [
            'view-dashboard',
            'view-profile',
            'view-absensi',
            'view-riwayat-absensi',
            'create-cuti',
            'create-izin',
            'create-lembur',
            'view-slip-gaji',
            'view-kpi-pribadi',
            'view-dokumen',
            'view-notifikasi',
        ];

        foreach ($dosenTetapPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // === STRUCTURAL POSITION PERMISSIONS (Additional for Pejabat Struktural) ===
        $structuralPermissions = [
            'approve-kpi',
            'approve-lembur',
            'approve-cuti',
            'approve-izin',
            'view-bawahan',
            'rate-bawahan',
            'view-tim',
        ];

        foreach ($structuralPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // === ADMIN PERMISSIONS ===
        $adminPermissions = [
            'manage-users',
            'manage-roles',
            'manage-departemen',
            'manage-jabatan',
            'manage-shift',
            'manage-karyawan',
            'view-all-absensi',
            'manage-cuti',
            'manage-lembur',
            'manage-kpi',
            'manage-aturan-jam-kerja',
            'manage-kalender-akademik',
            'manage-rekrutmen',
            'manage-pengumuman',
        ];

        foreach ($adminPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // === BASE ROLES ===
        
        // Dosen Tetap - Base role for all dosen
        $dosenTetap = Role::firstOrCreate(['name' => 'dosen_tetap']);
        $dosenTetap->syncPermissions($dosenTetapPermissions);

        // Staff - Base role for staff
        $staff = Role::firstOrCreate(['name' => 'staff']);
        $staff->syncPermissions([
            'view-dashboard',
            'view-profile',
            'view-absensi',
            'view-riwayat-absensi',
            'create-cuti',
            'create-izin',
            'create-lembur',
            'view-slip-gaji',
            'view-dokumen',
            'view-notifikasi',
        ]);

        // Karyawan - Base role for regular employees
        $karyawan = Role::firstOrCreate(['name' => 'karyawan']);
        $karyawan->syncPermissions([
            'view-dashboard',
            'view-profile',
            'view-absensi',
            'view-riwayat-absensi',
            'create-cuti',
            'create-izin',
            'view-slip-gaji',
            'view-dokumen',
            'view-notifikasi',
        ]);

        // HRD - Can manage HR functions
        $hrd = Role::firstOrCreate(['name' => 'hrd']);
        $hrd->syncPermissions(array_merge($dosenTetapPermissions, $adminPermissions));

        // Manager - Can approve and manage
        $manager = Role::firstOrCreate(['name' => 'manager']);
        $manager->syncPermissions(array_merge($dosenTetapPermissions, $structuralPermissions, [
            'manage-karyawan',
            'view-all-absensi',
        ]));

        // Super Admin - Full access
        $superadmin = Role::firstOrCreate(['name' => 'superadmin']);
        $superadmin->syncPermissions(Permission::all());

        // === STRUCTURAL POSITIONS (Inherit from Dosen Tetap + add structural permissions) ===
        
        $structuralRoles = [
            'ketua_prodi',
            'sekretaris_prodi',
            'kepala_lab',
            'kepala_pusat',
            'kepala_bagian',
            'kepala_biro',
            'kepala_sub_bagian',
            'direktur',
            'dekan',
            'wakil_rektor',
            'sekretaris_rektor',
            'rektor',
        ];

        foreach ($structuralRoles as $roleName) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            // Inherit all Dosen Tetap permissions + add structural permissions
            $role->syncPermissions(array_merge($dosenTetapPermissions, $structuralPermissions));
        }

        $this->command->info('✅ Roles and permissions seeded successfully!');
    }
}
