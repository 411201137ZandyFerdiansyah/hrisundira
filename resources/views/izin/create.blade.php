@extends('layouts.app')
@section('title', 'Ajukan Izin')
@section('page-title', 'Ajukan Izin')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold">Form Pengajuan Izin</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('izin.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Karyawan <span class="text-danger">*</span></label>
                        @if(auth()->user()->isAdminOrHrd())
                        <select name="karyawan_id" class="form-select @error('karyawan_id') is-invalid @enderror" required>
                            <option value="">Pilih Karyawan</option>
                            @foreach($karyawan_list as $k)
                            <option value="{{ $k->id }}" {{ old('karyawan_id', $karyawan_saya?->id) == $k->id ? 'selected' : '' }}>{{ $k->nip }} - {{ $k->nama_lengkap }}</option>
                            @endforeach
                        </select>
                        @else
                        <input type="hidden" name="karyawan_id" value="{{ $karyawan_saya?->id }}">
                        <input type="text" class="form-control" value="{{ $karyawan_saya?->nama_lengkap }}" readonly>
                        @endif
                        @error('karyawan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Izin <span class="text-danger">*</span></label>
                        <select name="jenis_izin" class="form-select @error('jenis_izin') is-invalid @enderror" required>
                            <option value="">Pilih Jenis Izin</option>
                            <option value="sakit" {{ old('jenis_izin') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                            <option value="dinas" {{ old('jenis_izin') == 'dinas' ? 'selected' : '' }}>Dinas</option>
                            <option value="pribadi" {{ old('jenis_izin') == 'pribadi' ? 'selected' : '' }}>Pribadi</option>
                            <option value="keluarga" {{ old('jenis_izin') == 'keluarga' ? 'selected' : '' }}>Keluarga</option>
                            <option value="lainnya" {{ old('jenis_izin') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('jenis_izin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" value="{{ old('tanggal_mulai') }}" required>
                            @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror" value="{{ old('tanggal_selesai') }}" required>
                            @error('tanggal_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alasan <span class="text-danger">*</span></label>
                        <textarea name="alasan" class="form-control @error('alasan') is-invalid @enderror" rows="4" required minlength="10">{{ old('alasan') }}</textarea>
                        @error('alasan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Dokumen Pendukung</label>
                        <input type="file" name="dokumen_pendukung" class="form-control @error('dokumen_pendukung') is-invalid @enderror" accept=".pdf,.jpg,.jpeg,.png">
                        <div class="form-text">Max 5MB. Opsional.</div>
                        @error('dokumen_pendukung')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('izin.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-paper-plane me-1"></i>Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
