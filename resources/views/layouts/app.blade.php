<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HRIS') - Sistem Informasi SDM</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --sidebar-bg: #0f172a;
            --sidebar-hover: #1e293b;
        }
        * { font-family: 'Inter', sans-serif; }
        body { background-color: #f1f5f9; min-height: 100vh; }

        /* Sidebar */
        #sidebar {
            position: fixed; top: 0; left: 0; height: 100vh;
            width: var(--sidebar-width); background: var(--sidebar-bg);
            z-index: 1000; overflow-y: auto; transition: transform 0.3s ease;
        }
        #sidebar .sidebar-brand {
            padding: 1.5rem 1.25rem; border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        #sidebar .sidebar-brand h5 { color: #fff; font-weight: 700; margin: 0; font-size: 1.1rem; }
        #sidebar .sidebar-brand small { color: #94a3b8; font-size: 0.75rem; }
        #sidebar .nav-section { padding: 1rem 1rem 0.25rem; color: #64748b; font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; }
        #sidebar .nav-link {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.6rem 1.25rem; color: #94a3b8; border-radius: 6px;
            margin: 1px 0.5rem; text-decoration: none; font-size: 0.875rem;
            transition: all 0.2s;
        }
        #sidebar .nav-link:hover, #sidebar .nav-link.active {
            background: var(--sidebar-hover); color: #fff;
        }
        #sidebar .nav-link.active { background: var(--primary); color: #fff; }
        #sidebar .nav-link i { width: 18px; text-align: center; font-size: 0.9rem; }
        #sidebar .badge-sidebar { margin-left: auto; font-size: 0.65rem; }

        /* Main content */
        #main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh; display: flex; flex-direction: column;
        }
        .topbar {
            background: #fff; border-bottom: 1px solid #e2e8f0;
            padding: 0 1.5rem; height: 60px; display: flex; align-items: center;
            justify-content: space-between; position: sticky; top: 0; z-index: 999;
        }
        .topbar .page-title { font-weight: 600; color: #1e293b; font-size: 1rem; }
        .content-area { padding: 1.5rem; flex: 1; }

        /* Cards */
        .stat-card { border: none; border-radius: 12px; transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; }

        /* Tables */
        .card { border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); }
        .card-header { background: #fff; border-bottom: 1px solid #e2e8f0; border-radius: 12px 12px 0 0 !important; padding: 1rem 1.25rem; }
        .table th { background: #f8fafc; font-weight: 600; font-size: 0.8rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.03em; border: none; }
        .table td { vertical-align: middle; font-size: 0.875rem; }
        .table tbody tr:hover { background: #f8fafc; }

        /* Buttons */
        .btn { border-radius: 8px; font-size: 0.875rem; font-weight: 500; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }

        /* Alerts */
        .alert { border: none; border-radius: 10px; font-size: 0.875rem; }

        /* Form */
        .form-control, .form-select { border-radius: 8px; font-size: 0.875rem; border-color: #e2e8f0; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .form-label { font-weight: 500; font-size: 0.875rem; color: #374151; }

        /* Avatar */
        .avatar { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; }
        .avatar-placeholder { width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.875rem; }

        /* Responsive */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main-content { margin-left: 0; }
        }

        /* Scrollbar */
        #sidebar::-webkit-scrollbar { width: 4px; }
        #sidebar::-webkit-scrollbar-track { background: transparent; }
        #sidebar::-webkit-scrollbar-thumb { background: #334155; border-radius: 2px; }
    </style>
    @stack('styles')
</head>
<body>

<!-- Sidebar -->
<nav id="sidebar">
    <div class="sidebar-brand" style="text-align:center; padding: 1.25rem 1rem;">
        <img src="{{ asset('images/logo-undira.png') }}" alt="Universitas Dian Nusantara" style="height:60px;width:auto;object-fit:contain;filter:brightness(0) invert(1);display:block;margin:0 auto;">
    </div>

    <div class="py-2">
        <p class="nav-section">Menu Utama</p>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>

        <p class="nav-section">SDM</p>
        @if(auth()->user()->isAdminOrHrd())
        <a href="{{ route('karyawan.index') }}" class="nav-link {{ request()->routeIs('karyawan.*') ? 'active' : '' }}">
            <i class="fa-solid fa-users"></i> Data Karyawan
        </a>
        @endif
        @if(auth()->user()->isKaryawanOrStaffOrAtasan())
        <a href="{{ route('absensi.karyawan') }}" class="nav-link {{ request()->routeIs('absensi.karyawan') ? 'active' : '' }}">
            <i class="fa-solid fa-fingerprint"></i> Absensi Saya
        </a>
        <a href="{{ route('jadwal.saya') }}" class="nav-link {{ request()->routeIs('jadwal.saya') ? 'active' : '' }}">
            <i class="fa-solid fa-calendar-check"></i> Jadwal Saya
        </a>
        @else
        <a href="{{ route('absensi.index') }}" class="nav-link {{ request()->routeIs('absensi.index') ? 'active' : '' }}">
            <i class="fa-solid fa-fingerprint"></i> Absensi
        </a>
        @endif
        <a href="{{ route('cuti-izin.index') }}" class="nav-link {{ request()->routeIs('cuti-izin.*') || request()->routeIs('cuti.*') || request()->routeIs('izin.*') ? 'active' : '' }}">
            <i class="fa-solid fa-calendar-xmark"></i> Cuti & Izin
            @php
                $pendingCutiIzin = \App\Models\Cuti::where('status','pending')->count()
                                 + \App\Models\Izin::where('status','pending')->count();
            @endphp
            @if($pendingCutiIzin > 0)
                <span class="badge bg-danger badge-sidebar">{{ $pendingCutiIzin }}</span>
            @endif
        </a>

        <p class="nav-section">Keuangan</p>
        <a href="{{ route('payroll.index') }}" class="nav-link {{ request()->routeIs('payroll.*') ? 'active' : '' }}">
            <i class="fa-solid fa-money-bill-wave"></i> Payroll
        </a>
        @if((auth()->user()->canSubmitLembur() || auth()->user()->isAdminOrHrd() || auth()->user()->isManager()) && !auth()->user()->isDosenTetap())
        <a href="{{ route('lembur.index') }}" class="nav-link {{ request()->routeIs('lembur.*') ? 'active' : '' }}">
            <i class="fa-solid fa-clock"></i> Lembur
            @php
                $user = auth()->user();
                if ($user->isAdminOrHrd()) {
                    $pendingLembur = \App\Models\Lembur::where('status','disetujui_atasan')->count();
                } elseif ($user->isAtasan()) {
                    $pendingLembur = \App\Models\Lembur::where('status','pending')->count();
                } else {
                    $pendingLembur = 0;
                }
            @endphp
            @if($pendingLembur > 0)
                <span class="badge bg-danger badge-sidebar">{{ $pendingLembur }}</span>
            @endif
        </a>
        @endif
        <a href="{{ route('reimbursement.index') }}" class="nav-link {{ request()->routeIs('reimbursement.*') ? 'active' : '' }}">
            <i class="fa-solid fa-receipt"></i> Reimbursement
            @php $pendingRmb = \App\Models\Reimbursement::where('status','pending')->count() @endphp
            @if($pendingRmb > 0)
                <span class="badge bg-warning text-dark badge-sidebar">{{ $pendingRmb }}</span>
            @endif
        </a>

        <p class="nav-section">Performa & SDM</p>
        <a href="{{ route('kpi.karyawan.index') }}" class="nav-link {{ request()->routeIs('kpi.karyawan*') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-line"></i> Penilaian KPI
            @php
                $pendingKpi = auth()->user()->canApproveByJabatan()
                    ? \App\Models\KpiKaryawan::where('status','submitted')->count()
                    : 0;
            @endphp
            @if($pendingKpi > 0)
                <span class="badge bg-warning text-dark badge-sidebar">{{ $pendingKpi }}</span>
            @endif
        </a>
        @if(auth()->user()->isAdminOrHrd())
        <a href="{{ route('kpi.template.index') }}" class="nav-link {{ request()->routeIs('kpi.template*') ? 'active' : '' }}">
            <i class="fa-solid fa-list-check"></i> Template KPI
        </a>
        @endif
        @if(auth()->user()->isAdminOrHrd())
        <a href="{{ route('rekrutmen.index') }}" class="nav-link {{ request()->routeIs('rekrutmen.*') ? 'active' : '' }}">
            <i class="fa-solid fa-user-plus"></i> Rekrutmen
        </a>
        @endif

        @if(auth()->user()->isAdminOrHrd())
        <p class="nav-section">Master Data</p>
        <a href="{{ route('master.direktorat') }}" class="nav-link {{ request()->routeIs('master.direktorat*') ? 'active' : '' }}">
            <i class="fa-solid fa-building-columns"></i> Direktorat
        </a>
        <a href="{{ route('master.departemen') }}" class="nav-link {{ request()->routeIs('master.departemen*') ? 'active' : '' }}">
            <i class="fa-solid fa-building"></i> Departemen
        </a>
        <a href="{{ route('master.jabatan') }}" class="nav-link {{ request()->routeIs('master.jabatan*') ? 'active' : '' }}">
            <i class="fa-solid fa-sitemap"></i> Jabatan
        </a>
        <a href="{{ route('master.shift') }}" class="nav-link {{ request()->routeIs('master.shift*') ? 'active' : '' }}">
            <i class="fa-solid fa-clock"></i> Shift Kerja
        </a>
        <a href="{{ route('master.jenis-cuti') }}" class="nav-link {{ request()->routeIs('master.jenis-cuti*') ? 'active' : '' }}">
            <i class="fa-solid fa-tags"></i> Jenis Cuti
        </a>
        <a href="{{ route('master.pengguna') }}" class="nav-link {{ request()->routeIs('master.pengguna*') ? 'active' : '' }}">
            <i class="fa-solid fa-user-shield"></i> Pengguna
        </a>
        <a href="{{ route('pengaturan-absensi.index') }}" class="nav-link {{ request()->routeIs('pengaturan-absensi*') ? 'active' : '' }}">
            <i class="fa-solid fa-cog"></i> Pengaturan Absensi
        </a>
        <a href="{{ route('landing-settings.index') }}" class="nav-link {{ request()->routeIs('landing-settings*') ? 'active' : '' }}">
            <i class="fa-solid fa-paint-brush"></i> Landing Page
        </a>
        @endif
    </div>
</nav>

<!-- Main Content -->
<div id="main-content">
    <!-- Topbar -->
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-light d-md-none" id="sidebarToggle">
                <i class="fa-solid fa-bars"></i>
            </button>
            <span class="page-title">@yield('page-title', 'Dashboard')</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="d-none d-md-flex align-items-center gap-2 text-muted" style="font-size:0.8rem;">
                <i class="fa-regular fa-clock"></i>
                <span id="clock"></span>
            </div>
            <div class="dropdown">
                <button class="btn btn-sm btn-light dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                    <div class="avatar-placeholder bg-primary text-white">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span class="d-none d-md-inline" style="font-size:0.875rem;font-weight:500;">{{ auth()->user()->name }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" style="min-width:200px;">
                    <li><h6 class="dropdown-header">{{ auth()->user()->name }}</h6></li>
                    <li><span class="dropdown-item-text text-muted" style="font-size:0.8rem;">{{ auth()->user()->role_label }}</span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="content-area">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-xmark me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SheetJS for Excel parsing -->
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

<script>
    // Clock
    function updateClock() {
        const now = new Date();
        document.getElementById('clock').textContent = now.toLocaleString('id-ID', {
            weekday: 'short', day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit'
        });
    }
    updateClock(); setInterval(updateClock, 1000);

    // Sidebar toggle
    document.getElementById('sidebarToggle')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('show');
    });

    // DataTables default
    $(document).ready(function () {
        $('.datatable').DataTable({
            language: { url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json' },
            pageLength: 10, responsive: true,
        });
    });

    // Auto dismiss alerts
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(a => {
            const bsAlert = new bootstrap.Alert(a);
            bsAlert.close();
        });
    }, 5000);
</script>
@stack('scripts')
</body>
</html>
