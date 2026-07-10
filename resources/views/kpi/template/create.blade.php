@extends('layouts.app')
@section('title', 'Buat Template KPI')
@section('page-title', 'Buat Template KPI')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Buat Template KPI</h5>
    <a href="{{ route('kpi.template.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<form action="{{ route('kpi.template.store') }}" method="POST">
@csrf
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold">Informasi Template</h6></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label">Nama Template <span class="text-danger">*</span></label>
                        <input type="text" name="nama_template" class="form-control @error('nama_template') is-invalid @enderror"
                               value="{{ old('nama_template') }}" placeholder="Contoh: KPI Staff Q1 2025" required>
                        @error('nama_template')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tahun <span class="text-danger">*</span></label>
                        <input type="number" name="tahun" class="form-control" value="{{ old('tahun', date('Y')) }}" min="2020" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kuartal <span class="text-danger">*</span></label>
                        <select name="kuartal" class="form-select" required>
                            @foreach(['Q1','Q2','Q3','Q4'] as $k)
                            <option value="{{ $k }}" {{ old('kuartal') == $k ? 'selected' : '' }}>{{ $k }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="2">{{ old('deskripsi') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold">Indikator KPI</h6>
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="tambahIndikator()">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Indikator
                </button>
            </div>
            <div class="card-body">
                <div id="indikator-list">
                    <div class="indikator-row border rounded p-3 mb-2" id="row-0">
                        <div class="d-flex justify-content-between mb-2">
                            <strong class="text-primary small">Indikator #1</strong>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusIndikator(this)" style="display:none;">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label form-label-sm">Nama Indikator <span class="text-danger">*</span></label>
                                <input type="text" name="indikator[0][nama]" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label form-label-sm">Satuan</label>
                                <input type="text" name="indikator[0][satuan]" class="form-control form-control-sm" placeholder="%, pcs, jam...">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label form-label-sm">Bobot (%) <span class="text-danger">*</span></label>
                                <input type="number" name="indikator[0][bobot]" class="form-control form-control-sm bobot-input" min="1" max="100" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label form-label-sm">Target Default <span class="text-danger">*</span></label>
                                <input type="number" name="indikator[0][target]" class="form-control form-control-sm" min="0" step="0.01" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label form-label-sm">Keterangan</label>
                                <input type="text" name="indikator[0][keterangan]" class="form-control form-control-sm">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-2 d-flex justify-content-between align-items-center">
                    <small class="text-muted">Total bobot: <strong id="total-bobot">0</strong>% <span class="text-danger" id="bobot-warning" style="display:none;">(harus 100%)</span></small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h6 class="mb-0 fw-semibold">Panduan</h6></div>
            <div class="card-body" style="font-size:0.82rem;">
                <ul class="mb-0 ps-3">
                    <li>Tambahkan minimal 1 indikator KPI</li>
                    <li>Total bobot semua indikator <strong>harus 100%</strong></li>
                    <li>Target default bisa diubah oleh karyawan saat mengisi KPI</li>
                    <li>Template aktif akan tersedia untuk karyawan</li>
                </ul>
            </div>
        </div>
        <div class="d-grid gap-2 mt-3">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-1"></i> Simpan Template</button>
            <a href="{{ route('kpi.template.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </div>
</div>
</form>

@push('scripts')
<script>
let idx = 1;
function tambahIndikator() {
    const html = `
    <div class="indikator-row border rounded p-3 mb-2" id="row-${idx}">
        <div class="d-flex justify-content-between mb-2">
            <strong class="text-primary small">Indikator #${idx+1}</strong>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusIndikator(this)"><i class="fa-solid fa-trash"></i></button>
        </div>
        <div class="row g-2">
            <div class="col-md-6">
                <label class="form-label form-label-sm">Nama Indikator <span class="text-danger">*</span></label>
                <input type="text" name="indikator[${idx}][nama]" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-3">
                <label class="form-label form-label-sm">Satuan</label>
                <input type="text" name="indikator[${idx}][satuan]" class="form-control form-control-sm" placeholder="%, pcs, jam...">
            </div>
            <div class="col-md-3">
                <label class="form-label form-label-sm">Bobot (%) <span class="text-danger">*</span></label>
                <input type="number" name="indikator[${idx}][bobot]" class="form-control form-control-sm bobot-input" min="1" max="100" required>
            </div>
            <div class="col-md-4">
                <label class="form-label form-label-sm">Target Default <span class="text-danger">*</span></label>
                <input type="number" name="indikator[${idx}][target]" class="form-control form-control-sm" min="0" step="0.01" required>
            </div>
            <div class="col-md-8">
                <label class="form-label form-label-sm">Keterangan</label>
                <input type="text" name="indikator[${idx}][keterangan]" class="form-control form-control-sm">
            </div>
        </div>
    </div>`;
    document.getElementById('indikator-list').insertAdjacentHTML('beforeend', html);
    document.getElementById('row-0').querySelector('button[onclick*="hapus"]').style.display = 'inline-block';
    idx++;
    hitungBobot();
    document.querySelectorAll('.bobot-input').forEach(el => el.addEventListener('input', hitungBobot));
}
function hapusIndikator(btn) {
    btn.closest('.indikator-row').remove();
    renumberIndikator();
    hitungBobot();
}
function renumberIndikator() {
    document.querySelectorAll('.indikator-row').forEach((row, i) => {
        row.querySelector('strong').textContent = `Indikator #${i+1}`;
    });
}
function hitungBobot() {
    let total = 0;
    document.querySelectorAll('.bobot-input').forEach(el => total += parseFloat(el.value)||0);
    document.getElementById('total-bobot').textContent = total;
    document.getElementById('bobot-warning').style.display = total != 100 ? 'inline' : 'none';
    document.getElementById('total-bobot').style.color = total == 100 ? 'green' : 'red';
}
document.querySelectorAll('.bobot-input').forEach(el => el.addEventListener('input', hitungBobot));
</script>
@endpush
@endsection
