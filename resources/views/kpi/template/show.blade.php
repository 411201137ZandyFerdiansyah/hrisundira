@extends('layouts.app')
@section('title', 'Detail Template KPI')
@section('page-title', 'Detail Template KPI')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">{{ $template->nama_template }}</h5>
        <small class="text-muted">{{ $template->kuartal }} {{ $template->tahun }}</small>
    </div>
    <a href="{{ route('kpi.template.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold">Daftar Indikator</h6></div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Indikator</th>
                            <th>Satuan</th>
                            <th>Target Default</th>
                            <th>Bobot (%)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($template->items as $item)
                        <tr>
                            <td>{{ $item->urutan }}</td>
                            <td>
                                <div class="fw-semibold">{{ $item->indikator }}</div>
                                @if($item->keterangan)<small class="text-muted">{{ $item->keterangan }}</small>@endif
                            </td>
                            <td>{{ $item->satuan ?? '-' }}</td>
                            <td>{{ number_format($item->target_default, 0, ',', '.') }}</td>
                            <td><span class="badge bg-primary">{{ $item->bobot }}%</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-light">
                            <td colspan="4" class="text-end fw-bold">Total Bobot:</td>
                            <td><span class="badge bg-{{ $template->items->sum('bobot') == 100 ? 'success' : 'danger' }}">{{ $template->items->sum('bobot') }}%</span></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h6 class="mb-0 fw-semibold">Karyawan yang Menggunakan Template Ini</h6></div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr><th>Karyawan</th><th>Status</th><th>Nilai</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse($template->kpiKaryawan as $kk)
                        <tr>
                            <td>{{ $kk->karyawan?->nama_lengkap }}</td>
                            <td>{!! $kk->status_badge !!}</td>
                            <td>{{ $kk->nilai_total ? number_format($kk->nilai_total, 1) : '-' }}</td>
                            <td><a href="{{ route('kpi.karyawan.show', $kk) }}" class="btn btn-xs btn-outline-info btn-sm"><i class="fa-solid fa-eye"></i></a></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada karyawan</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5 text-muted">Periode</dt>
                    <dd class="col-7">{{ $template->kuartal }} {{ $template->tahun }}</dd>
                    <dt class="col-5 text-muted">Status</dt>
                    <dd class="col-7">
                        @if($template->is_active)<span class="badge bg-success">Aktif</span>
                        @else<span class="badge bg-secondary">Nonaktif</span>@endif
                    </dd>
                    <dt class="col-5 text-muted">Dibuat Oleh</dt>
                    <dd class="col-7">{{ $template->dibuatOleh?->name ?? '-' }}</dd>
                    <dt class="col-5 text-muted">Dibuat</dt>
                    <dd class="col-7">{{ $template->created_at->format('d M Y') }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
