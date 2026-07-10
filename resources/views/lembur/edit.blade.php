@extends('layouts.app')
@section('title', 'Edit Lembur')
@section('page-title', 'Edit Lembur')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Edit Lembur</h5>
        <small class="text-muted">Ubah data lembur karyawan</small>
    </div>
    <a href="{{ route('lembur.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <form action="{{ route('lembur.update', $lembur) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card mb-3">
                <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-user me-2 text-primary"></i>Data Karyawan</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Karyawan <span class="text-danger">*</span></label>
                            <select name="karyawan_id" id="karyawan_id" class="form-select" required onchange="previewGaji()">
                                <option value="">Pilih Karyawan</option>
                                @foreach($karyawan as $k)
                                    <option value="{{ $k->id }}" data-gaji="{{ $k->total_gaji }}" {{ $lembur->karyawan_id == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama_lengkap }} - {{ $k->departemen->nama_departemen ?? '-' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gaji Bersih (Total Pendapatan)</label>
                            <input type="text" id="gaji_bersih" class="form-control" readonly value="Rp {{ number_format($lembur->karyawan->total_gaji, 0, ',', '.') }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-clock me-2 text-success"></i>Waktu Lembur</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" class="form-control" value="{{ $lembur->tanggal->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tipe Hari <span class="text-danger">*</span></label>
                            <select name="tipe_hari" id="tipe_hari" class="form-select" required onchange="updateMultiplier()">
                                <option value="kerja" {{ $lembur->tipe_hari == 'kerja' ? 'selected' : '' }}>Hari Kerja</option>
                                <option value="libur" {{ $lembur->tipe_hari == 'libur' ? 'selected' : '' }}>Hari Libur</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                            <input type="time" name="jam_mulai" id="jam_mulai" class="form-control" value="{{ $lembur->jam_mulai }}" required onchange="calculateTotal()">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                            <input type="time" name="jam_selesai" id="jam_selesai" class="form-control" value="{{ $lembur->jam_selesai }}" required onchange="calculateTotal()">
                        </div>
                        <div class="col-md-12">
                            <div class="alert alert-info mb-0">
                                <i class="fa-solid fa-info-circle me-2"></i>
                                <strong>Aturan Perhitungan:</strong><br>
                                <small>
                                • Hari Kerja: 1 jam pertama x1.5, 2 jam selanjutnya x2<br>
                                • Hari Libur: 1 jam pertama x2, 2 jam selanjutnya x3<br>
                                • Upah per jam = Gaji Bersih / 173<br>
                                • Maksimal 40 jam per periode cut-off
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-calculator me-2 text-warning"></i>Perhitungan</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Total Jam</label>
                            <input type="text" id="total_jam" class="form-control" readonly value="{{ number_format($lembur->total_jam, 2) }} jam">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Multiplier <span class="text-info">(bisa diubah)</span></label>
                            <input type="number" name="multiplier" id="multiplier" class="form-control" step="0.1" min="1" value="{{ $lembur->multiplier }}" required onchange="calculateTotal()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Upah per Jam</label>
                            <input type="text" id="upah_per_jam" class="form-control" readonly value="Rp {{ number_format($lembur->upah_per_jam, 0, ',', '.') }}">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Total Upah Lembur</label>
                            <input type="text" id="total_upah" class="form-control fw-bold bg-success-subtle" readonly value="Rp {{ number_format($lembur->total_upah, 0, ',', '.') }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-comment me-2 text-info"></i>Keterangan</h6></div>
                <div class="card-body">
                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Tambahkan keterangan jika diperlukan...">{{ $lembur->keterangan }}</textarea>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-save me-1"></i> Simpan Perubahan
                </button>
                <a href="{{ route('lembur.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold">Info Periode Cut-Off</h6></div>
            <div class="card-body">
                <p class="mb-2">Periode: <strong>{{ $lembur->periode_cutoff }}</strong></p>
                <p class="mb-0 text-muted">Total jam lembur maksimal: <strong>40 jam</strong></p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let gajiBersih = {{ $lembur->karyawan->total_gaji }};

function previewGaji() {
    const select = document.getElementById('karyawan_id');
    const option = select.options[select.selectedIndex];
    gajiBersih = parseFloat(option.dataset.gaji) || 0;
    document.getElementById('gaji_bersih').value = 'Rp ' + gajiBersih.toLocaleString('id-ID');
    calculateTotal();
}

function updateMultiplier() {
    const tipeHari = document.getElementById('tipe_hari').value;
    const totalJam = parseFloat(document.getElementById('total_jam').value) || 0;
    
    let multiplier;
    if (tipeHari === 'kerja') {
        multiplier = totalJam <= 1 ? 1.5 : 2;
    } else {
        multiplier = totalJam <= 1 ? 2 : 3;
    }
    
    document.getElementById('multiplier').value = multiplier.toFixed(1);
    calculateTotal();
}

function calculateTotal() {
    const jamMulai = document.getElementById('jam_mulai').value;
    const jamSelesai = document.getElementById('jam_selesai').value;
    
    if (jamMulai && jamSelesai) {
        const mulai = new Date('2000-01-01T' + jamMulai);
        const selesai = new Date('2000-01-01T' + jamSelesai);
        let diff = (selesai - mulai) / 3600000;
        
        if (diff < 0) diff += 24;
        
        document.getElementById('total_jam').value = diff.toFixed(2) + ' jam';
        
        const multiplier = parseFloat(document.getElementById('multiplier').value) || 1.5;
        const upahPerJam = gajiBersih / 173;
        const totalUpah = upahPerJam * diff * multiplier;
        
        document.getElementById('upah_per_jam').value = 'Rp ' + upahPerJam.toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0});
        document.getElementById('total_upah').value = 'Rp ' + totalUpah.toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0});
    }
}
</script>
@endpush
