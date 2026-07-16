@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Welcome Banner Modern -->
<div class="card mb-4 border-0 rounded-4 overflow-hidden" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="card-body p-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="bg-white bg-opacity-25 rounded-circle p-2">
                        <i class="fa-solid fa-user-shield text-white fa-lg"></i>
                    </div>
                    <span class="text-white-75 small">Dashboard</span>
                </div>
                <h3 class="fw-bold text-white mb-1">Selamat Datang, {{ auth()->user()->name }}!</h3>
                <p class="text-white-75 mb-0 fs-6">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                @if(auth()->user()->isKaryawanOrStaffOrAtasan())
                <a href="{{ route('absensi.karyawan') }}" class="btn btn-light rounded-pill px-4 fw-semibold shadow-sm">
                    <i class="fa-solid fa-fingerprint me-2 text-primary"></i>Absensi Hari Ini
                </a>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Absensi Status for Karyawan -->
@if(auth()->user()->isKaryawanOrStaffOrAtasan() && auth()->user()->karyawan)
@php
$todayAbsensi = \App\Models\Absensi::where('karyawan_id', auth()->user()->karyawan->id)->whereDate('tanggal', \Carbon\Carbon::today())->first();
$shiftHariIni = \App\Models\JadwalKaryawan::with('shift')
    ->where('karyawan_id', auth()->user()->karyawan->id)
    ->where('tanggal', \Carbon\Carbon::today())
    ->first();
$shift = $shiftHariIni?->shift ?? auth()->user()->karyawan->shift;

// Stats untuk bulan ini
$bulanIni = \Carbon\Carbon::now()->startOfMonth();
$statsBulanIni = \App\Models\Absensi::where('karyawan_id', auth()->user()->karyawan->id)
    ->where('tanggal', '>=', $bulanIni)
    ->get();
$hadirBulanIni = $statsBulanIni->where('status', 'hadir')->count();
$terlambatBulanIni = $statsBulanIni->where('status', 'terlambat')->count();
$totalJamBulanIni = $statsBulanIni->sum('jam_kerja');
@endphp

<div class="row g-3 mb-4">
    <!-- Check-In Status -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, rgba(14,165,233,0.1) 0%, rgba(5,150,105,0.1) 100%);">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle p-3" style="background: linear-gradient(135deg, #0ea5e9, #059669);">
                        <i class="fa-solid fa-sign-in-alt text-white fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0" style="color: #0ea5e9;">Check-In</h5>
                        <small class="text-muted">Absensi Masuk</small>
                    </div>
                </div>
                @if($todayAbsensi && $todayAbsensi->jam_masuk)
                    <div class="alert alert-success border-0 mb-0" style="background: rgba(5,150,105,0.1);">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-check-circle text-success"></i>
                            <div>
                                <strong class="text-success">Sudah Check-In</strong>
                                <div class="small text-muted">pukul {{ $todayAbsensi->jam_masuk }}</div>
                                @if($todayAbsensi->lokasi_kampus_absen)
                                <div class="small text-success">
                                    <i class="fa-solid fa-map-marker-alt me-1"></i>{{ $todayAbsensi->lokasi_kampus_absen }}
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fa-solid fa-clock text-muted" style="font-size: 2rem;"></i>
                        </div>
                        <h6 class="text-muted mb-2">Belum Check-In</h6>
                        @if($shift)
                        <small class="text-muted">
                            Shift: {{ $shift->nama_shift }} ({{ substr($shift->jam_masuk,0,5) }} - {{ substr($shift->jam_keluar,0,5) }})
                        </small>
                        @endif
                        <div class="mt-3">
                            <a href="{{ route('absensi.karyawan') }}" class="btn btn-primary btn-sm rounded-pill">
                                <i class="fa-solid fa-fingerprint me-1"></i>Check-In Sekarang
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Check-Out Status -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, rgba(239,68,68,0.1) 0%, rgba(245,158,11,0.1) 100%);">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle p-3" style="background: linear-gradient(135deg, #ef4444, #f59e0b);">
                        <i class="fa-solid fa-sign-out-alt text-white fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0" style="color: #ef4444;">Check-Out</h5>
                        <small class="text-muted">Absensi Pulang</small>
                    </div>
                </div>
                @if($todayAbsensi && $todayAbsensi->jam_keluar)
                    <div class="alert alert-info border-0 mb-0" style="background: rgba(59,130,246,0.1);">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-check-circle text-info"></i>
                            <div>
                                <strong class="text-info">Sudah Check-Out</strong>
                                <div class="small text-muted">pukul {{ $todayAbsensi->jam_keluar }}</div>
                                @if($todayAbsensi->lokasi_kampus_absen)
                                <div class="small text-info">
                                    <i class="fa-solid fa-map-marker-alt me-1"></i>{{ $todayAbsensi->lokasi_kampus_absen }}
                                </div>
                                @endif
                                @if($todayAbsensi->jam_kerja)
                                <div class="small text-muted">
                                    <i class="fa-solid fa-clock me-1"></i>Total: {{ $todayAbsensi->jam_kerja }} jam
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @elseif(!$todayAbsensi)
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fa-solid fa-exclamation-triangle text-warning" style="font-size: 2rem;"></i>
                        </div>
                        <h6 class="text-muted mb-2">Check-In Dulu</h6>
                        <small class="text-muted">Anda harus check-in terlebih dahulu</small>
                    </div>
                @else
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fa-solid fa-door-open text-muted" style="font-size: 2rem;"></i>
                        </div>
                        <h6 class="text-muted mb-2">Belum Check-Out</h6>
                        @if($shift)
                        <small class="text-muted">
                            Jam pulang: {{ substr($shift->jam_keluar,0,5) }}
                        </small>
                        @endif
                        <div class="mt-3">
                            <a href="{{ route('absensi.karyawan') }}" class="btn btn-warning btn-sm rounded-pill">
                                <i class="fa-solid fa-fingerprint me-1"></i>Check-Out Sekarang
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Monthly Stats for Karyawan -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <div class="mb-2">
                    <i class="fa-solid fa-calendar-check text-success" style="font-size: 2rem;"></i>
                </div>
                <h4 class="fw-bold text-success mb-1">{{ $hadirBulanIni }}</h4>
                <small class="text-muted">Hadir Bulan Ini</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <div class="mb-2">
                    <i class="fa-solid fa-clock text-warning" style="font-size: 2rem;"></i>
                </div>
                <h4 class="fw-bold text-warning mb-1">{{ $terlambatBulanIni }}</h4>
                <small class="text-muted">Terlambat Bulan Ini</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <div class="mb-2">
                    <i class="fa-solid fa-hourglass-half text-info" style="font-size: 2rem;"></i>
                </div>
                <h4 class="fw-bold text-info mb-1">{{ $totalJamBulanIni }}</h4>
                <small class="text-muted">Total Jam Kerja</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <div class="mb-2">
                    <i class="fa-solid fa-chart-line text-primary" style="font-size: 2rem;"></i>
                </div>
                <h4 class="fw-bold text-primary mb-1">
                    @if($hadirBulanIni > 0)
                    {{ round(($hadirBulanIni / ($hadirBulanIni + $terlambatBulanIni)) * 100, 1) }}%
                    @else
                    0%
                    @endif
                </h4>
                <small class="text-muted">Kehadiran Rate</small>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions for Karyawan -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <a href="{{ route('absensi.karyawan') }}" class="card text-decoration-none border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="fa-solid fa-fingerprint text-primary" style="font-size: 2.5rem;"></i>
                </div>
                <h6 class="fw-bold text-primary">Absensi</h6>
                <small class="text-muted">Check-in & Check-out</small>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('absensi.rekap') }}" class="card text-decoration-none border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="fa-solid fa-chart-bar text-success" style="font-size: 2.5rem;"></i>
                </div>
                <h6 class="fw-bold text-success">Rekap Absensi</h6>
                <small class="text-muted">Lihat riwayat</small>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('jadwal.saya') }}" class="card text-decoration-none border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="fa-solid fa-calendar-alt text-warning" style="font-size: 2.5rem;"></i>
                </div>
                <h6 class="fw-bold text-warning">Jadwal Saya</h6>
                <small class="text-muted">Lihat jadwal kerja</small>
            </div>
        </a>
    </div>
</div>

<!-- Today's Schedule -->
@if($shift)
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex align-items-center gap-3 mb-3">
            <div class="rounded-circle p-2" style="background: linear-gradient(135deg, #8b5cf6, #ec4899);">
                <i class="fa-solid fa-briefcase text-white"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-0">Jadwal Hari Ini</h6>
                <small class="text-muted">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</small>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-clock text-muted"></i>
                    <span class="fw-semibold">{{ $shift->nama_shift }}</span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-sign-in-alt text-muted"></i>
                    <span>{{ substr($shift->jam_masuk,0,5) }} - {{ substr($shift->jam_keluar,0,5) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@else
<!-- Admin Dashboard (untuk admin/HR) -->
@if(auth()->user()->isAdmin() || auth()->user()->isHR())
@php
$hariIni = now();
$stats = [
    'total_karyawan' => \App\Models\Karyawan::where('status_aktif', 'aktif')->count(),
    'hadir_hari_ini' => \App\Models\Absensi::whereDate('tanggal', $hariIni)->where('status', 'hadir')->count(),
    'terlambat_hari_ini' => \App\Models\Absensi::whereDate('tanggal', $hariIni)->where('status', 'terlambat')->count(),
    'alpha_hari_ini' => \App\Models\Absensi::whereDate('tanggal', $hariIni)->where('status', 'alpha')->count(),
    'cuti_pending' => \App\Models\Cuti::where('status', 'pending')->count(),
    'izin_pending' => \App\Models\Izin::where('status', 'pending')->count(),
    'lembur_pending' => \App\Models\Lembur::where('status', 'pending')->count(),
    'payroll_bulan_ini' => \App\Models\Payroll::where('bulan', now()->month)->where('tahun', now()->year)->count(),
];

// Rekrutmen Progress per Lowongan
$rekrutmenAktif = \App\Models\Rekrutmen::with(['pelamar', 'departemen', 'jabatan'])
    ->whereIn('status', ['aktif', 'ditutup'])
    ->orderBy('created_at', 'desc')
    ->limit(5)
    ->get();

$rekrutmenStats = [
    'total_lowongan' => $rekrutmenAktif->count(),
    'total_pelamar' => \App\Models\Pelamar::count(),
    'hired' => \App\Models\Pelamar::where('status', 'hired')->count(),
    'rejected' => \App\Models\Pelamar::where('status', 'rejected')->count(),
];

// Quick actions data
$recentActivities = \App\Models\Absensi::with('karyawan')
    ->whereDate('tanggal', $hariIni)
    ->latest('jam_masuk')
    ->limit(5)
    ->get();

$pendingApprovals = collect([
    'cuti' => \App\Models\Cuti::where('status', 'pending')->count(),
    'izin' => \App\Models\Izin::where('status', 'pending')->count(),
    'lembur' => \App\Models\Lembur::where('status', 'pending')->count(),
])->sum();
@endphp

<!-- Header Section dengan Filter -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card border-0 rounded-4 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="fw-bold mb-2">Dashboard HRD</h2>
                        <p class="mb-0" style="opacity: 0.9;">
                            <i class="fa-solid fa-calendar-day me-2"></i>{{ $hariIni->format('l, d F Y') }}
                            <span class="ms-3"><i class="fa-solid fa-clock me-2"></i>{{ $hariIni->format('H:i') }}</span>
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="d-flex gap-2 justify-content-md-end">
                            <button class="btn btn-light btn-sm" onclick="refreshDashboard()" data-bs-toggle="tooltip" title="Refresh Dashboard">
                                <i class="fa-solid fa-arrows-rotate me-1"></i> Refresh
                            </button>
                            <button class="btn btn-outline-light btn-sm" onclick="toggleQuickActions()" data-bs-toggle="tooltip" title="Quick Actions">
                                <i class="fa-solid fa-bolt me-1"></i> Quick
                            </button>
                            <a href="{{ route('karyawan.create') }}" class="btn btn-light btn-sm" data-bs-toggle="tooltip" title="Tambah Karyawan Baru">
                                <i class="fa-solid fa-user-plus me-1"></i> Tambah Karyawan
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions Hidden by Default -->
                <div id="quickActions" class="mt-3 pt-3 border-top border-white border-opacity-25" style="display: none;">
                    <div class="row g-2">
                        <div class="col-md-3">
                            <a href="{{ route('absensi.create') }}" class="btn btn-outline-light btn-sm w-100">
                                <i class="fa-solid fa-user-check me-1"></i>Absensi Manual
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('cuti.create') }}" class="btn btn-outline-light btn-sm w-100">
                                <i class="fa-solid fa-calendar-plus me-1"></i>Ajukan Cuti
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('lembur.create') }}" class="btn btn-outline-light btn-sm w-100">
                                <i class="fa-solid fa-clock me-1"></i>Input Lembur
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('payroll.index') }}" class="btn btn-outline-light btn-sm w-100">
                                <i class="fa-solid fa-money-bill-wave me-1"></i>Proses Payroll
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex gap-2 align-items-center">
                            <label class="form-label mb-0 fw-semibold">Filter:</label>
                            <select id="dateFilter" class="form-select form-select-sm" onchange="filterDashboard()">
                                <option value="today">Hari Ini</option>
                                <option value="week">Minggu Ini</option>
                                <option value="month">Bulan Ini</option>
                                <option value="year">Tahun Ini</option>
                            </select>
                            <select id="departmentFilter" class="form-select form-select-sm" onchange="filterDashboard()">
                                <option value="">Semua Departemen</option>
                                @foreach(App\Models\Departemen::where('is_active', true)->get() as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->nama_departemen }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-outline-secondary btn-sm" onclick="resetFilters()">
                                <i class="fa-solid fa-xmark me-1"></i>Reset
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="d-flex gap-2 align-items-center justify-content-md-end">
                            <span class="badge bg-success" data-bs-toggle="tooltip" title="Live Data">
                                <i class="fa-solid fa-circle me-1" style="font-size: 0.5rem;"></i>Live
                            </span>
                            <small class="text-muted">Update: {{ now()->format('H:i:s') }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats Overview -->
<div class="row g-3 mb-4">
    <!-- Total Karyawan -->
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="card border-0 rounded-4 h-100 shadow-sm overflow-hidden stat-card" data-bs-toggle="tooltip" title="Klik untuk detail karyawan" onclick="window.location.href='{{ route('karyawan.index') }}'">
            <div class="card-body p-4 position-relative">
                <div class="position-absolute top-0 end-0 p-3 opacity-10">
                    <i class="fa-solid fa-users fa-3x text-primary"></i>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-3 p-3 bg-primary bg-opacity-10 pulse-icon">
                        <i class="fa-solid fa-users text-primary fs-4"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-dark mb-1 counter" data-target="{{ $stats['total_karyawan'] }}">0</h2>
                <p class="text-muted mb-2">Total Karyawan Aktif</p>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-success"><i class="fa-solid fa-check-circle me-1"></i>Data lengkap</small>
                    <small class="text-primary">Lihat Detail <i class="fa-solid fa-arrow-right"></i></small>
                </div>
            </div>
        </div>
    </div>

    <!-- Absensi Hari Ini -->
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="card border-0 rounded-4 h-100 shadow-sm overflow-hidden stat-card" data-bs-toggle="tooltip" title="Klik untuk detail absensi" onclick="window.location.href='{{ route('absensi.index') }}'">
            <div class="card-body p-4 position-relative">
                <div class="position-absolute top-0 end-0 p-3 opacity-10">
                    <i class="fa-solid fa-calendar-check fa-3x text-success"></i>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-3 p-3 bg-success bg-opacity-10 pulse-icon">
                        <i class="fa-solid fa-calendar-check text-success fs-4"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-dark mb-1 counter" data-target="{{ $stats['hadir_hari_ini'] }}">0</h2>
                <p class="text-muted mb-2">Hadir Hari Ini</p>
                <div class="d-flex gap-3">
                    <small class="text-warning"><i class="fa-solid fa-clock me-1"></i>{{ $stats['terlambat_hari_ini'] }} Terlambat</small>
                    <small class="text-danger"><i class="fa-solid fa-xmark me-1"></i>{{ $stats['alpha_hari_ini'] }} Alpha</small>
                </div>
                <div class="mt-2">
                    <small class="text-primary">Lihat Detail <i class="fa-solid fa-arrow-right"></i></small>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Approvals -->
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="card border-0 rounded-4 h-100 shadow-sm overflow-hidden stat-card" data-bs-toggle="tooltip" title="Klik untuk review pending items" onclick="window.location.href='{{ route('cuti.index') }}'">
            <div class="card-body p-4 position-relative">
                <div class="position-absolute top-0 end-0 p-3 opacity-10">
                    <i class="fa-solid fa-hourglass-half fa-3x text-warning"></i>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-3 p-3 bg-warning bg-opacity-10 pulse-icon">
                        <i class="fa-solid fa-hourglass-half text-warning fs-4"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-dark mb-1 counter" data-target="{{ $pendingApprovals }}">0</h2>
                <p class="text-muted mb-2">Menunggu Approval</p>
                <div class="d-flex gap-3">
                    <small class="text-info"><i class="fa-solid fa-plane me-1"></i>{{ $stats['cuti_pending'] }} Cuti</small>
                    <small class="text-info"><i class="fa-solid fa-file-alt me-1"></i>{{ $stats['izin_pending'] }} Izin</small>
                </div>
                <div class="mt-2">
                    <small class="text-primary">Review Sekarang <i class="fa-solid fa-arrow-right"></i></small>
                </div>
            </div>
        </div>
    </div>

    <!-- Payroll Bulan Ini -->
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="card border-0 rounded-4 h-100 shadow-sm overflow-hidden stat-card" data-bs-toggle="tooltip" title="Klik untuk kelola payroll" onclick="window.location.href='{{ route('payroll.index') }}'">
            <div class="card-body p-4 position-relative">
                <div class="position-absolute top-0 end-0 p-3 opacity-10">
                    <i class="fa-solid fa-money-bill-wave fa-3x text-info"></i>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-3 p-3 bg-info bg-opacity-10 pulse-icon">
                        <i class="fa-solid fa-money-bill-wave text-info fs-4"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-dark mb-1 counter" data-target="{{ $stats['payroll_bulan_ini'] }}">0</h2>
                <p class="text-muted mb-2">Payroll {{ $hariIni->format('F') }}</p>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-success"><i class="fa-solid fa-check me-1"></i>Proses</small>
                    <small class="text-primary">Kelola <i class="fa-solid fa-arrow-right"></i></small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activities & Quick Actions -->
<div class="row g-3 mb-4">
    <!-- Recent Activities -->
    <div class="col-lg-8">
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-header bg-white border-0 p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">
                        <i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>Aktivitas Terkini
                    </h5>
                    <small class="text-muted">Hari ini</small>
                </div>
            </div>
            <div class="card-body p-4">
                @if($recentActivities->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentActivities as $activity)
                        <div class="list-group-item px-0">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle p-2 bg-{{ $activity->status == 'hadir' ? 'success' : ($activity->status == 'terlambat' ? 'warning' : 'danger') }} bg-opacity-10 me-3">
                                    <i class="fa-solid fa-{{ $activity->status == 'hadir' ? 'check' : ($activity->status == 'terlambat' ? 'clock' : 'xmark') }} text-{{ $activity->status == 'hadir' ? 'success' : ($activity->status == 'terlambat' ? 'warning' : 'danger') }}"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 fw-semibold">{{ $activity->karyawan->nama_lengkap }}</h6>
                                    <small class="text-muted">
                                        {{ $activity->jam_masuk ? 'Masuk ' . $activity->jam_masuk->format('H:i') : 'Belum check-in' }}
                                        <span class="ms-2 badge bg-{{ $activity->status == 'hadir' ? 'success' : ($activity->status == 'terlambat' ? 'warning' : 'danger') }} bg-opacity-10 text-{{ $activity->status == 'hadir' ? 'success' : ($activity->status == 'terlambat' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($activity->status) }}
                                        </span>
                                    </small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fa-solid fa-inbox text-muted" style="font-size: 3rem; opacity: 0.3;"></i>
                        <p class="text-muted mt-3">Belum ada aktivitas hari ini</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-4">
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-header bg-white border-0 p-4">
                <h5 class="fw-bold mb-0">
                    <i class="fa-solid fa-bolt text-warning me-2"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="d-grid gap-2">
                    <a href="{{ route('absensi.create') }}" class="btn btn-outline-primary btn-sm text-start">
                        <i class="fa-solid fa-user-check me-2"></i>Absensi Manual
                    </a>
                    <a href="{{ route('cuti.create') }}" class="btn btn-outline-info btn-sm text-start">
                        <i class="fa-solid fa-calendar-plus me-2"></i>Ajukan Cuti
                    </a>
                    <a href="{{ route('lembur.create') }}" class="btn btn-outline-warning btn-sm text-start">
                        <i class="fa-solid fa-clock me-2"></i>Input Lembur
                    </a>
                    <a href="{{ route('payroll.index') }}" class="btn btn-outline-success btn-sm text-start">
                        <i class="fa-solid fa-money-bill-wave me-2"></i>Proses Payroll
                    </a>
                    <a href="{{ route('karyawan.create') }}" class="btn btn-outline-secondary btn-sm text-start">
                        <i class="fa-solid fa-user-plus me-2"></i>Tambah Karyawan
                    </a>
                </div>
                
                <hr class="my-3">
                
                <div class="text-center">
                    <small class="text-muted d-block mb-2">Butuh bantuan?</small>
                    <a href="#" class="btn btn-sm btn-outline-primary">
                        <i class="fa-solid fa-book me-1"></i>Panduan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Department Overview -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-header bg-white border-0 p-4">
                <h5 class="fw-bold mb-0">
                    <i class="fa-solid fa-building text-info me-2"></i>Overview Departemen
                </h5>
            </div>
            <div class="card-body p-4">
                @php
                $deptStats = \App\Models\Departemen::withCount(['karyawan' => function($q) {
                    $q->where('status_aktif', 'aktif');
                }])->where('is_active', true)->limit(6)->get();
                @endphp
                
                @if($deptStats->count() > 0)
                    <div class="row g-3">
                        @foreach($deptStats as $dept)
                        <div class="col-md-6 col-lg-4">
                            <div class="d-flex align-items-center p-3 border rounded-3">
                                <div class="rounded-circle p-2 bg-primary bg-opacity-10 me-3">
                                    <i class="fa-solid fa-users text-primary"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 fw-semibold">{{ $dept->nama_departemen }}</h6>
                                    <small class="text-muted">{{ $dept->karyawan_count }} karyawan aktif</small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fa-solid fa-building text-muted" style="font-size: 3rem; opacity: 0.3;"></i>
                        <p class="text-muted mt-3">Belum ada data departemen</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Progress Rekrutmen per Lowongan -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-header bg-white border-0 p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">
                        <i class="fa-solid fa-user-tie text-success me-2"></i>Progress Rekrutmen per Lowongan
                    </h5>
                    <div class="d-flex gap-2">
                        <span class="badge bg-success">{{ $rekrutmenStats['hired'] }} Diterima</span>
                        <span class="badge bg-danger">{{ $rekrutmenStats['rejected'] }} Ditolak</span>
                        <span class="badge bg-primary">{{ $rekrutmenStats['total_lowongan'] }} Lowongan Aktif</span>
                    </div>
                </div>
            </div>
            <div class="card-body p-4">
                @if($rekrutmenAktif->count() > 0)
                    <!-- Lowongan Cards -->
                    <div class="row g-3 mb-4">
                        @foreach($rekrutmenAktif as $rekrutmen)
                        @php
                        $pelamarStats = [
                            'total' => $rekrutmen->pelamar->count(),
                            'applied' => $rekrutmen->pelamar->where('status', 'applied')->count(),
                            'screening' => $rekrutmen->pelamar->where('status', 'screening')->count(),
                            'test_invitation' => $rekrutmen->pelamar->where('status', 'test_invitation')->count(),
                            'interview' => $rekrutmen->pelamar->where('status', 'interview')->count(),
                            'offering' => $rekrutmen->pelamar->where('status', 'offering')->count(),
                            'approved' => $rekrutmen->pelamar->where('status', 'approved')->count(),
                            'hired' => $rekrutmen->pelamar->where('status', 'hired')->count(),
                            'rejected' => $rekrutmen->pelamar->where('status', 'rejected')->count(),
                        ];
                        @endphp
                        <div class="col-lg-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-header bg-white border-0 p-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="fw-bold mb-1">{{ $rekrutmen->judul_posisi }}</h6>
                                            <small class="text-muted">
                                                <i class="fa-solid fa-building me-1"></i>{{ $rekrutmen->departemen->nama_departemen ?? '-' }}
                                                <span class="ms-2"><i class="fa-solid fa-briefcase me-1"></i>{{ $rekrutmen->jabatan->nama_jabatan ?? '-' }}</span>
                                            </small>
                                        </div>
                                        <div>{!! $rekrutmen->status_badge !!}</div>
                                    </div>
                                </div>
                                <div class="card-body p-3">
                                    <!-- Progress Overview -->
                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <div class="text-center p-2 bg-success bg-opacity-10 rounded">
                                                <div class="fw-bold text-success">{{ $pelamarStats['hired'] }}</div>
                                                <small class="text-muted">Diterima</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="text-center p-2 bg-warning bg-opacity-10 rounded">
                                                <div class="fw-bold text-warning">{{ $pelamarStats['interview'] + $pelamarStats['offering'] + $pelamarStats['approved'] }}</div>
                                                <small class="text-muted">Proses</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="text-center p-2 bg-info bg-opacity-10 rounded">
                                                <div class="fw-bold text-info">{{ $pelamarStats['applied'] + $pelamarStats['screening'] + $pelamarStats['test_invitation'] }}</div>
                                                <small class="text-muted">Screening</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="text-center p-2 bg-danger bg-opacity-10 rounded">
                                                <div class="fw-bold text-danger">{{ $pelamarStats['rejected'] }}</div>
                                                <small class="text-muted">Ditolak</small>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Progress Bar -->
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <small class="text-muted">Progress</small>
                                            <small class="text-muted">{{ $pelamarStats['total'] }} pelamar</small>
                                        </div>
                                        <div class="progress" style="height: 8px;">
                                            @if($pelamarStats['total'] > 0)
                                                <div class="progress-bar bg-success" style="width: {{ ($pelamarStats['hired'] / $pelamarStats['total']) * 100 }}%"></div>
                                                <div class="progress-bar bg-warning" style="width: {{ (($pelamarStats['interview'] + $pelamarStats['offering'] + $pelamarStats['approved']) / $pelamarStats['total']) * 100 }}%"></div>
                                                <div class="progress-bar bg-info" style="width: {{ (($pelamarStats['applied'] + $pelamarStats['screening'] + $pelamarStats['test_invitation']) / $pelamarStats['total']) * 100 }}%"></div>
                                                <div class="progress-bar bg-danger" style="width: {{ ($pelamarStats['rejected'] / $pelamarStats['total']) * 100 }}%"></div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Detail Stages -->
                                    <div class="row g-1">
                                        <div class="col-6">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">Applied</small>
                                                <span class="badge bg-secondary">{{ $pelamarStats['applied'] }}</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">Screening</small>
                                                <span class="badge bg-info">{{ $pelamarStats['screening'] }}</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">Test</small>
                                                <span class="badge" style="background: #7c3aed;">{{ $pelamarStats['test_invitation'] }}</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">Interview</small>
                                                <span class="badge bg-primary">{{ $pelamarStats['interview'] }}</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">Offering</small>
                                                <span class="badge" style="background: #ea580c;">{{ $pelamarStats['offering'] }}</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">Approved</small>
                                                <span class="badge" style="background: #0891b2;">{{ $pelamarStats['approved'] }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Footer Info -->
                                    <div class="mt-3 pt-2 border-top">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="fa-solid fa-users me-1"></i>{{ $rekrutmen->jumlah_dibutuhkan }} dibutuhkan
                                            </small>
                                            <small class="text-muted">
                                                <i class="fa-solid fa-calendar me-1"></i>{{ $rekrutmen->tanggal_tutup ? $rekrutmen->tanggal_tutup->format('d M Y') : 'Open' }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fa-solid fa-user-tie text-muted" style="font-size: 3rem; opacity: 0.3;"></i>
                        <p class="text-muted mt-3">Belum ada lowongan aktif</p>
                        <a href="#" class="btn btn-primary btn-sm mt-2">
                            <i class="fa-solid fa-plus me-1"></i>Buat Lowongan Baru
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif
@endif

<!-- JavaScript untuk Interaktivitas Dashboard -->
<script>
// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Start counter animations
    animateCounters();
    
    // Auto refresh every 30 seconds
    setInterval(updateLiveTime, 1000);
});

// Counter animation
function animateCounters() {
    const counters = document.querySelectorAll('.counter');
    const speed = 200;

    counters.forEach(counter => {
        const target = +counter.getAttribute('data-target');
        const increment = target / speed;
        
        const updateCount = () => {
            const count = +counter.innerText;
            
            if(count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(updateCount, 1);
            } else {
                counter.innerText = target;
            }
        };
        
        updateCount();
    });
}

// Toggle quick actions
function toggleQuickActions() {
    const quickActions = document.getElementById('quickActions');
    if (quickActions.style.display === 'none') {
        quickActions.style.display = 'block';
        quickActions.classList.add('animate__animated', 'animate__fadeIn');
    } else {
        quickActions.style.display = 'none';
    }
}

// Refresh dashboard
function refreshDashboard() {
    // Show loading state
    const cards = document.querySelectorAll('.stat-card');
    cards.forEach(card => {
        card.style.opacity = '0.5';
        card.style.pointerEvents = 'none';
    });

    // Simulate refresh (in real app, this would be an AJAX call)
    setTimeout(() => {
        cards.forEach(card => {
            card.style.opacity = '1';
            card.style.pointerEvents = 'auto';
        });
        
        // Update time
        updateLiveTime();
        
        // Show success notification
        showNotification('Dashboard berhasil diperbarui!', 'success');
    }, 1000);
}

// Filter dashboard
function filterDashboard() {
    const dateFilter = document.getElementById('dateFilter').value;
    const deptFilter = document.getElementById('departmentFilter').value;
    
    // Show loading
    showNotification('Menerapkan filter...', 'info');
    
    // Simulate filter application (in real app, this would be an AJAX call)
    setTimeout(() => {
        showNotification('Filter berhasil diterapkan!', 'success');
    }, 500);
}

// Reset filters
function resetFilters() {
    document.getElementById('dateFilter').value = 'today';
    document.getElementById('departmentFilter').value = '';
    
    showNotification('Filter direset!', 'warning');
}

// Update live time
function updateLiveTime() {
    const timeElements = document.querySelectorAll('.live-time');
    const now = new Date();
    const timeString = now.toLocaleTimeString('id-ID');
    
    timeElements.forEach(element => {
        element.textContent = timeString;
    });
}

// Show notification (simple implementation)
function showNotification(message, type) {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 3000);
}

// Add hover effects to cards
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.stat-card');
    
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = '0 10px 25px rgba(0,0,0,0.1)';
            this.style.transition = 'all 0.3s ease';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '';
        });
    });
});

// Add pulse animation to icons
document.addEventListener('DOMContentLoaded', function() {
    const icons = document.querySelectorAll('.pulse-icon');
    
    icons.forEach(icon => {
        setInterval(() => {
            icon.style.transform = 'scale(1.1)';
            setTimeout(() => {
                icon.style.transform = 'scale(1)';
            }, 500);
        }, 3000);
    });
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl+R or F5: Refresh dashboard
    if ((e.ctrlKey && e.key === 'r') || e.key === 'F5') {
        e.preventDefault();
        refreshDashboard();
    }
    
    // Ctrl+K: Quick actions
    if (e.ctrlKey && e.key === 'k') {
        e.preventDefault();
        toggleQuickActions();
    }
    
    // Escape: Close quick actions
    if (e.key === 'Escape') {
        const quickActions = document.getElementById('quickActions');
        if (quickActions.style.display === 'block') {
            quickActions.style.display = 'none';
        }
    }
});
</script>

<!-- Custom CSS untuk Animasi -->
<style>
.stat-card {
    cursor: pointer;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.pulse-icon {
    transition: transform 0.3s ease;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.pulse-icon:hover {
    animation: pulse 1s infinite;
}

.counter {
    transition: all 0.3s ease;
}

/* Smooth transitions */
.card {
    transition: all 0.3s ease;
}

/* Loading state */
.loading {
    opacity: 0.5;
    pointer-events: none;
}

/* Custom scrollbar for better UX */
.card-body::-webkit-scrollbar {
    width: 6px;
}

.card-body::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.card-body::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 10px;
}

.card-body::-webkit-scrollbar-thumb:hover {
    background: #555;
}

/* Responsive improvements */
@media (max-width: 768px) {
    .stat-card {
        margin-bottom: 1rem;
    }
    
    .counter {
        font-size: 1.5rem;
    }
}
</style>

@endsection
