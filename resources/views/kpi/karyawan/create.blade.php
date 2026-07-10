@extends('layouts.app')
@section('title', 'Mulai KPI')
@section('page-title', 'Mulai KPI')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Mulai Pengisian KPI</h5>
    <a href="{{ route('kpi.karyawan.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

<form action="{{ route('kpi.karyawan.store') }}" method="POST">
@csrf
<div class="row g-3 justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h6 class="mb-0 fw-semibold">Pilih Template KPI</h6></div>
            <div class="card-body">
                @if(auth()->user()->isAdminOrHrd() || auth()->user()->isManager())
                <div class="mb-3">
                    <label class="form-label">Karyawan <span class="text-danger">*</span></label>
                    <select name="karyawan_id" class="form-select" required>
                        <option value="">-- Pilih Karyawan --</option>
                        @foreach($karyawanList as $k)
                        <option value="{{ $k->id }}" {{ old('karyawan_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>
                @else
                <div class="mb-3">
                    <label class="form-label">Karyawan</label>
                    <input type="text" class="form-control bg-light" value="{{ auth()->user()->karyawan?->nama_lengkap }}" readonly>
                </div>
                @endif

                <div class="mb-3">
                    <label class="form-label">Template KPI <span class="text-danger">*</span></label>
                    <select name="kpi_template_id" class="form-select" required id="templateSelect">
                        <option value="">-- Pilih Template --</option>
                        @forelse($templates as $t)
                        <option value="{{ $t->id }}" data-info="{{ $t->kuartal }} {{ $t->tahun }} | {{ $t->items->count() }} indikator">
                            {{ $t->nama_template }} ({{ $t->kuartal }} {{ $t->tahun }})
                        </option>
                        @empty
                        @endforelse
                    </select>
                    <div id="template-info" class="mt-2 text-muted small"></div>
                    @if($templates->isEmpty())
                    <div class="alert alert-warning mt-2 py-2" style="font-size:0.82rem;">
                        Belum ada template KPI aktif. Minta HRD untuk membuat template terlebih dahulu.
                    </div>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="fa-solid fa-rocket me-1"></i> Mulai KPI
                </button>
            </div>
        </div>
    </div>
</div>
</form>

@push('scripts')
<script>
document.getElementById('templateSelect').addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    const info = opt.dataset.info;
    document.getElementById('template-info').textContent = info ? 'Periode: ' + info : '';
});
</script>
@endpush
@endsection
