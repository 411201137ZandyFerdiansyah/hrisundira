<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings->nama_sistem }} — {{ $settings->nama_institusi }}</title>
    @if($settings->favicon_path)
    <link rel="icon" type="image/x-icon" href="{{ $settings->favicon_url }}">
    @endif
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1e3a8a;
            --primary-light: #2563eb;
            --secondary: #dc2626;
            --accent: #f59e0b;
            --dark: #0f172a;
            --text-muted: #64748b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #fff; color: var(--dark); overflow-x: hidden; }

        /* ── NAVBAR ── */
        .navbar-main {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(20px);
            padding: 14px 0;
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            transition: all 0.3s;
        }
        .navbar-main.scrolled {
            background: rgba(15, 23, 42, 0.98);
            box-shadow: 0 4px 30px rgba(0,0,0,0.3);
        }
        .navbar-brand-text { line-height: 1.2; }
        .navbar-brand-text .uni-name { font-size: 0.95rem; font-weight: 700; color: #fff; letter-spacing: 0.3px; }
        .navbar-brand-text .sys-name { font-size: 0.72rem; color: rgba(255,255,255,0.55); letter-spacing: 1px; text-transform: uppercase; }
        .nav-logo-box {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, var(--primary-light), var(--secondary));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; color: #fff; font-weight: 900;
            flex-shrink: 0;
        }
        .nav-link-item { color: rgba(255,255,255,0.75) !important; font-size: 0.88rem; font-weight: 500; transition: color 0.2s; padding: 6px 14px !important; }
        .nav-link-item:hover { color: #fff !important; }
        .btn-login-nav {
            background: linear-gradient(135deg, var(--primary-light), #7c3aed);
            color: #fff !important;
            border-radius: 8px;
            padding: 8px 22px !important;
            font-weight: 600;
            font-size: 0.88rem;
            transition: all 0.25s;
            border: none;
        }
        .btn-login-nav:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(37,99,235,0.45); }

        /* ── HERO ── */
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #1e40af 100%);
            position: relative;
            overflow: hidden;
            display: flex; align-items: center;
        }
        .hero::before {
            content: '';
            position: absolute; inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .hero-circle-1 {
            position: absolute; top: -80px; right: -80px;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(37,99,235,0.3) 0%, transparent 70%);
        }
        .hero-circle-2 {
            position: absolute; bottom: -100px; left: -100px;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(220,38,38,0.15) 0%, transparent 70%);
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 100px;
            padding: 6px 16px;
            font-size: 0.8rem;
            color: rgba(255,255,255,0.9);
            margin-bottom: 24px;
            backdrop-filter: blur(10px);
        }
        .hero-badge .dot { width: 7px; height: 7px; border-radius: 50%; background: #4ade80; animation: pulse-dot 2s infinite; }
        @keyframes pulse-dot { 0%,100%{opacity:1;} 50%{opacity:0.4;} }
        .hero-title {
            font-size: clamp(2.2rem, 5vw, 3.8rem);
            font-weight: 900;
            color: #fff;
            line-height: 1.15;
            margin-bottom: 20px;
        }
        .hero-title .highlight {
            background: linear-gradient(135deg, #60a5fa, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-desc { color: rgba(255,255,255,0.7); font-size: 1.05rem; line-height: 1.7; margin-bottom: 36px; max-width: 540px; }
        .btn-hero-primary {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: #fff;
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            border: none;
            text-decoration: none;
            display: inline-flex; align-items: center; gap: 10px;
            transition: all 0.3s;
            box-shadow: 0 8px 30px rgba(37,99,235,0.4);
        }
        .btn-hero-primary:hover { transform: translateY(-3px); box-shadow: 0 15px 40px rgba(37,99,235,0.5); color: #fff; }
        .btn-hero-secondary {
            background: rgba(255,255,255,0.1);
            color: #fff;
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            border: 1px solid rgba(255,255,255,0.25);
            text-decoration: none;
            display: inline-flex; align-items: center; gap: 10px;
            transition: all 0.3s;
            backdrop-filter: blur(10px);
        }
        .btn-hero-secondary:hover { background: rgba(255,255,255,0.18); color: #fff; transform: translateY(-2px); }
        .hero-stats { display: flex; gap: 32px; margin-top: 52px; flex-wrap: wrap; }
        .hero-stat { text-align: center; }
        .hero-stat-num { font-size: 2rem; font-weight: 800; color: #fff; line-height: 1; }
        .hero-stat-label { font-size: 0.78rem; color: rgba(255,255,255,0.55); text-transform: uppercase; letter-spacing: 1px; margin-top: 4px; }
        .hero-stat-divider { width: 1px; background: rgba(255,255,255,0.15); align-self: stretch; margin: 4px 0; }

        /* Hero Right Card */
        .hero-card {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 20px;
            backdrop-filter: blur(20px);
            padding: 28px;
            position: relative;
        }
        .module-item {
            display: flex; align-items: center; gap: 14px;
            padding: 12px 16px;
            border-radius: 12px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.08);
            margin-bottom: 10px;
            transition: all 0.2s;
        }
        .module-item:hover { background: rgba(255,255,255,0.1); transform: translateX(4px); }
        .module-icon { width: 36px; height: 36px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; }
        .module-name { color: #fff; font-size: 0.88rem; font-weight: 500; }
        .module-desc { color: rgba(255,255,255,0.5); font-size: 0.74rem; }
        .check-badge { margin-left: auto; color: #4ade80; font-size: 0.85rem; }

        /* ── MARQUEE ── */
        .marquee-bar { background: var(--primary-light); padding: 12px 0; overflow: hidden; }
        .marquee-track { display: flex; gap: 48px; animation: marquee 25s linear infinite; white-space: nowrap; }
        .marquee-item { color: #fff; font-size: 0.85rem; font-weight: 600; display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
        @keyframes marquee { 0%{transform:translateX(0);} 100%{transform:translateX(-50%);} }

        /* ── SECTIONS ── */
        .section-label {
            display: inline-block;
            background: rgba(37,99,235,0.1);
            color: var(--primary-light);
            border: 1px solid rgba(37,99,235,0.2);
            border-radius: 100px;
            padding: 5px 16px;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }
        .section-title { font-size: clamp(1.7rem, 3vw, 2.4rem); font-weight: 800; line-height: 1.25; color: var(--dark); }
        .section-desc { color: var(--text-muted); font-size: 1rem; line-height: 1.7; max-width: 580px; }

        /* ── FEATURE CARDS ── */
        .feature-card {
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 28px 24px;
            height: 100%;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            background: #fff;
        }
        .feature-card::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: linear-gradient(90deg, var(--primary-light), #7c3aed);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s;
        }
        .feature-card:hover { transform: translateY(-6px); box-shadow: 0 20px 50px rgba(0,0,0,0.1); border-color: transparent; }
        .feature-card:hover::before { transform: scaleX(1); }
        .feature-icon-wrap {
            width: 54px; height: 54px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            margin-bottom: 18px;
        }
        .feature-title { font-size: 1rem; font-weight: 700; color: var(--dark); margin-bottom: 8px; }
        .feature-desc { font-size: 0.85rem; color: var(--text-muted); line-height: 1.6; }

        /* ── STATS COUNTER ── */
        .stats-section { background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%); padding: 80px 0; }
        .stat-card { text-align: center; padding: 20px; }
        .stat-number { font-size: 3rem; font-weight: 900; color: #fff; line-height: 1; }
        .stat-number span { font-size: 1.8rem; }
        .stat-label { color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-top: 8px; }

        /* ── LOWONGAN CARDS ── */
        .lowongan-card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            background: #fff;
            transition: all 0.3s;
            height: 100%;
        }
        .lowongan-card:hover { box-shadow: 0 12px 40px rgba(0,0,0,0.1); transform: translateY(-4px); border-color: #c7d2fe; }
        .dept-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: #eff6ff; color: var(--primary-light);
            border: 1px solid #bfdbfe;
            border-radius: 100px;
            padding: 4px 12px;
            font-size: 0.75rem; font-weight: 600;
        }
        .job-type-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 100px;
            font-size: 0.72rem;
            font-weight: 600;
        }
        .job-type-full_time { background: #dcfce7; color: #16a34a; }
        .job-type-part_time { background: #fef3c7; color: #d97706; }
        .job-type-kontrak { background: #f3e8ff; color: #9333ea; }
        .job-type-magang { background: #fee2e2; color: #dc2626; }
        .deadline-badge { background: #fff7ed; color: #ea580c; border: 1px solid #fed7aa; border-radius: 8px; padding: 4px 10px; font-size: 0.75rem; font-weight: 600; }
        .deadline-badge.urgent { background: #fee2e2; color: #dc2626; border-color: #fca5a5; }

        /* ── PENGUMUMAN ── */
        .announcement-card {
            border-left: 4px solid;
            padding: 16px 20px;
            border-radius: 0 12px 12px 0;
            background: #fff;
            border-color-urgent: var(--secondary);
            margin-bottom: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .announcement-card.urgent { border-left-color: #dc2626; background: #fff5f5; }
        .announcement-card.tinggi { border-left-color: #f59e0b; background: #fffbeb; }
        .announcement-card.normal { border-left-color: #2563eb; background: #eff6ff; }
        .announcement-card.rendah { border-left-color: #64748b; background: #f8fafc; }

        /* ── TIMELINE / PROSES ── */
        .process-line { display: flex; align-items: flex-start; gap: 20px; margin-bottom: 32px; }
        .process-num {
            width: 44px; height: 44px; flex-shrink: 0;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-light), #7c3aed);
            color: #fff; font-weight: 800; font-size: 1rem;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 15px rgba(37,99,235,0.3);
        }

        /* ── CTA ── */
        .cta-section {
            background: linear-gradient(135deg, var(--primary) 0%, #7c3aed 100%);
            padding: 90px 0;
            position: relative;
            overflow: hidden;
        }
        .cta-section::before {
            content: '';
            position: absolute; inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Ccircle cx='40' cy='40' r='30'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        /* ── FOOTER ── */
        footer { background: var(--dark); padding: 60px 0 0; }
        .footer-logo-txt { font-size: 1.1rem; font-weight: 800; color: #fff; }
        .footer-desc { color: rgba(255,255,255,0.5); font-size: 0.88rem; line-height: 1.7; margin-top: 12px; }
        .footer-title { color: rgba(255,255,255,0.7); font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 16px; }
        .footer-link { display: block; color: rgba(255,255,255,0.5); font-size: 0.88rem; text-decoration: none; margin-bottom: 10px; transition: color 0.2s; }
        .footer-link:hover { color: #fff; }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.08); padding: 20px 0; margin-top: 48px; }
        .footer-bottom-txt { color: rgba(255,255,255,0.35); font-size: 0.82rem; }

        /* ── SOCIAL ── */
        .social-btn {
            width: 36px; height: 36px; border-radius: 9px;
            background: rgba(255,255,255,0.08);
            color: rgba(255,255,255,0.6);
            display: inline-flex; align-items: center; justify-content: center;
            text-decoration: none; font-size: 0.95rem;
            transition: all 0.2s;
        }
        .social-btn:hover { background: var(--primary-light); color: #fff; }

        /* ── MISC ── */
        .scroll-top {
            position: fixed; bottom: 30px; right: 30px;
            width: 46px; height: 46px;
            background: var(--primary-light);
            color: #fff; border: none;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; z-index: 999;
            box-shadow: 0 4px 20px rgba(37,99,235,0.4);
            opacity: 0; pointer-events: none;
            transition: all 0.3s;
        }
        .scroll-top.visible { opacity: 1; pointer-events: auto; }
        .scroll-top:hover { background: #1d4ed8; transform: translateY(-2px); }

        @media (max-width: 768px) {
            .hero { padding-top: 100px; }
            .hero-stats { gap: 20px; }
            .hero-stat-num { font-size: 1.5rem; }
        }
    </style>
</head>
<body>

<!-- ══════════════════════════════════════
     NAVBAR
══════════════════════════════════════ -->
<nav class="navbar-main" id="mainNav">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <!-- Brand -->
            <a href="{{ route('landing') }}" class="text-decoration-none d-flex align-items-center gap-3">
                @if($settings->logo_path)
                    <img src="{{ $settings->logo_url }}" alt="{{ $settings->nama_institusi }}" style="height:42px;width:auto;object-fit:contain;filter:brightness(0) invert(1);">
                @else
                    <div class="nav-logo-box">
                        {{ $settings->singkatan_sistem }}
                    </div>
                @endif
                <div class="navbar-brand-text">
                    <div class="uni-name">{{ $settings->singkatan_sistem }}</div>
                    <div class="sys-name">{{ $settings->nama_sistem }}</div>
                </div>
            </a>

            <!-- Nav Links (desktop) -->
            <div class="d-none d-lg-flex align-items-center gap-1">
                <a href="#tentang" class="nav-link-item">Tentang</a>
                <a href="#fitur" class="nav-link-item">Fitur</a>
                <a href="#lowongan" class="nav-link-item">Lowongan</a>
                <a href="#pengumuman" class="nav-link-item">Pengumuman</a>
                <a href="#kontak" class="nav-link-item">Kontak</a>
                <a href="{{ route('pelamar.login') }}" class="btn-login-nav ms-3 d-flex align-items-center gap-2" style="background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);">
                    <i class="fa-solid fa-user-tie"></i> Portal Pelamar
                </a>
                <a href="{{ route('login') }}" class="btn-login-nav ms-2 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-right-to-bracket"></i> Login Staff
                </a>
            </div>

            <!-- Mobile Login -->
            <a href="{{ route('login') }}" class="btn-login-nav d-lg-none d-flex align-items-center gap-2">
                <i class="fa-solid fa-right-to-bracket"></i> Masuk
            </a>
        </div>
    </div>
</nav>


<!-- ══════════════════════════════════════
     HERO
══════════════════════════════════════ -->
<section class="hero" id="home">
    <div class="hero-circle-1"></div>
    <div class="hero-circle-2"></div>
    <div class="container" style="padding-top:90px;">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="hero-badge">
                    <span class="dot"></span>
                    Sistem Aktif & Beroperasi
                </div>
                <h1 class="hero-title">
                    {!! nl2br(e($settings->hero_judul)) !!}
                </h1>
                <p class="hero-desc">
                    {{ $settings->hero_subjudul }}
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('login') }}" class="btn-hero-primary">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        {{ $settings->hero_tombol_teks }}
                        <i class="fa-solid fa-arrow-right fa-sm"></i>
                    </a>
                    <a href="#lowongan" class="btn-hero-secondary">
                        <i class="fa-solid fa-briefcase"></i>
                        Lihat Lowongan
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <div class="hero-stat-num">{{ $stats['total_karyawan'] }}<span style="color:#60a5fa;">+</span></div>
                        <div class="hero-stat-label">Karyawan Aktif</div>
                    </div>
                    <div class="hero-stat-divider"></div>
                    <div class="hero-stat">
                        <div class="hero-stat-num">{{ $stats['total_departemen'] }}</div>
                        <div class="hero-stat-label">Departemen</div>
                    </div>
                    <div class="hero-stat-divider"></div>
                    <div class="hero-stat">
                        <div class="hero-stat-num">{{ $stats['total_lowongan'] }}</div>
                        <div class="hero-stat-label">Lowongan Aktif</div>
                    </div>
                    <div class="hero-stat-divider"></div>
                    <div class="hero-stat">
                        <div class="hero-stat-num">10<span style="color:#60a5fa;">+</span></div>
                        <div class="hero-stat-label">Modul Sistem</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-card">
                    <p class="mb-3" style="color:rgba(255,255,255,0.5);font-size:0.75rem;text-transform:uppercase;letter-spacing:1.5px;font-weight:700;">
                        <i class="fa-solid fa-th-large me-2"></i>Modul Sistem
                    </p>
                    @php
                        $modules = [
                            ['icon'=>'fa-users','color'=>'background:linear-gradient(135deg,#2563eb,#1d4ed8)','name'=>'Manajemen Karyawan','desc'=>'CRUD, foto, riwayat kerja'],
                            ['icon'=>'fa-fingerprint','color'=>'background:linear-gradient(135deg,#16a34a,#15803d)','name'=>'Absensi Digital','desc'=>'Check-in/out, rekap bulanan'],
                            ['icon'=>'fa-umbrella-beach','color'=>'background:linear-gradient(135deg,#f59e0b,#d97706)','name'=>'Manajemen Cuti','desc'=>'Pengajuan & persetujuan online'],
                            ['icon'=>'fa-money-bill-wave','color'=>'background:linear-gradient(135deg,#7c3aed,#6d28d9)','name'=>'Penggajian (Payroll)','desc'=>'Otomatis + BPJS + PPh 21'],
                            ['icon'=>'fa-chart-line','color'=>'background:linear-gradient(135deg,#dc2626,#b91c1c)','name'=>'Penilaian KPI','desc'=>'Target, realisasi, predikat'],
                            ['icon'=>'fa-user-plus','color'=>'background:linear-gradient(135deg,#0891b2,#0e7490)','name'=>'Rekrutmen','desc'=>'Lowongan & seleksi pelamar'],
                        ];
                    @endphp
                    @foreach($modules as $m)
                    <div class="module-item">
                        <div class="module-icon" style="{{ $m['color'] }}">
                            <i class="fa-solid {{ $m['icon'] }}" style="color:#fff;"></i>
                        </div>
                        <div>
                            <div class="module-name">{{ $m['name'] }}</div>
                            <div class="module-desc">{{ $m['desc'] }}</div>
                        </div>
                        <div class="check-badge"><i class="fa-solid fa-circle-check"></i></div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ══════════════════════════════════════
     MARQUEE BAR
══════════════════════════════════════ -->
<div class="marquee-bar">
    <div class="marquee-track" id="marqueeTrack">
        @php
            $items = ['Manajemen Karyawan','Absensi Digital','Pengajuan Cuti Online','Payroll Otomatis','Penilaian KPI','Rekrutmen Online','Reimbursement','Shift Management','Master Data','Laporan & Analitik'];
        @endphp
        @foreach(array_merge($items,$items) as $item)
        <div class="marquee-item">
            <i class="fa-solid fa-star" style="color:#fde68a;font-size:0.65rem;"></i>
            {{ $item }}
        </div>
        @endforeach
    </div>
</div>


<!-- ══════════════════════════════════════
     TENTANG
══════════════════════════════════════ -->
<section id="tentang" style="padding:100px 0;background:#f8fafc;">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <div class="section-label"><i class="fa-solid fa-university me-2"></i>Tentang Universitas</div>
                <h2 class="section-title mb-4">Universitas Dian Nusantara — UNDIRA</h2>
                <p class="section-desc mb-4">
                    Universitas Dian Nusantara (UNDIRA) adalah perguruan tinggi swasta yang berkomitmen menghadirkan pendidikan berkualitas tinggi di Indonesia. Sistem HRIS ini dirancang khusus untuk mendukung operasional manajemen sumber daya manusia UNDIRA secara efisien dan modern.
                </p>
                <div class="d-flex flex-column gap-3">
                    @foreach([
                        ['fa-bullseye','Misi','Mewujudkan tata kelola SDM yang transparan, efisien, dan akuntabel'],
                        ['fa-eye','Visi','Menjadi universitas terdepan dengan sistem manajemen SDM berbasis teknologi'],
                        ['fa-gem','Nilai','Integritas, profesionalisme, inovasi, dan pelayanan prima'],
                    ] as $v)
                    <div class="d-flex gap-3 align-items-start">
                        <div style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#2563eb,#7c3aed);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fa-solid {{ $v[0] }}" style="color:#fff;font-size:0.9rem;"></i>
                        </div>
                        <div>
                            <div style="font-weight:700;font-size:0.9rem;color:var(--dark);">{{ $v[1] }}</div>
                            <div style="font-size:0.83rem;color:var(--text-muted);line-height:1.5;">{{ $v[2] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    @foreach([
                        ['fa-shield-halved','#eff6ff','#2563eb','Keamanan Data','Role-based access control untuk setiap level jabatan'],
                        ['fa-bolt','#fefce8','#d97706','Real-time','Data absensi dan laporan diperbarui secara langsung'],
                        ['fa-mobile-screen','#f3e8ff','#9333ea','Responsif','Dapat diakses dari desktop, tablet, maupun smartphone'],
                        ['fa-file-export','#fff7ed','#ea580c','Ekspor Data','Unduh laporan dalam format Excel dan PDF'],
                        ['fa-chart-pie','#f0fdf4','#16a34a','Analitik','Dashboard dengan grafik statistik SDM terkini'],
                        ['fa-headset','#fef2f2','#dc2626','Dukungan','Sistem terintegrasi dengan panduan penggunaan lengkap'],
                    ] as $f)
                    <div class="col-md-4 col-6">
                        <div class="p-4 rounded-3 h-100" style="background:{{ $f[1] }};border:1px solid {{ $f[1] }};">
                            <div style="width:40px;height:40px;border-radius:10px;background:{{ $f[2] }}20;display:flex;align-items:center;justify-content:center;margin-bottom:12px;">
                                <i class="fa-solid {{ $f[0] }}" style="color:{{ $f[2] }};"></i>
                            </div>
                            <div style="font-weight:700;font-size:0.88rem;color:var(--dark);">{{ $f[3] }}</div>
                            <div style="font-size:0.78rem;color:var(--text-muted);margin-top:4px;line-height:1.5;">{{ $f[4] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ══════════════════════════════════════
     STATS
══════════════════════════════════════ -->
<section class="stats-section">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-number">{{ $stats['total_karyawan'] }}<span>+</span></div>
                    <div class="stat-label"><i class="fa-solid fa-users me-2"></i>Karyawan Aktif</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-number">{{ $stats['total_departemen'] }}</div>
                    <div class="stat-label"><i class="fa-solid fa-building me-2"></i>Departemen</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-number">{{ $stats['total_lowongan'] }}</div>
                    <div class="stat-label"><i class="fa-solid fa-briefcase me-2"></i>Lowongan Aktif</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-number">10<span>+</span></div>
                    <div class="stat-label"><i class="fa-solid fa-th-large me-2"></i>Modul Terintegrasi</div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ══════════════════════════════════════
     FITUR
══════════════════════════════════════ -->
<section id="fitur" style="padding:100px 0;">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label"><i class="fa-solid fa-th-large me-2"></i>Fitur Unggulan</div>
            <h2 class="section-title mb-3">Semua Kebutuhan SDM dalam Satu Platform</h2>
            <p class="section-desc mx-auto">Sistem HRIS UNDIRA dirancang untuk menyederhanakan dan mengotomatisasi seluruh proses manajemen sumber daya manusia.</p>
        </div>
        <div class="row g-4">
            @php
                $features = [
                    ['fa-id-badge',     'linear-gradient(135deg,#dbeafe,#bfdbfe)', '#2563eb', 'Manajemen Karyawan',    'Data karyawan lengkap, foto profil, riwayat jabatan, dan pengelolaan kontrak kerja secara digital.'],
                    ['fa-fingerprint',  'linear-gradient(135deg,#dcfce7,#bbf7d0)', '#16a34a', 'Absensi Digital',       'Check-in/out real-time, rekap bulanan otomatis, laporan keterlambatan, dan integrasi data kehadiran.'],
                    ['fa-umbrella-beach','linear-gradient(135deg,#fef3c7,#fde68a)','#d97706', 'Manajemen Cuti',        'Pengajuan cuti online, workflow persetujuan multi-level, histori cuti, dan sisa kuota per tahun.'],
                    ['fa-money-bill-wave','linear-gradient(135deg,#f3e8ff,#e9d5ff)','#7c3aed','Payroll Otomatis',      'Perhitungan gaji, BPJS, PPh 21, lembur, dan slip gaji digital yang bisa dicetak kapan saja.'],
                    ['fa-chart-line',   'linear-gradient(135deg,#fee2e2,#fecaca)', '#dc2626', 'Penilaian KPI',         'Tetapkan target, input realisasi, hitung nilai otomatis, dan pantau predikat kinerja per kuartal.'],
                    ['fa-user-plus',    'linear-gradient(135deg,#e0f2fe,#bae6fd)', '#0284c7', 'Rekrutmen Online',      'Buka lowongan, kelola pelamar, update status seleksi dari CV hingga penerimaan dalam satu tampilan.'],
                    ['fa-receipt',      'linear-gradient(135deg,#fff7ed,#fed7aa)', '#ea580c', 'Reimbursement',         'Ajukan klaim biaya perjalanan, makan, dan kesehatan dengan upload bukti digital dan pelacakan status.'],
                    ['fa-clock',        'linear-gradient(135deg,#f0fdf4,#bbf7d0)', '#15803d', 'Shift Management',      'Atur jadwal shift kerja, toleransi keterlambatan, dan penugasan shift per karyawan dengan mudah.'],
                    ['fa-database',     'linear-gradient(135deg,#f1f5f9,#e2e8f0)', '#475569', 'Master Data',           'Kelola departemen, jabatan, jenis cuti, pengguna, dan hak akses berbasis role dengan aman.'],
                ];
            @endphp
            @foreach($features as $f)
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon-wrap" style="background:{{ $f[1] }}">
                        <i class="fa-solid {{ $f[0] }}" style="color:{{ $f[2] }};"></i>
                    </div>
                    <div class="feature-title">{{ $f[3] }}</div>
                    <p class="feature-desc">{{ $f[4] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


<!-- ══════════════════════════════════════
     LOWONGAN KERJA
══════════════════════════════════════ -->
<section id="lowongan" style="padding:100px 0;background:#f8fafc;">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label"><i class="fa-solid fa-briefcase me-2"></i>Karir & Rekrutmen</div>
            <h2 class="section-title mb-3">Lowongan Kerja Tersedia</h2>
            <p class="section-desc mx-auto">Bergabunglah bersama tim Universitas Dian Nusantara. Temukan posisi yang sesuai dengan keahlian dan passion Anda.</p>
        </div>

        @if($lowongan->count() > 0)
        <div class="row g-4">
            @foreach($lowongan as $l)
            @php
                $hariSisa = \Carbon\Carbon::today()->diffInDays($l->tanggal_tutup, false);
                $isUrgent = $hariSisa <= 7;
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="lowongan-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="dept-badge">
                            <i class="fa-solid fa-building fa-xs"></i>
                            {{ $l->departemen?->nama_departemen ?? 'Umum' }}
                        </div>
                        <span class="job-type-badge job-type-{{ $l->jenis_pekerjaan }}">
                            {{ str_replace('_',' ',ucfirst($l->jenis_pekerjaan)) }}
                        </span>
                    </div>

                    <h5 style="font-weight:800;font-size:1rem;color:var(--dark);margin-bottom:8px;line-height:1.3;">
                        {{ $l->judul_posisi }}
                    </h5>

                    @if($l->jabatan)
                    <p style="font-size:0.83rem;color:var(--text-muted);margin-bottom:12px;">
                        <i class="fa-solid fa-sitemap me-1"></i>{{ $l->jabatan->nama_jabatan }}
                    </p>
                    @endif

                    <p style="font-size:0.83rem;color:var(--text-muted);line-height:1.6;margin-bottom:16px;">
                        {{ Str::limit($l->deskripsi_pekerjaan, 100) }}
                    </p>

                    <div class="d-flex flex-wrap gap-2 mb-4">
                        @if($l->gaji_min && $l->gaji_max)
                        <span style="background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;border-radius:8px;padding:4px 10px;font-size:0.75rem;font-weight:600;">
                            <i class="fa-solid fa-money-bill me-1"></i>
                            Rp {{ number_format($l->gaji_min/1000000,1) }}jt – {{ number_format($l->gaji_max/1000000,1) }}jt
                        </span>
                        @endif
                        <span class="deadline-badge {{ $isUrgent ? 'urgent' : '' }}">
                            <i class="fa-solid fa-clock me-1"></i>
                            @if($hariSisa <= 0)
                                Terakhir hari ini!
                            @elseif($isUrgent)
                                Tutup {{ $hariSisa }} hari lagi
                            @else
                                Tutup {{ $l->tanggal_tutup->format('d M Y') }}
                            @endif
                        </span>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('pelamar.apply', $l) }}" class="btn flex-fill" style="background:linear-gradient(135deg,#2563eb,#7c3aed);color:#fff;border-radius:10px;font-size:0.85rem;font-weight:600;padding:9px 16px;text-align:center;text-decoration:none;transition:all 0.2s;">
                            <i class="fa-solid fa-paper-plane me-1"></i>Lamar Sekarang
                        </a>
                        <button class="btn" style="border:1px solid #e2e8f0;color:var(--text-muted);border-radius:10px;padding:9px 14px;font-size:0.85rem;" data-bs-toggle="modal" data-bs-target="#modalLowongan{{ $l->id }}">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Modal Detail Lowongan -->
            <div class="modal fade" id="modalLowongan{{ $l->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content" style="border-radius:16px;border:none;">
                        <div class="modal-header" style="background:linear-gradient(135deg,#1e3a8a,#7c3aed);border-radius:16px 16px 0 0;border:none;padding:24px 28px;">
                            <div>
                                <h5 class="modal-title text-white fw-bold mb-1">{{ $l->judul_posisi }}</h5>
                                <small class="text-white opacity-75">{{ $l->departemen?->nama_departemen }} &bull; {{ str_replace('_',' ',ucfirst($l->jenis_pekerjaan)) }}</small>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body" style="padding:28px;">
                            <div class="row g-3 mb-4">
                                @if($l->gaji_min)<div class="col-auto"><span style="background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;border-radius:8px;padding:6px 14px;font-size:0.82rem;font-weight:600;"><i class="fa-solid fa-money-bill me-1"></i>Rp {{ number_format($l->gaji_min/1000000,1) }}jt – {{ number_format($l->gaji_max/1000000,1) }}jt</span></div>@endif
                                <div class="col-auto"><span style="background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe;border-radius:8px;padding:6px 14px;font-size:0.82rem;font-weight:600;"><i class="fa-solid fa-users me-1"></i>{{ $l->jumlah_dibutuhkan }} Posisi</span></div>
                                <div class="col-auto"><span style="background:#fff7ed;color:#ea580c;border:1px solid #fed7aa;border-radius:8px;padding:6px 14px;font-size:0.82rem;font-weight:600;"><i class="fa-solid fa-clock me-1"></i>Tutup {{ $l->tanggal_tutup->format('d M Y') }}</span></div>
                            </div>
                            <h6 class="fw-bold mb-2">Deskripsi Pekerjaan</h6>
                            <div style="white-space:pre-line;font-size:0.9rem;color:var(--text-muted);line-height:1.7;background:#f8fafc;border-radius:10px;padding:16px;margin-bottom:20px;">{{ $l->deskripsi_pekerjaan }}</div>
                            <h6 class="fw-bold mb-2">Persyaratan</h6>
                            <div style="white-space:pre-line;font-size:0.9rem;color:var(--text-muted);line-height:1.7;background:#f8fafc;border-radius:10px;padding:16px;">{{ $l->persyaratan }}</div>
                        </div>
                        <div class="modal-footer" style="padding:20px 28px;">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                            <a href="{{ route('pelamar.apply', $l) }}" class="btn text-white" style="background:linear-gradient(135deg,#2563eb,#7c3aed);border-radius:10px;font-weight:600;">
                                <i class="fa-solid fa-paper-plane me-1"></i>Lamar Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-5">
            <div style="width:80px;height:80px;background:#f1f5f9;border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                <i class="fa-solid fa-briefcase" style="font-size:2rem;color:#94a3b8;"></i>
            </div>
            <h5 style="color:var(--dark);font-weight:700;">Belum Ada Lowongan Tersedia</h5>
            <p style="color:var(--text-muted);font-size:0.9rem;">Pantau terus halaman ini untuk lowongan terbaru dari Universitas Dian Nusantara.</p>
            <a href="{{ route('login') }}" class="btn mt-2" style="background:linear-gradient(135deg,#2563eb,#7c3aed);color:#fff;border-radius:10px;font-weight:600;">
                <i class="fa-solid fa-bell me-1"></i>Aktifkan Notifikasi
            </a>
        </div>
        @endif
    </div>
</section>


<!-- ══════════════════════════════════════
     PENGUMUMAN
══════════════════════════════════════ -->
@if($pengumuman->count() > 0)
<section id="pengumuman" style="padding:100px 0;">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-4">
                <div class="section-label"><i class="fa-solid fa-bullhorn me-2"></i>Pengumuman</div>
                <h2 class="section-title mb-3">Info & Pengumuman Terbaru</h2>
                <p class="section-desc mb-4">Informasi penting dari manajemen Universitas Dian Nusantara untuk seluruh civitas akademika.</p>
                <a href="{{ route('login') }}" class="btn" style="background:linear-gradient(135deg,#2563eb,#7c3aed);color:#fff;border-radius:10px;font-weight:600;padding:12px 24px;">
                    <i class="fa-solid fa-right-to-bracket me-2"></i>Login untuk Lebih Banyak
                </a>
            </div>
            <div class="col-lg-8">
                @php $badgeMap = ['urgent'=>'danger','tinggi'=>'warning','normal'=>'primary','rendah'=>'secondary']; @endphp
                @foreach($pengumuman as $p)
                <div class="announcement-card {{ $p->prioritas }}">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-{{ $badgeMap[$p->prioritas] ?? 'secondary' }}">{{ ucfirst($p->prioritas) }}</span>
                        <small style="color:var(--text-muted);font-size:0.75rem;">{{ $p->tanggal_mulai->isoFormat('D MMMM Y') }}</small>
                    </div>
                    <h6 style="font-weight:700;color:var(--dark);margin-bottom:6px;">{{ $p->judul }}</h6>
                    <p style="font-size:0.85rem;color:var(--text-muted);line-height:1.6;margin:0;">{{ Str::limit($p->konten, 160) }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif


<!-- ══════════════════════════════════════
     CARA MENDAFTAR
══════════════════════════════════════ -->
<section style="padding:100px 0;background:#f8fafc;">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label"><i class="fa-solid fa-list-ol me-2"></i>Cara Mendaftar</div>
            <h2 class="section-title mb-3">Proses Rekrutmen yang Mudah</h2>
            <p class="section-desc mx-auto">Ikuti langkah berikut untuk bergabung bersama tim Universitas Dian Nusantara.</p>
        </div>
        <div class="row g-4 justify-content-center">
            @php
                $steps = [
                    ['1','fa-magnifying-glass','#2563eb','Pilih Lowongan','Temukan posisi yang sesuai dengan kualifikasi dan minat Anda di halaman lowongan.'],
                    ['2','fa-right-to-bracket','#7c3aed','Masuk ke Sistem','Login atau daftarkan akun Anda untuk mengakses form lamaran secara online.'],
                    ['3','fa-file-pen','#16a34a','Isi Lamaran','Lengkapi data diri, riwayat pendidikan, pengalaman kerja, dan upload dokumen CV.'],
                    ['4','fa-hourglass-half','#d97706','Proses Seleksi','Tim HRD akan menghubungi kandidat terpilih untuk tahapan wawancara dan tes.'],
                    ['5','fa-party-horn','#dc2626','Bergabung!','Selamat bergabung bersama keluarga besar Universitas Dian Nusantara.'],
                ];
            @endphp
            @foreach($steps as $s)
            <div class="col-md-4 col-lg-2" style="text-align:center;">
                <div style="width:60px;height:60px;border-radius:50%;background:{{ $s[2] }};display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 8px 24px {{ $s[2] }}44;">
                    <i class="fa-solid {{ $s[1] }}" style="color:#fff;font-size:1.3rem;"></i>
                </div>
                <div style="font-weight:800;font-size:0.78rem;color:{{ $s[2] }};text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;">Langkah {{ $s[0] }}</div>
                <div style="font-weight:700;font-size:0.92rem;color:var(--dark);margin-bottom:6px;">{{ $s[3] }}</div>
                <p style="font-size:0.8rem;color:var(--text-muted);line-height:1.5;">{{ $s[4] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


<!-- ══════════════════════════════════════
     CTA
══════════════════════════════════════ -->
<section class="cta-section" id="kontak">
    <div class="container position-relative">
        <div class="text-center">
            <div class="d-inline-flex align-items-center gap-2 mb-4" style="background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);border-radius:100px;padding:6px 18px;">
                <i class="fa-solid fa-rocket" style="color:#fde68a;"></i>
                <span style="color:#fff;font-size:0.82rem;font-weight:600;">Platform HRIS Modern</span>
            </div>
            <h2 style="font-size:clamp(2rem,4vw,3rem);font-weight:900;color:#fff;margin-bottom:16px;">
                Siap Bergabung dengan UNDIRA?
            </h2>
            <p style="color:rgba(255,255,255,0.7);font-size:1.05rem;max-width:540px;margin:0 auto 40px;line-height:1.7;">
                Sistem HRIS kami hadir untuk memudahkan seluruh proses SDM. Masuk ke sistem sekarang dan rasakan kemudahannya.
            </p>
            <div class="d-flex justify-content-center flex-wrap gap-3">
                <a href="{{ route('login') }}" style="background:#fff;color:var(--primary);padding:14px 36px;border-radius:12px;font-weight:800;font-size:1rem;text-decoration:none;display:inline-flex;align-items:center;gap:10px;transition:all 0.3s;box-shadow:0 8px 30px rgba(0,0,0,0.2);" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    Masuk ke Sistem HRIS
                </a>
                <a href="#lowongan" style="background:rgba(255,255,255,0.1);color:#fff;padding:14px 28px;border-radius:12px;font-weight:600;font-size:1rem;text-decoration:none;display:inline-flex;align-items:center;gap:10px;border:1px solid rgba(255,255,255,0.25);transition:all 0.3s;" onmouseover="this.style.background='rgba(255,255,255,0.2)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'">
                    <i class="fa-solid fa-briefcase"></i>
                    Lihat Lowongan
                </a>
            </div>
            <div class="row justify-content-center mt-5 g-4">
                @foreach([['fa-envelope','hris@undira.ac.id'],['fa-phone','(021) 5877-3744'],['fa-location-dot','Jakarta Barat, DKI Jakarta']] as $c)
                <div class="col-auto">
                    <div style="color:rgba(255,255,255,0.7);font-size:0.88rem;display:flex;align-items:center;gap:8px;">
                        <i class="fa-solid {{ $c[0] }}" style="color:#a5b4fc;"></i>{{ $c[1] }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>


<!-- ══════════════════════════════════════
     FOOTER
══════════════════════════════════════ -->
<footer>
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="{{ asset('images/logo-undira.png') }}" alt="Universitas Dian Nusantara" style="height:42px;width:auto;object-fit:contain;filter:brightness(0) invert(1);">
                    <div>
                        <div class="footer-logo-txt">Universitas Dian Nusantara</div>
                        <div style="color:rgba(255,255,255,0.4);font-size:0.72rem;text-transform:uppercase;letter-spacing:1px;">HRIS System</div>
                    </div>
                </div>
                <p class="footer-desc">
                    Human Resource Information System resmi Universitas Dian Nusantara (UNDIRA) — platform terintegrasi untuk manajemen SDM yang efisien dan modern.
                </p>
                <div class="d-flex gap-2 mt-4">
                    <a href="#" class="social-btn"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="social-btn"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="#" class="social-btn"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#" class="social-btn"><i class="fa-brands fa-youtube"></i></a>
                    <a href="#" class="social-btn"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="footer-title">Navigasi</div>
                <a href="#tentang" class="footer-link">Tentang</a>
                <a href="#fitur" class="footer-link">Fitur Sistem</a>
                <a href="#lowongan" class="footer-link">Lowongan Kerja</a>
                <a href="#pengumuman" class="footer-link">Pengumuman</a>
                <a href="{{ route('login') }}" class="footer-link">Login Sistem</a>
            </div>
            <div class="col-6 col-lg-2">
                <div class="footer-title">Modul HRIS</div>
                <a href="{{ route('login') }}" class="footer-link">Karyawan</a>
                <a href="{{ route('login') }}" class="footer-link">Absensi</a>
                <a href="{{ route('login') }}" class="footer-link">Cuti</a>
                <a href="{{ route('login') }}" class="footer-link">Payroll</a>
                <a href="{{ route('login') }}" class="footer-link">KPI & Kinerja</a>
            </div>
            <div class="col-lg-4">
                <div class="footer-title">Kontak Kami</div>
                @if($settings->alamat)
                <div class="d-flex gap-3 align-items-start mb-3">
                    <div style="width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,0.07);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa-solid fa-location-dot" style="color:rgba(255,255,255,0.5);font-size:0.85rem;"></i>
                    </div>
                    <span style="color:rgba(255,255,255,0.55);font-size:0.85rem;line-height:1.5;">{{ $settings->alamat }}</span>
                </div>
                @endif
                @if($settings->telepon)
                <div class="d-flex gap-3 align-items-start mb-3">
                    <div style="width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,0.07);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa-solid fa-phone" style="color:rgba(255,255,255,0.5);font-size:0.85rem;"></i>
                    </div>
                    <span style="color:rgba(255,255,255,0.55);font-size:0.85rem;line-height:1.5;">{{ $settings->telepon }}</span>
                </div>
                @endif
                @if($settings->email)
                <div class="d-flex gap-3 align-items-start mb-3">
                    <div style="width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,0.07);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa-solid fa-envelope" style="color:rgba(255,255,255,0.5);font-size:0.85rem;"></i>
                    </div>
                    <span style="color:rgba(255,255,255,0.55);font-size:0.85rem;line-height:1.5;">{{ $settings->email }}</span>
                </div>
                @endif
                @if($settings->website)
                <div class="d-flex gap-3 align-items-start mb-3">
                    <div style="width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,0.07);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa-solid fa-globe" style="color:rgba(255,255,255,0.5);font-size:0.85rem;"></i>
                    </div>
                    <span style="color:rgba(255,255,255,0.55);font-size:0.85rem;line-height:1.5;">{{ $settings->website }}</span>
                </div>
                @endif

                <!-- Sosial Media -->
                @if($settings->facebook_url || $settings->instagram_url || $settings->youtube_url || $settings->linkedin_url)
                <div class="mt-4">
                    <div class="footer-title" style="font-size:0.8rem;margin-bottom:10px;">Sosial Media</div>
                    <div class="d-flex gap-2">
                        @if($settings->facebook_url)
                        <a href="{{ $settings->facebook_url }}" target="_blank" style="width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,0.1);display:flex;align-items:center;justify-content:center;text-decoration:none;">
                            <i class="fa-brands fa-facebook" style="color:rgba(255,255,255,0.6);font-size:0.9rem;"></i>
                        </a>
                        @endif
                        @if($settings->instagram_url)
                        <a href="{{ $settings->instagram_url }}" target="_blank" style="width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,0.1);display:flex;align-items:center;justify-content:center;text-decoration:none;">
                            <i class="fa-brands fa-instagram" style="color:rgba(255,255,255,0.6);font-size:0.9rem;"></i>
                        </a>
                        @endif
                        @if($settings->youtube_url)
                        <a href="{{ $settings->youtube_url }}" target="_blank" style="width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,0.1);display:flex;align-items:center;justify-content:center;text-decoration:none;">
                            <i class="fa-brands fa-youtube" style="color:rgba(255,255,255,0.6);font-size:0.9rem;"></i>
                        </a>
                        @endif
                        @if($settings->linkedin_url)
                        <a href="{{ $settings->linkedin_url }}" target="_blank" style="width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,0.1);display:flex;align-items:center;justify-content:center;text-decoration:none;">
                            <i class="fa-brands fa-linkedin" style="color:rgba(255,255,255,0.6);font-size:0.9rem;"></i>
                        </a>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
        <div class="footer-bottom">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="footer-bottom-txt">
                    © {{ $settings->tahun_copyright ?? date('Y') }} {{ $settings->nama_institusi }} — {{ $settings->nama_sistem }}. {{ $settings->footer_teks ?? 'All rights reserved.' }}
                </div>
                <div class="d-flex gap-3">
                    <a href="#" style="color:rgba(255,255,255,0.35);font-size:0.8rem;text-decoration:none;">Kebijakan Privasi</a>
                    <a href="#" style="color:rgba(255,255,255,0.35);font-size:0.8rem;text-decoration:none;">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </div>
</footer>


<!-- Scroll to Top -->
<button class="scroll-top" id="scrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})">
    <i class="fa-solid fa-chevron-up"></i>
</button>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Navbar scroll
    const nav = document.getElementById('mainNav');
    window.addEventListener('scroll', () => {
        nav.classList.toggle('scrolled', window.scrollY > 50);
        document.getElementById('scrollTop').classList.toggle('visible', window.scrollY > 400);
    });

    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            const target = document.querySelector(a.getAttribute('href'));
            if (target) { e.preventDefault(); target.scrollIntoView({behavior:'smooth', block:'start'}); }
        });
    });

    // Counter animation
    function animateCounter(el, target) {
        let current = 0;
        const step = Math.ceil(target / 40);
        const timer = setInterval(() => {
            current = Math.min(current + step, target);
            el.textContent = current + (el.dataset.suffix || '');
            if (current >= target) clearInterval(timer);
        }, 40);
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.querySelectorAll('.stat-number').forEach(el => {
                    const num = parseInt(el.textContent);
                    if (!isNaN(num)) animateCounter(el, num);
                });
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });

    const statsSection = document.querySelector('.stats-section');
    if (statsSection) observer.observe(statsSection);
</script>
</body>
</html>
