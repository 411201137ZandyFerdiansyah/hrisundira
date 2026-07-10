@extends('layouts.app')
@section('title', 'Penilaian KPI')
@section('page-title', 'Penilaian Kinerja (KPI)')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Penilaian Kinerja KPI</h5>
        <small class="text-muted">Key Performance Indicator</small>
    </div>
    @if(auth()->user()->canApprove())
    <a href="{{ route('kpi.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i>Tambah KPI</a>
    @endif
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            @if(auth()->user()->isAdminOrHrd())
            <div class="col-md-3">
                <select name="karyawan_id" class="form-select form-select-sm">
                    <option value="">Semua Karyawan</option>
                    @foreach($karyawan_list as $k)
                        <option value="{{ $k->id }}" {{ request('karyawan_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_lengkap }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-2">
                <select name="tahun" class="form-select form-select-sm">
                    @for($y = now()->year; $y >= now()->year-3; $y--)
                        <option value="{{ $y }}" {{ request('tahun', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <select name="kuartal" class="form-select form-select-sm">
                    <option value="">Semua Kuartal</option>
                    @foreach(['Q1','Q2','Q3','Q4'] as $q)
                        <option value="{{ $q }}" {{ request('kuartal') == $q ? 'selected' : '' }}>{{ $q }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-fill"><i class="fa-solid fa-search"></i></button>
                <a href="{{ route('kpi.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-xmark"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Karyawan</th>
                    <th>Periode</th>
                    <th>Indikator</th>
                    <th>Target</th>
                    <th>Realisasi</th>
                    <th>Nilai</th>
                    <th>Predikat</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kpi as $k)
                <tr>
                    <td>
                        <div class="fw-semibold" style="font-size:0.85rem;">{{ $k->karyawan->nama_lengkap }}</div>
                        <small class="text-muted">{{ $k->karyawan->departemen?->nama_departemen }}</small>
                    </td>
                    <td><span class="badge bg-light text-dark border">{{ $k->kuartal }} {{ $k->tahun }}</span></td>
                    <td style="font-size:0.85rem;">{{ $k->indikator }}</td>
                    <td style="font-size:0.85rem;">{{ number_format($k->target, 1) }} {{ $k->satuan }}</td>
                    <td style="font-size:0.85rem;">{{ number_format($k->realisasi, 1) }} {{ $k->satuan }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-fill" style="height:8px;min-width:60px;">
                                <div class="progress-bar {{ $k->nilai >= 75 ? 'bg-success' : ($k->nilai >= 50 ? 'bg-warning' : 'bg-danger') }}" style="width:{{ min(100,$k->nilai) }}%"></div>
                            </div>
                            <small class="fw-bold">{{ number_format($k->nilai, 1) }}%</small>
                        </div>
                    </td>
                    <td>{!! $k->predikat_badge !!}</td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('kpi.show', $k) }}" class="btn btn-outline-info"><i class="fa-solid fa-eye"></i></a>
                            @if(auth()->user()->canApprove())
                            <a href="{{ route('kpi.edit', $k) }}" class="btn btn-outline-warning"><i class="fa-solid fa-pen"></i></a>
                            <form action="{{ route('kpi.destroy', $k) }}" method="POST" onsubmit="return confirm('Hapus KPI ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-5 text-muted">
                    <i class="fa-solid fa-chart-line fa-3x mb-3 d-block opacity-25"></i>
                    Belum ada data KPI
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($kpi->hasPages())
    <div class="card-footer">{{ $kpi->links() }}</div>
    @endif
</div>
@endsection
