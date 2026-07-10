<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TruncateKaryawanSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Menghapus semua data karyawan dan data terkait...');

        // Disable foreign key checks sementara
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Hapus data dari tabel terkait (dengan urutan yang benar)
        $this->command->info('Menghapus data KPI...');
        DB::table('kpi')->truncate();

        $this->command->info('Menghapus data Payroll...');
        DB::table('payroll')->truncate();

        $this->command->info('Menghapus data Reimbursement...');
        DB::table('reimbursement')->truncate();

        $this->command->info('Menghapus data Lembur...');
        DB::table('lembur')->truncate();

        $this->command->info('Menghapus data Cuti...');
        DB::table('cuti')->truncate();

        $this->command->info('Menghapus data Absensi...');
        DB::table('absensi')->truncate();

        $this->command->info('Menghapus data Jadwal Karyawan...');
        DB::table('jadwal_karyawan')->truncate();

        $this->command->info('Menghapus data Karyawan...');
        DB::table('karyawan')->truncate();

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->command->info('✅ Semua data karyawan dan data terkait berhasil dihapus!');
        $this->command->info('');
        $this->command->info('Tabel yang dihapus:');
        $this->command->info('- karyawan');
        $this->command->info('- absensi');
        $this->command->info('- payroll');
        $this->command->info('- lembur');
        $this->command->info('- cuti');
        $this->command->info('- reimbursement');
        $this->command->info('- kpi');
        $this->command->info('- jadwal_karyawan');
    }
}
