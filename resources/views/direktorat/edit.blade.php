@extends('layouts.app')
@section('title', 'Edit Direktorat')
@section('page-title', 'Edit Direktorat')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold">Form Edit Direktorat</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('master.direktorat.update', $direktorat) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kode Direktorat <span class="text-danger">*</span></label>
                            <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror" value="{{ old('kode', $direktorat->kode) }}" maxlength="10" required>
                            @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama Direktorat <span class="text-danger">*</span></label>
                            <input type="text" name="nama_direktorat" class="form-control @error('nama_direktorat') is-invalid @enderror" value="{{ old('nama_direktorat', $direktorat->nama_direktorat) }}" required>
                            @error('nama_direktorat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Direktur</label>
                        <select name="direktur_id" class="form-select @error('direktur_id') is-invalid @enderror">
                            <option value="">- Pilih Direktur -</option>
                            @foreach($users as $u)
                            <option value="{{ $u->id }}" {{ old('direktur_id', $direktorat->direktur_id) == $u->id ? 'selected' : '' }}>{{ $u->name }} ({{ $u->email }})</option>
                            @endforeach
                        </select>
                        @error('direktur_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="3">{{ old('deskripsi', $direktorat->deskripsi) }}</textarea>
                        @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('master.direktorat') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-save me-1"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
