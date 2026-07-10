@extends('layouts.app')
@section('title', 'Ajukan Cuti')
@section('page-title', 'Ajukan Cuti')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Form Pengajuan Cuti</h5>
    <a href="{{ route('cuti.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
</div>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('cuti.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Karyawan <span class="text-danger">*</span></label>
                        @if(auth()->user()->isAdminOrHrd() || auth()->user()->isManager())
                        <select name="karyawan_id" class="form-select" required>
                            <option value="">Pilih Karyawan</option>
                            @foreach($karyawan_list as $k)
                                <option value="{{ $k->id }}" {{ ($karyawan_saya && $karyawan_saya->id == $k->id) ? 'selected' : '' }}>{{ $k->nama_lengkap }} ({{ $k->nip }})</option>
                            @endforeach
                        </select>
                        @else
                        <input type="hidden" name="karyawan_id" value="{{ $karyawan_saya?->id }}">
                        <input type="text" class="form-control" value="{{ $karyawan_saya?->nama_lengkap }}" disabled>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Cuti <span class="text-danger">*</span></label>
                        <select name="jenis_cuti_id" class="form-select" required>
                            <option value="">Pilih Jenis Cuti</option>
                            @foreach($jenis_cuti as $j)
                                <option value="{{ $j->id }}">{{ $j->nama_cuti }} (Max {{ $j->max_hari_pertahun }} hari/tahun)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_mulai" id="tgl_mulai" class="form-control" value="{{ old('tanggal_mulai') }}" required onchange="hitungHari()">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_selesai" id="tgl_selesai" class="form-control" value="{{ old('tanggal_selesai') }}" required onchange="hitungHari()">
                        </div>
                    </div>
                    <div class="alert alert-info py-2 mb-3" id="infoHari" style="display:none;">
                        <i class="fa-solid fa-info-circle me-2"></i>
                        Jumlah hari cuti: <strong id="jumlahHari">0</strong> hari kerja
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alasan Cuti <span class="text-danger">*</span></label>
                        <textarea name="alasan" class="form-control" rows="3" required placeholder="Jelaskan alasan pengajuan cuti...">{{ old('alasan') }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Dokumen Pendukung</label>
                        <input type="file" name="dokumen_pendukung" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted">Opsional, untuk cuti sakit dll. Max 5MB.</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill"><i class="fa-solid fa-paper-plane me-1"></i>Kirim Pengajuan</button>
                        <a href="{{ route('cuti.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function hitungHari() {
    const mulai = new Date(document.getElementById('tgl_mulai').value);
    const selesai = new Date(document.getElementById('tgl_selesai').value);
    if (!mulai || !selesai || selesai < mulai) { document.getElementById('infoHari').style.display='none'; return; }
    let hari = 0;
    let curr = new Date(mulai);
    while (curr <= selesai) {
        const day = curr.getDay();
        if (day !== 0 && day !== 6) hari++;
        curr.setDate(curr.getDate() + 1);
    }
    document.getElementById('jumlahHari').textContent = hari;
    document.getElementById('infoHari').style.display = 'block';
}
</script>
@endpush
