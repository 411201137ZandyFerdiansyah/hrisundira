@extends('layouts.app')
@section('title', 'Cuti dan Izin')
@section('page-title', 'Cuti & Izin')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet" />
<style>
.summary-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border: none;
    border-radius: 12px;
}
.summary-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
}
.summary-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
}
.table-modern {
    border-radius: 12px;
    overflow: hidden;
}
.table-modern thead {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}
.table-modern thead th {
    border: none;
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 1rem;
}
.table-modern tbody tr {
    transition: background-color 0.2s ease;
}
.table-modern tbody tr:hover {
    background-color: #f8f9ff;
}
.table-modern tbody tr:nth-child(even) {
    background-color: #fafbff;
}
.table-modern tbody tr:nth-child(even):hover {
    background-color: #f8f9ff;
}
.employee-avatar {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.9rem;
}
.badge-modern {
    padding: 0.5rem 0.75rem;
    border-radius: 8px;
    font-weight: 500;
    font-size: 0.8rem;
}
.bg-purple {
    background-color: #9b59b6 !important;
    color: white !important;
}
.bg-pink {
    background-color: #e91e63 !important;
    color: white !important;
}
.nav-tabs-modern {
    border: none;
    background: white;
    border-radius: 12px;
    padding: 0.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.nav-tabs-modern .nav-link {
    border: none;
    border-radius: 8px;
    padding: 0.75rem 1.25rem;
    color: #6c757d;
    font-weight: 500;
    transition: all 0.2s ease;
}
.nav-tabs-modern .nav-link:hover {
    background-color: #f8f9ff;
    color: #667eea;
}
.nav-tabs-modern .nav-link.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}
.btn-modern {
    border-radius: 8px;
    padding: 0.5rem 1rem;
    font-weight: 500;
    transition: all 0.2s ease;
}
.btn-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
.filter-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.empty-state {
    padding: 4rem 2rem;
    text-align: center;
}
.empty-state-icon {
    font-size: 5rem;
    color: #dee2e6;
    margin-bottom: 1.5rem;
}
.pagination-modern .page-link {
    border: 1px solid #dee2e6;
    border-radius: 8px;
    margin: 0 2px;
    color: #667eea;
    font-weight: 500;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}
.pagination-modern .page-link:hover {
    background-color: #f8f9ff;
    color: #667eea;
    border-color: #667eea;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
}
.pagination-modern .page-item.active .page-link {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    z-index: 2;
}
.pagination-modern .page-item.disabled .page-link {
    background-color: #f8f9fa;
    color: #6c757d;
    border-color: #dee2e6;
}
.pagination-modern .page-item.selected .page-link {
    background-color: #ffc107;
    color: #000;
    border-color: #ffc107;
    animation: pulse 1.5s infinite;
}
@keyframes pulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.4); }
    50% { box-shadow: 0 0 0 8px rgba(255, 193, 7, 0); }
}
.pagination-info {
    color: #6c757d;
    font-size: 0.875rem;
}
.pagination-confirm-btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 8px;
    padding: 0.5rem 1.25rem;
    font-weight: 500;
    transition: all 0.3s ease;
    display: none;
}
.pagination-confirm-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}
.pagination-confirm-btn.show {
    display: inline-flex;
    align-items: center;
}
.pagination-loading {
    display: none;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(255, 255, 255, 0.9);
    padding: 1rem 2rem;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    z-index: 1000;
}
.pagination-loading.show {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
@media (max-width: 768px) {
    .table-responsive {
        display: block;
    }
    .table-modern {
        display: none;
    }
    .mobile-card {
        display: block;
    }
}
@media (min-width: 769px) {
    .mobile-card {
        display: none;
    }
}
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #2c3e50;">Cuti & Izin</h4>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">Kelola pengajuan cuti dan izin karyawan</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-success btn-modern" data-bs-toggle="modal" data-bs-target="#importModalcuti_izin">
                <i class="fa-solid fa-file-excel me-1"></i> Import
            </button>
            <a href="{{ route('cuti.create') }}" class="btn btn-primary btn-modern">
                <i class="fa-solid fa-plus me-1"></i> Ajukan Cuti
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card summary-card shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="summary-icon bg-primary bg-opacity-10 text-primary me-3">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div>
                        <div class="text-muted small mb-1">Total Pengajuan</div>
                        <div class="fw-bold fs-4">{{ $summary['total'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="summary-icon bg-warning bg-opacity-10 text-warning me-3">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div>
                        <div class="text-muted small mb-1">Menunggu Approval</div>
                        <div class="fw-bold fs-4">{{ $summary['pending'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="summary-icon bg-success bg-opacity-10 text-success me-3">
                        <i class="fa-solid fa-check-circle"></i>
                    </div>
                    <div>
                        <div class="text-muted small mb-1">Disetujui</div>
                        <div class="fw-bold fs-4">{{ $summary['disetujui'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="summary-icon bg-danger bg-opacity-10 text-danger me-3">
                        <i class="fa-solid fa-times-circle"></i>
                    </div>
                    <div>
                        <div class="text-muted small mb-1">Ditolak</div>
                        <div class="fw-bold fs-4">{{ $summary['ditolak'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card filter-card mb-4">
        <div class="card-body py-3">
            <form method="GET" class="row g-3">
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-sm select2">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="bulan" class="form-select form-select-sm select2">
                        <option value="">Semua Bulan</option>
                        @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $n)
                            <option value="{{ $i+1 }}" {{ request('bulan') == $i+1 ? 'selected' : '' }}>{{ $n }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="tahun" class="form-select form-select-sm select2">
                        <option value="">Semua Tahun</option>
                        @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                            <option value="{{ $y }}" {{ request('tahun', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="karyawan_id" class="form-select form-select-sm select2">
                        <option value="">Semua Karyawan</option>
                        @foreach($karyawan_list as $k)
                            <option value="{{ $k->id }}" {{ request('karyawan_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-modern flex-fill">
                        <i class="fa-solid fa-search me-1"></i> Filter
                    </button>
                    <a href="{{ route('cuti-izin.index') }}" class="btn btn-outline-secondary btn-modern">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

@php
    $user = auth()->user();
    $isAtasan = $user->canApproveByJabatan();
@endphp

    <!-- Modern Tabs -->
    <ul class="nav nav-tabs-modern mb-4" id="cutiTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="saya-tab" data-bs-toggle="tab" data-bs-target="#saya" type="button" role="tab">
                <i class="fa-solid fa-user me-2"></i> Pengajuan Saya
                <span class="badge bg-white text-primary ms-2 rounded-pill">{{ $cutiSaya->total() }}</span>
            </button>
        </li>
        @if($isAtasan)
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="lain-tab" data-bs-toggle="tab" data-bs-target="#lain" type="button" role="tab">
                <i class="fa-solid fa-users me-2"></i> Pengajuan Karyawan Lain
                <span class="badge bg-white text-warning ms-2 rounded-pill">{{ $cutiLain->total() }}</span>
            </button>
        </li>
        @endif
    </ul>

    <div class="tab-content" id="cutiTabContent">
        <!-- Tab Pengajuan Saya -->
        <div class="tab-pane fade show active" id="saya" role="tabpanel">
            <div class="card shadow-sm" style="border-radius: 12px; border: none;">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern mb-0">
                            <thead>
                                <tr>
                                    <th>No. Pengajuan</th>
                                    <th>Jenis Cuti/Izin</th>
                                    <th>Periode</th>
                                    <th>Durasi</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cutiSaya as $c)
                                <tr>
                                    <td>
                                        <code class="bg-light px-2 py-1 rounded" style="font-size: 0.8rem;">{{ $c->no_cuti }}</code>
                                    </td>
                                    <td>
                                        @php
                                            $badgeColor = 'bg-secondary';
                                            $jenis = strtolower($c->jenisCuti->nama_cuti);
                                            if(str_contains($jenis, 'cuti tahunan')) $badgeColor = 'bg-success';
                                            elseif(str_contains($jenis, 'izin sakit')) $badgeColor = 'bg-danger';
                                            elseif(str_contains($jenis, 'izin lainnya')) $badgeColor = 'bg-info';
                                            elseif(str_contains($jenis, 'tugas dinas')) $badgeColor = 'bg-purple';
                                            elseif(str_contains($jenis, 'cuti melahirkan')) $badgeColor = 'bg-pink';
                                            elseif(str_contains($jenis, 'cuti bersama')) $badgeColor = 'bg-warning';
                                        @endphp
                                        <span class="badge badge-modern {{ $badgeColor }}">{{ $c->jenisCuti->nama_cuti }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold" style="font-size: 0.85rem;">{{ $c->tanggal_mulai->format('d M Y') }}</div>
                                        <small class="text-muted">s/d {{ $c->tanggal_selesai->format('d M Y') }}</small>
                                    </td>
                                    <td>
                                        <span class="badge badge-modern bg-light text-dark border">
                                            <i class="fa-regular fa-calendar me-1"></i> {{ $c->jumlah_hari }} Hari
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $statusColor = 'bg-secondary';
                                            if($c->status === 'pending') $statusColor = 'bg-warning';
                                            elseif($c->status === 'disetujui') $statusColor = 'bg-success';
                                            elseif($c->status === 'ditolak') $statusColor = 'bg-danger';
                                            elseif($c->status === 'dibatalkan') $statusColor = 'bg-secondary';
                                        @endphp
                                        <span class="badge badge-modern {{ $statusColor }}">
                                            @if($c->status === 'pending') Menunggu
                                            @elseif($c->status === 'disetujui') Disetujui
                                            @elseif($c->status === 'ditolak') Ditolak
                                            @elseif($c->status === 'dibatalkan') Dibatalkan
                                            @else {{ ucfirst($c->status) }}
                                            @endif
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-outline-primary btn-sm btn-modern dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <i class="fa-solid fa-ellipsis-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li><a class="dropdown-item" href="{{ route('cuti.show', $c) }}"><i class="fa-solid fa-eye me-2"></i>Lihat Detail</a></li>
                                                @if($c->status === 'pending')
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item text-danger" href="#" onclick="cancelCuti({{ $c->id }})"><i class="fa-solid fa-ban me-2"></i>Batalkan</a></li>
                                                @endif
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <div class="empty-state-icon">
                                                <i class="fa-regular fa-calendar-xmark"></i>
                                            </div>
                                            <h5 class="text-muted mb-2">Belum Ada Pengajuan</h5>
                                            <p class="text-muted small">Ajukan cuti pertama Anda sekarang.</p>
                                            <a href="{{ route('cuti.create') }}" class="btn btn-primary btn-modern mt-2">
                                                <i class="fa-solid fa-plus me-1"></i> Ajukan Cuti
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($cutiSaya->hasPages())
                    <div class="card-footer border-0 bg-white position-relative">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div class="pagination-info">
                                <i class="fa-solid fa-file-lines me-2"></i>
                                Menampilkan {{ $cutiSaya->firstItem() }}–{{ $cutiSaya->lastItem() }} dari {{ $cutiSaya->total() }} data
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <nav>
                                    {{ $cutiSaya->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
                                </nav>
                                <button type="button" class="pagination-confirm-btn" id="paginationConfirmBtn">
                                    <i class="fa-solid fa-arrow-right me-2"></i>Tampilkan Halaman
                                </button>
                            </div>
                        </div>
                        <div class="pagination-loading" id="paginationLoading">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <span class="fw-semibold">Memuat halaman...</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Tab Pengajuan Karyawan Lain -->
        @if($isAtasan)
        <div class="tab-pane fade" id="lain" role="tabpanel">
            <div class="card shadow-sm" style="border-radius: 12px; border: none;">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern mb-0">
                            <thead>
                                <tr>
                                    <th>No. Pengajuan</th>
                                    <th>Karyawan</th>
                                    <th>Jenis Cuti/Izin</th>
                                    <th>Periode</th>
                                    <th>Durasi</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cutiLain as $c)
                                <tr>
                                    <td>
                                        <code class="bg-light px-2 py-1 rounded" style="font-size: 0.8rem;">{{ $c->no_cuti }}</code>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @php
                                                $initials = collect(explode(' ', $c->karyawan->nama_lengkap))->map(fn($n) => strtoupper(substr($n, 0, 1)))->take(2)->implode('');
                                            @endphp
                                            <div class="employee-avatar me-2">{{ $initials }}</div>
                                            <div>
                                                <div class="fw-semibold" style="font-size: 0.85rem;">{{ $c->karyawan->nama_lengkap }}</div>
                                                <small class="text-muted">{{ $c->karyawan->departemen?->nama_departemen }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $badgeColor = 'bg-secondary';
                                            $jenis = strtolower($c->jenisCuti->nama_cuti);
                                            if(str_contains($jenis, 'cuti tahunan')) $badgeColor = 'bg-success';
                                            elseif(str_contains($jenis, 'izin sakit')) $badgeColor = 'bg-danger';
                                            elseif(str_contains($jenis, 'izin lainnya')) $badgeColor = 'bg-info';
                                            elseif(str_contains($jenis, 'tugas dinas')) $badgeColor = 'bg-purple';
                                            elseif(str_contains($jenis, 'cuti melahirkan')) $badgeColor = 'bg-pink';
                                            elseif(str_contains($jenis, 'cuti bersama')) $badgeColor = 'bg-warning';
                                        @endphp
                                        <span class="badge badge-modern {{ $badgeColor }}">{{ $c->jenisCuti->nama_cuti }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold" style="font-size: 0.85rem;">{{ $c->tanggal_mulai->format('d M Y') }}</div>
                                        <small class="text-muted">s/d {{ $c->tanggal_selesai->format('d M Y') }}</small>
                                    </td>
                                    <td>
                                        <span class="badge badge-modern bg-light text-dark border">
                                            <i class="fa-regular fa-calendar me-1"></i> {{ $c->jumlah_hari }} Hari
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $statusColor = 'bg-secondary';
                                            if($c->status === 'pending') $statusColor = 'bg-warning';
                                            elseif($c->status === 'disetujui') $statusColor = 'bg-success';
                                            elseif($c->status === 'ditolak') $statusColor = 'bg-danger';
                                            elseif($c->status === 'dibatalkan') $statusColor = 'bg-secondary';
                                        @endphp
                                        <span class="badge badge-modern {{ $statusColor }}">
                                            @if($c->status === 'pending') Menunggu
                                            @elseif($c->status === 'disetujui') Disetujui
                                            @elseif($c->status === 'ditolak') Ditolak
                                            @elseif($c->status === 'dibatalkan') Dibatalkan
                                            @else {{ ucfirst($c->status) }}
                                            @endif
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-outline-primary btn-sm btn-modern dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <i class="fa-solid fa-ellipsis-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li><a class="dropdown-item" href="{{ route('cuti.show', $c) }}"><i class="fa-solid fa-eye me-2"></i>Lihat Detail</a></li>
                                                @if($c->status === 'pending')
                                                    @php
                                                        $isApprover = $user->isApproverFor($c->karyawan);
                                                    @endphp
                                                    @if($user->isAdminOrHrd() || $isApprover)
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item text-success" href="#" onclick="approveCuti({{ $c->id }}, 'atasan')"><i class="fa-solid fa-check me-2"></i>Setujui</a></li>
                                                    <li><a class="dropdown-item text-danger" href="#" onclick="rejectCuti({{ $c->id }}, 'atasan')"><i class="fa-solid fa-times me-2"></i>Tolak</a></li>
                                                    @endif
                                                @endif
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <div class="empty-state-icon">
                                                <i class="fa-regular fa-folder-open"></i>
                                            </div>
                                            <h5 class="text-muted mb-2">Tidak Ada Pengajuan</h5>
                                            <p class="text-muted small">Belum ada pengajuan dari karyawan lain.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($cutiLain->hasPages())
                    <div class="card-footer border-0 bg-white position-relative">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div class="pagination-info">
                                <i class="fa-solid fa-file-lines me-2"></i>
                                Menampilkan {{ $cutiLain->firstItem() }}–{{ $cutiLain->lastItem() }} dari {{ $cutiLain->total() }} data
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <nav>
                                    {{ $cutiLain->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
                                </nav>
                                <button type="button" class="pagination-confirm-btn" id="paginationConfirmBtnLain">
                                    <i class="fa-solid fa-arrow-right me-2"></i>Tampilkan Halaman
                                </button>
                            </div>
                        </div>
                        <div class="pagination-loading" id="paginationLoadingLain">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <span class="fw-semibold">Memuat halaman...</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Standardized Import Modal -->
@include('components.import-modal', [
    'title' => 'Import Data Cuti & Izin',
    'routeImport' => route('cuti-izin.import'),
    'routeTemplate' => route('cuti-izin.template'),
    'templateName' => 'Cuti & Izin',
    'maxSize' => 10,
    'acceptedFormats' => '.xlsx,.xls',
    'module' => 'cuti_izin'
])
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap-5',
        width: '100%'
    });

    // Pagination Select-Then-Confirm UX
    let selectedPageUrl = null;
    let selectedPage = null;

    // Prevent default pagination link behavior
    $(document).on('click', '[data-page-link]', function(e) {
        e.preventDefault();
        const $link = $(this);
        const page = $link.data('page');
        const url = $link.attr('href');

        // Remove previous selection
        $('.pagination-modern .page-item').removeClass('selected');
        $('.pagination-modern .page-link').removeClass('selected');

        // Add selection to clicked page
        $link.closest('.page-item').addClass('selected');
        $link.addClass('selected');

        // Store selection
        selectedPageUrl = url;
        selectedPage = page;

        // Show confirm button
        const $wrapper = $link.closest('.card-footer');
        $wrapper.find('.pagination-confirm-btn').addClass('show');

        // Show toast notification
        const toast = bootstrap.Toast.getOrCreateInstance(document.getElementById('paginationToast'));
        if (toast) {
            document.getElementById('paginationToastMessage').textContent = `Halaman ${page} dipilih. Klik "Tampilkan Halaman" untuk berpindah.`;
            toast.show();
        }
    });

    // Confirm button click handler
    $('#paginationConfirmBtn').on('click', function() {
        if (selectedPageUrl) {
            // Show loading
            $('#paginationLoading').addClass('show');

            // Navigate after short delay
            setTimeout(function() {
                window.location.href = selectedPageUrl;
            }, 300);
        }
    });

    $('#paginationConfirmBtnLain').on('click', function() {
        if (selectedPageUrl) {
            // Show loading
            $('#paginationLoadingLain').addClass('show');

            // Navigate after short delay
            setTimeout(function() {
                window.location.href = selectedPageUrl;
            }, 300);
        }
    });

    // Reset selection when clicking elsewhere
    $(document).on('click', function(e) {
        if (!$(e.target).closest('[data-page-link]').length && 
            !$(e.target).closest('.pagination-confirm-btn').length) {
            $('.pagination-modern .page-item').removeClass('selected');
            $('.pagination-modern .page-link').removeClass('selected');
            $('.pagination-confirm-btn').removeClass('show');
            selectedPageUrl = null;
            selectedPage = null;
        }
    });
});

function approveCuti(id, type) {
    Swal.fire({
        title: 'Setujui Pengajuan?',
        text: 'Anda akan menyetujui pengajuan cuti ini.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Setujui',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const route = type === 'atasan' ? `/cuti/${id}/approve-atasan` : `/cuti/${id}/approve-hrd`;
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = route;
            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

function rejectCuti(id, type) {
    Swal.fire({
        title: 'Tolak Pengajuan?',
        text: 'Anda akan menolak pengajuan cuti ini.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Tolak',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const route = type === 'atasan' ? `/cuti/${id}/reject-atasan` : `/cuti/${id}/reject-hrd`;
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = route;
            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

function cancelCuti(id) {
    Swal.fire({
        title: 'Batalkan Pengajuan?',
        text: 'Anda akan membatalkan pengajuan cuti ini.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Batalkan',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/cuti/${id}`;
            form.appendChild(document.createElement('input')).type = 'hidden';
            form.children[0].name = '_method';
            form.children[0].value = 'DELETE';
            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
@endpush

<!-- Toast Container -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100">
    <div id="paginationToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-primary text-white">
            <i class="fa-solid fa-info-circle me-2"></i>
            <strong class="me-auto">Info Pagination</strong>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body" id="paginationToastMessage">
            Halaman dipilih.
        </div>
    </div>
</div>
