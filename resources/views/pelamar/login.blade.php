<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pelamar — HRIS UNDIRA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 60%, #1e40af 100%);
            display: flex; align-items: center; justify-content: center; padding: 20px;
        }
        .login-card {
            background: rgba(255,255,255,0.97);
            border-radius: 24px;
            padding: 48px 44px;
            width: 100%; max-width: 460px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.35);
        }
        .logo-box {
            margin-bottom: 24px;
        }
        .logo-box img {
            height: 55px; width: auto; object-fit: contain;
        }
        .form-control { border-radius: 10px; padding: 12px 14px; border: 1.5px solid #e2e8f0; font-size: 0.9rem; }
        .form-control:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.12); }
        .btn-login {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: #fff; border: none; border-radius: 12px;
            padding: 13px; font-weight: 700; font-size: 0.95rem;
            width: 100%; transition: all 0.3s;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(37,99,235,0.4); color: #fff; }
        .input-group-text { border-radius: 10px 0 0 10px; border: 1.5px solid #e2e8f0; border-right: none; background: #f8fafc; color: #64748b; }
        .input-group .form-control { border-radius: 0 10px 10px 0; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="logo-box">
        <img src="{{ asset('images/logo-undira.png') }}" alt="Universitas Dian Nusantara">
    </div>
    <h4 class="fw-800 mb-1" style="font-weight:800;color:#0f172a;">Portal Pelamar</h4>
    <p class="mb-4" style="color:#64748b;font-size:0.88rem;">Masuk untuk memantau status lamaran Anda</p>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show py-2 mb-3" style="border-radius:10px;font-size:0.85rem;">
        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger py-2 mb-3" style="border-radius:10px;font-size:0.85rem;">
        <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ $errors->first() }}
    </div>
    @endif

    <form action="{{ route('pelamar.login.post') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-600" style="font-weight:600;font-size:0.88rem;">Alamat Email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-envelope fa-sm"></i></span>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                    placeholder="email@contoh.com" value="{{ old('email') }}" required>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label fw-600" style="font-weight:600;font-size:0.88rem;">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-lock fa-sm"></i></span>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
        </div>
        <button type="submit" class="btn btn-login">
            <i class="fa-solid fa-right-to-bracket me-2"></i>Masuk ke Portal Pelamar
        </button>
    </form>

    <div class="text-center mt-4">
        <p style="font-size:0.85rem;color:#64748b;">
            Belum punya akun?
            <a href="{{ route('landing') }}#lowongan" style="color:#2563eb;font-weight:600;">Lihat Lowongan & Daftar</a>
        </p>
        <hr style="border-color:#f1f5f9;">
        <p style="font-size:0.82rem;color:#94a3b8;">
            Akun staff/karyawan? <a href="{{ route('login') }}" style="color:#2563eb;">Login di sini</a>
        </p>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
