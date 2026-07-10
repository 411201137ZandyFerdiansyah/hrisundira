@extends('layouts.app')
@section('title', 'Edit Lowongan')
@section('page-title', 'Edit Lowongan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Edit Lowongan</h5>
    <a href="{{ route('rekrutmen.show', $rekrutmen) }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
</div>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('rekrutmen.update', $rekrutmen) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label">Judul Posisi *</label>
                            <input type="text" name="judul_posisi" class="form-control" value="{{ $rekrutmen->judul_posisi }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                @foreach(['draft','aktif','ditutup','selesai'] as $s)
                                    <option value="{{ $s }}" {{ $rekrutmen->status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Departemen</label>
                            <select name="departemen_id" class="form-select">
                                @foreach($departemen as $d)
                                    <option value="{{ $d->id }}" {{ $rekrutmen->departemen_id == $d->id ? 'selected' : '' }}>{{ $d->nama_departemen }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jabatan</label>
                            <select name="jabatan_id" class="form-select">
                                <option value="">Pilih Jabatan</option>
                                @foreach($jabatan as $j)
                                    <option value="{{ $j->id }}" {{ $rekrutmen->jabatan_id == $j->id ? 'selected' : '' }}>{{ $j->nama_jabatan }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Buka</label>
                            <input type="date" name="tanggal_buka" class="form-control" value="{{ $rekrutmen->tanggal_buka->format('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Tutup</label>
                            <input type="date" name="tanggal_tutup" class="form-control" value="{{ $rekrutmen->tanggal_tutup->format('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi Pekerjaan *</label>
                        <textarea name="deskripsi_pekerjaan" class="form-control" rows="4" required>{{ $rekrutmen->deskripsi_pekerjaan }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Persyaratan *</label>
                        <textarea name="persyaratan" class="form-control" rows="4" required>{{ $rekrutmen->persyaratan }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill"><i class="fa-solid fa-save me-1"></i>Simpan</button>
                        <a href="{{ route('rekrutmen.show', $rekrutmen) }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
