@extends('layouts.app')
@section('title', 'Beri Nilai KPI')
@section('page-title', 'Beri Nilai KPI')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Beri Nilai KPI</h5>
        <small class="text-muted">{{ $kpiKaryawan->karyawan?->nama_lengkap }} — {{ $kpiKaryawan->template?->nama_template }} | {{ $kpiKaryawan->kuartal }} {{ $kpiKaryawan->tahun }}</small>
    </div>
    <a href="{{ route('kpi.karyawan.show', $kpiKaryawan) }}" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<form action="{{ route('kpi.karyawan.simpan-nilai', $kpiKaryawan) }}" method="POST">
@csrf

<div class="card mb-3">
    <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-star me-2 text-warning"></i>Penilaian per Indikator</h6></div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th width="30%">Indikator</th>
                    <th>Bobot</th>
                    <th>Target</th>
                    <th>Realisasi Karyawan</th>
                    <th width="15%">Nilai (0-100)</th>
                    <th width="20%">Catatan Penilai</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kpiKaryawan->items as $item)
                <tr>
                    <td>
                        <input type="hidden" name="items[{{ $loop->index }}][id]" value="{{ $item->id }}">
                        <div class="fw-semibold">{{ $item->templateItem?->indikator }}</div>
                        @if($item->bukti)<small class="text-muted"><i class="fa-solid fa-paperclip me-1"></i>{{ $item->bukti }}</small>@endif
                    </td>
                    <td><span class="badge bg-primary">{{ $item->templateItem?->bobot }}%</span></td>
                    <td>{{ number_format($item->target, 0, ',', '.') }} {{ $item->templateItem?->satuan }}</td>
                    <td>
                        <span class="fw-semibold">{{ number_format($item->realisasi, 0, ',', '.') }}</span> {{ $item->templateItem?->satuan }}
                        @php
                            $pct = $item->target > 0 ? min(100, ($item->realisasi / $item->target) * 100) : 0;
                        @endphp
                        <div class="progress mt-1" style="height:4px;">
                            <div class="progress-bar bg-{{ $pct >= 75 ? 'success' : ($pct >= 50 ? 'warning' : 'danger') }}"
                                 style="width:{{ $pct }}%"></div>
                        </div>
                        <small class="text-muted">{{ number_format($pct, 0) }}% dari target</small>
                    </td>
                    <td>
                        <input type="number" name="items[{{ $loop->index }}][nilai]"
                               class="form-control form-control-sm nilai-input"
                               data-bobot="{{ $item->templateItem?->bobot }}"
                               value="{{ old("items.{$loop->index}.nilai", round($pct)) }}"
                               min="0" max="100" step="1" required>
                    </td>
                    <td>
                        <input type="text" name="items[{{ $loop->index }}][catatan]"
                               class="form-control form-control-sm"
                               value="{{ old("items.{$loop->index}.catatan") }}"
                               placeholder="Opsional...">
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-light">
                    <td colspan="4" class="text-end fw-bold">Estimasi Nilai Total:</td>
                    <td colspan="2">
                        <span class="fw-bold fs-5 text-primary" id="estimasi-nilai">-</span>
                        <small class="text-muted ms-1">/ 100</small>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <label class="form-label">Catatan Penilai (Keseluruhan)</label>
        <textarea name="catatan_penilai" class="form-control" rows="3"
                  placeholder="Tambahkan catatan evaluasi keseluruhan...">{{ old('catatan_penilai') }}</textarea>
    </div>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-success">
        <i class="fa-solid fa-check me-1"></i> Simpan Penilaian
    </button>
    <a href="{{ route('kpi.karyawan.show', $kpiKaryawan) }}" class="btn btn-outline-secondary">Batal</a>
</div>
</form>

@push('scripts')
<script>
function hitungEstimasi() {
    let total = 0;
    let totalBobot = 0;
    document.querySelectorAll('.nilai-input').forEach(el => {
        const nilai = parseFloat(el.value) || 0;
        const bobot = parseFloat(el.dataset.bobot) || 0;
        total += nilai * bobot / 100;
        totalBobot += bobot;
    });
    if (totalBobot > 0 && totalBobot != 100) {
        total = total / totalBobot * 100;
    }
    const el = document.getElementById('estimasi-nilai');
    el.textContent = total.toFixed(1);
    el.style.color = total >= 75 ? '#16a34a' : total >= 60 ? '#d97706' : '#dc2626';
}
document.querySelectorAll('.nilai-input').forEach(el => el.addEventListener('input', hitungEstimasi));
hitungEstimasi();
</script>
@endpush
@endsection
