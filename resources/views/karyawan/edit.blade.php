@extends('layouts.app')
@section('title', 'Edit Karyawan')
@section('page-title', 'Edit Karyawan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Edit Data: {{ $karyawan->nama_lengkap }}</h5>
        <small class="text-muted">NIP: {{ $karyawan->nip }}</small>
    </div>
    <a href="{{ route('karyawan.show', $karyawan) }}" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<form action="{{ route('karyawan.update', $karyawan) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-user me-2 text-primary"></i>Data Pribadi</h6></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $karyawan->nama_lengkap) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">NIP <span class="text-danger">*</span></label>
                        <input type="text" name="nip" class="form-control" value="{{ old('nip', $karyawan->nip) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">NIK</label>
                        <input type="text" name="nik" class="form-control" value="{{ old('nik', $karyawan->nik) }}" maxlength="16">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="L" {{ $karyawan->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ $karyawan->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $karyawan->tempat_lahir) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $karyawan->tanggal_lahir?->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon', $karyawan->no_telepon) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $karyawan->email) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $karyawan->alamat) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-briefcase me-2 text-success"></i>Data Kepegawaian</h6></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Departemen <span class="text-danger">*</span></label>
                        <select name="departemen_id" class="form-select" required>
                            @foreach($departemen as $d)
                                <option value="{{ $d->id }}" {{ $karyawan->departemen_id == $d->id ? 'selected' : '' }}>{{ $d->nama_departemen }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jabatan <span class="text-danger">*</span></label>
                        <select name="jabatan_id" class="form-select" required>
                            @foreach($jabatan as $j)
                                <option value="{{ $j->id }}" {{ $karyawan->jabatan_id == $j->id ? 'selected' : '' }}>{{ $j->nama_jabatan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status Karyawan</label>
                        <select name="status_karyawan" class="form-select">
                            @foreach(['probasi','kontrak','magang','tetap'] as $s)
                                <option value="{{ $s }}" {{ $karyawan->status_karyawan == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status Aktif</label>
                        <select name="status_aktif" class="form-select">
                            @foreach(['aktif','nonaktif','resign','phk'] as $s)
                                <option value="{{ $s }}" {{ $karyawan->status_aktif == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" class="form-control" value="{{ $karyawan->tanggal_masuk->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Keluar</label>
                        <input type="date" name="tanggal_keluar" class="form-control" value="{{ $karyawan->tanggal_keluar?->format('Y-m-d') }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-money-bill me-2 text-warning"></i>Data Penggajian</h6></div>
            <div class="card-body">

                <p class="text-muted fw-semibold mb-2" style="font-size:0.78rem;text-transform:uppercase;letter-spacing:.05em;">Penghasilan</p>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Gaji Pokok</label>
                        <div class="input-group"><span class="input-group-text">Rp</span>
                        <input type="number" name="gaji_pokok" id="gaji_pokok" class="form-control" value="{{ $karyawan->gaji_pokok }}" min="0"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Indeks Tunjangan Kehadiran <small class="text-muted">per hari</small></label>
                        <div class="input-group"><span class="input-group-text">Rp</span>
                        <input type="number" name="indeks_tunjangan_kehadiran" id="indeks_tunjangan_kehadiran" class="form-control" value="{{ $karyawan->indeks_tunjangan_kehadiran ?? 100000 }}" min="0"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tunjangan Pendidikan</label>
                        <div class="input-group"><span class="input-group-text">Rp</span>
                        <input type="number" name="tunjangan_pendidikan" id="tunjangan_pendidikan" class="form-control" value="{{ $karyawan->tunjangan_pendidikan ?? 0 }}" min="0"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tunjangan Jabatan Struktural</label>
                        <div class="input-group"><span class="input-group-text">Rp</span>
                        <input type="number" name="tunjangan_jabatan_struktural" id="tunjangan_jabatan_struktural" class="form-control" value="{{ $karyawan->tunjangan_jabatan_struktural ?? 0 }}" min="0"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tunjangan Jabatan Fungsional</label>
                        <div class="input-group"><span class="input-group-text">Rp</span>
                        <input type="number" name="tunjangan_jabatan_fungsional" id="tunjangan_jabatan_fungsional" class="form-control" value="{{ $karyawan->tunjangan_jabatan_fungsional ?? 0 }}" min="0"></div>
                    </div>
                </div>

                <p class="text-muted fw-semibold mb-2" style="font-size:0.78rem;text-transform:uppercase;letter-spacing:.05em;">Tunjangan Lainnya</p>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Tunjangan Transport</label>
                        <div class="input-group"><span class="input-group-text">Rp</span>
                        <input type="number" name="tunjangan_transport" class="form-control" value="{{ $karyawan->tunjangan_transport }}" min="0"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tunjangan Makan</label>
                        <div class="input-group"><span class="input-group-text">Rp</span>
                        <input type="number" name="tunjangan_makan" class="form-control" value="{{ $karyawan->tunjangan_makan }}" min="0"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Indeks Per Jam <small class="text-muted">(untuk karyawan per jam/harian)</small></label>
                        <div class="input-group"><span class="input-group-text">Rp</span>
                        <input type="number" name="indeks_per_jam" class="form-control" value="{{ $karyawan->indeks_per_jam ?? 0 }}" min="0"></div>
                        <small class="text-muted">Dipakai untuk karyawan dengan sistem penggajian per jam</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Lembur</label>
                        <div class="input-group"><span class="input-group-text">Rp</span>
                        <input type="number" name="tunjangan_lembur" class="form-control" value="{{ $karyawan->tunjangan_lembur ?? 0 }}" min="0"></div>
                    </div>
                </div>

                <p class="text-muted fw-semibold mb-2" style="font-size:0.78rem;text-transform:uppercase;letter-spacing:.05em;">Data Administratif</p>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">No. BPJS Kesehatan</label>
                        <input type="text" name="no_bpjs_kesehatan" class="form-control" value="{{ $karyawan->no_bpjs_kesehatan }}"></div>
                    <div class="col-md-6"><label class="form-label">No. BPJS TK</label>
                        <input type="text" name="no_bpjs_tk" class="form-control" value="{{ $karyawan->no_bpjs_tk }}"></div>
                    <div class="col-md-4"><label class="form-label">No. Rekening</label>
                        <input type="text" name="no_rekening" class="form-control" value="{{ $karyawan->no_rekening }}"></div>
                    <div class="col-md-4"><label class="form-label">Nama Bank</label>
                        <input type="text" name="nama_bank" class="form-control" value="{{ $karyawan->nama_bank }}"></div>
                    <div class="col-md-4"><label class="form-label">NPWP</label>
                        <input type="text" name="npwp" class="form-control" value="{{ $karyawan->npwp }}"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold">Foto Karyawan</h6></div>
            <div class="card-body text-center">
                <div id="fotoPreview" class="mb-3" style="width:120px;height:120px;border-radius:50%;background:#f1f5f9;border:3px solid #e2e8f0;margin:0 auto;overflow:hidden;display:flex;align-items:center;justify-content:center;">
                    @if($karyawan->foto)
                        <img src="{{ asset('storage/'.$karyawan->foto) }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        <i class="fa-solid fa-user fa-3x text-muted opacity-50"></i>
                    @endif
                </div>
                <input type="file" name="foto" id="foto" class="d-none" accept="image/*" onchange="previewFoto(this)">
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('foto').click()">
                    <i class="fa-solid fa-upload me-1"></i> Ganti Foto
                </button>
            </div>
        </div>
        <div class="d-grid gap-2 mb-3">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-1"></i> Simpan Perubahan</button>
            <a href="{{ route('karyawan.show', $karyawan) }}" class="btn btn-outline-secondary">Batal</a>
        </div>

        @if(auth()->user()->isAdminOrHrd())
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-semibold"><i class="fa-solid fa-key me-2 text-warning"></i>Akun Login</h6>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-sm py-2 mb-3" style="font-size:0.82rem;">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-sm py-2 mb-3" style="font-size:0.82rem;">{{ session('error') }}</div>
                @endif

                @if(!$karyawan->user_id)
                    <div class="alert alert-warning py-2 mb-3" style="font-size:0.82rem;">
                        <i class="fa-solid fa-triangle-exclamation me-1"></i> Belum memiliki akun login
                    </div>
                    <form action="{{ route('karyawan.create-akun', $karyawan) }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label form-label-sm">Email</label>
                            <input type="email" name="email" class="form-control form-control-sm @error('email') is-invalid @enderror"
                                   value="{{ old('email', $karyawan->email) }}" required>
                            @error('email')<div class="invalid-feedback" style="font-size:0.75rem;">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label form-label-sm">Password</label>
                            <input type="password" name="password" class="form-control form-control-sm @error('password') is-invalid @enderror"
                                   placeholder="Min. 6 karakter" required>
                            @error('password')<div class="invalid-feedback" style="font-size:0.75rem;">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label form-label-sm">Role</label>
                            <select name="role" class="form-select form-select-sm @error('role') is-invalid @enderror" required>
                                @foreach(\App\Models\User::getRoleOptions() as $val => $label)
                                <option value="{{ $val }}" {{ old('role', 'karyawan') == $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('role')<div class="invalid-feedback" style="font-size:0.75rem;">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-success btn-sm w-100">
                            <i class="fa-solid fa-user-plus me-1"></i> Buat Akun Login
                        </button>
                    </form>
                @else
                    <div class="mb-2" style="font-size:0.82rem;">
                        <span class="badge bg-success-subtle text-success border border-success-subtle me-1"><i class="fa-solid fa-circle-check me-1"></i>Akun aktif</span>
                        <span class="text-muted">{{ $karyawan->user->email }}</span>
                    </div>
                    <div class="mb-2" style="font-size:0.82rem;">
                        <span class="text-muted">Role saat ini: </span>
                        <span class="badge bg-primary-subtle text-primary">{{ $karyawan->user->role_label }}</span>
                    </div>
                    <hr class="my-2">
                    <p class="text-muted mb-2" style="font-size:0.78rem;">Reset password / ubah role</p>
                    <form action="{{ route('karyawan.reset-password', $karyawan) }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label form-label-sm">Password Baru</label>
                            <input type="password" name="new_password" class="form-control form-control-sm @error('new_password') is-invalid @enderror"
                                   placeholder="Min. 6 karakter" required>
                            @error('new_password')<div class="invalid-feedback" style="font-size:0.75rem;">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label form-label-sm">Ubah Role (opsional)</label>
                            <select name="role" class="form-select form-select-sm">
                                <option value="">-- Tetap Role Saat Ini --</option>
                                @foreach(\App\Models\User::getRoleOptions() as $val => $label)
                                <option value="{{ $val }}" {{ $karyawan->user->role == $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-warning btn-sm w-100"
                                onclick="return confirm('Reset password akun {{ $karyawan->nama_lengkap }}?')">
                            <i class="fa-solid fa-rotate me-1"></i> Reset Password
                        </button>
                    </form>
                @endif
            </div>
        </div>
        @endif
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
</script>
@endpush
