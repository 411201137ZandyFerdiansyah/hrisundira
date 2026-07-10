@extends('layouts.app')
@section('title', 'Detail KPI')
@section('page-title', 'Detail KPI')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Detail KPI — {{ $kpiKaryawan->karyawan?->nama_lengkap }}</h5>
        <small class="text-muted">{{ $kpiKaryawan->template?->nama_template }} | {{ $kpiKaryawan->kuartal }} {{ $kpiKaryawan->tahun }}</small>
    </div>
    <div class="d-flex gap-2">
        @if($kpiKaryawan->status === 'draft')
            @if(auth()->user()->isAdminOrHrd() || auth()->user()->karyawan?->id === $kpiKaryawan->karyawan_id)
            <a href="{{ route('kpi.karyawan.edit', $kpiKaryawan) }}" class="btn btn-outline-warning btn-sm">
                <i class="fa-solid fa-pen me-1"></i> Edit Capaian
            </a>
            <form action="{{ route('kpi.karyawan.submit', $kpiKaryawan) }}" method="POST">
                @csrf
                <button class="btn btn-primary btn-sm" onclick="return confirm('Submit KPI untuk dinilai?')">
                    <i class="fa-solid fa-paper-plane me-1"></i> Submit untuk Dinilai
                </button>
            </form>
            @endif
        @elseif($kpiKaryawan->status === 'submitted' && auth()->user()->canApproveByJabatan())
            <a href="{{ route('kpi.karyawan.nilai', $kpiKaryawan) }}" class="btn btn-success btn-sm">
                <i class="fa-solid fa-star me-1"></i> Beri Nilai
            </a>
        @endif
        <a href="{{ route('kpi.karyawan.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold">Rincian Indikator & Capaian</h6></div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Indikator</th>
                            <th>Bobot</th>
                            <th>Target</th>
                            <th>Realisasi</th>
                            <th>Nilai</th>
                            <th>Nilai Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kpiKaryawan->items as $item)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $item->templateItem?->indikator }}</div>
                                @if($item->bukti)<small class="text-muted"><i class="fa-solid fa-paperclip me-1"></i>{{ $item->bukti }}</small>@endif
                                @if($item->catatan_penilai)<div class="mt-1"><small class="text-danger"><i class="fa-solid fa-comment me-1"></i>{{ $item->catatan_penilai }}</small></div>@endif
                            </td>
                            <td>{{ $item->templateItem?->bobot }}%</td>
                            <td>{{ number_format($item->target, 0, ',', '.') }} {{ $item->templateItem?->satuan }}</td>
                            <td>{{ number_format($item->realisasi, 0, ',', '.') }} {{ $item->templateItem?->satuan }}</td>
                            <td>
                                @if($kpiKaryawan->status === 'dinilai')
                                <span class="fw-bold {{ $item->nilai >= 75 ? 'text-success' : ($item->nilai >= 60 ? 'text-warning' : 'text-danger') }}">
                                    {{ $item->nilai }}
                                </span>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($kpiKaryawan->status === 'dinilai')
                                <span class="fw-bold">{{ $item->nilai_akhir }}</span>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    @if($kpiKaryawan->status === 'dinilai')
                    <tfoot>
                        <tr class="table-light">
                            <td colspan="5" class="text-end fw-bold">Nilai Total:</td>
                            <td class="fw-bold fs-5 text-primary">{{ number_format($kpiKaryawan->nilai_total, 1) }}</td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>

        @if($kpiKaryawan->catatan_karyawan)
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold">Catatan Karyawan</h6></div>
            <div class="card-body">{{ $kpiKaryawan->catatan_karyawan }}</div>
        </div>
        @endif

        @if($kpiKaryawan->catatan_penilai)
        <div class="card">
            <div class="card-header"><h6 class="mb-0 fw-semibold">Catatan Penilai</h6></div>
            <div class="card-body">{{ $kpiKaryawan->catatan_penilai }}</div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5 text-muted">Status</dt>
                    <dd class="col-7">{!! $kpiKaryawan->status_badge !!}</dd>
                    <dt class="col-5 text-muted">Periode</dt>
                    <dd class="col-7">{{ $kpiKaryawan->kuartal }} {{ $kpiKaryawan->tahun }}</dd>
                    @if($kpiKaryawan->submitted_at)
                    <dt class="col-5 text-muted">Disubmit</dt>
                    <dd class="col-7">{{ $kpiKaryawan->submitted_at->format('d M Y') }}</dd>
                    @endif
                    @if($kpiKaryawan->status === 'dinilai')
                    <dt class="col-5 text-muted">Dinilai Oleh</dt>
                    <dd class="col-7">{{ $kpiKaryawan->penilai?->name }}</dd>
                    <dt class="col-5 text-muted">Tanggal Nilai</dt>
                    <dd class="col-7">{{ $kpiKaryawan->dinilai_at?->format('d M Y') }}</dd>
                    @endif
                </dl>
            </div>
        </div>

        @if($kpiKaryawan->status === 'dinilai')
        <div class="card text-center p-4" style="background:linear-gradient(135deg,#2563eb,#7c3aed);">
            <div class="text-white opacity-75 mb-1">Nilai KPI</div>
            <div class="fw-bold text-white" style="font-size:2.5rem;">{{ number_format($kpiKaryawan->nilai_total, 1) }}</div>
            <div class="mt-1">{!! $kpiKaryawan->predikat_badge !!}</div>
        </div>
        @endif
    </div>
</div>
@endsection
