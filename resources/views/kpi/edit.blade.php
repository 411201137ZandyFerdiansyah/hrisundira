@extends('layouts.app')
@section('title', 'Update Realisasi KPI')
@section('page-title', 'Update Realisasi KPI')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Update Realisasi KPI</h5>
    <a href="{{ route('kpi.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
</div>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <div class="p-3 bg-light rounded mb-4">
                    <div class="fw-bold">{{ $kpi->karyawan->nama_lengkap }}</div>
                    <small class="text-muted">{{ $kpi->indikator }} &bull; {{ $kpi->kuartal }} {{ $kpi->tahun }}</small>
                    <div class="mt-2">Target: <strong>{{ $kpi->target }} {{ $kpi->satuan }}</strong></div>
                </div>
                <form action="{{ route('kpi.update', $kpi) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Realisasi <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="realisasi" class="form-control" value="{{ old('realisasi', $kpi->realisasi) }}" required step="0.01" min="0">
                            <span class="input-group-text">{{ $kpi->satuan }}</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            @foreach(['draft','submitted','approved'] as $s)
                                <option value="{{ $s }}" {{ $kpi->status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Catatan</label>
                        <textarea name="catatan" class="form-control" rows="3">{{ old('catatan', $kpi->catatan) }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill"><i class="fa-solid fa-save me-1"></i>Update</button>
                        <a href="{{ route('kpi.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
