<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelamar — HRIS UNDIRA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f1f5f9; }
        .topbar {
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
            padding: 0; position: sticky; top: 0; z-index: 100;
        }
        .topbar-inner { padding: 14px 0; }
        .sidebar {
            background: #fff;
            border-right: 1px solid #e2e8f0;
            min-height: calc(100vh - 65px);
            padding: 24px 0;
            position: sticky; top: 65px;
        }
        .sidebar-item {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 20px;
            color: #64748b; font-size: 0.88rem; font-weight: 500;
            text-decoration: none; border-radius: 0;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        .sidebar-item.active { color: #2563eb; background: #eff6ff; border-left-color: #2563eb; font-weight: 600; }
        .sidebar-item:hover:not(.active) { color: #1e40af; background: #f8fafc; }
        .stat-card {
            background: #fff; border-radius: 16px; padding: 24px;
            border: 1px solid #e2e8f0;
            transition: all 0.2s;
        }
        .stat-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,0.08); transform: translateY(-2px); }
        .stat-num { font-size: 2rem; font-weight: 800; line-height: 1; }
        .stat-label { font-size: 0.8rem; color: #64748b; margin-top: 4px; }
        .lamaran-card {
            background: #fff; border-radius: 16px;
            border: 1px solid #e2e8f0; padding: 20px 24px;
            transition: all 0.25s; display: block; text-decoration: none; color: inherit;
        }
        .lamaran-card:hover { box-shadow: 0 8px 24px rgba(0,0,0,0.1); border-color: #c7d2fe; transform: translateY(-2px); color: inherit; }
        .timeline-item { position: relative; padding-left: 28px; padding-bottom: 24px; }
        .timeline-item::before { content:''; position:absolute; left:7px; top:20px; bottom:0; width:2px; background:#e2e8f0; }
        .timeline-item:last-child::before { display:none; }
        .timeline-dot { position:absolute; left:0; top:4px; width:16px; height:16px; border-radius:50%; border:2px solid; }
        .tl-applied         { background:#e0f2fe; border-color:#0284c7; }
        .tl-screening        { background:#e0e7ff; border-color:#6366f1; }
        .tl-test_invitation  { background:#ede9fe; border-color:#7c3aed; }
        .tl-test             { background:#fef3c7; border-color:#f59e0b; }
        .tl-interview        { background:#dbeafe; border-color:#2563eb; }
        .tl-offering         { background:#ffedd5; border-color:#ea580c; }
        .tl-hired            { background:#dcfce7; border-color:#16a34a; }
        .tl-rejected         { background:#fee2e2; border-color:#dc2626; }
        .progress-track { height:6px; background:#f1f5f9; border-radius:100px; overflow:hidden; }
        .progress-fill { height:100%; border-radius:100px; background:linear-gradient(90deg,#2563eb,#7c3aed); transition:width 0.5s; }
        @media(max-width:768px) {
            .sidebar { display:none; }
        }
    </style>
</head>
<body>

<!-- Topbar -->
<div class="topbar">
    <div class="container-fluid topbar-inner">
        <div class="d-flex justify-content-between align-items-center px-3">
            <a href="{{ route('landing') }}" class="text-decoration-none d-flex align-items-center gap-2">
                <div style="width:34px;height:34px;border-radius:8px;background:linear-gradient(135deg,#2563eb,#7c3aed);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;">U</div>
                <span style="color:#fff;font-size:0.9rem;font-weight:700;">HRIS UNDIRA</span>
            </a>
            <div class="d-flex align-items-center gap-3">
                <div style="text-align:right;">
                    <div style="color:#fff;font-size:0.85rem;font-weight:600;">{{ $user->name }}</div>
                    <div style="color:rgba(255,255,255,0.5);font-size:0.72rem;">Portal Pelamar</div>
                </div>
                <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#f59e0b,#ef4444);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:0.9rem;">
                    {{ strtoupper(substr($user->name,0,1)) }}
                </div>
                <form action="{{ route('pelamar.logout') }}" method="POST" class="mb-0">
                    @csrf
                    <button type="submit" style="background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);color:rgba(255,255,255,0.7);border-radius:8px;padding:6px 12px;font-size:0.8rem;cursor:pointer;">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row g-0">

        <!-- Sidebar -->
        <div class="col-lg-2 d-none d-lg-block">
            <div class="sidebar">
                <div style="padding:0 20px 20px;border-bottom:1px solid #f1f5f9;margin-bottom:12px;">
                    <div style="font-size:0.72rem;color:#94a3b8;text-transform:uppercase;letter-spacing:1.5px;font-weight:700;">Portal Pelamar</div>
                </div>
                <a href="{{ route('pelamar.dashboard') }}" class="sidebar-item active">
                    <i class="fa-solid fa-gauge fa-sm"></i> Dashboard
                </a>
                <a href="{{ route('landing') }}#lowongan" class="sidebar-item">
                    <i class="fa-solid fa-briefcase fa-sm"></i> Lowongan Kerja
                </a>
                <a href="{{ route('landing') }}" class="sidebar-item">
                    <i class="fa-solid fa-house fa-sm"></i> Beranda UNDIRA
                </a>
                <div style="padding:20px 20px 8px;border-top:1px solid #f1f5f9;margin-top:12px;">
                    <div style="font-size:0.72rem;color:#94a3b8;text-transform:uppercase;letter-spacing:1.5px;font-weight:700;">Akun</div>
                </div>
                <form action="{{ route('pelamar.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-item w-100 border-0 text-start" style="background:none;">
                        <i class="fa-solid fa-right-from-bracket fa-sm text-danger"></i>
                        <span class="text-danger">Keluar</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-10">
            <div class="p-4">

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" style="border-radius:12px;">
                    <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <!-- Header -->
                <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
                    <div>
                        <h4 style="font-weight:800;color:#0f172a;margin-bottom:4px;">
                            Halo, {{ explode(' ',$user->name)[0] }}! 👋
                        </h4>
                        <p style="color:#64748b;font-size:0.9rem;margin:0;">Pantau seluruh status lamaran pekerjaan Anda di sini.</p>
                    </div>
                    <a href="{{ route('landing') }}#lowongan" class="btn" style="background:linear-gradient(135deg,#2563eb,#7c3aed);color:#fff;border-radius:10px;font-weight:600;font-size:0.88rem;padding:10px 20px;">
                        <i class="fa-solid fa-plus me-1"></i> Lamar Lowongan Baru
                    </a>
                </div>

                <!-- Stats -->
                <div class="row g-3 mb-4">
                    @php
                        $statCards = [
                            ['icon'=>'fa-paper-plane','color'=>'#2563eb','bg'=>'#eff6ff','label'=>'Total Lamaran','val'=>$stats['total']],
                            ['icon'=>'fa-hourglass-half','color'=>'#d97706','bg'=>'#fffbeb','label'=>'Dalam Proses','val'=>$stats['proses']],
                            ['icon'=>'fa-circle-check','color'=>'#16a34a','bg'=>'#f0fdf4','label'=>'Diterima','val'=>$stats['hired']],
                            ['icon'=>'fa-circle-xmark','color'=>'#dc2626','bg'=>'#fef2f2','label'=>'Tidak Lolos','val'=>$stats['rejected']],
                        ];
                    @endphp
                    @foreach($statCards as $sc)
                    <div class="col-6 col-md-3">
                        <div class="stat-card">
                            <div style="width:42px;height:42px;border-radius:12px;background:{{ $sc['bg'] }};display:flex;align-items:center;justify-content:center;margin-bottom:14px;">
                                <i class="fa-solid {{ $sc['icon'] }}" style="color:{{ $sc['color'] }};font-size:1.1rem;"></i>
                            </div>
                            <div class="stat-num" style="color:{{ $sc['color'] }}">{{ $sc['val'] }}</div>
                            <div class="stat-label">{{ $sc['label'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Daftar Lamaran -->
                <div style="background:#fff;border-radius:18px;border:1px solid #e2e8f0;overflow:hidden;">
                    <div style="padding:20px 24px;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center;">
                        <h6 style="font-weight:700;margin:0;color:#0f172a;">
                            <i class="fa-solid fa-list-check me-2 text-primary"></i>Riwayat Lamaran
                        </h6>
                        <span class="badge bg-primary rounded-pill">{{ $lamaran->count() }} lamaran</span>
                    </div>

                    @forelse($lamaran as $l)
                    @php
                        $statusMap = [
                            'applied'         => ['label'=>'Lamaran Diterima',  'color'=>'#0284c7','bg'=>'#e0f2fe','icon'=>'fa-inbox'],
                            'screening'       => ['label'=>'Screening Dokumen', 'color'=>'#6366f1','bg'=>'#e0e7ff','icon'=>'fa-magnifying-glass'],
                            'test_invitation' => ['label'=>'Undangan Test',     'color'=>'#7c3aed','bg'=>'#ede9fe','icon'=>'fa-envelope-open-text'],
                            'test'            => ['label'=>'Tahap Tes',         'color'=>'#d97706','bg'=>'#fef3c7','icon'=>'fa-clipboard-list'],
                            'interview'       => ['label'=>'Tahap Interview',   'color'=>'#2563eb','bg'=>'#dbeafe','icon'=>'fa-comments'],
                            'offering'        => ['label'=>'Penawaran Kerja',   'color'=>'#ea580c','bg'=>'#ffedd5','icon'=>'fa-handshake'],
                            'hired'           => ['label'=>'DITERIMA!',         'color'=>'#16a34a','bg'=>'#dcfce7','icon'=>'fa-trophy'],
                            'rejected'        => ['label'=>'Tidak Lolos',       'color'=>'#dc2626','bg'=>'#fee2e2','icon'=>'fa-circle-xmark'],
                        ];
                        $st = $statusMap[$l->status] ?? $statusMap['applied'];
                        $hariSisa = \Carbon\Carbon::today()->diffInDays($l->rekrutmen->tanggal_tutup, false);
                        $progressPct = match($l->status) {
                            'applied'=>10,'screening'=>22,'test_invitation'=>36,'test'=>50,'interview'=>65,'offering'=>82,'hired'=>100,'rejected'=>100, default=>10
                        };
                    @endphp
                    <a href="{{ route('pelamar.detail', $l) }}" class="lamaran-card rounded-0" style="border-bottom:1px solid #f1f5f9;border-radius:0!important;">
                        <div class="row align-items-center g-3">
                            <div class="col-md-5">
                                <div class="fw-bold" style="color:#0f172a;font-size:0.95rem;margin-bottom:4px;">
                                    {{ $l->rekrutmen->judul_posisi }}
                                </div>
                                <div style="font-size:0.8rem;color:#64748b;">
                                    <i class="fa-solid fa-building me-1"></i>{{ $l->rekrutmen->departemen?->nama_departemen }}
                                    &bull;
                                    <i class="fa-solid fa-clock ms-2 me-1"></i>Dilamar {{ $l->created_at->diffForHumans() }}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                                    <span style="background:{{ $st['bg'] }};color:{{ $st['color'] }};padding:4px 12px;border-radius:100px;font-size:0.75rem;font-weight:700;white-space:nowrap;">
                                        <i class="fa-solid {{ $st['icon'] }} me-1"></i>{{ $st['label'] }}
                                    </span>
                                    @if($l->status === 'test_invitation')
                                        @if($l->test_confirmation === 'pending')
                                        <span style="background:#fef3c7;color:#d97706;padding:3px 10px;border-radius:100px;font-size:0.72rem;font-weight:700;white-space:nowrap;">
                                            <i class="fa-solid fa-clock me-1"></i>Perlu Konfirmasi
                                        </span>
                                        @elseif($l->test_confirmation === 'accepted')
                                        <span style="background:#dcfce7;color:#16a34a;padding:3px 10px;border-radius:100px;font-size:0.72rem;font-weight:700;white-space:nowrap;">
                                            <i class="fa-solid fa-check me-1"></i>Bersedia
                                        </span>
                                        @elseif($l->test_confirmation === 'declined')
                                        <span style="background:#fee2e2;color:#dc2626;padding:3px 10px;border-radius:100px;font-size:0.72rem;font-weight:700;white-space:nowrap;">
                                            <i class="fa-solid fa-xmark me-1"></i>Tidak Bersedia
                                        </span>
                                        @endif
                                    @endif
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress-track flex-grow-1">
                                        <div class="progress-fill {{ $l->status === 'rejected' ? 'bg-danger' : '' }}" style="width:{{ $progressPct }}%;{{ $l->status === 'rejected' ? 'background:#dc2626' : '' }}"></div>
                                    </div>
                                    <span style="font-size:0.72rem;color:#94a3b8;white-space:nowrap;">{{ $progressPct }}%</span>
                                </div>
                            </div>
                            <div class="col-md-3 text-md-end">
                                @if($l->tanggal_test)
                                <div style="background:#ede9fe;border:1px solid #c4b5fd;border-radius:8px;padding:6px 12px;font-size:0.78rem;color:#6d28d9;font-weight:600;margin-bottom:4px;">
                                    <i class="fa-solid fa-pencil me-1"></i>
                                    Test: {{ $l->tanggal_test->format('d M Y') }}
                                </div>
                                @endif
                                @if($l->tanggal_interview)
                                <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:6px 12px;font-size:0.78rem;color:#1e40af;font-weight:600;">
                                    <i class="fa-solid fa-calendar-check me-1"></i>
                                    Interview: {{ $l->tanggal_interview->format('d M Y') }}
                                </div>
                                @elseif(!$l->tanggal_test)
                                <span style="font-size:0.8rem;color:#94a3b8;">
                                    <i class="fa-solid fa-chevron-right ms-2"></i>
                                </span>
                                @endif
                            </div>
                        </div>
                    </a>
                    @empty
                    <div style="padding:60px 24px;text-align:center;">
                        <div style="width:72px;height:72px;background:#f1f5f9;border-radius:18px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                            <i class="fa-solid fa-briefcase" style="font-size:2rem;color:#94a3b8;"></i>
                        </div>
                        <h5 style="font-weight:700;color:#0f172a;">Belum Ada Lamaran</h5>
                        <p style="color:#64748b;font-size:0.88rem;">Anda belum melamar pekerjaan apapun. Cari lowongan yang sesuai!</p>
                        <a href="{{ route('landing') }}#lowongan" class="btn btn-primary" style="border-radius:10px;font-weight:600;">
                            <i class="fa-solid fa-search me-2"></i>Cari Lowongan
                        </a>
                    </div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
