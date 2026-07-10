@extends('layouts.app')
@section('title', 'Isi Capaian KPI')
@section('page-title', 'Isi Capaian KPI')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Isi Capaian KPI</h5>
        <small class="text-muted">{{ $kpiKaryawan->template?->nama_template }} | {{ $kpiKaryawan->kuartal }} {{ $kpiKaryawan->tahun }}</small>
    </div>
    <a href="{{ route('kpi.karyawan.show', $kpiKaryawan) }}" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<form action="{{ route('kpi.karyawan.update', $kpiKaryawan) }}" method="POST">
@csrf @method('PUT')

<div class="card mb-3">
    <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-chart-bar me-2 text-primary"></i>Realisasi per Indikator</h6></div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="35%">Indikator</th>
                    <th>Bobot</th>
                    <th>Target</th>
                    <th width="20%">Realisasi</th>
                    <th width="25%">Bukti / Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kpiKaryawan->items as $item)
                <tr>
                    <td>
                        <input type="hidden" name="items[{{ $loop->index }}][id]" value="{{ $item->id }}">
                        <div class="fw-semibold">{{ $item->templateItem?->indikator }}</div>
                        @if($item->templateItem?->keterangan)
                        <small class="text-muted">{{ $item->templateItem->keterangan }}</small>
                        @endif
                    </td>
                    <td><span class="badge bg-primary">{{ $item->templateItem?->bobot }}%</span></td>
                    <td>{{ number_format($item->target, 0, ',', '.') }} {{ $item->templateItem?->satuan }}</td>
                    <td>
                        <div class="input-group input-group-sm">
                            <input type="number" name="items[{{ $loop->index }}][realisasi]"
                                   class="form-control" value="{{ old("items.{$loop->index}.realisasi", $item->realisasi) }}"
                                   min="0" step="0.01" required>
                            @if($item->templateItem?->satuan)
                            <span class="input-group-text">{{ $item->templateItem->satuan }}</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <input type="text" name="items[{{ $loop->index }}][bukti]"
                               class="form-control form-control-sm"
                               value="{{ old("items.{$loop->index}.bukti", $item->bukti) }}"
                               placeholder="Link / no. dokumen...">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <label class="form-label">Catatan Karyawan</label>
        <textarea name="catatan_karyawan" class="form-control" rows="3"
                  placeholder="Tambahkan catatan atau penjelasan jika diperlukan...">{{ old('catatan_karyawan', $kpiKaryawan->catatan_karyawan) }}</textarea>
    </div>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-1"></i> Simpan Draft</button>
    <a href="{{ route('kpi.karyawan.show', $kpiKaryawan) }}" class="btn btn-outline-secondary">Batal</a>
</div>
</form>
@endsection
