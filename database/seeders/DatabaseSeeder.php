<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Departemen;
use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\ShiftKerja;
use App\Models\JenisCuti;
use App\Models\Absensi;
use App\Models\Rekrutmen;
use App\Models\Pengumuman;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // === USERS ===
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@hris.com',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
            'is_active' => true,
        ]);

        $hrd = User::create([
            'name' => 'Siti Rahayu',
            'email' => 'hrd@hris.com',
            'password' => Hash::make('password'),
            'role' => 'hrd',
            'is_active' => true,
        ]);

        $manager = User::create([
            'name' => 'Budi Santoso',
            'email' => 'manager@hris.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'is_active' => true,
        ]);

        $karyawanUser = User::create([
            'name' => 'Ahmad Fauzi',
            'email' => 'karyawan@hris.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
            'is_active' => true,
        ]);

        // === DEPARTEMEN ===
        $depts = [
            ['kode' => 'IT',  'nama_departemen' => 'Information Technology', 'deskripsi' => 'Divisi teknologi informasi'],
            ['kode' => 'HR',  'nama_departemen' => 'Human Resources',        'deskripsi' => 'Divisi sumber daya manusia'],
            ['kode' => 'FIN', 'nama_departemen' => 'Finance & Accounting',   'deskripsi' => 'Divisi keuangan dan akuntansi'],
            ['kode' => 'MKT', 'nama_departemen' => 'Marketing',              'deskripsi' => 'Divisi pemasaran'],
            ['kode' => 'OPS', 'nama_departemen' => 'Operations',             'deskripsi' => 'Divisi operasional'],
        ];
        foreach ($depts as $d) Departemen::create($d);

        $dIT  = Departemen::where('kode', 'IT')->first();
        $dHR  = Departemen::where('kode', 'HR')->first();
        $dFIN = Departemen::where('kode', 'FIN')->first();
        $dMKT = Departemen::where('kode', 'MKT')->first();
        $dOPS = Departemen::where('kode', 'OPS')->first();

        // === JABATAN ===
        $jabatanData = [
            ['kode'=>'IT-MGR','nama_jabatan'=>'IT Manager',          'departemen_id'=>$dIT->id,  'level'=>'manager',    'gaji_min'=>12000000,'gaji_max'=>18000000],
            ['kode'=>'IT-DEV','nama_jabatan'=>'Software Developer',  'departemen_id'=>$dIT->id,  'level'=>'staff',      'gaji_min'=>7000000, 'gaji_max'=>12000000],
            ['kode'=>'IT-INF','nama_jabatan'=>'IT Infrastructure',   'departemen_id'=>$dIT->id,  'level'=>'staff',      'gaji_min'=>6000000, 'gaji_max'=>10000000],
            ['kode'=>'HR-MGR','nama_jabatan'=>'HRD Manager',         'departemen_id'=>$dHR->id,  'level'=>'manager',    'gaji_min'=>10000000,'gaji_max'=>15000000],
            ['kode'=>'HR-SPV','nama_jabatan'=>'HRD Supervisor',      'departemen_id'=>$dHR->id,  'level'=>'supervisor', 'gaji_min'=>7000000, 'gaji_max'=>10000000],
            ['kode'=>'HR-STF','nama_jabatan'=>'HRD Staff',           'departemen_id'=>$dHR->id,  'level'=>'staff',      'gaji_min'=>4500000, 'gaji_max'=>7000000],
            ['kode'=>'FIN-MGR','nama_jabatan'=>'Finance Manager',    'departemen_id'=>$dFIN->id, 'level'=>'manager',    'gaji_min'=>12000000,'gaji_max'=>18000000],
            ['kode'=>'FIN-ACC','nama_jabatan'=>'Accountant',         'departemen_id'=>$dFIN->id, 'level'=>'staff',      'gaji_min'=>5000000, 'gaji_max'=>8000000],
            ['kode'=>'MKT-MGR','nama_jabatan'=>'Marketing Manager',  'departemen_id'=>$dMKT->id, 'level'=>'manager',    'gaji_min'=>10000000,'gaji_max'=>15000000],
            ['kode'=>'MKT-STF','nama_jabatan'=>'Marketing Staff',    'departemen_id'=>$dMKT->id, 'level'=>'staff',      'gaji_min'=>4500000, 'gaji_max'=>7000000],
            ['kode'=>'OPS-SPV','nama_jabatan'=>'Operations Supervisor','departemen_id'=>$dOPS->id,'level'=>'supervisor','gaji_min'=>6000000, 'gaji_max'=>10000000],
            ['kode'=>'OPS-STF','nama_jabatan'=>'Operations Staff',   'departemen_id'=>$dOPS->id, 'level'=>'staff',      'gaji_min'=>4000000, 'gaji_max'=>6000000],
        ];
        foreach ($jabatanData as $j) Jabatan::create($j);

        // === SHIFT KERJA ===
        $shiftPagi = ShiftKerja::create(['nama_shift'=>'Shift Pagi',  'jam_masuk'=>'08:00:00','jam_keluar'=>'17:00:00','toleransi_terlambat'=>15]);
        $shiftSiang = ShiftKerja::create(['nama_shift'=>'Shift Siang', 'jam_masuk'=>'12:00:00','jam_keluar'=>'21:00:00','toleransi_terlambat'=>15]);
        $shiftMalam = ShiftKerja::create(['nama_shift'=>'Shift Malam', 'jam_masuk'=>'21:00:00','jam_keluar'=>'06:00:00','toleransi_terlambat'=>15]);

        // === JENIS CUTI ===
        JenisCuti::create(['nama_cuti'=>'Cuti Tahunan',     'max_hari_pertahun'=>12, 'perlu_dokumen'=>false,'potong_gaji'=>false]);
        JenisCuti::create(['nama_cuti'=>'Cuti Sakit',       'max_hari_pertahun'=>14, 'perlu_dokumen'=>true, 'potong_gaji'=>false]);
        JenisCuti::create(['nama_cuti'=>'Cuti Melahirkan',  'max_hari_pertahun'=>90, 'perlu_dokumen'=>true, 'potong_gaji'=>false]);
        JenisCuti::create(['nama_cuti'=>'Cuti Bersama',     'max_hari_pertahun'=>5,  'perlu_dokumen'=>false,'potong_gaji'=>false]);
        JenisCuti::create(['nama_cuti'=>'Cuti Tanpa Gaji',  'max_hari_pertahun'=>30, 'perlu_dokumen'=>false,'potong_gaji'=>true]);
        JenisCuti::create(['nama_cuti'=>'Izin Penting',     'max_hari_pertahun'=>3,  'perlu_dokumen'=>false,'potong_gaji'=>false]);

        // === KARYAWAN ===
        $jabIT  = Jabatan::where('kode','IT-DEV')->first();
        $jabHR  = Jabatan::where('kode','HR-STF')->first();
        $jabHRM = Jabatan::where('kode','HR-MGR')->first();
        $jabFIN = Jabatan::where('kode','FIN-ACC')->first();
        $jabMKT = Jabatan::where('kode','MKT-STF')->first();
        $jabOPS = Jabatan::where('kode','OPS-STF')->first();

        $karyawanList = [
            ['user_id'=>$hrd->id,        'nip'=>'HRS-001','nama_lengkap'=>'Siti Rahayu',     'jenis_kelamin'=>'P','tanggal_masuk'=>'2020-01-15','departemen_id'=>$dHR->id, 'jabatan_id'=>$jabHRM->id,'shift_id'=>$shiftPagi->id,'gaji_pokok'=>11000000,'tunjangan_transport'=>500000,'tunjangan_makan'=>500000,'tunjangan_jabatan'=>2000000,'status_karyawan'=>'tetap'],
            ['user_id'=>$manager->id,    'nip'=>'ITS-001','nama_lengkap'=>'Budi Santoso',     'jenis_kelamin'=>'L','tanggal_masuk'=>'2019-06-01','departemen_id'=>$dIT->id, 'jabatan_id'=>$jabIT->id,  'shift_id'=>$shiftPagi->id,'gaji_pokok'=>10000000,'tunjangan_transport'=>600000,'tunjangan_makan'=>600000,'tunjangan_jabatan'=>1500000,'status_karyawan'=>'tetap'],
            ['user_id'=>$karyawanUser->id,'nip'=>'ITS-002','nama_lengkap'=>'Ahmad Fauzi',     'jenis_kelamin'=>'L','tanggal_masuk'=>'2022-03-10','departemen_id'=>$dIT->id, 'jabatan_id'=>$jabIT->id,  'shift_id'=>$shiftPagi->id,'gaji_pokok'=>8000000, 'tunjangan_transport'=>500000,'tunjangan_makan'=>500000,'tunjangan_jabatan'=>0,'status_karyawan'=>'tetap'],
            ['user_id'=>null,            'nip'=>'FIN-001','nama_lengkap'=>'Dewi Lestari',     'jenis_kelamin'=>'P','tanggal_masuk'=>'2021-08-20','departemen_id'=>$dFIN->id,'jabatan_id'=>$jabFIN->id, 'shift_id'=>$shiftPagi->id,'gaji_pokok'=>6500000, 'tunjangan_transport'=>400000,'tunjangan_makan'=>400000,'tunjangan_jabatan'=>0,'status_karyawan'=>'tetap'],
            ['user_id'=>null,            'nip'=>'MKT-001','nama_lengkap'=>'Rudi Hermawan',    'jenis_kelamin'=>'L','tanggal_masuk'=>'2023-01-05','departemen_id'=>$dMKT->id,'jabatan_id'=>$jabMKT->id, 'shift_id'=>$shiftSiang->id,'gaji_pokok'=>5000000, 'tunjangan_transport'=>350000,'tunjangan_makan'=>350000,'tunjangan_jabatan'=>0,'status_karyawan'=>'kontrak'],
            ['user_id'=>null,            'nip'=>'OPS-001','nama_lengkap'=>'Rina Wulandari',   'jenis_kelamin'=>'P','tanggal_masuk'=>'2022-11-15','departemen_id'=>$dOPS->id,'jabatan_id'=>$jabOPS->id, 'shift_id'=>$shiftMalam->id,'gaji_pokok'=>4500000, 'tunjangan_transport'=>300000,'tunjangan_makan'=>300000,'tunjangan_jabatan'=>0,'status_karyawan'=>'kontrak'],
            ['user_id'=>null,            'nip'=>'HRS-002','nama_lengkap'=>'Agus Prasetyo',    'jenis_kelamin'=>'L','tanggal_masuk'=>'2021-05-01','departemen_id'=>$dHR->id, 'jabatan_id'=>$jabHR->id,  'shift_id'=>$shiftPagi->id,'gaji_pokok'=>5000000, 'tunjangan_transport'=>350000,'tunjangan_makan'=>350000,'tunjangan_jabatan'=>0,'status_karyawan'=>'tetap'],
            ['user_id'=>null,            'nip'=>'ITS-003','nama_lengkap'=>'Maya Sari',        'jenis_kelamin'=>'P','tanggal_masuk'=>'2023-07-10','departemen_id'=>$dIT->id, 'jabatan_id'=>$jabIT->id,  'shift_id'=>$shiftSiang->id,'gaji_pokok'=>7500000, 'tunjangan_transport'=>500000,'tunjangan_makan'=>500000,'tunjangan_jabatan'=>0,'status_karyawan'=>'probasi'],
        ];

        foreach ($karyawanList as $k) {
            Karyawan::create(array_merge($k, ['status_aktif'=>'aktif','email'=>null]));
        }

        // === ABSENSI (7 hari terakhir) ===
        $shift = ShiftKerja::first();
        $karyawanAll = Karyawan::all();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            if ($date->isWeekend()) continue;
            foreach ($karyawanAll as $k) {
                $rand = rand(1, 10);
                $status = $rand <= 7 ? 'hadir' : ($rand <= 8 ? 'terlambat' : ($rand <= 9 ? 'izin' : 'alpha'));
                $menit = $status === 'terlambat' ? rand(10, 45) : 0;
                $jamMasuk = null;
                $jamKeluar = null;
                if (in_array($status, ['hadir', 'terlambat'])) {
                    $jamMasuk = Carbon::parse($date->format('Y-m-d') . ' 08:00:00')->addMinutes($menit)->format('H:i:s');
                    $jamKeluar = '17:00:00';
                }
                Absensi::create([
                    'karyawan_id'     => $k->id,
                    'shift_id'        => $shift->id,
                    'tanggal'         => $date,
                    'jam_masuk'       => $jamMasuk,
                    'jam_keluar'      => $jamKeluar,
                    'status'          => $status,
                    'menit_terlambat' => $menit,
                    'jam_kerja'       => $jamMasuk ? 8 : 0,
                ]);
            }
        }

        // === REKRUTMEN (LOWONGAN AKTIF) ===
        $rekrutmenData = [
            ['judul_posisi'=>'Software Developer (Full Stack)','departemen_id'=>$dIT->id,'jabatan_id'=>Jabatan::where('kode','IT-DEV')->first()->id,'jumlah_dibutuhkan'=>2,'jenis_pekerjaan'=>'full_time','gaji_min'=>8000000,'gaji_max'=>14000000,'status'=>'aktif','tanggal_buka'=>now()->subDays(5)->toDateString(),'tanggal_tutup'=>now()->addDays(25)->toDateString(),'deskripsi_pekerjaan'=>"Kami mencari Software Developer berpengalaman untuk bergabung dengan tim IT UNDIRA.\n\n- Membangun dan memelihara aplikasi web berbasis Laravel & Vue.js\n- Berkolaborasi dengan tim dalam pengembangan sistem HRIS\n- Menulis kode yang bersih, efisien, dan terdokumentasi\n- Ikut serta dalam code review dan pengembangan arsitektur sistem",'persyaratan'=>"- Pendidikan minimal S1 Teknik Informatika / Ilmu Komputer\n- Pengalaman minimal 2 tahun di bidang web development\n- Menguasai PHP (Laravel), JavaScript, MySQL\n- Menguasai Git, REST API\n- Kemampuan komunikasi yang baik\n- Bersedia bekerja onsite di kampus UNDIRA Jakarta"],
            ['judul_posisi'=>'HRD Staff','departemen_id'=>$dHR->id,'jabatan_id'=>Jabatan::where('kode','HR-STF')->first()->id,'jumlah_dibutuhkan'=>1,'jenis_pekerjaan'=>'full_time','gaji_min'=>4500000,'gaji_max'=>6500000,'status'=>'aktif','tanggal_buka'=>now()->subDays(3)->toDateString(),'tanggal_tutup'=>now()->addDays(20)->toDateString(),'deskripsi_pekerjaan'=>"Bergabunglah sebagai HRD Staff di Universitas Dian Nusantara.\n\n- Mengelola administrasi kepegawaian\n- Membantu proses rekrutmen dan seleksi\n- Menangani absensi dan data karyawan\n- Membantu penyusunan laporan HR bulanan\n- Koordinasi dengan departemen terkait",'persyaratan'=>"- Pendidikan minimal S1 Manajemen / Psikologi / Hukum\n- Pengalaman 1 tahun di bidang HRD (fresh graduate dipertimbangkan)\n- Menguasai Microsoft Office\n- Teliti, komunikatif, dan mampu menjaga kerahasiaan data\n- Bersedia bekerja full time"],
            ['judul_posisi'=>'Dosen Informatika (Kontrak)','departemen_id'=>$dIT->id,'jabatan_id'=>Jabatan::where('kode','IT-MGR')->first()->id,'jumlah_dibutuhkan'=>3,'jenis_pekerjaan'=>'kontrak','gaji_min'=>5000000,'gaji_max'=>10000000,'status'=>'aktif','tanggal_buka'=>now()->subDays(7)->toDateString(),'tanggal_tutup'=>now()->addDays(14)->toDateString(),'deskripsi_pekerjaan'=>"UNDIRA membuka kesempatan bagi tenaga pengajar di bidang Informatika.\n\n- Mengampu mata kuliah bidang Informatika / Sistem Informasi\n- Membimbing mahasiswa dalam penelitian dan tugas akhir\n- Ikut serta dalam kegiatan Tri Dharma Perguruan Tinggi\n- Membantu pengembangan kurikulum program studi",'persyaratan'=>"- Pendidikan minimal S2 Teknik Informatika / Ilmu Komputer / bidang terkait\n- Memiliki NIDN (diutamakan)\n- Pengalaman mengajar minimal 1 tahun\n- Menguasai pemrograman dan metodologi penelitian\n- Berdedikasi tinggi dalam pendidikan"],
            ['judul_posisi'=>'Marketing & Admisi Officer','departemen_id'=>$dMKT->id,'jabatan_id'=>Jabatan::where('kode','MKT-STF')->first()->id,'jumlah_dibutuhkan'=>2,'jenis_pekerjaan'=>'full_time','gaji_min'=>4000000,'gaji_max'=>6000000,'status'=>'aktif','tanggal_buka'=>now()->subDays(1)->toDateString(),'tanggal_tutup'=>now()->addDays(30)->toDateString(),'deskripsi_pekerjaan'=>"Bergabunglah dengan tim Marketing UNDIRA untuk memperluas jangkauan kampus.\n\n- Menangani promosi penerimaan mahasiswa baru\n- Melakukan kunjungan ke sekolah-sekolah\n- Mengelola media sosial kampus\n- Membuat konten promosi yang menarik\n- Membantu event penerimaan mahasiswa baru",'persyaratan'=>"- Pendidikan minimal S1 semua jurusan\n- Pengalaman di bidang marketing / promosi diutamakan\n- Percaya diri, komunikatif, dan berpenampilan menarik\n- Bersedia melakukan perjalanan dinas\n- Menguasai media sosial dan desain dasar"],
        ];
        foreach ($rekrutmenData as $r) {
            Rekrutmen::create(array_merge($r, ['dibuat_oleh' => $hrd->id]));
        }

        // === PENGUMUMAN ===
        Pengumuman::create([
            'judul'        => 'Selamat Datang di HRIS',
            'konten'       => 'Sistem Informasi SDM telah berhasil diimplementasikan. Semua karyawan dapat mengakses sistem untuk absensi, pengajuan cuti, dan layanan HR lainnya.',
            'prioritas'    => 'tinggi',
            'target_role'  => 'all',
            'author_id'    => $admin->id,
            'tanggal_mulai'=> now()->toDateString(),
            'is_active'    => true,
        ]);
        Pengumuman::create([
            'judul'        => 'Reminder: Pengajuan Cuti Online',
            'konten'       => 'Mulai bulan ini, semua pengajuan cuti wajib melalui sistem HRIS. Tidak ada pengajuan manual melalui form fisik.',
            'prioritas'    => 'normal',
            'target_role'  => 'all',
            'author_id'    => $hrd->id,
            'tanggal_mulai'=> now()->toDateString(),
            'is_active'    => true,
        ]);
        Pengumuman::create([
            'judul'        => 'Jadwal Evaluasi KPI Q2 2025',
            'konten'       => 'Evaluasi KPI triwulan 2 akan dilaksanakan minggu depan. Pastikan semua target sudah diinput ke sistem.',
            'prioritas'    => 'urgent',
            'target_role'  => 'manager',
            'author_id'    => $admin->id,
            'tanggal_mulai'=> now()->toDateString(),
            'is_active'    => true,
        ]);
    }
}
