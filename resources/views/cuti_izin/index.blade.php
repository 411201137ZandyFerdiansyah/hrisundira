@extends('layouts.app')
@section('title', 'Cuti dan Izin')
@section('page-title', 'Cuti & Izin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Cuti dan Izin</h5>
        <small class="text-muted">Kelola pengajuan cuti</small>
    </div>
    <a href="{{ route('cuti.create') }}" class="btn btn-primary btn-sm">
        <i class="fa-solid fa-plus me-1"></i> Ajukan Cuti
    </a>
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(['pending','disetujui_atasan','disetujui','ditolak','dibatalkan'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="bulan" class="form-select form-select-sm">
                    <option value="">Semua Bulan</option>
                    @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $n)
                        <option value="{{ $i+1 }}" {{ request('bulan') == $i+1 ? 'selected' : '' }}>{{ $n }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="tahun" class="form-select form-select-sm">
                    <option value="">Semua Tahun</option>
                    @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                        <option value="{{ $y }}" {{ request('tahun', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-fill"><i class="fa-solid fa-search"></i></button>
                <a href="{{ route('cuti-izin.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-xmark"></i></a>
            </div>
        </form>
    </div>
</div>

@php
    $user = auth()->user();
    $isAtasan = $user->canApproveByJabatan();
@endphp

<!-- Tabs -->
<ul class="nav nav-tabs mb-3" id="cutiTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="saya-tab" data-bs-toggle="tab" data-bs-target="#saya" type="button" role="tab">
            <i class="fa-solid fa-user me-1"></i> Pengajuan Saya
            <span class="badge bg-primary ms-1">{{ $cutiSaya->total() }}</span>
        </button>
    </li>
    @if($isAtasan)
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="lain-tab" data-bs-toggle="tab" data-bs-target="#lain" type="button" role="tab">
            <i class="fa-solid fa-users me-1"></i> Pengajuan Karyawan Lain
            <span class="badge bg-warning text-dark ms-1">{{ $cutiLain->total() }}</span>
        </button>
    </li>
    @endif
</ul>

<div class="tab-content" id="cutiTabContent">
    <!-- Tab Pengajuan Saya -->
    <div class="tab-pane fade show active" id="saya" role="tabpanel">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold"><i class="fa-solid fa-calendar-xmark me-1"></i> Cuti Saya</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No. Cuti</th>
                            <th>Jenis</th>
                            <th>Periode</th>
                            <th>Hari</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cutiSaya as $c)
                        <tr>
                            <td><code>{{ $c->no_cuti }}</code></td>
                            <td style="font-size:0.85rem;">{{ $c->jenisCuti->nama_cuti }}</td>
                            <td style="font-size:0.82rem;">
                                {{ $c->tanggal_mulai->format('d M Y') }}<br>
                                <small class="text-muted">s/d {{ $c->tanggal_selesai->format('d M Y') }}</small>
                            </td>
                            <td class="text-center"><span class="badge bg-light text-dark border">{{ $c->jumlah_hari }} hari</span></td>
                            <td>
                                {!! $c->status_badge !!}
                                @if($c->status === 'pending')
                                    <div class="small text-muted mt-1">Menunggu persetujuan atasan</div>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('cuti.show', $c) }}" class="btn btn-outline-info btn-sm" title="Detail"><i class="fa-solid fa-eye"></i></a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada pengajuan cuti</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($cutiSaya->hasPages())
            <div class="card-footer">{{ $cutiSaya->links() }}</div>
            @endif
        </div>
    </div>

    <!-- Tab Pengajuan Karyawan Lain -->
    @if($isAtasan)
    <div class="tab-pane fade" id="lain" role="tabpanel">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold"><i class="fa-solid fa-users me-1"></i> Cuti Karyawan Lain (Untuk Approval)</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No. Cuti</th>
                            <th>Karyawan</th>
                            <th>Jenis</th>
                            <th>Periode</th>
                            <th>Hari</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cutiLain as $c)
                        <tr>
                            <td><code>{{ $c->no_cuti }}</code></td>
                            <td>
                                <div class="fw-semibold" style="font-size:0.85rem;">{{ $c->karyawan->nama_lengkap }}</div>
                                <small class="text-muted">{{ $c->karyawan->departemen?->nama_departemen }}</small>
                            </td>
                            <td style="font-size:0.85rem;">{{ $c->jenisCuti->nama_cuti }}</td>
                            <td style="font-size:0.82rem;">
                                {{ $c->tanggal_mulai->format('d M Y') }}<br>
                                <small class="text-muted">s/d {{ $c->tanggal_selesai->format('d M Y') }}</small>
                            </td>
                            <td class="text-center"><span class="badge bg-light text-dark border">{{ $c->jumlah_hari }} hari</span></td>
                            <td>
                                {!! $c->status_badge !!}
                                @if($c->status === 'pending')
                                    <div class="small text-muted mt-1">Menunggu persetujuan atasan</div>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center flex-wrap">
                                    <a href="{{ route('cuti.show', $c) }}" class="btn btn-outline-info btn-sm" title="Detail"><i class="fa-solid fa-eye"></i></a>
                                    @if($c->status === 'pending')
                                        @php
                                            $isApprover = $user->isApproverFor($c->karyawan);
                                        @endphp
                                        @if($user->isAdminOrHrd() || $isApprover)
                                        <form action="{{ route('cuti.approve-atasan', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Setujui cuti ini?')">
                                            @csrf
                                            <button class="btn btn-outline-success btn-sm" title="Setujui"><i class="fa-solid fa-check"></i></button>
                                        </form>
                                        <form action="{{ route('cuti.reject-atasan', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Tolak cuti ini?')">
                                            @csrf
                                            <button class="btn btn-outline-danger btn-sm" title="Tolak"><i class="fa-solid fa-xmark"></i></button>
                                        </form>
                                        @else
                                            <span class="small text-muted">Bukan atasan</span>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada pengajuan karyawan lain</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($cutiLain->hasPages())
            <div class="card-footer">{{ $cutiLain->links() }}</div>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection
