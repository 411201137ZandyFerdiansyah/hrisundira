<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\CutiController;
use App\Http\Controllers\IzinController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\KpiController;
use App\Http\Controllers\KpiTemplateController;
use App\Http\Controllers\KpiKaryawanController;
use App\Http\Controllers\RekrutmenController;
use App\Http\Controllers\ReimbursementController;
use App\Http\Controllers\DepartemenController;
use App\Http\Controllers\DirektoratController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PelamarController;
use App\Http\Controllers\JadwalKaryawanController;
use App\Http\Controllers\LemburController;
use App\Http\Controllers\CutiIzinController;
use App\Http\Controllers\JadwalShiftController;
use App\Http\Controllers\PengaturanAbsensiController;

// Public Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Public: Apply (register + submit lamaran)
Route::get('/lamar/{rekrutmen}', [PelamarController::class, 'apply'])->name('pelamar.apply');
Route::post('/lamar/{rekrutmen}', [PelamarController::class, 'submitApply'])->name('pelamar.submit');

// Pelamar Auth
Route::get('/pelamar/login', [PelamarController::class, 'showLogin'])->name('pelamar.login');
Route::post('/pelamar/login', [PelamarController::class, 'login'])->name('pelamar.login.post');
Route::match(['get','post'], '/pelamar/logout', [PelamarController::class, 'logout'])->name('pelamar.logout');

// Pelamar Dashboard (auth)
Route::middleware('auth')->group(function () {
    Route::get('/pelamar/dashboard', [PelamarController::class, 'dashboard'])->name('pelamar.dashboard');
    Route::get('/pelamar/lamaran/{pelamar}', [PelamarController::class, 'detail'])->name('pelamar.detail');
    Route::post('/pelamar/lamaran/{pelamar}/konfirmasi-test', [PelamarController::class, 'konfirmasiTest'])->name('pelamar.konfirmasi-test');
    Route::post('/pelamar/lamaran/{pelamar}/kirim-jawaban', [PelamarController::class, 'kirimJawabanSoal'])->name('pelamar.kirim-jawaban');
    Route::post('/pelamar/lamaran/{pelamar}/konfirmasi-wawancara', [PelamarController::class, 'konfirmasiWawancara'])->name('pelamar.konfirmasi-wawancara');
    Route::post('/pelamar/lamaran/{pelamar}/upload-offering', [PelamarController::class, 'uploadOffering'])->name('pelamar.upload-offering');
});
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Karyawan - HRD & Superadmin full access, Manager read, Karyawan self
    Route::get('/karyawan/idcard', [KaryawanController::class, 'idcard'])->name('karyawan.idcard');
    Route::get('/karyawan/idcard/pdf', [KaryawanController::class, 'idcardPdf'])->name('karyawan.idcard.pdf');
    Route::get('/karyawan/idcard/{id}/pdf', [KaryawanController::class, 'idcardSinglePdf'])->name('karyawan.idcard.single.pdf');
    Route::get('/karyawan/idcard/css-pdf', [KaryawanController::class, 'idcardCssPdf'])->name('karyawan.idcard.css-pdf');
    Route::resource('karyawan', KaryawanController::class);
    Route::post('/karyawan/{karyawan}/create-akun', [KaryawanController::class, 'createAkun'])->name('karyawan.create-akun');
    Route::post('/karyawan/{karyawan}/reset-password', [KaryawanController::class, 'resetPassword'])->name('karyawan.reset-password');
    Route::get('/api/jabatan-by-dept', [KaryawanController::class, 'getJabatanByDept'])->name('jabatan.by.dept');
    Route::post('/karyawan/import', [KaryawanController::class, 'import'])->name('karyawan.import');
    Route::get('/karyawan/import/template', [KaryawanController::class, 'downloadTemplate'])->name('karyawan.import.template');
    Route::post('/karyawan/bulk-delete', [KaryawanController::class, 'bulkDelete'])->name('karyawan.bulk-delete');

    // Absensi
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::get('/absensi/karyawan', [AbsensiController::class, 'karyawanDashboard'])->name('absensi.karyawan');
    Route::get('/absensi/create', [AbsensiController::class, 'create'])->name('absensi.create');
    Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::post('/absensi/checkin', [AbsensiController::class, 'checkIn'])->name('absensi.checkin');
    Route::post('/absensi/checkout', [AbsensiController::class, 'checkOut'])->name('absensi.checkout');
    Route::get('/absensi/rekap', [AbsensiController::class, 'rekap'])->name('absensi.rekap');
    Route::get('/absensi/timesheet/download', [AbsensiController::class, 'downloadTimesheet'])->name('absensi.timesheet.download');
    Route::get('/absensi/template/download', [AbsensiController::class, 'downloadTemplate'])->name('absensi.template.download');
    Route::post('/absensi/import', [AbsensiController::class, 'importCsv'])->name('absensi.import');
    Route::delete('/absensi/{absensi}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');

    // Jadwal Karyawan
    Route::get('/jadwal', [JadwalKaryawanController::class, 'index'])->name('jadwal.index');
    Route::get('/jadwal/saya', [JadwalKaryawanController::class, 'saya'])->name('jadwal.saya');
    Route::get('/jadwal/get', [JadwalKaryawanController::class, 'getByKaryawanBulan'])->name('jadwal.get');
    Route::get('/jadwal/month', [JadwalKaryawanController::class, 'getByBulan'])->name('jadwal.month');
    Route::post('/jadwal/store', [JadwalKaryawanController::class, 'store'])->name('jadwal.store');
    Route::delete('/jadwal/destroy', [JadwalKaryawanController::class, 'destroy'])->name('jadwal.destroy');

    // Cuti
    Route::resource('cuti', CutiController::class)->except(['edit', 'update']);
    Route::post('/cuti/{cuti}/approve-atasan', [CutiController::class, 'approveAtasan'])->name('cuti.approve-atasan');
    Route::post('/cuti/{cuti}/reject-atasan', [CutiController::class, 'rejectAtasan'])->name('cuti.reject-atasan');
    Route::post('/cuti/{cuti}/approve-hrd', [CutiController::class, 'approveHrd'])->name('cuti.approve-hrd');
    Route::post('/cuti/{cuti}/reject-hrd', [CutiController::class, 'rejectHrd'])->name('cuti.reject-hrd');
    Route::post('/cuti/{cuti}/batalkan', [CutiController::class, 'batalkan'])->name('cuti.batalkan');

    // Izin
    Route::resource('izin', IzinController::class)->except(['edit', 'update']);
    Route::post('/izin/{izin}/approve-atasan', [IzinController::class, 'approveAtasan'])->name('izin.approve-atasan');
    Route::post('/izin/{izin}/reject-atasan', [IzinController::class, 'rejectAtasan'])->name('izin.reject-atasan');
    Route::post('/izin/{izin}/approve-hrd', [IzinController::class, 'approveHrd'])->name('izin.approve-hrd');
    Route::post('/izin/{izin}/reject-hrd', [IzinController::class, 'rejectHrd'])->name('izin.reject-hrd');
    Route::post('/izin/{izin}/batalkan', [IzinController::class, 'batalkan'])->name('izin.batalkan');

    // Cuti & Izin Gabungan (satu halaman untuk approval atasan)
    Route::get('/cuti-izin', [CutiIzinController::class, 'index'])->name('cuti-izin.index');
    Route::post('/cuti-izin/import', [CutiIzinController::class, 'import'])->name('cuti-izin.import');
    Route::get('/cuti-izin/template', [CutiIzinController::class, 'downloadTemplate'])->name('cuti-izin.template');

    // Payroll
    Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
    Route::post('/payroll/preview', [PayrollController::class, 'preview'])->name('payroll.preview');
    Route::post('/payroll/generate', [PayrollController::class, 'generate'])->name('payroll.generate');
    Route::post('/payroll/bulk-approve', [PayrollController::class, 'bulkApprove'])->name('payroll.bulk-approve');
    Route::get('/payroll/{payroll}', [PayrollController::class, 'show'])->name('payroll.show');
    Route::get('/payroll/{payroll}/edit', [PayrollController::class, 'edit'])->name('payroll.edit');
    Route::put('/payroll/{payroll}', [PayrollController::class, 'update'])->name('payroll.update');
    Route::post('/payroll/{payroll}/approve', [PayrollController::class, 'approve'])->name('payroll.approve');
    Route::post('/payroll/{payroll}/bayar', [PayrollController::class, 'bayar'])->name('payroll.bayar');
    Route::delete('/payroll/{payroll}', [PayrollController::class, 'destroy'])->name('payroll.destroy');

    // KPI Template (HRD only)
    Route::middleware('role:superadmin,hrd')->group(function () {
        Route::resource('kpi/template', KpiTemplateController::class)->names('kpi.template')->only(['index', 'create', 'store', 'show', 'destroy']);
        Route::post('/kpi/template/{template}/toggle', [KpiTemplateController::class, 'toggleActive'])->name('kpi.template.toggle');
    });

    // KPI Karyawan (semua role)
    Route::resource('kpi/karyawan', KpiKaryawanController::class)->names('kpi.karyawan')->parameters(['karyawan' => 'kpiKaryawan'])->only(['index', 'create', 'store', 'show', 'edit', 'update']);
    Route::post('/kpi/karyawan/{kpiKaryawan}/submit', [KpiKaryawanController::class, 'submit'])->name('kpi.karyawan.submit');
    Route::get('/kpi/karyawan/{kpiKaryawan}/nilai', [KpiKaryawanController::class, 'nilai'])->name('kpi.karyawan.nilai');
    Route::post('/kpi/karyawan/{kpiKaryawan}/simpan-nilai', [KpiKaryawanController::class, 'simpanNilai'])->name('kpi.karyawan.simpan-nilai');

    // KPI lama (untuk backward compat)
    Route::resource('kpi', KpiController::class);

    // Rekrutmen
    Route::resource('rekrutmen', RekrutmenController::class)->parameters(['rekrutmen' => 'rekrutmen']);
    Route::post('/rekrutmen/{rekrutmen}/pelamar', [RekrutmenController::class, 'storePelamar'])->name('rekrutmen.pelamar.store');
    Route::patch('/pelamar/{pelamar}', [RekrutmenController::class, 'updatePelamar'])->name('pelamar.update');
    Route::post('/pelamar/{pelamar}/hasil-test', [RekrutmenController::class, 'updateHasilTest'])->name('pelamar.hasil-test');
    Route::delete('/pelamar/{pelamar}', [RekrutmenController::class, 'destroyPelamar'])->name('pelamar.destroy');
    Route::post('/pelamar/{pelamar}/upload-sk', [RekrutmenController::class, 'uploadSk'])->name('pelamar.upload-sk');
    Route::post('/pelamar/{pelamar}/kirim-link-soal', [RekrutmenController::class, 'kirimLinkSoal'])->name('pelamar.kirim-link-soal');

    // Reimbursement
    Route::resource('reimbursement', ReimbursementController::class)->except(['edit', 'update']);
    Route::post('/reimbursement/{reimbursement}/approve', [ReimbursementController::class, 'approve'])->name('reimbursement.approve');
    Route::post('/reimbursement/{reimbursement}/reject', [ReimbursementController::class, 'reject'])->name('reimbursement.reject');
    Route::post('/reimbursement/{reimbursement}/bayar', [ReimbursementController::class, 'bayar'])->name('reimbursement.bayar');
    Route::post('/reimbursement/import', [ReimbursementController::class, 'import'])->name('reimbursement.import');
    Route::get('/reimbursement/template', [ReimbursementController::class, 'downloadTemplate'])->name('reimbursement.template');

    // Jadwal Shift Bulanan
    Route::get('/jadwal-shift', [JadwalShiftController::class, 'index'])->name('jadwal-shift.index');
    Route::post('/jadwal-shift/update', [JadwalShiftController::class, 'updateShift'])->name('jadwal-shift.update');
    Route::post('/jadwal-shift/copy-previous', [JadwalShiftController::class, 'copyFromPreviousMonth'])->name('jadwal-shift.copy-previous');
    Route::post('/jadwal-shift/generate', [JadwalShiftController::class, 'generateSchedule'])->name('jadwal-shift.generate');
    Route::post('/jadwal-shift/bulk-update', [JadwalShiftController::class, 'bulkUpdate'])->name('jadwal-shift.bulk-update');
    Route::post('/reimbursement/{reimbursement}/batalkan', [ReimbursementController::class, 'batalkan'])->name('reimbursement.batalkan');

    // Lembur template download - accessible to all authenticated users (must be before lembur middleware group)
    Route::get('/lembur/template', [LemburController::class, 'downloadTemplate'])->name('lembur.template');

    // Lembur - Dosen Tetap cannot access
    Route::middleware(['check.dosen.lembur'])->group(function () {
        Route::resource('lembur', LemburController::class);
        Route::post('/lembur/{lembur}/approve-atasan', [LemburController::class, 'approveAtasan'])->name('lembur.approve-atasan');
        Route::post('/lembur/{lembur}/reject-atasan', [LemburController::class, 'rejectAtasan'])->name('lembur.reject-atasan');
        Route::post('/lembur/{lembur}/approve-hrd', [LemburController::class, 'approveHrd'])->name('lembur.approve-hrd');
        Route::post('/lembur/{lembur}/reject-hrd', [LemburController::class, 'rejectHrd'])->name('lembur.reject-hrd');
        Route::post('/lembur/{lembur}/batalkan', [LemburController::class, 'batalkan'])->name('lembur.batalkan');
        Route::get('/lembur/{lembur}/absensi', [LemburController::class, 'showAbsensi'])->name('lembur.absensi');
        Route::post('/lembur/{lembur}/checkin', [LemburController::class, 'checkIn'])->name('lembur.checkin');
        Route::post('/lembur/{lembur}/checkout', [LemburController::class, 'checkOut'])->name('lembur.checkout');
        Route::post('/lembur/import', [LemburController::class, 'import'])->name('lembur.import');
        Route::get('/lembur/export', [LemburController::class, 'export'])->name('lembur.export');
    });

    // Master Data - Admin/HRD only
    Route::middleware('role:superadmin,hrd')->group(function () {
        // Direktorat
        Route::get('/master/direktorat', [DirektoratController::class, 'index'])->name('master.direktorat');
        Route::get('/master/direktorat/create', [DirektoratController::class, 'create'])->name('master.direktorat.create');
        Route::post('/master/direktorat', [DirektoratController::class, 'store'])->name('master.direktorat.store');
        Route::get('/master/direktorat/{direktorat}/edit', [DirektoratController::class, 'edit'])->name('master.direktorat.edit');
        Route::put('/master/direktorat/{direktorat}', [DirektoratController::class, 'update'])->name('master.direktorat.update');
        Route::delete('/master/direktorat/{direktorat}', [DirektoratController::class, 'destroy'])->name('master.direktorat.destroy');
        Route::patch('/master/direktorat/{direktorat}/toggle-active', [DirektoratController::class, 'toggleActive'])->name('master.direktorat.toggle-active');

        // Departemen
        Route::get('/master/departemen', [DepartemenController::class, 'index'])->name('master.departemen');
        Route::post('/master/departemen', [DepartemenController::class, 'store'])->name('master.departemen.store');
        Route::put('/master/departemen/{departemen}', [DepartemenController::class, 'update'])->name('master.departemen.update');
        Route::delete('/master/departemen/{departemen}', [DepartemenController::class, 'destroy'])->name('master.departemen.destroy');

        Route::get('/master/jabatan', [DepartemenController::class, 'jabatan'])->name('master.jabatan');
        Route::post('/master/jabatan', [DepartemenController::class, 'storeJabatan'])->name('master.jabatan.store');
        Route::put('/master/jabatan/{jabatan}', [DepartemenController::class, 'updateJabatan'])->name('master.jabatan.update');
        Route::delete('/master/jabatan/{jabatan}', [DepartemenController::class, 'destroyJabatan'])->name('master.jabatan.destroy');
        Route::get('/master/jabatan/generate-default', [DepartemenController::class, 'generateDefaultJabatan'])->name('master.jabatan.generate-default');

        Route::get('/master/shift', [DepartemenController::class, 'shift'])->name('master.shift');
        Route::post('/master/shift', [DepartemenController::class, 'storeShift'])->name('master.shift.store');
        Route::put('/master/shift/{shift}', [DepartemenController::class, 'updateShift'])->name('master.shift.update');
        Route::delete('/master/shift/{shift}', [DepartemenController::class, 'destroyShift'])->name('master.shift.destroy');

        // Pengaturan Absensi
        Route::get('/pengaturan-absensi', [PengaturanAbsensiController::class, 'index'])->name('pengaturan-absensi.index');
        Route::put('/pengaturan-absensi', [PengaturanAbsensiController::class, 'update'])->name('pengaturan-absensi.update');

        Route::get('/master/jenis-cuti', [DepartemenController::class, 'jenisCuti'])->name('master.jenis-cuti');
        Route::post('/master/jenis-cuti', [DepartemenController::class, 'storeJenisCuti'])->name('master.jenis-cuti.store');
        Route::put('/master/jenis-cuti/{jenisCuti}', [DepartemenController::class, 'updateJenisCuti'])->name('master.jenis-cuti.update');

        Route::get('/master/pengguna', [DepartemenController::class, 'pengguna'])->name('master.pengguna');
        Route::put('/master/pengguna/{user}', [DepartemenController::class, 'updatePengguna'])->name('master.pengguna.update');

        // Landing Page Settings
        Route::get('/master/landing-settings', [\App\Http\Controllers\LandingPageSettingController::class, 'index'])->name('landing-settings.index');
        Route::put('/master/landing-settings', [\App\Http\Controllers\LandingPageSettingController::class, 'update'])->name('landing-settings.update');
        Route::get('/master/landing-settings/destroy-logo', [\App\Http\Controllers\LandingPageSettingController::class, 'destroyLogo'])->name('landing-settings.destroy-logo');
        Route::get('/master/landing-settings/destroy-favicon', [\App\Http\Controllers\LandingPageSettingController::class, 'destroyFavicon'])->name('landing-settings.destroy-favicon');
        Route::get('/master/landing-settings/destroy-hero', [\App\Http\Controllers\LandingPageSettingController::class, 'destroyHeroImage'])->name('landing-settings.destroy-hero');
    });
});
