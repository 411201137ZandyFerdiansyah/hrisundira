@extends('layouts.app')
@section('title', 'Buka Lowongan')
@section('page-title', 'Buka Lowongan Baru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Form Buka Lowongan</h5>
    <a href="{{ route('rekrutmen.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
</div>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('rekrutmen.store') }}" method="POST">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label">Judul Posisi <span class="text-danger">*</span></label>
                            <input type="text" name="judul_posisi" class="form-control" value="{{ old('judul_posisi') }}" required placeholder="Contoh: Software Engineer, Marketing Manager">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jenis Pekerjaan</label>
                            <select name="jenis_pekerjaan" class="form-select">
                                <option value="full_time">Full Time</option>
                                <option value="part_time">Part Time</option>
                                <option value="kontrak">Kontrak</option>
                                <option value="magang">Magang</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Departemen <span class="text-danger">*</span></label>
                            <select name="departemen_id" class="form-select" required>
                                <option value="">Pilih Departemen</option>
                                @foreach($departemen as $d)
                                    <option value="{{ $d->id }}">{{ $d->nama_departemen }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jabatan</label>
                            <select name="jabatan_id" class="form-select">
                                <option value="">Pilih Jabatan</option>
                                @foreach($jabatan as $j)
                                    <option value="{{ $j->id }}">{{ $j->nama_jabatan }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Jumlah Dibutuhkan</label>
                            <input type="number" name="jumlah_dibutuhkan" class="form-control" value="{{ old('jumlah_dibutuhkan', 1) }}" min="1">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Gaji Min (Rp)</label>
                            <input type="number" name="gaji_min" class="form-control" value="{{ old('gaji_min') }}" min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Gaji Max (Rp)</label>
                            <input type="number" name="gaji_max" class="form-control" value="{{ old('gaji_max') }}" min="0">
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Buka <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_buka" class="form-control" value="{{ old('tanggal_buka', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Tutup <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_tutup" class="form-control" value="{{ old('tanggal_tutup') }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi Pekerjaan <span class="text-danger">*</span></label>
                        <textarea name="deskripsi_pekerjaan" class="form-control" rows="4" required>{{ old('deskripsi_pekerjaan') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Persyaratan <span class="text-danger">*</span></label>
                        <textarea name="persyaratan" class="form-control" rows="4" required placeholder="- Pendidikan minimal...&#10;- Pengalaman...&#10;- Skill yang dibutuhkan...">{{ old('persyaratan') }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft">Draft</option>
                            <option value="aktif">Aktif (Langsung Publish)</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill"><i class="fa-solid fa-save me-1"></i>Simpan Lowongan</button>
                        <a href="{{ route('rekrutmen.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
