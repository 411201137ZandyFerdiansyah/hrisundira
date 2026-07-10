@extends('layouts.app')
@section('title', 'Detail KPI')
@section('page-title', 'Detail KPI')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Detail Penilaian KPI</h5>
    <a href="{{ route('kpi.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
</div>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-6 text-center border-end">
                        <div style="width:120px;height:120px;border-radius:50%;border:6px solid {{ $kpi->nilai >= 75 ? '#22c55e' : ($kpi->nilai >= 50 ? '#f59e0b' : '#ef4444') }};display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;flex-direction:column;">
                            <div class="fw-bold" style="font-size:1.8rem;color:{{ $kpi->nilai >= 75 ? '#22c55e' : ($kpi->nilai >= 50 ? '#f59e0b' : '#ef4444') }}">{{ number_format($kpi->nilai, 1) }}</div>
                            <div class="text-muted" style="font-size:0.75rem;">NILAI %</div>
                        </div>
                        {!! $kpi->predikat_badge !!}
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless mb-0">
                            <tr><td class="text-muted">Karyawan</td><td class="fw-semibold">{{ $kpi->karyawan->nama_lengkap }}</td></tr>
                            <tr><td class="text-muted">Periode</td><td>{{ $kpi->kuartal }} {{ $kpi->tahun }}</td></tr>
                            <tr><td class="text-muted">Indikator</td><td>{{ $kpi->indikator }}</td></tr>
                            <tr><td class="text-muted">Target</td><td class="fw-bold">{{ $kpi->target }} {{ $kpi->satuan }}</td></tr>
                            <tr><td class="text-muted">Realisasi</td><td class="fw-bold text-primary">{{ $kpi->realisasi }} {{ $kpi->satuan }}</td></tr>
                            <tr><td class="text-muted">Bobot</td><td>{{ $kpi->bobot }}%</td></tr>
                            <tr><td class="text-muted">Nilai Akhir</td><td class="fw-bold">{{ $kpi->nilai_akhir }}</td></tr>
                            <tr><td class="text-muted">Penilai</td><td>{{ $kpi->penilai?->name ?? '-' }}</td></tr>
                        </table>
                    </div>
                    @if($kpi->catatan)
                    <div class="col-12">
                        <small class="text-muted">Catatan</small>
                        <div class="p-3 bg-light rounded">{{ $kpi->catatan }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
