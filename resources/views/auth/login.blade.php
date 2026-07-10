<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HRIS Universitas Dian Nusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #059669 0%, #0284c7 50%, #1e40af 100%);
            display: flex; align-items: center; justify-content: center;
            margin: 0; padding: 1.5rem; position: relative; overflow: hidden;
        }
        body::before {
            content: ''; position: absolute; width: 700px; height: 700px;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
            top: -250px; right: -150px; border-radius: 50%;
        }
        body::after {
            content: ''; position: absolute; width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
            bottom: -100px; left: -100px; border-radius: 50%;
        }
        .login-container {
            display: flex; gap: 0; width: 100%; max-width: 840px;
            position: relative; z-index: 1;
            border-radius: 24px; overflow: hidden;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }
        .info-card {
            flex: 1; background: rgba(255,255,255,0.95);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255,255,255,0.2);
            border-right: none;
            border-radius: 24px 0 0 24px; padding: 2rem;
        }
        .login-card {
            flex: 1; background: rgba(255,255,255,0.95);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 0 24px 24px 0; padding: 2rem;
        }
        .university-logo {
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem;
        }
        .university-logo img {
            height: 60px; width: auto; object-fit: contain;
        }
        .university-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem; font-weight: 700; color: #1e3a5f;
            margin-bottom: 0.2rem; line-height: 1.2; text-align: center;
        }
        .university-subtitle {
            color: #64748b; font-size: 0.75rem;
            margin-bottom: 1.25rem; letter-spacing: 0.3px; text-align: center;
            font-weight: 500;
        }
        .feature-list {
            list-style: none; padding: 0; margin: 0.75rem 0;
        }
        .feature-list li {
            display: flex; align-items: center; gap: 0.5rem;
            color: #475569; font-size: 0.7rem;
            margin-bottom: 0.4rem; padding: 0.4rem 0.6rem;
            background: linear-gradient(135deg, rgba(5,150,105,0.05), rgba(2,132,199,0.05));
            border-radius: 8px; border: 1px solid rgba(5,150,105,0.1);
        }
        .feature-list li i {
            color: #059669; font-size: 0.8rem;
        }
        .form-header {
            text-align: center; margin-bottom: 1.25rem;
        }
        .form-header h2 {
            font-size: 1.15rem; font-weight: 700; color: #1e3a5f;
            margin-bottom: 0.2rem;
        }
        .form-header p {
            color: #64748b; font-size: 0.75rem;
        }
        .form-label {
            color: #374151; font-size: 0.75rem; font-weight: 600;
            margin-bottom: 0.35rem;
        }
        .form-control {
            border: 1.5px solid #e2e8f0; border-radius: 10px;
            padding: 0.6rem 0.8rem; font-size: 0.8rem;
            transition: all 0.3s; background: #f8fafc;
        }
        .form-control:focus {
            border-color: #059669; background: #fff;
            box-shadow: 0 0 0 3px rgba(5,150,105,0.1);
        }
        .form-control::placeholder { color: #94a3b8; }
        .input-group-text {
            background: #f1f5f9; border: 1.5px solid #e2e8f0;
            color: #64748b; border-radius: 10px 0 0 10px;
            padding: 0 0.65rem;
        }
        .input-group .form-control { border-left: none; border-radius: 0 10px 10px 0; }
        .btn-login {
            background: linear-gradient(135deg, #059669, #0284c7);
            border: none; border-radius: 10px; padding: 0.6rem;
            font-weight: 600; font-size: 0.85rem; width: 100%;
            color: white; transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(5,150,105,0.3);
        }
        .btn-login:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 8px 25px rgba(5,150,105,0.4);
            color: white; 
        }
        .alert-danger { 
            background: #fef2f2; border: 1px solid #fecaca;
            color: #dc2626; border-radius: 10px; font-size: 0.75rem; padding: 0.6rem;
        }
        .form-check-input { 
            border: 1.5px solid #e2e8f0; border-radius: 5px;
        }
        .form-check-input:checked {
            background-color: #059669; border-color: #059669;
        }
        .form-check-label { color: #64748b; font-size: 0.7rem; }
        .divider { border-color: #e2e8f0; margin: 1rem 0; }
        .demo-accounts { 
            background: linear-gradient(135deg, rgba(5,150,105,0.03), rgba(2,132,199,0.03)); 
            border-radius: 10px; padding: 0.7rem; 
            border: 1px solid rgba(5,150,105,0.1);
        }
        .demo-accounts p { color: #64748b; font-size: 0.65rem; font-weight: 600; margin-bottom: 0.4rem; }
        .demo-item { display: flex; justify-content: space-between; align-items: center; padding: 0.2rem 0; }
        .demo-item span { color: #475569; font-size: 0.65rem; font-weight: 500; }
        .demo-item code { color: #059669; font-size: 0.65rem; background: rgba(5,150,105,0.08); padding: 0.12rem 0.3rem; border-radius: 4px; }
        .portal-link {
            display: inline-flex; align-items: center; gap: 0.4rem;
            color: #64748b; font-size: 0.7rem; text-decoration: none;
            padding: 0.45rem 0.65rem; background: linear-gradient(135deg, rgba(5,150,105,0.05), rgba(2,132,199,0.05));
            border-radius: 8px; border: 1px solid rgba(5,150,105,0.1);
            transition: all 0.3s;
        }
        .portal-link:hover {
            background: linear-gradient(135deg, rgba(5,150,105,0.1), rgba(2,132,199,0.1));
            color: #059669;
            transform: translateY(-1px);
        }
        .stats-grid {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.75rem;
            margin-top: 1rem;
        }
        .stat-item {
            text-align: center; padding: 0.75rem;
            background: linear-gradient(135deg, rgba(5,150,105,0.05), rgba(2,132,199,0.05));
            border-radius: 12px; border: 1px solid rgba(5,150,105,0.1);
        }
        .stat-item .number {
            font-size: 1.25rem; font-weight: 700; color: #059669;
        }
        .stat-item .label {
            font-size: 0.65rem; color: #64748b;
        }
    </style>
</head>
<body>
<div class="login-container">
    <div class="info-card">
        <div class="university-logo">
            <img src="{{ asset('images/logo-undira.png') }}" alt="Universitas Dian Nusantara">
        </div>
        <h1 class="university-title">Universitas<br>Dian Nusantara</h1>
        <p class="university-subtitle">HRIS - Sistem Informasi SDM Terintegrasi</p>

        <ul class="feature-list">
            <li><i class="fa-solid fa-check-circle"></i> Manajemen Karyawan Digital</li>
            <li><i class="fa-solid fa-check-circle"></i> Absensi Berbasis Shift</li>
            <li><i class="fa-solid fa-check-circle"></i> Rekrutmen & Seleksi Online</li>
            <li><i class="fa-solid fa-check-circle"></i> Payroll & Tunjangan Otomatis</li>
            <li><i class="fa-solid fa-check-circle"></i> Cuti & Reimbursement Online</li>
        </ul>

        <div class="stats-grid">
            <div class="stat-item">
                <div class="number">500+</div>
                <div class="label">Karyawan</div>
            </div>
            <div class="stat-item">
                <div class="number">50+</div>
                <div class="label">Departemen</div>
            </div>
            <div class="stat-item">
                <div class="number">24/7</div>
                <div class="label">Akses</div>
            </div>
        </div>
    </div>

    <div class="login-card">
        <div class="form-header">
            <h2>Selamat Datang</h2>
            <p>Silakan login untuk mengakses sistem</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger mb-3">
                <i class="fa-solid fa-circle-exclamation me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/login" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="nama@undira.ac.id"
                        value="{{ old('email') }}" required autofocus>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                    <button type="button" class="btn" style="background:#f1f5f9;border:1.5px solid #e2e8f0;border-left:none;border-radius:0 10px 10px 0;color:#64748b;" onclick="togglePwd()">
                        <i class="fa-solid fa-eye" id="pwdIcon"></i>
                    </button>
                </div>
            </div>
            <div class="mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
            </div>
            <button type="submit" class="btn-login">
                <i class="fa-solid fa-right-to-bracket me-2"></i>Masuk
            </button>
        </form>

        <hr class="divider">

        <div class="text-center mb-3">
            <a href="{{ route('pelamar.login') }}" class="portal-link">
                <i class="fa-solid fa-user-tie"></i>
                Portal Pelamar
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="demo-accounts">
            <p><i class="fa-solid fa-key me-1"></i>Akun Demo:</p>
            <div class="demo-item">
                <span>Admin</span>
                <code>admin@hris.com</code>
            </div>
            <div class="demo-item">
                <span>HRD</span>
                <code>hrd@hris.com</code>
            </div>
            <div class="demo-item">
                <span>Karyawan</span>
                <code>karyawan@hris.com</code>
            </div>
            <div class="text-center mt-2" style="font-size:0.6rem;color:#64748b;">Password: password</div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePwd() {
    const pwd = document.getElementById('password');
    const icon = document.getElementById('pwdIcon');
    pwd.type = pwd.type === 'password' ? 'text' : 'password';
    icon.className = pwd.type === 'password' ? 'fa-solid fa-eye' : 'fa-solid fa-eye-slash';
}
</script>
</body>
</html>
