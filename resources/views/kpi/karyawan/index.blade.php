@extends('layouts.app')
@section('title', 'Penilaian KPI')
@section('page-title', 'Penilaian KPI')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Penilaian KPI</h5>
        <small class="text-muted">Kelola KPI karyawan per periode</small>
    </div>
    <div class="d-flex gap-2">
        @if(auth()->user()->isAdminOrHrd())
        <a href="{{ route('kpi.template.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-list-check me-1"></i> Template KPI
        </a>
        @endif
        <a href="{{ route('kpi.karyawan.create') }}" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-plus me-1"></i> Mulai KPI
        </a>
    </div>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('kpi.karyawan.index') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <select name="tahun" class="form-select">
                    <option value="">Semua Tahun</option>
                    @for($y = date('Y'); $y >= 2023; $y--)
                    <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <select name="kuartal" class="form-select">
                    <option value="">Semua Kuartal</option>
                    @foreach(['Q1','Q2','Q3','Q4'] as $k)
                    <option value="{{ $k }}" {{ request('kuartal') == $k ? 'selected' : '' }}>{{ $k }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Menunggu Penilaian</option>
                    <option value="dinilai" {{ request('status') == 'dinilai' ? 'selected' : '' }}>Sudah Dinilai</option>
                </select>
            </div>
            @if(auth()->user()->canApproveByJabatan())
            <div class="col-md-3">
                <select name="karyawan_id" class="form-select">
                    <option value="">Semua Karyawan</option>
                    @foreach($karyawanList as $k)
                    <option value="{{ $k->id }}" {{ request('karyawan_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_lengkap }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-1">
                <button type="submit" class="btn btn-outline-primary w-100"><i class="fa-solid fa-filter"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        <th>Template / Periode</th>
                        <th>Status</th>
                        <th>Nilai</th>
                        <th>Predikat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kpiList as $k)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $k->karyawan?->nama_lengkap }}</div>
                            <small class="text-muted">{{ $k->karyawan?->jabatan?->nama_jabatan }}</small>
                        </td>
                        <td>
                            <div>{{ $k->template?->nama_template }}</div>
                            <span class="badge bg-primary-subtle text-primary">{{ $k->kuartal }} {{ $k->tahun }}</span>
                        </td>
                        <td>{!! $k->status_badge !!}</td>
                        <td>{{ $k->nilai_total ? number_format($k->nilai_total, 1) . '%' : '-' }}</td>
                        <td>{!! $k->predikat ? $k->predikat_badge : '-' !!}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('kpi.karyawan.show', $k) }}" class="btn btn-outline-info"><i class="fa-solid fa-eye"></i></a>
                                @if($k->status === 'draft' && (auth()->user()->isAdminOrHrd() || auth()->user()->karyawan?->id === $k->karyawan_id))
                                <a href="{{ route('kpi.karyawan.edit', $k) }}" class="btn btn-outline-warning"><i class="fa-solid fa-pen"></i></a>
                                @endif
                                @if($k->status === 'submitted' && auth()->user()->canApproveByJabatan())
                                <a href="{{ route('kpi.karyawan.nilai', $k) }}" class="btn btn-outline-success" title="Nilai KPI"><i class="fa-solid fa-star"></i></a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data KPI</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $kpiList->links() }}
    </div>
</div>
@endsection
