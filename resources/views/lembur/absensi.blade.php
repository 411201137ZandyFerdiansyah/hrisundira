@extends('layouts.app')
@section('title', 'Absensi Lembur')
@section('page-title', 'Absensi Lembur')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Absensi Lembur</h5>
        <small class="text-muted">
            {{ $lembur->tanggal->format('d F Y') }} &nbsp;·&nbsp;
            {{ substr($lembur->jam_mulai, 0, 5) }} – {{ substr($lembur->jam_selesai, 0, 5) }}
        </small>
    </div>
    <a href="{{ route('lembur.show', $lembur) }}" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Detail Lembur
    </a>
</div>

@if(session('success'))
<div class="alert alert-success d-flex align-items-center gap-2 mb-3" style="border-radius:12px;">
    <i class="fa-solid fa-circle-check fa-lg"></i>
    <div>{{ session('success') }}</div>
</div>
@endif
@if(session('error'))
<div class="alert alert-danger d-flex align-items-center gap-2 mb-3" style="border-radius:12px;">
    <i class="fa-solid fa-circle-xmark fa-lg"></i>
    <div>{{ session('error') }}</div>
</div>
@endif

{{-- Info Lembur --}}
<div class="alert mb-4 py-3" style="background:#eff6ff;border:1.5px solid #93c5fd;border-radius:12px;">
    <div class="row align-items-center">
        <div class="col-auto">
            <div style="width:48px;height:48px;border-radius:50%;background:#dbeafe;display:flex;align-items:center;justify-content:center;">
                <i class="fa-solid fa-moon" style="color:#1d4ed8;font-size:1.2rem;"></i>
            </div>
        </div>
        <div class="col">
            <div class="fw-bold text-primary">{{ $lembur->karyawan->nama_lengkap }}</div>
            <small class="text-muted">
                {{ $lembur->tanggal->translatedFormat('l, d F Y') }} &nbsp;·&nbsp;
                Rencana: <strong>{{ substr($lembur->jam_mulai, 0, 5) }} – {{ substr($lembur->jam_selesai, 0, 5) }}</strong>
                &nbsp;·&nbsp;
                <span class="badge {{ $lembur->tipe_hari === 'kerja' ? 'bg-primary-subtle text-primary' : 'bg-warning-subtle text-warning' }}">
                    {{ $lembur->tipe_hari === 'kerja' ? 'Hari Kerja' : 'Hari Libur' }}
                </span>
            </small>
        </div>
        <div class="col-auto text-end">
            <div class="text-muted small">Status</div>
            {!! $lembur->status_badge !!}
        </div>
    </div>
</div>

<div class="row g-3">

    {{-- ── Check-In Panel ───────────────────────── --}}
    <div class="col-md-6">
        <div class="card h-100" style="border: 2px solid {{ $lembur->jam_masuk_aktual ? '#86efac' : '#e2e8f0' }};">
            <div class="card-body">
                <h5 class="fw-bold mb-3">
                    <i class="fa-solid fa-right-to-bracket me-2 text-success"></i>
                    Check-In Lembur
                </h5>

                @if($lembur->jam_masuk_aktual)
                    {{-- Sudah check-in --}}
                    <div class="text-center py-3">
                        <div style="width:64px;height:64px;border-radius:50%;background:#dcfce7;margin:0 auto 12px;display:flex;align-items:center;justify-content:center;">
                            <i class="fa-solid fa-check" style="color:#16a34a;font-size:1.6rem;"></i>
                        </div>
                        <div class="fw-bold h4 text-success mb-1">{{ substr($lembur->jam_masuk_aktual, 0, 5) }}</div>
                        <div class="text-muted small">Check-in lembur tercatat</div>
                        @if($lembur->foto_masuk_lembur)
                        <div class="mt-3">
                            <a href="{{ asset('storage/' . $lembur->foto_masuk_lembur) }}" target="_blank"
                               class="btn btn-outline-success btn-sm">
                                <i class="fa-solid fa-image me-1"></i>Lihat Foto Check-In
                            </a>
                        </div>
                        @endif
                    </div>
                @elseif(!$lembur->tanggal->isToday())
                    <div class="alert alert-warning py-2">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>
                        Check-in hanya tersedia pada tanggal lembur
                        ({{ $lembur->tanggal->format('d M Y') }})
                    </div>
                @else
                    <form id="checkInForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="foto_base64" id="fotoBase64In">
                        <div class="mb-3">
                            <video id="videoIn" width="100%" height="240" autoplay playsinline
                                   style="border-radius:10px;background:#0f172a;display:block;"></video>
                            <canvas id="canvasIn" style="display:none;"></canvas>
                            <div id="previewIn" class="mt-2" style="display:none;">
                                <img id="previewImgIn" style="width:100%;border-radius:10px;" alt="Preview">
                                <div class="text-center mt-2">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="retakeIn()">
                                        <i class="fa-solid fa-rotate-left me-1"></i>Ulangi
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mb-3">
                            <button type="button" class="btn btn-outline-primary flex-fill" id="btnKameraIn" onclick="startCameraIn()">
                                <i class="fa-solid fa-camera me-1"></i>Buka Kamera
                            </button>
                            <button type="button" class="btn btn-outline-success flex-fill" id="btnAmbilIn" onclick="captureIn()" disabled>
                                <i class="fa-solid fa-camera-retro me-1"></i>Ambil Foto
                            </button>
                        </div>
                        <button type="button" class="btn btn-success w-100" id="btnSubmitIn" onclick="submitCheckIn()" disabled>
                            <i class="fa-solid fa-right-to-bracket me-2"></i>Check-In Lembur Sekarang
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Check-Out Panel ──────────────────────── --}}
    <div class="col-md-6">
        <div class="card h-100" style="border: 2px solid {{ $lembur->jam_keluar_aktual ? '#fca5a5' : '#e2e8f0' }};">
            <div class="card-body">
                <h5 class="fw-bold mb-3">
                    <i class="fa-solid fa-right-from-bracket me-2 text-warning"></i>
                    Check-Out Lembur
                </h5>

                @if($lembur->jam_keluar_aktual)
                    {{-- Sudah check-out --}}
                    <div class="text-center py-3">
                        <div style="width:64px;height:64px;border-radius:50%;background:#fef9c3;margin:0 auto 12px;display:flex;align-items:center;justify-content:center;">
                            <i class="fa-solid fa-flag-checkered" style="color:#d97706;font-size:1.6rem;"></i>
                        </div>
                        <div class="fw-bold h4 text-warning mb-1">{{ substr($lembur->jam_keluar_aktual, 0, 5) }}</div>
                        <div class="text-muted small">Check-out lembur tercatat</div>
                        <div class="mt-2">
                            <span class="badge bg-primary fs-6">
                                Total: {{ number_format($lembur->total_jam, 2) }} jam
                            </span>
                        </div>
                        @if($lembur->foto_keluar_lembur)
                        <div class="mt-3">
                            <a href="{{ asset('storage/' . $lembur->foto_keluar_lembur) }}" target="_blank"
                               class="btn btn-outline-warning btn-sm">
                                <i class="fa-solid fa-image me-1"></i>Lihat Foto Check-Out
                            </a>
                        </div>
                        @endif
                    </div>
                @elseif(!$lembur->jam_masuk_aktual)
                    <div class="alert alert-secondary py-2 mb-0">
                        <i class="fa-solid fa-circle-info me-2"></i>
                        Lakukan check-in terlebih dahulu sebelum check-out.
                    </div>
                @else
                    <div class="alert alert-warning py-2 mb-3">
                        <i class="fa-solid fa-circle-dot me-2"></i>
                        Sedang berjalan sejak <strong>{{ substr($lembur->jam_masuk_aktual, 0, 5) }}</strong>
                    </div>
                    <form id="checkOutForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="foto_base64" id="fotoBase64Out">
                        <div class="mb-3">
                            <video id="videoOut" width="100%" height="240" autoplay playsinline
                                   style="border-radius:10px;background:#0f172a;display:block;"></video>
                            <canvas id="canvasOut" style="display:none;"></canvas>
                            <div id="previewOut" class="mt-2" style="display:none;">
                                <img id="previewImgOut" style="width:100%;border-radius:10px;" alt="Preview">
                                <div class="text-center mt-2">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="retakeOut()">
                                        <i class="fa-solid fa-rotate-left me-1"></i>Ulangi
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mb-3">
                            <button type="button" class="btn btn-outline-primary flex-fill" id="btnKameraOut" onclick="startCameraOut()">
                                <i class="fa-solid fa-camera me-1"></i>Buka Kamera
                            </button>
                            <button type="button" class="btn btn-outline-warning flex-fill" id="btnAmbilOut" onclick="captureOut()" disabled>
                                <i class="fa-solid fa-camera-retro me-1"></i>Ambil Foto
                            </button>
                        </div>
                        <button type="button" class="btn btn-warning w-100" id="btnSubmitOut" onclick="submitCheckOut()" disabled>
                            <i class="fa-solid fa-right-from-bracket me-2"></i>Check-Out Lembur Sekarang
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

</div>

{{-- Ringkasan Aktual --}}
@if($lembur->jam_masuk_aktual || $lembur->jam_keluar_aktual)
<div class="card mt-4">
    <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-chart-simple me-2 text-primary"></i>Ringkasan Absensi Lembur</h6></div>
    <div class="card-body">
        <div class="row text-center g-3">
            <div class="col-4">
                <div class="text-muted small">Rencana Mulai</div>
                <div class="fw-semibold">{{ substr($lembur->jam_mulai, 0, 5) }}</div>
            </div>
            <div class="col-4">
                <div class="text-muted small">Check-in Aktual</div>
                <div class="fw-bold text-success">{{ $lembur->jam_masuk_aktual ? substr($lembur->jam_masuk_aktual, 0, 5) : '—' }}</div>
            </div>
            <div class="col-4">
                <div class="text-muted small">Check-out Aktual</div>
                <div class="fw-bold text-warning">{{ $lembur->jam_keluar_aktual ? substr($lembur->jam_keluar_aktual, 0, 5) : '—' }}</div>
            </div>
            <div class="col-4">
                <div class="text-muted small">Rencana Selesai</div>
                <div class="fw-semibold">{{ substr($lembur->jam_selesai, 0, 5) }}</div>
            </div>
            <div class="col-4">
                <div class="text-muted small">Total Jam Aktual</div>
                <div class="fw-bold text-primary h5">{{ number_format($lembur->total_jam, 2) }} jam</div>
            </div>
            <div class="col-4">
                <div class="text-muted small">Total Upah</div>
                <div class="fw-bold text-success">Rp {{ number_format($lembur->total_upah, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
let streamIn  = null;
let streamOut = null;
let fotoInCaptured  = false;
let fotoOutCaptured = false;

// ── Check-In Camera ──────────────────────────────────
async function startCameraIn() {
    try {
        streamIn = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
        document.getElementById('videoIn').srcObject = streamIn;
        document.getElementById('btnAmbilIn').disabled = false;
        document.getElementById('btnKameraIn').innerHTML = '<i class="fa-solid fa-circle text-danger me-1"></i>Live';
    } catch (err) {
        alert('Tidak dapat mengakses kamera: ' + err.message);
    }
}

function captureIn() {
    const video  = document.getElementById('videoIn');
    const canvas = document.getElementById('canvasIn');
    canvas.width  = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);
    const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
    document.getElementById('fotoBase64In').value = dataUrl;

    // Show preview
    document.getElementById('previewImgIn').src = dataUrl;
    document.getElementById('previewIn').style.display = 'block';
    video.style.display = 'none';

    if (streamIn) streamIn.getTracks().forEach(t => t.stop());
    fotoInCaptured = true;
    document.getElementById('btnSubmitIn').disabled = false;
    document.getElementById('btnAmbilIn').disabled  = true;
}

function retakeIn() {
    document.getElementById('previewIn').style.display = 'none';
    document.getElementById('videoIn').style.display   = 'block';
    document.getElementById('fotoBase64In').value = '';
    document.getElementById('btnSubmitIn').disabled = true;
    fotoInCaptured = false;
    startCameraIn();
}

function submitCheckIn() {
    if (!fotoInCaptured) { alert('Harap ambil foto terlebih dahulu.'); return; }
    const form = document.getElementById('checkInForm');
    form.action = '{{ route('lembur.checkin', $lembur) }}';
    form.method = 'POST';
    form.submit();
}

// ── Check-Out Camera ─────────────────────────────────
async function startCameraOut() {
    try {
        streamOut = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
        document.getElementById('videoOut').srcObject = streamOut;
        document.getElementById('btnAmbilOut').disabled = false;
        document.getElementById('btnKameraOut').innerHTML = '<i class="fa-solid fa-circle text-danger me-1"></i>Live';
    } catch (err) {
        alert('Tidak dapat mengakses kamera: ' + err.message);
    }
}

function captureOut() {
    const video  = document.getElementById('videoOut');
    const canvas = document.getElementById('canvasOut');
    canvas.width  = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);
    const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
    document.getElementById('fotoBase64Out').value = dataUrl;

    document.getElementById('previewImgOut').src = dataUrl;
    document.getElementById('previewOut').style.display = 'block';
    video.style.display = 'none';

    if (streamOut) streamOut.getTracks().forEach(t => t.stop());
    fotoOutCaptured = true;
    document.getElementById('btnSubmitOut').disabled = false;
    document.getElementById('btnAmbilOut').disabled  = true;
}

function retakeOut() {
    document.getElementById('previewOut').style.display = 'none';
    document.getElementById('videoOut').style.display   = 'block';
    document.getElementById('fotoBase64Out').value = '';
    document.getElementById('btnSubmitOut').disabled = true;
    fotoOutCaptured = false;
    startCameraOut();
}

function submitCheckOut() {
    if (!fotoOutCaptured) { alert('Harap ambil foto terlebih dahulu.'); return; }
    const form = document.getElementById('checkOutForm');
    form.action = '{{ route('lembur.checkout', $lembur) }}';
    form.method = 'POST';
    form.submit();
}
</script>
@endpush
