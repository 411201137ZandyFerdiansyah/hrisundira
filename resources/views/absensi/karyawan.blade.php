@extends('layouts.app')
@section('title', 'Absensi Saya')
@section('page-title', 'Absensi Saya')

@section('content')

{{-- ── Cuti Active Banner (highest priority) ───────────────── --}}
@if($cutiHariIni)
<div class="alert mb-3 d-flex align-items-center gap-3"
     style="background:#fdf4ff;border:2px solid #d8b4fe;border-radius:14px;padding:1rem 1.25rem;">
  <div style="width:52px;height:52px;border-radius:50%;background:#f3e8ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
    <i class="fa-solid fa-umbrella-beach" style="color:#9333ea;font-size:1.3rem;"></i>
  </div>
  <div class="flex-grow-1">
    <div class="fw-bold mb-1" style="color:#6b21a8;font-size:1rem;">
      <i class="fa-solid fa-circle-exclamation me-2"></i>Anda Sedang Dalam Periode Cuti
    </div>
    <div class="mb-1" style="color:#7c3aed;font-size:0.88rem;">
      Anda telah mengajukan cuti. Hubungi admin untuk melakukan perubahan jadwal.
    </div>
    <div class="d-flex flex-wrap gap-3 mt-1">
      <span class="small text-muted">
        <i class="fa-solid fa-tag me-1"></i>{{ $cutiHariIni->jenisCuti?->nama_cuti ?? 'Cuti' }}
      </span>
      <span class="small text-muted">
        <i class="fa-solid fa-calendar me-1"></i>
        {{ $cutiHariIni->tanggal_mulai->isoFormat('D MMM Y') }} — {{ $cutiHariIni->tanggal_selesai->isoFormat('D MMM Y') }}
        ({{ $cutiHariIni->jumlah_hari }} hari)
      </span>
      <span class="small">{!! $cutiHariIni->status_badge !!}</span>
    </div>
  </div>
</div>
@endif

{{-- ── Shift Hari Ini Info Bar ─────────────────────────────── --}}
<div class="mb-3">
@if($isLiburHariIni)
  <div class="alert mb-0 d-flex align-items-center gap-3"
       style="background:#fff0f0;border:1.5px solid #fca5a5;border-radius:12px;">
    <div style="width:44px;height:44px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
      <i class="fa-solid fa-umbrella-beach" style="color:#dc2626;font-size:1.1rem;"></i>
    </div>
    <div>
      <div class="fw-bold text-danger">Hari Libur</div>
      <small class="text-muted">Hari ini adalah hari libur sesuai jadwal. Check-in tidak diperbolehkan.</small>
    </div>
  </div>
@elseif($shiftHariIni)
  <div class="alert mb-0 d-flex align-items-center gap-3"
       style="background:#eff6ff;border:1.5px solid #93c5fd;border-radius:12px;">
    <div style="width:44px;height:44px;border-radius:50%;background:#dbeafe;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
      <i class="fa-solid fa-clock" style="color:#1d4ed8;font-size:1.1rem;"></i>
    </div>
    <div class="flex-grow-1">
      <div class="fw-bold text-primary">Shift Hari Ini: {{ $shiftHariIni->nama_shift }}</div>
      <small class="text-muted">
        Jam Masuk: <strong>{{ substr($shiftHariIni->jam_masuk,0,5) }}</strong>
        &nbsp;·&nbsp; Jam Keluar: <strong>{{ substr($shiftHariIni->jam_keluar,0,5) }}</strong>
        &nbsp;·&nbsp; Toleransi: <strong>{{ $shiftHariIni->toleransi_terlambat ?? 15 }} menit</strong>
      </small>
    </div>
    @if($earliestCheckin)
    <div class="text-end" style="flex-shrink:0;">
      <div class="small text-muted">Check-in mulai</div>
      <div class="fw-bold text-primary" style="font-size:1.1rem;">{{ $earliestCheckin }}</div>
    </div>
    @endif
  </div>
@else
  <div class="alert mb-0 d-flex align-items-center gap-3"
       style="background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:12px;">
    <i class="fa-solid fa-circle-info text-muted"></i>
    <small class="text-muted">Tidak ada jadwal shift hari ini. Silakan hubungi HRD.</small>
  </div>
@endif
</div>

{{-- ── Peringatan Early / Error ─────────────────────────────── --}}
@if(session('error_cuti'))
<div class="alert d-flex align-items-center gap-3 mb-3"
     style="background:#fdf4ff;border:1.5px solid #c084fc;border-radius:12px;">
  <i class="fa-solid fa-ban fa-lg" style="color:#9333ea;"></i>
  <div style="color:#6b21a8;">{!! session('error_cuti') !!}</div>
</div>
@endif
@if(session('error_early'))
<div class="alert alert-warning d-flex align-items-center gap-3 mb-3"
     style="border-radius:12px;border:1.5px solid #fcd34d;">
  <i class="fa-solid fa-triangle-exclamation fa-lg text-warning"></i>
  <div>{!! session('error_early') !!}</div>
</div>
@endif
@if(session('error'))
<div class="alert alert-danger d-flex align-items-center gap-3 mb-3"
     style="border-radius:12px;">
  <i class="fa-solid fa-circle-xmark fa-lg"></i>
  <div>{!! session('error') !!}</div>
</div>
@endif
@if(session('error_geofencing'))
<div class="alert d-flex align-items-center gap-3 mb-3"
     style="background:#fef2f2;border:1.5px solid #fca5a5;border-radius:12px;">
  <i class="fa-solid fa-map-marker-alt fa-lg" style="color:#dc2626;"></i>
  <div style="color:#991b1b;">{!! session('error_geofencing') !!}</div>
</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="fw-bold mb-3"><i class="fa-solid fa-user-clock me-2"></i>Check-In</h5>
                @if($todayAbsensi && $todayAbsensi->jam_masuk)
                    <div class="alert alert-success mb-0">
                        <i class="fa-solid fa-check-circle me-2"></i>Sudah Check-In pukul {{ $todayAbsensi->jam_masuk }}
                        @if($todayAbsensi->lokasi_kampus_absen)
                        <br><small class="text-success">
                            <i class="fa-solid fa-map-marker-alt me-1"></i>Lokasi: {{ $todayAbsensi->lokasi_kampus_absen }}
                            @if($todayAbsensi->distance_to_zone)
                            ({{ round($todayAbsensi->distance_to_zone, 0) }}m dari zone)
                            @endif
                        </small>
                        @endif
                        @if($todayAbsensi->foto_masuk)
                        <div class="mt-2">
                            <img src="{{ asset('storage/'.$todayAbsensi->foto_masuk) }}" 
                                 alt="Foto Check-In" 
                                 class="img-thumbnail" 
                                 style="max-width: 200px; height: auto; cursor: pointer; border-radius: 8px;"
                                 onclick="showImageModal('{{ asset('storage/'.$todayAbsensi->foto_masuk) }}', 'Foto Check-In - {{ $todayAbsensi->jam_masuk }} - {{ $todayAbsensi->lokasi_kampus_absen ?? 'Unknown Location' }}')">
                            <br>
                            <small class="text-muted">
                                <i class="fa-solid fa-image me-1"></i>Klik foto untuk memperbesar
                            </small>
                        </div>
                        @endif
                    </div>
                @elseif($cutiHariIni)
                    <div class="alert mb-0 d-flex align-items-center gap-3"
                         style="background:#fdf4ff;border:1.5px solid #d8b4fe;border-radius:10px;">
                      <i class="fa-solid fa-ban" style="color:#9333ea;font-size:1.1rem;"></i>
                      <div>
                        <div class="fw-semibold" style="color:#6b21a8;">Check-in Tidak Tersedia</div>
                        <small style="color:#7c3aed;">Anda telah mengajukan cuti. Hubungi admin untuk melakukan perubahan jadwal.</small>
                      </div>
                    </div>
                @elseif($isLiburHariIni)
                    <div class="alert alert-danger mb-0">
                        <i class="fa-solid fa-ban me-2"></i>Hari ini libur. Check-in tidak tersedia.
                    </div>
                @else
                    <form id="checkInForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="foto_base64" id="fotoBase64">
                        <div class="mb-3">
                            <video id="video" width="100%" height="240" autoplay style="border-radius:8px;background:#000;"></video>
                            <canvas id="canvas" style="display:none;"></canvas>
                            <div id="locationStatus" class="mt-2 small text-muted">
                                <i class="fa-solid fa-map-marker-alt me-1"></i>Menunggu akses GPS...
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-primary flex-fill" onclick="startCamera()">
                                <i class="fa-solid fa-camera me-1"></i>Buka Kamera
                            </button>
                            <button type="button" class="btn btn-primary flex-fill" onclick="captureAndCheckIn()">
                                <i class="fa-solid fa-check me-1"></i>Ambil & Check-In
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="fw-bold mb-3"><i class="fa-solid fa-door-open me-2"></i>Check-Out</h5>
                @if($todayAbsensi && $todayAbsensi->jam_keluar)
                    <div class="alert alert-info mb-0">
                        <i class="fa-solid fa-check-circle me-2"></i>Sudah Check-Out pukul {{ $todayAbsensi->jam_keluar }}
                        @if($todayAbsensi->lokasi_kampus_absen)
                        <br><small class="text-info">
                            <i class="fa-solid fa-map-marker-alt me-1"></i>Lokasi: {{ $todayAbsensi->lokasi_kampus_absen }}
                            @if($todayAbsensi->distance_to_zone)
                            ({{ round($todayAbsensi->distance_to_zone, 0) }}m dari zone)
                            @endif
                        </small>
                        @endif
                        @if($todayAbsensi->foto_keluar)
                        <div class="mt-2">
                            <img src="{{ asset('storage/'.$todayAbsensi->foto_keluar) }}" 
                                 alt="Foto Check-Out" 
                                 class="img-thumbnail" 
                                 style="max-width: 200px; height: auto; cursor: pointer; border-radius: 8px;"
                                 onclick="showImageModal('{{ asset('storage/'.$todayAbsensi->foto_keluar) }}', 'Foto Check-Out - {{ $todayAbsensi->jam_keluar }} - {{ $todayAbsensi->lokasi_kampus_absen ?? 'Unknown Location' }}')">
                            <br>
                            <small class="text-muted">
                                <i class="fa-solid fa-image me-1"></i>Klik foto untuk memperbesar
                            </small>
                        </div>
                        @endif
                    </div>
                @elseif(!$todayAbsensi)
                    <div class="alert alert-warning mb-0">
                        <i class="fa-solid fa-exclamation-triangle me-2"></i>Silakan Check-In terlebih dahulu
                    </div>
                @else
                    <form id="checkOutForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="foto_base64" id="fotoBase64Out">
                        <div class="mb-3">
                            <video id="videoOut" width="100%" height="240" autoplay style="border-radius:8px;background:#000;"></video>
                            <canvas id="canvasOut" style="display:none;"></canvas>
                            <div id="locationStatusOut" class="mt-2 small text-muted">
                                <i class="fa-solid fa-map-marker-alt me-1"></i>Menunggu akses GPS...
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-primary flex-fill" onclick="startCameraOut()">
                                <i class="fa-solid fa-camera me-1"></i>Buka Kamera
                            </button>
                            <button type="button" class="btn btn-primary flex-fill" onclick="captureAndCheckOut()">
                                <i class="fa-solid fa-check me-1"></i>Ambil & Check-Out
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h6 class="fw-semibold mb-0">Riwayat Absensi Bulan Ini</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Foto Masuk</th>
                        <th>Jam Keluar</th>
                        <th>Foto Keluar</th>
                        <th>Jam Kerja</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($monthAbsensi as $a)
                    <tr>
                        <td>{{ $a->tanggal->format('d M Y') }}</td>
                        <td>{{ $a->jam_masuk ?? '-' }}</td>
                        <td>
                            @if($a->foto_masuk)
                            <a href="{{ asset('storage/'.$a->foto_masuk) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                <i class="fa-solid fa-image"></i>
                            </a>
                            @else
                            -
                            @endif
                        </td>
                        <td>{{ $a->jam_keluar ?? '-' }}</td>
                        <td>
                            @if($a->foto_keluar)
                            <a href="{{ asset('storage/'.$a->foto_keluar) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                <i class="fa-solid fa-image"></i>
                            </a>
                            @else
                            -
                            @endif
                        </td>
                        <td>{{ $a->jam_kerja ? $a->jam_kerja . ' jam' : '-' }}</td>
                        <td>{!! $a->status_label !!}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data absensi bulan ini</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

{{-- ── Early Check-In Warning Modal ────────────────────────── --}}
<div class="modal fade" id="earlyCheckInModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
    <div class="modal-content" style="border:none;border-radius:20px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,0.18);">
      <div class="modal-body text-center p-5">
        <div style="width:72px;height:72px;border-radius:50%;background:#FEF3C7;margin:0 auto 1.25rem;display:flex;align-items:center;justify-content:center;">
          <i class="fa-solid fa-clock" style="color:#d97706;font-size:2rem;"></i>
        </div>
        <h5 class="fw-bold mb-2" style="color:#0f172a;">Belum Bisa Check-In</h5>
        <p id="earlyModalText" class="text-muted mb-3" style="font-size:0.9rem;line-height:1.6;"></p>
        <div id="earlyModalCountdown"
             style="background:#FEF3C7;border-radius:10px;padding:10px 16px;margin-bottom:1.25rem;color:#92400e;font-weight:700;font-size:1rem;">
        </div>
        <div style="background:#eff6ff;border-radius:10px;padding:10px 16px;margin-bottom:1.5rem;">
          <div class="small text-muted">Check-in diperbolehkan mulai pukul</div>
          <div id="earlyModalEarliest" class="fw-bold text-primary" style="font-size:1.4rem;"></div>
        </div>
        <button type="button" class="btn btn-primary w-100 py-2" data-bs-dismiss="modal" style="border-radius:10px;">
          <i class="fa-solid fa-check me-2"></i>Mengerti
        </button>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
const EARLIEST_CHECKIN  = @json($earliestCheckin);
const SHIFT_NAMA        = @json($shiftHariIni?->nama_shift ?? null);
const SHIFT_JAM_MASUK   = @json($shiftHariIni ? substr($shiftHariIni->jam_masuk, 0, 5) : null);

let stream = null;
let streamOut = null;
let currentLocation = null;

// Get GPS location
function getCurrentLocation() {
    return new Promise((resolve, reject) => {
        if (!navigator.geolocation) {
            reject(new Error('Geolocation tidak didukung browser ini'));
            return;
        }

        navigator.geolocation.getCurrentPosition(
            (position) => {
                currentLocation = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude,
                    accuracy: position.coords.accuracy
                };
                resolve(currentLocation);
            },
            (error) => {
                let errorMessage = 'Gagal mendapatkan lokasi: ';
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        errorMessage += 'User menolak akses lokasi';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        errorMessage += 'Informasi lokasi tidak tersedia';
                        break;
                    case error.TIMEOUT:
                        errorMessage += 'Request lokasi timeout';
                        break;
                    default:
                        errorMessage += 'Error tidak diketahui';
                        break;
                }
                reject(new Error(errorMessage));
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            }
        );
    });
}

// Display location status
function updateLocationStatus(status, coordinates = null, elementId = 'locationStatus') {
    const statusElement = document.getElementById(elementId);
    if (statusElement) {
        if (coordinates) {
            statusElement.innerHTML = `<i class="fa-solid fa-map-marker-alt text-success me-1"></i>GPS: ${coordinates.lat.toFixed(6)}, ${coordinates.lng.toFixed(6)}`;
            statusElement.className = 'text-success small';
        } else {
            statusElement.innerHTML = `<i class="fa-solid fa-exclamation-triangle text-warning me-1"></i>${status}`;
            statusElement.className = 'text-warning small';
        }
    }
}

async function startCamera() {
    try {
        // Get location first
        try {
            const location = await getCurrentLocation();
            updateLocationStatus('GPS Aktif', location);
        } catch (error) {
            updateLocationStatus(error.message);
            console.warn('GPS Error:', error.message);
        }
        
        stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
        document.getElementById('video').srcObject = stream;
    } catch (err) {
        alert('Tidak dapat mengakses kamera: ' + err.message);
    }
}

async function startCameraOut() {
    try {
        // Get location for check-out too
        try {
            const location = await getCurrentLocation();
            updateLocationStatus('GPS Aktif', location, 'locationStatusOut');
        } catch (error) {
            updateLocationStatus(error.message, null, 'locationStatusOut');
            console.warn('GPS Error:', error.message);
        }
        
        streamOut = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
        document.getElementById('videoOut').srcObject = streamOut;
    } catch (err) {
        alert('Tidak dapat mengakses kamera: ' + err.message);
    }
}

function captureAndCheckIn() {
    // ── Client-side early check ───────────────────────────────
    if (EARLIEST_CHECKIN) {
        const now = new Date();
        const [h, m] = EARLIEST_CHECKIN.split(':').map(Number);
        const earliest = new Date();
        earliest.setHours(h, m, 0, 0);

        if (now < earliest) {
            const diffMs   = earliest - now;
            const diffMins = Math.ceil(diffMs / 60000);
            const hrs      = Math.floor(diffMins / 60);
            const mins     = diffMins % 60;
            const sisaText = hrs > 0
                ? `${hrs} jam ${mins} menit lagi`
                : `${mins} menit lagi`;

            document.getElementById('earlyModalText').innerHTML =
                `Shift <strong>${SHIFT_NAMA}</strong> dimulai pukul <strong>${SHIFT_JAM_MASUK}</strong>.<br>` +
                `Check-in hanya diperbolehkan 2 jam sebelum shift dimulai.`;
            document.getElementById('earlyModalCountdown').innerHTML =
                `<i class="fa-solid fa-hourglass-half me-2"></i>Tunggu ${sisaText}`;
            document.getElementById('earlyModalEarliest').textContent = EARLIEST_CHECKIN;

            new bootstrap.Modal(document.getElementById('earlyCheckInModal')).show();
            return;
        }
    }

    // ── Proceed: capture photo & submit ──────────────────────
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);
    document.getElementById('fotoBase64').value = canvas.toDataURL('image/jpeg');

    // Add GPS coordinates to form
    if (currentLocation) {
        // Create hidden inputs for GPS data
        const form = document.getElementById('checkInForm');
        
        // Remove existing GPS inputs if any
        const existingLat = form.querySelector('input[name="lat"]');
        const existingLng = form.querySelector('input[name="lng"]');
        if (existingLat) existingLat.remove();
        if (existingLng) existingLng.remove();
        
        // Add GPS inputs
        const latInput = document.createElement('input');
        latInput.type = 'hidden';
        latInput.name = 'lat';
        latInput.value = currentLocation.lat;
        form.appendChild(latInput);
        
        const lngInput = document.createElement('input');
        lngInput.type = 'hidden';
        lngInput.name = 'lng';
        lngInput.value = currentLocation.lng;
        form.appendChild(lngInput);
    }

    if (stream) stream.getTracks().forEach(t => t.stop());

    const form = document.getElementById('checkInForm');
    form.action = '{{ route('absensi.checkin') }}';
    form.method = 'POST';
    form.submit();
}

function captureAndCheckOut() {
    const video = document.getElementById('videoOut');
    const canvas = document.getElementById('canvasOut');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);
    const dataUrl = canvas.toDataURL('image/jpeg');
    document.getElementById('fotoBase64Out').value = dataUrl;
    
    // Add GPS coordinates to form
    if (currentLocation) {
        // Create hidden inputs for GPS data
        const form = document.getElementById('checkOutForm');
        
        // Remove existing GPS inputs if any
        const existingLat = form.querySelector('input[name="lat"]');
        const existingLng = form.querySelector('input[name="lng"]');
        if (existingLat) existingLat.remove();
        if (existingLng) existingLng.remove();
        
        // Add GPS inputs
        const latInput = document.createElement('input');
        latInput.type = 'hidden';
        latInput.name = 'lat';
        latInput.value = currentLocation.lat;
        form.appendChild(latInput);
        
        const lngInput = document.createElement('input');
        lngInput.type = 'hidden';
        lngInput.name = 'lng';
        lngInput.value = currentLocation.lng;
        form.appendChild(lngInput);
    }
    
    if (streamOut) {
        streamOut.getTracks().forEach(track => track.stop());
    }
    
    const form = document.getElementById('checkOutForm');
    form.action = '{{ route('absensi.checkout') }}';
    form.method = 'POST';
    form.submit();
}

// Fungsi untuk menampilkan modal foto
function showImageModal(imageSrc, title) {
    // Buat modal jika belum ada
    let modal = document.getElementById('imageModal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'imageModal';
        modal.className = 'modal fade';
        modal.innerHTML = `
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="imageModalTitle"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img id="imageModalImg" src="" alt="" class="img-fluid" style="max-height: 70vh; border-radius: 8px;">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <a href="" id="imageModalDownload" class="btn btn-primary" download>
                            <i class="fa-solid fa-download me-1"></i>Download
                        </a>
                    </div>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
    }
    
    // Set content modal
    document.getElementById('imageModalTitle').textContent = title;
    document.getElementById('imageModalImg').src = imageSrc;
    document.getElementById('imageModalImg').alt = title;
    document.getElementById('imageModalDownload').href = imageSrc;
    
    // Tampilkan modal
    const modalInstance = new bootstrap.Modal(modal);
    modalInstance.show();
}
</script>
@endpush

<!-- Modal untuk foto (akan ditambahkan via JavaScript) -->
