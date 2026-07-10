@extends('layouts.app')
@section('title', 'Tambah KPI')
@section('page-title', 'Tambah Penilaian KPI')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Form Penilaian KPI</h5>
    <a href="{{ route('kpi.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
</div>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('kpi.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Karyawan <span class="text-danger">*</span></label>
                        <select name="karyawan_id" class="form-select" required>
                            <option value="">Pilih Karyawan</option>
                            @foreach($karyawan_list as $k)
                                <option value="{{ $k->id }}" {{ old('karyawan_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_lengkap }} - {{ $k->jabatan?->nama_jabatan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tahun <span class="text-danger">*</span></label>
                            <select name="tahun" class="form-select" required>
                                @for($y = now()->year+1; $y >= now()->year-2; $y--)
                                    <option value="{{ $y }}" {{ old('tahun', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kuartal <span class="text-danger">*</span></label>
                            <select name="kuartal" class="form-select" required>
                                @foreach(['Q1'=>'Q1 (Jan-Mar)','Q2'=>'Q2 (Apr-Jun)','Q3'=>'Q3 (Jul-Sep)','Q4'=>'Q4 (Okt-Des)'] as $v => $l)
                                    <option value="{{ $v }}" {{ old('kuartal') == $v ? 'selected' : '' }}>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Indikator Kinerja <span class="text-danger">*</span></label>
                        <input type="text" name="indikator" class="form-control" value="{{ old('indikator') }}" required placeholder="Contoh: Tingkat kehadiran, Sales Target, dll.">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Target <span class="text-danger">*</span></label>
                            <input type="number" name="target" class="form-control" value="{{ old('target') }}" required step="0.01" min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Satuan</label>
                            <input type="text" name="satuan" class="form-control" value="{{ old('satuan') }}" placeholder="%,unit,pcs...">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Bobot (%)</label>
                            <input type="number" name="bobot" class="form-control" value="{{ old('bobot', 100) }}" min="1" max="100">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Realisasi (jika sudah ada)</label>
                        <input type="number" name="realisasi" class="form-control" value="{{ old('realisasi', 0) }}" step="0.01" min="0">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Catatan</label>
                        <textarea name="catatan" class="form-control" rows="2">{{ old('catatan') }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill"><i class="fa-solid fa-save me-1"></i>Simpan KPI</button>
                        <a href="{{ route('kpi.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
