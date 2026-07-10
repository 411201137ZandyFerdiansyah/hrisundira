<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lamar — {{ $rekrutmen->judul_posisi }} | UNDIRA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f8fafc; }
        .topbar {
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
            padding: 14px 0;
            position: sticky; top: 0; z-index: 100;
        }
        .form-control, .form-select { border-radius: 10px; padding: 11px 14px; border: 1.5px solid #e2e8f0; font-size: 0.9rem; }
        .form-control:focus, .form-select:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .form-label { font-weight: 600; font-size: 0.88rem; color: #374151; margin-bottom: 6px; }
        .section-card { background: #fff; border-radius: 18px; border: 1px solid #e2e8f0; padding: 32px; margin-bottom: 24px; }
        .section-card-title {
            font-size: 0.82rem; font-weight: 700; color: #2563eb;
            text-transform: uppercase; letter-spacing: 1.2px;
            margin-bottom: 22px; padding-bottom: 12px;
            border-bottom: 2px solid #eff6ff;
            display: flex; align-items: center; gap: 8px;
        }
        .upload-box {
            border: 2px dashed #c7d2fe;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            background: #f8faff;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }
        .upload-box:hover { border-color: #2563eb; background: #eff6ff; }
        .upload-box.has-file { border-color: #16a34a; background: #f0fdf4; }
        .upload-box input[type="file"] {
            position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
        }
        .upload-icon { font-size: 1.8rem; margin-bottom: 8px; color: #a5b4fc; }
        .upload-box.has-file .upload-icon { color: #16a34a; }
        .upload-label { font-size: 0.82rem; font-weight: 600; color: #475569; }
        .upload-hint { font-size: 0.74rem; color: #94a3b8; margin-top: 4px; }
        .upload-filename { font-size: 0.82rem; font-weight: 600; color: #16a34a; display: none; }
        .upload-box.has-file .upload-label { display: none; }
        .upload-box.has-file .upload-filename { display: block; }
        .job-info-card {
            background: linear-gradient(135deg, #1e3a8a, #7c3aed);
            border-radius: 18px;
            padding: 28px;
            color: #fff;
            position: sticky;
            top: 80px;
        }
        .btn-submit {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: #fff; border: none; border-radius: 12px;
            padding: 14px 36px; font-weight: 700; font-size: 1rem;
            transition: all 0.3s;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(37,99,235,0.4); color: #fff; }
        .step-badge {
            display: inline-flex; align-items: center; justify-content: center;
            width: 28px; height: 28px; border-radius: 50%;
            background: #2563eb; color: #fff; font-size: 0.78rem; font-weight: 700;
            flex-shrink: 0;
        }
        .req-item { display: flex; align-items: center; gap: 10px; padding: 8px 12px; background: rgba(255,255,255,0.1); border-radius: 10px; margin-bottom: 8px; font-size: 0.85rem; }
        .req-dot { width: 6px; height: 6px; border-radius: 50%; background: #4ade80; flex-shrink: 0; }
        .progress-steps { display: flex; gap: 0; margin-bottom: 32px; }
        .step-item { flex: 1; text-align: center; position: relative; }
        .step-item::after { content:''; position:absolute; top:15px; left:50%; width:100%; height:2px; background:#e2e8f0; z-index:0; }
        .step-item:last-child::after { display:none; }
        .step-circle { width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 6px; font-size:0.8rem; font-weight:700; position:relative; z-index:1; }
        .step-active .step-circle { background:linear-gradient(135deg,#2563eb,#7c3aed); color:#fff; }
        .step-done .step-circle { background:#16a34a; color:#fff; }
        .step-pending .step-circle { background:#f1f5f9; color:#94a3b8; border:2px solid #e2e8f0; }
        .step-label { font-size:0.72rem; color:#64748b; font-weight:500; }
        .step-active .step-label { color:#2563eb; font-weight:700; }
        .already-applied { background: linear-gradient(135deg, #f0fdf4, #dcfce7); border: 1.5px solid #86efac; border-radius: 16px; padding: 32px; text-align: center; }
    </style>
</head>
<body>

<!-- Topbar -->
<div class="topbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ route('landing') }}" class="text-decoration-none d-flex align-items-center gap-2">
            <div style="width:36px;height:36px;border-radius:9px;background:linear-gradient(135deg,#2563eb,#7c3aed);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;">U</div>
            <span style="color:#fff;font-size:0.9rem;font-weight:700;">HRIS UNDIRA</span>
        </a>
        <div class="d-flex gap-2">
            @auth
                @if(auth()->user()->isPelamar())
                <a href="{{ route('pelamar.dashboard') }}" class="btn btn-sm" style="background:rgba(255,255,255,0.15);color:#fff;border-radius:8px;font-size:0.82rem;">
                    <i class="fa-solid fa-gauge me-1"></i>Dashboard
                </a>
                @endif
            @else
            <a href="{{ route('pelamar.login') }}" class="btn btn-sm" style="background:rgba(255,255,255,0.15);color:#fff;border-radius:8px;font-size:0.82rem;">
                <i class="fa-solid fa-right-to-bracket me-1"></i>Sudah Punya Akun?
            </a>
            @endauth
        </div>
    </div>
</div>

<div class="container py-5">

    @if($sudahMelamar)
    <!-- Already applied -->
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="already-applied">
                <i class="fa-solid fa-circle-check" style="font-size:3rem;color:#16a34a;margin-bottom:16px;"></i>
                <h4 style="font-weight:800;color:#166534;">Anda Sudah Melamar!</h4>
                <p style="color:#15803d;font-size:0.9rem;">Anda telah mengirimkan lamaran untuk posisi <strong>{{ $rekrutmen->judul_posisi }}</strong>. Pantau status lamaran di dashboard Anda.</p>
                <a href="{{ route('pelamar.dashboard') }}" class="btn btn-success mt-2">
                    <i class="fa-solid fa-gauge me-2"></i>Lihat Dashboard Lamaran
                </a>
            </div>
        </div>
    </div>
    @else

    <div class="row g-4">

        <!-- LEFT: Form -->
        <div class="col-lg-8">
            <!-- Breadcrumb -->
            <nav style="font-size:0.82rem;color:#64748b;margin-bottom:24px;">
                <a href="{{ route('landing') }}" style="color:#2563eb;text-decoration:none;">Beranda</a>
                <i class="fa-solid fa-chevron-right mx-2 fa-xs"></i>
                <a href="{{ route('landing') }}#lowongan" style="color:#2563eb;text-decoration:none;">Lowongan</a>
                <i class="fa-solid fa-chevron-right mx-2 fa-xs"></i>
                <span>{{ $rekrutmen->judul_posisi }}</span>
            </nav>

            <h3 style="font-weight:800;color:#0f172a;margin-bottom:6px;">Form Pendaftaran Lamaran</h3>
            <p style="color:#64748b;font-size:0.9rem;margin-bottom:28px;">Lengkapi seluruh data di bawah ini. Buat password untuk akun pelamar Anda agar bisa memantau status lamaran.</p>

            @if($errors->any())
            <div class="alert alert-danger mb-4" style="border-radius:12px;font-size:0.88rem;">
                <strong><i class="fa-solid fa-triangle-exclamation me-2"></i>Mohon perbaiki error berikut:</strong>
                <ul class="mb-0 mt-2 ps-3">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('pelamar.submit', $rekrutmen) }}" method="POST" enctype="multipart/form-data" id="applyForm">
                @csrf

                <!-- Data Pribadi -->
                <div class="section-card">
                    <div class="section-card-title">
                        <i class="fa-solid fa-user"></i> Data Pribadi
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap *</label>
                            <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror"
                                value="{{ old('nama_lengkap', $user?->name) }}" placeholder="Nama sesuai KTP" required>
                            @error('nama_lengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Alamat Email *</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user?->email) }}" placeholder="email@contoh.com" required {{ $user ? 'readonly' : '' }}>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nomor Telepon *</label>
                            <input type="text" name="no_telepon" class="form-control @error('no_telepon') is-invalid @enderror"
                                value="{{ old('no_telepon') }}" placeholder="08xx-xxxx-xxxx" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pengalaman Kerja (tahun) *</label>
                            <input type="number" name="pengalaman_tahun" class="form-control" value="{{ old('pengalaman_tahun', 0) }}" min="0" max="50" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pendidikan Terakhir *</label>
                            <select name="pendidikan_terakhir" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                @foreach(['SMA/SMK'=>'SMA/SMK','D1'=>'D1','D2'=>'D2','D3'=>'D3','D4'=>'D4','S1'=>'S1','S2'=>'S2','S3'=>'S3'] as $v=>$l)
                                <option value="{{ $v }}" {{ old('pendidikan_terakhir')==$v?'selected':'' }}>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Universitas / Institusi *</label>
                            <input type="text" name="universitas" class="form-control" value="{{ old('universitas') }}" placeholder="Nama universitas/sekolah" required>
                        </div>
                    </div>
                </div>

                <!-- Akun (hanya tampil jika belum login sebagai pelamar) -->
                @php $isAuthPelamar = auth()->check() && auth()->user()->isPelamar(); @endphp
                @if(!$isAuthPelamar)
                <div class="section-card">
                    <div class="section-card-title">
                        <i class="fa-solid fa-key"></i> Buat Akun Portal Pelamar
                    </div>
                    <div class="alert mb-4" style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;font-size:0.84rem;color:#1e40af;">
                        <i class="fa-solid fa-circle-info me-2"></i>
                        Buat password untuk akun Portal Pelamar Anda. Gunakan akun ini untuk login dan memantau status lamaran.
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                placeholder="Minimal 8 karakter" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="Ulangi password" required>
                            @error('password_confirmation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                @endif

                <!-- Cover Letter -->
                <div class="section-card">
                    <div class="section-card-title">
                        <i class="fa-solid fa-pen-to-square"></i> Surat Lamaran / Cover Letter
                    </div>
                    <label class="form-label">Tuliskan motivasi & alasan melamar posisi ini *</label>
                    <textarea name="cover_letter" class="form-control @error('cover_letter') is-invalid @enderror"
                        rows="6" placeholder="Tuliskan mengapa Anda tertarik dengan posisi ini, keahlian yang relevan, dan kontribusi yang dapat Anda berikan..." required>{{ old('cover_letter') }}</textarea>
                    @error('cover_letter')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <small class="text-muted">Minimal 50 karakter. Tulis dengan bahasa yang profesional.</small>
                </div>

                <!-- Dokumen Upload -->
                <div class="section-card">
                    <div class="section-card-title">
                        <i class="fa-solid fa-paperclip"></i> Dokumen Persyaratan
                    </div>
                    <div class="alert mb-4" style="background:#fff7ed;border:1px solid #fed7aa;border-radius:10px;font-size:0.84rem;color:#9a3412;">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>
                        Semua dokumen <strong>wajib diunggah</strong>. Format yang diterima: PDF, JPG, JPEG, PNG. Maksimal 5MB per file.
                    </div>
                    <div class="row g-4">

                        <!-- CV -->
                        <div class="col-md-6">
                            <label class="form-label">
                                <span class="step-badge me-2">1</span>
                                Daftar Riwayat Hidup (CV) *
                            </label>
                            <div class="upload-box @error('cv_path') border-danger @enderror" id="box_cv">
                                <input type="file" name="cv_path" id="cv_path" accept=".pdf,.doc,.docx" onchange="handleUpload(this,'box_cv','name_cv')">
                                <div class="upload-icon"><i class="fa-solid fa-file-lines"></i></div>
                                <div class="upload-label">Klik untuk unggah CV</div>
                                <div class="upload-filename" id="name_cv"></div>
                                <div class="upload-hint">PDF / DOC / DOCX — Maks. 5MB</div>
                            </div>
                            @error('cv_path')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>

                        <!-- KTP -->
                        <div class="col-md-6">
                            <label class="form-label">
                                <span class="step-badge me-2">2</span>
                                Fotokopi KTP *
                            </label>
                            <div class="upload-box @error('ktp_path') border-danger @enderror" id="box_ktp">
                                <input type="file" name="ktp_path" id="ktp_path" accept=".pdf,.jpg,.jpeg,.png" onchange="handleUpload(this,'box_ktp','name_ktp')">
                                <div class="upload-icon"><i class="fa-solid fa-id-card"></i></div>
                                <div class="upload-label">Klik untuk unggah KTP</div>
                                <div class="upload-filename" id="name_ktp"></div>
                                <div class="upload-hint">PDF / JPG / PNG — Maks. 3MB</div>
                            </div>
                            @error('ktp_path')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>

                        <!-- Ijazah -->
                        <div class="col-md-6">
                            <label class="form-label">
                                <span class="step-badge me-2">3</span>
                                Fotokopi Ijazah Pendidikan Terakhir *
                            </label>
                            <div class="upload-box @error('ijazah_path') border-danger @enderror" id="box_ijazah">
                                <input type="file" name="ijazah_path" id="ijazah_path" accept=".pdf,.jpg,.jpeg,.png" onchange="handleUpload(this,'box_ijazah','name_ijazah')">
                                <div class="upload-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                                <div class="upload-label">Klik untuk unggah Ijazah</div>
                                <div class="upload-filename" id="name_ijazah"></div>
                                <div class="upload-hint">PDF / JPG / PNG — Maks. 3MB</div>
                            </div>
                            @error('ijazah_path')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>

                        <!-- Transkrip -->
                        <div class="col-md-6">
                            <label class="form-label">
                                <span class="step-badge me-2">4</span>
                                Fotokopi Transkrip Nilai *
                            </label>
                            <div class="upload-box @error('transkrip_path') border-danger @enderror" id="box_transkrip">
                                <input type="file" name="transkrip_path" id="transkrip_path" accept=".pdf,.jpg,.jpeg,.png" onchange="handleUpload(this,'box_transkrip','name_transkrip')">
                                <div class="upload-icon"><i class="fa-solid fa-file-invoice"></i></div>
                                <div class="upload-label">Klik untuk unggah Transkrip</div>
                                <div class="upload-filename" id="name_transkrip"></div>
                                <div class="upload-hint">PDF / JPG / PNG — Maks. 3MB</div>
                            </div>
                            @error('transkrip_path')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('landing') }}#lowongan" class="btn btn-outline-secondary" style="border-radius:10px;padding:12px 24px;">
                        <i class="fa-solid fa-arrow-left me-2"></i>Kembali
                    </a>
                    <button type="submit" class="btn btn-submit" id="submitBtn">
                        <i class="fa-solid fa-paper-plane me-2"></i>Kirim Lamaran
                    </button>
                </div>
            </form>
        </div>

        <!-- RIGHT: Job Info -->
        <div class="col-lg-4">
            <div class="job-info-card">
                <div style="background:rgba(255,255,255,0.12);border-radius:10px;padding:10px 14px;margin-bottom:20px;font-size:0.78rem;color:rgba(255,255,255,0.8);">
                    <i class="fa-solid fa-briefcase me-2"></i>Anda melamar untuk posisi:
                </div>
                <h5 style="font-weight:800;margin-bottom:8px;">{{ $rekrutmen->judul_posisi }}</h5>
                <p style="color:rgba(255,255,255,0.7);font-size:0.85rem;margin-bottom:20px;">
                    {{ $rekrutmen->departemen?->nama_departemen }} &bull; {{ str_replace('_',' ',ucfirst($rekrutmen->jenis_pekerjaan)) }}
                </p>

                <div class="d-flex flex-column gap-2 mb-4">
                    @if($rekrutmen->gaji_min)
                    <div style="background:rgba(255,255,255,0.1);border-radius:8px;padding:10px 14px;font-size:0.82rem;color:#fff;">
                        <i class="fa-solid fa-money-bill me-2 opacity-75"></i>
                        Rp {{ number_format($rekrutmen->gaji_min/1000000,1) }}jt – {{ number_format($rekrutmen->gaji_max/1000000,1) }}jt
                    </div>
                    @endif
                    <div style="background:rgba(255,255,255,0.1);border-radius:8px;padding:10px 14px;font-size:0.82rem;color:#fff;">
                        <i class="fa-solid fa-users me-2 opacity-75"></i>
                        {{ $rekrutmen->jumlah_dibutuhkan }} posisi tersedia
                    </div>
                    <div style="background:rgba(255,255,255,0.1);border-radius:8px;padding:10px 14px;font-size:0.82rem;color:#fff;">
                        <i class="fa-solid fa-clock me-2 opacity-75"></i>
                        Tutup {{ $rekrutmen->tanggal_tutup->isoFormat('D MMMM Y') }}
                    </div>
                </div>

                <div style="font-size:0.78rem;color:rgba(255,255,255,0.6);text-transform:uppercase;letter-spacing:1px;margin-bottom:10px;font-weight:700;">
                    Dokumen yang Diperlukan:
                </div>
                @foreach(['Curriculum Vitae (CV)','Fotokopi KTP','Fotokopi Ijazah','Transkrip Nilai'] as $i=>$d)
                <div class="req-item">
                    <div class="req-dot"></div>
                    <span style="color:rgba(255,255,255,0.85);">{{ $i+1 }}. {{ $d }}</span>
                </div>
                @endforeach

                <div style="margin-top:24px;padding:14px;background:rgba(255,255,255,0.08);border-radius:10px;">
                    <div style="font-size:0.78rem;color:rgba(255,255,255,0.6);font-weight:600;margin-bottom:6px;">
                        <i class="fa-solid fa-shield-halved me-1"></i> Privasi Terjamin
                    </div>
                    <p style="font-size:0.78rem;color:rgba(255,255,255,0.6);margin:0;line-height:1.5;">
                        Data dan dokumen Anda hanya digunakan untuk keperluan rekrutmen dan tidak dibagikan ke pihak lain.
                    </p>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function handleUpload(input, boxId, nameId) {
    const box = document.getElementById(boxId);
    const nameEl = document.getElementById(nameId);
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const sizeMB = (file.size / (1024*1024)).toFixed(2);
        box.classList.add('has-file');
        nameEl.innerHTML = '<i class="fa-solid fa-circle-check me-1"></i>' + file.name + ' (' + sizeMB + ' MB)';
    }
}

document.getElementById('applyForm')?.addEventListener('submit', function(e) {
    const btn = document.getElementById('submitBtn');
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Mengirim Lamaran...';
    btn.disabled = true;
});
</script>
</body>
</html>
