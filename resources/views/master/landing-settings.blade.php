@extends('layouts.app')
@section('title', 'Pengaturan Landing Page')
@section('page-title', 'Pengaturan Landing Page')

@section('content')
<div class="container-fluid">
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-header bg-white border-0 py-3 rounded-top-4">
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-3 p-2 bg-primary bg-opacity-10">
                    <i class="fa-solid fa-paint-brush text-primary"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold">Pengaturan Landing Page</h5>
                    <small class="text-muted">Kelola logo, warna, dan informasi tampilan</small>
                </div>
            </div>
        </div>

        <form action="{{ route('landing-settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success rounded-3">
                    <i class="fa-solid fa-check-circle me-2"></i>{{ session('success') }}
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger rounded-3">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="row g-4">
                    <!-- Logo & Media -->
                    <div class="col-lg-4">
                        <div class="card border-0 rounded-4 bg-light">
                            <div class="card-body">
                                <h6 class="fw-bold mb-3"><i class="fa-solid fa-images me-2 text-primary"></i>Logo & Media</h6>

                                <!-- Logo -->
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Logo</label>
                                    @if($settings->logo_path)
                                    <div class="mb-2">
                                        <img src="{{ $settings->logo_url }}" alt="Logo" class="img-thumbnail rounded-3" style="max-height:100px;">
                                    </div>
                                    <div class="d-flex gap-2">
                                        <label class="btn btn-sm btn-light border">
                                            <i class="fa-solid fa-rotate me-1"></i>Ganti
                                            <input type="file" name="logo" class="d-none" accept="image/*" onchange="this.form.submit()">
                                        </label>
                                        <a href="{{ route('landing-settings.destroy-logo') }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus logo?')">
                                            <i class="fa-solid fa-trash me-1"></i>Hapus
                                        </a>
                                    </div>
                                    @else
                                    <div class="border rounded-3 p-4 text-center bg-white mb-2">
                                        <i class="fa-solid fa-image fa-2x text-muted mb-2"></i>
                                        <p class="small text-muted mb-0">Belum ada logo</p>
                                    </div>
                                    <label class="btn btn-light border w-100">
                                        <i class="fa-solid fa-upload me-1"></i>Upload Logo
                                        <input type="file" name="logo" class="d-none" accept="image/*" onchange="this.form.submit()">
                                    </label>
                                    @endif
                                    <small class="text-muted d-block mt-1">Rekomendasi: PNG/SVG, transparan, max 2MB</small>
                                </div>

                                <!-- Favicon -->
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Favicon</label>
                                    @if($settings->favicon_path)
                                    <div class="mb-2">
                                        <img src="{{ $settings->favicon_url }}" alt="Favicon" class="rounded-3" style="width:32px;height:32px;">
                                    </div>
                                    <div class="d-flex gap-2">
                                        <label class="btn btn-sm btn-light border">
                                            <i class="fa-solid fa-rotate me-1"></i>Ganti
                                            <input type="file" name="favicon" class="d-none" accept="image/png,image/x-icon" onchange="this.form.submit()">
                                        </label>
                                        <a href="{{ route('landing-settings.destroy-favicon') }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus favicon?')">
                                            <i class="fa-solid fa-trash me-1"></i>Hapus
                                        </a>
                                    </div>
                                    @else
                                    <label class="btn btn-light border w-100">
                                        <i class="fa-solid fa-upload me-1"></i>Upload Favicon
                                        <input type="file" name="favicon" class="d-none" accept="image/png,image/x-icon" onchange="this.form.submit()">
                                    </label>
                                    @endif
                                    <small class="text-muted d-block mt-1">Format: PNG/ICO, 32x32px atau 64x64px</small>
                                </div>

                                <!-- Hero Image -->
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Gambar Hero</label>
                                    @if($settings->hero_gambar_path)
                                    <div class="mb-2">
                                        <img src="{{ $settings->hero_gambar_url }}" alt="Hero" class="img-thumbnail rounded-3" style="max-height:120px;">
                                    </div>
                                    <div class="d-flex gap-2">
                                        <label class="btn btn-sm btn-light border">
                                            <i class="fa-solid fa-rotate me-1"></i>Ganti
                                            <input type="file" name="hero_gambar" class="d-none" accept="image/*" onchange="this.form.submit()">
                                        </label>
                                        <a href="{{ route('landing-settings.destroy-hero') }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus gambar hero?')">
                                            <i class="fa-solid fa-trash me-1"></i>Hapus
                                        </a>
                                    </div>
                                    @else
                                    <label class="btn btn-light border w-100">
                                        <i class="fa-solid fa-upload me-1"></i>Upload Gambar Hero
                                        <input type="file" name="hero_gambar" class="d-none" accept="image/*" onchange="this.form.submit()">
                                    </label>
                                    @endif
                                    <small class="text-muted d-block mt-1">Rekomendasi: 1200x800px, max 5MB</small>
                                </div>

                                <!-- Warna -->
                                <div class="row g-2">
                                    <div class="col-6">
                                        <label class="form-label fw-semibold small">Warna Utama</label>
                                        <input type="color" name="primary_color" class="form-control form-control-color w-100" value="{{ $settings->primary_color }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label fw-semibold small">Warna Sekunder</label>
                                        <input type="color" name="secondary_color" class="form-control form-control-color w-100" value="{{ $settings->secondary_color }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi -->
                    <div class="col-lg-8">
                        <div class="card border-0 rounded-4">
                            <div class="card-body">
                                <h6 class="fw-bold mb-3"><i class="fa-solid fa-info-circle me-2 text-info"></i>Informasi Dasar</h6>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nama Institusi</label>
                                        <input type="text" name="nama_institusi" class="form-control" value="{{ old('nama_institusi', $settings->nama_institusi) }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nama Sistem</label>
                                        <input type="text" name="nama_sistem" class="form-control" value="{{ old('nama_sistem', $settings->nama_sistem) }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Singkatan Sistem</label>
                                        <input type="text" name="singkatan_sistem" class="form-control" value="{{ old('singkatan_sistem', $settings->singkatan_sistem) }}" required>
                                        <small class="text-muted">Contoh: HRIS, SIMPEG, SIPEG</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Tahun Copyright</label>
                                        <input type="text" name="tahun_copyright" class="form-control" value="{{ old('tahun_copyright', $settings->tahun_copyright ?? date('Y')) }}">
                                    </div>
                                </div>

                                <hr class="my-4">

                                <h6 class="fw-bold mb-3"><i class="fa-solid fa-heading me-2 text-success"></i>Hero Section</h6>

                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label">Judul Hero</label>
                                        <input type="text" name="hero_judul" class="form-control" value="{{ old('hero_judul', $settings->hero_judul) }}" required>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Sub Judul Hero</label>
                                        <textarea name="hero_subjudul" class="form-control" rows="2">{{ old('hero_subjudul', $settings->hero_subjudul) }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Teks Tombol Hero</label>
                                        <input type="text" name="hero_tombol_teks" class="form-control" value="{{ old('hero_tombol_teks', $settings->hero_tombol_teks) }}" required>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <h6 class="fw-bold mb-3"><i class="fa-solid fa-address-card me-2 text-warning"></i>Kontak & Sosial Media</h6>

                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label">Alamat</label>
                                        <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $settings->alamat) }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Telepon</label>
                                        <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $settings->telepon) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" value="{{ old('email', $settings->email) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Website</label>
                                        <input type="url" name="website" class="form-control" value="{{ old('website', $settings->website) }}" placeholder="https://...">
                                    </div>
                                </div>

                                <div class="row g-3 mt-2">
                                    <div class="col-md-6">
                                        <label class="form-label"><i class="fa-brands fa-facebook me-2 text-primary"></i>Facebook URL</label>
                                        <input type="url" name="facebook_url" class="form-control" value="{{ old('facebook_url', $settings->facebook_url) }}" placeholder="https://facebook.com/...">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label"><i class="fa-brands fa-instagram me-2 text-danger"></i>Instagram URL</label>
                                        <input type="url" name="instagram_url" class="form-control" value="{{ old('instagram_url', $settings->instagram_url) }}" placeholder="https://instagram.com/...">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label"><i class="fa-brands fa-youtube me-2 text-danger"></i>YouTube URL</label>
                                        <input type="url" name="youtube_url" class="form-control" value="{{ old('youtube_url', $settings->youtube_url) }}" placeholder="https://youtube.com/...">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label"><i class="fa-brands fa-linkedin me-2 text-primary"></i>LinkedIn URL</label>
                                        <input type="url" name="linkedin_url" class="form-control" value="{{ old('linkedin_url', $settings->linkedin_url) }}" placeholder="https://linkedin.com/...">
                                    </div>
                                </div>

                                <hr class="my-4">

                                <h6 class="fw-bold mb-3"><i class="fa-solid fa-align-left me-2 text-secondary"></i>Footer</h6>

                                <div class="col-md-12">
                                    <label class="form-label">Teks Footer</label>
                                    <textarea name="footer_teks" class="form-control" rows="3" placeholder="Teks yang akan muncul di footer landing page...">{{ old('footer_teks', $settings->footer_teks) }}</textarea>
                                    <small class="text-muted">Biarkan kosong untuk menggunakan teks default</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-white border-0 py-3 rounded-bottom-4">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('landing') }}" target="_blank" class="btn btn-outline-primary">
                        <i class="fa-solid fa-eye me-2"></i>Lihat Preview
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-save me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
