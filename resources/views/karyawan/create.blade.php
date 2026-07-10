@extends('layouts.app')
@section('title', 'Tambah Karyawan')
@section('page-title', 'Tambah Karyawan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Tambah Karyawan Baru</h5>
        <small class="text-muted">Lengkapi data karyawan dengan benar</small>
    </div>
    <a href="{{ route('karyawan.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<form action="{{ route('karyawan.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="row g-3">
    <!-- Data Pribadi -->
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-user me-2 text-primary"></i>Data Pribadi</h6></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">NIP <span class="text-danger">*</span></label>
                        <input type="text" name="nip" class="form-control" value="{{ old('nip') }}" required placeholder="Contoh: 2024001">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">NIK (KTP)</label>
                        <input type="text" name="nik" class="form-control" value="{{ old('nik') }}" maxlength="16" placeholder="16 digit">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="">Pilih</option>
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon') }}" placeholder="08xx-xxxx-xxxx">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2">{{ old('alamat') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Kepegawaian -->
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-briefcase me-2 text-success"></i>Data Kepegawaian</h6></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Departemen <span class="text-danger">*</span></label>
                        <select name="departemen_id" id="departemen_id" class="form-select" required>
                            <option value="">Pilih Departemen</option>
                            @foreach($departemen as $d)
                                <option value="{{ $d->id }}" {{ old('departemen_id') == $d->id ? 'selected' : '' }}>{{ $d->nama_departemen }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jabatan <span class="text-danger">*</span></label>
                        <select name="jabatan_id" id="jabatan_id" class="form-select" required>
                            <option value="">Pilih Jabatan</option>
                            @foreach($jabatan as $j)
                                <option value="{{ $j->id }}" {{ old('jabatan_id') == $j->id ? 'selected' : '' }}>{{ $j->nama_jabatan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status Karyawan</label>
                        <select name="status_karyawan" class="form-select">
                            <option value="probasi">Probasi</option>
                            <option value="kontrak">Kontrak</option>
                            <option value="magang">Magang</option>
                            <option value="tetap">Tetap</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', date('Y-m-d')) }}" required>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Gaji -->
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-money-bill me-2 text-warning"></i>Data Penggajian</h6></div>
            <div class="card-body">

                <p class="text-muted fw-semibold mb-2" style="font-size:0.78rem;text-transform:uppercase;letter-spacing:.05em;">Penghasilan</p>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Gaji Pokok <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="gaji_pokok" id="gaji_pokok" class="form-control" value="{{ old('gaji_pokok', 0) }}" min="0" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Indeks Tunjangan Kehadiran <small class="text-muted">per hari</small></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="indeks_tunjangan_kehadiran" id="indeks_tunjangan_kehadiran" class="form-control" value="{{ old('indeks_tunjangan_kehadiran', 100000) }}" min="0">
                        </div>
                        <small class="text-muted">Contoh: 100000 per kehadiran</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tunjangan Pendidikan</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="tunjangan_pendidikan" id="tunjangan_pendidikan" class="form-control" value="{{ old('tunjangan_pendidikan', 0) }}" min="0">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tunjangan Jabatan Struktural</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="tunjangan_jabatan_struktural" id="tunjangan_jabatan_struktural" class="form-control" value="{{ old('tunjangan_jabatan_struktural', 0) }}" min="0">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tunjangan Jabatan Fungsional</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="tunjangan_jabatan_fungsional" id="tunjangan_jabatan_fungsional" class="form-control" value="{{ old('tunjangan_jabatan_fungsional', 0) }}" min="0">
                        </div>
                    </div>
                </div>

                <p class="text-muted fw-semibold mb-2" style="font-size:0.78rem;text-transform:uppercase;letter-spacing:.05em;">Tunjangan Lainnya</p>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Tunjangan Transport</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="tunjangan_transport" class="form-control" value="{{ old('tunjangan_transport', 0) }}" min="0">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tunjangan Makan</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="tunjangan_makan" class="form-control" value="{{ old('tunjangan_makan', 0) }}" min="0">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Indeks Per Jam <small class="text-muted">(untuk karyawan per jam/harian)</small></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="indeks_per_jam" class="form-control" value="{{ old('indeks_per_jam', 0) }}" min="0">
                        </div>
                        <small class="text-muted">Dipakai untuk karyawan dengan sistem penggajian per jam</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Lembur</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="tunjangan_lembur" class="form-control" value="{{ old('tunjangan_lembur', 0) }}" min="0">
                        </div>
                    </div>
                </div>

                <p class="text-muted fw-semibold mb-2" style="font-size:0.78rem;text-transform:uppercase;letter-spacing:.05em;">Data Administratif</p>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">No. BPJS Kesehatan</label>
                        <input type="text" name="no_bpjs_kesehatan" class="form-control" value="{{ old('no_bpjs_kesehatan') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No. BPJS TK</label>
                        <input type="text" name="no_bpjs_tk" class="form-control" value="{{ old('no_bpjs_tk') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">NPWP</label>
                        <input type="text" name="npwp" class="form-control" value="{{ old('npwp') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">No. Rekening</label>
                        <input type="text" name="no_rekening" class="form-control" value="{{ old('no_rekening') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nama Bank</label>
                        <input type="text" name="nama_bank" class="form-control" value="{{ old('nama_bank') }}" placeholder="BCA, BRI, Mandiri...">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-image me-2 text-info"></i>Foto Karyawan</h6></div>
            <div class="card-body text-center">
                <div id="fotoPreview" class="mb-3" style="width:120px;height:120px;border-radius:50%;background:#f1f5f9;border:3px dashed #cbd5e1;display:flex;align-items:center;justify-content:center;margin:0 auto;overflow:hidden;">
                    <i class="fa-solid fa-user fa-3x text-muted opacity-50"></i>
                </div>
                <input type="file" name="foto" id="foto" class="d-none" accept="image/*" onchange="previewFoto(this)">
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('foto').click()">
                    <i class="fa-solid fa-upload me-1"></i> Upload Foto
                </button>
                <small class="d-block text-muted mt-1">Max 2MB, format JPG/PNG</small>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-user-shield me-2 text-purple"></i>Akun Sistem</h6></div>
            <div class="card-body">
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="create_account" id="create_account" onchange="toggleAccount(this)">
                    <label class="form-check-label" for="create_account">Buat akun login</label>
                </div>
                <div id="accountFields" style="display:none;">
                    <div class="mb-2">
                        <label class="form-label">Password Awal</label>
                        <input type="text" name="user_password" class="form-control" placeholder="password123">
                    </div>
                    <small class="text-muted">Email akun menggunakan email karyawan</small>
                </div>
            </div>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-save me-1"></i> Simpan Karyawan
            </button>
            <a href="{{ route('karyawan.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </div>
</div>
</form>
@endsection

@push('scripts')
<script>
function previewFoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('fotoPreview').innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function toggleAccount(cb) {
    document.getElementById('accountFields').style.display = cb.checked ? 'block' : 'none';
}

function fmt(angka) {
    return 'Rp ' + Math.round(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function hitungPotonganBPJS() {
    var gajiPokok       = parseFloat(document.getElementById('gaji_pokok').value) || 0;
    var indeksKehadiran = parseFloat(document.getElementById('indeks_tunjangan_kehadiran').value) || 100000;
    var tjJabatan       = parseFloat(document.getElementById('tunjangan_jabatan').value) || 0;
    var tjPendidikan    = parseFloat(document.getElementById('tunjangan_pendidikan').value) || 0;
    var tunjanganKehadiran = indeksKehadiran * 24; // estimasi 24 hari hadir

    // Basis BPJS TK = T.Kehadiran + Gaji Pokok + T.Jabatan + T.Pendidikan
    // Basis BPJS KS = Gaji Pokok + T.Kehadiran
    var bpjsTkBasis  = tunjanganKehadiran + gajiPokok + tjJabatan + tjPendidikan;
    var bpjsKesBasis = gajiPokok + tunjanganKehadiran;

    // BPJS TK Yayasan: 4.24% dari basis TK
    var bpjsTkYayasan  = Math.round(bpjsTkBasis * 0.0424);
    // BPJS KS Yayasan: 4% dari basis KS
    var bpjsKesYayasan = Math.round(bpjsKesBasis * 0.04);

    document.getElementById('bpjs_kes_yayasan_preview').value  = fmt(bpjsKesYayasan);
    document.getElementById('bpjs_tk_yayasan_preview').value   = fmt(bpjsTkYayasan);
    document.getElementById('bpjs_kesehatan_perusahaan').value = bpjsKesYayasan;
    document.getElementById('bpjs_tk_perusahaan').value        = bpjsTkYayasan;

    // BPJS TK Pribadi: 2% dari basis TK
    // BPJS KS Pribadi: 1% dari basis KS
    var bpjsTkPribadi  = Math.round(bpjsTkBasis * 0.02);
    var bpjsKesPribadi = Math.round(bpjsKesBasis * 0.01);

    document.getElementById('bpjs_kes_pribadi_preview').value  = fmt(bpjsKesPribadi);
    document.getElementById('bpjs_tk_pribadi_preview').value   = fmt(bpjsTkPribadi);
    document.getElementById('bpjs_kesehatan_pribadi').value    = bpjsKesPribadi;
    document.getElementById('bpjs_tk_pribadi').value           = bpjsTkPribadi;
    document.getElementById('potongan_bpjs_kesehatan').value   = bpjsKesPribadi;
    document.getElementById('potongan_bpjs_tk').value          = bpjsTkPribadi;
}

document.addEventListener('DOMContentLoaded', function() {
    hitungPotonganBPJS();
    ['gaji_pokok','indeks_tunjangan_kehadiran','tunjangan_jabatan','tunjangan_pendidikan']
        .forEach(function(id) {
            var el = document.getElementById(id);
            if (el) el.addEventListener('input', hitungPotonganBPJS);
        });
});

// Load jabatan by departemen
document.getElementById('departemen_id').addEventListener('change', function() {
    const deptId = this.value;
    const jabatanSelect = document.getElementById('jabatan_id');
    jabatanSelect.innerHTML = '<option value="">Loading...</option>';
    if (!deptId) { jabatanSelect.innerHTML = '<option value="">Pilih Jabatan</option>'; return; }
    fetch(`/api/jabatan-by-dept?departemen_id=${deptId}`)
        .then(r => r.json())
        .then(data => {
            jabatanSelect.innerHTML = '<option value="">Pilih Jabatan</option>';
            data.forEach(j => jabatanSelect.innerHTML += `<option value="${j.id}">${j.nama_jabatan}</option>`);
        });
});
</script>
@endpush
