<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TruncateUsersSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Menghapus data user kecuali HRD dan Superadmin...');

        // Hitung user yang akan dihapus
        $usersToDelete = DB::table('users')
            ->whereNotIn('role', ['superadmin', 'hrd'])
            ->count();

        $this->command->info("User yang akan dihapus: {$usersToDelete}");

        // Hapus user yang bukan superadmin/hrd
        // User yang terhubung ke karyawan sudah otomatis terhapus karena tabel karyawan sudah kosong
        // dan ada constraint cascadeOnDelete
        DB::table('users')
            ->whereNotIn('role', ['superadmin', 'hrd'])
            ->delete();

        // Pastikan superadmin dan hrd tetap ada
        $remainingUsers = DB::table('users')->count();
        $superadminCount = DB::table('users')->where('role', 'superadmin')->count();
        $hrdCount = DB::table('users')->where('role', 'hrd')->count();

        $this->command->info('✅ Data user berhasil dihapus!');
        $this->command->info('');
        $this->command->info('Ringkasan:');
        $this->command->info("- User dihapus: {$usersToDelete}");
        $this->command->info("- Superadmin tersisa: {$superadminCount}");
        $this->command->info("- HRD tersisa: {$hrdCount}");
        $this->command->info("- Total user tersisa: {$remainingUsers}");
    }
}
