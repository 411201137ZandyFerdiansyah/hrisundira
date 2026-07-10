@extends('layouts.app')
@section('title', 'Ajukan Reimbursement')
@section('page-title', 'Ajukan Reimbursement')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Form Pengajuan Reimbursement</h5>
    <a href="{{ route('reimbursement.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
</div>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('reimbursement.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Karyawan <span class="text-danger">*</span></label>
                        @if(auth()->user()->canApprove())
                        <select name="karyawan_id" class="form-select" required>
                            <option value="">Pilih Karyawan</option>
                            @foreach($karyawan_list as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_lengkap }} ({{ $k->nip }})</option>
                            @endforeach
                        </select>
                        @else
                        <input type="hidden" name="karyawan_id" value="{{ $user->karyawan?->id }}">
                        <input type="text" class="form-control" value="{{ $user->name }}" disabled>
                        @endif
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori" class="form-select" required>
                                <option value="">Pilih Kategori</option>
                                @foreach(['transportasi'=>'Transportasi','makan'=>'Makan','akomodasi'=>'Akomodasi','kesehatan'=>'Kesehatan','perjalanan_dinas'=>'Perjalanan Dinas','lainnya'=>'Lainnya'] as $v => $l)
                                    <option value="{{ $v }}" {{ old('kategori') == $v ? 'selected' : '' }}>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Pengeluaran <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_pengeluaran" class="form-control" value="{{ old('tanggal_pengeluaran', date('Y-m-d')) }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah') }}" required min="1000" placeholder="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan <span class="text-danger">*</span></label>
                        <textarea name="keterangan" class="form-control" rows="3" required placeholder="Jelaskan detail pengeluaran...">{{ old('keterangan') }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Bukti Pengeluaran</label>
                        <input type="file" name="bukti_path" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted">Upload struk/invoice/nota. Max 5MB.</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill"><i class="fa-solid fa-paper-plane me-1"></i>Kirim Pengajuan</button>
                        <a href="{{ route('reimbursement.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
