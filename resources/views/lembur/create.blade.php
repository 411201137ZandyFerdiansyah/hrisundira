@extends('layouts.app')
@section('title', 'Pengajuan Lembur')
@section('page-title', 'Pengajuan Lembur')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Pengajuan Lembur</h5>
        <small class="text-muted">Isi data lembur di luar jam shift yang sudah ditentukan</small>
    </div>
    <a href="{{ route('lembur.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

@if(session('error'))
<div class="alert alert-danger"><i class="fa-solid fa-circle-xmark me-2"></i>{{ session('error') }}</div>
@endif

<div class="row">
    <div class="col-lg-8">
        <form action="{{ route('lembur.store') }}" method="POST" enctype="multipart/form-data" id="lemburForm">
            @csrf
            <input type="hidden" name="karyawan_id" value="{{ $selectedKaryawanId }}">

            {{-- Info karyawan --}}
            <div class="card mb-3">
                <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-user me-2 text-primary"></i>Karyawan</h6></div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:44px;height:44px;border-radius:50%;background:#dbeafe;color:#1e40af;display:flex;align-items:center;justify-content:center;font-weight:700;">
                            {{ strtoupper(substr($karyawan->nama_lengkap ?? '?', 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-semibold">{{ $karyawan->nama_lengkap }}</div>
                            <small class="text-muted">{{ $karyawan->departemen?->nama_departemen }} · {{ $karyawan->jabatan?->nama_jabatan }}</small>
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
                            <input type="date" name="tanggal" id="tanggal" class="form-control"
                                   value="{{ old('tanggal') }}" max="{{ date('Y-m-d') }}" required>
                            <small class="text-muted">Bisa pilih tanggal sebelumnya jika pengajuan terlambat</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tipe Hari <span class="text-danger">*</span></label>
                            <select name="tipe_hari" id="tipe_hari" class="form-select" required>
                                <option value="kerja" {{ old('tipe_hari') == 'kerja' ? 'selected' : '' }}>Hari Kerja</option>
                                <option value="libur" {{ old('tipe_hari') == 'libur' ? 'selected' : '' }}>Hari Libur</option>
                            </select>
                        </div>

                        {{-- Panel info shift —  muncul setelah tanggal dipilih --}}
                        <div class="col-12" id="shiftInfoPanel" style="display:none;">
                            <div id="shiftInfoBox" class="alert mb-0 py-2"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Jam Mulai Lembur <span class="text-danger">*</span></label>
                            <input type="time" name="jam_mulai" id="jam_mulai" class="form-control"
                                   value="{{ old('jam_mulai') }}" required>
                            <div id="mulaiWarning" class="text-danger small mt-1" style="display:none;"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jam Selesai Lembur <span class="text-danger">*</span></label>
                            <input type="time" name="jam_selesai" id="jam_selesai" class="form-control"
                                   value="{{ old('jam_selesai') }}" required>
                            <div id="selesaiWarning" class="text-danger small mt-1" style="display:none;"></div>
                        </div>
                        <div class="col-12">
                            <div class="alert alert-info py-2 mb-0" style="font-size:0.82rem;">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                <strong>Aturan:</strong> Jam lembur harus berada <strong>di luar jam shift</strong>. &nbsp;
                                Upah = <strong>Gaji Pokok / 173</strong>, jam ke-1 ×1.5 &nbsp;|&nbsp; jam ke-2 dst ×2.0. &nbsp;
                                <strong>Pembulatan ke atas</strong>: mis. 1j30m = 2 jam, 4j36m = 5 jam. &nbsp;
                                Maks <strong>40 jam/periode</strong>.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-comment me-2 text-info"></i>Keterangan</h6></div>
                <div class="card-body">
                    <textarea name="keterangan" class="form-control" rows="3"
                              placeholder="Jelaskan pekerjaan yang dilakukan saat lembur...">{{ old('keterangan') }}</textarea>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-file me-2 text-secondary"></i>Dokumen Pendukung</h6></div>
                <div class="card-body">
                    <input type="file" name="dokumen_pendukung" class="form-control" accept=".jpeg,.jpg,.png,.pdf">
                    <small class="text-muted">Opsional. Maks 2MB. Format: JPEG, PNG, PDF</small>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fa-solid fa-paper-plane me-1"></i> Kirim Pengajuan Lembur
                </button>
                <a href="{{ route('lembur.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-calendar-check me-2 text-success"></i>Periode Cut-Off</h6></div>
            <div class="card-body">
                <div class="text-muted small mb-1">Periode saat ini</div>
                <div class="fw-semibold">{{ date('F Y') }}</div>
                <hr class="my-2">
                <div class="text-muted small">Maks. jam lembur</div>
                <div class="fw-bold h5 text-warning">40 jam</div>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-circle-info me-2 text-primary"></i>Alur Pengajuan</h6></div>
            <div class="card-body" style="font-size:0.82rem;">
                <div class="d-flex gap-2 mb-2"><span class="badge bg-primary rounded-pill">1</span> Karyawan mengajukan lembur + dokumen</div>
                <div class="d-flex gap-2 mb-2"><span class="badge bg-warning rounded-pill">2</span> Atasan diberitahu otomatis</div>
                <div class="d-flex gap-2 mb-2"><span class="badge bg-info rounded-pill">3</span> Admin/HRD menyetujui</div>
                <div class="d-flex gap-2"><span class="badge bg-success rounded-pill">4</span> Upah lembur otomatis masuk ke Payroll</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const jadwalData   = @json($jadwalList);
const defaultShift = @json($defaultShift);
let currentShift   = null;

function toMinutes(hhmm) {
    const [h, m] = hhmm.split(':').map(Number);
    return h * 60 + m;
}

function updateShiftInfo(dateStr) {
    const panel = document.getElementById('shiftInfoPanel');
    const box   = document.getElementById('shiftInfoBox');

    let shift = null;
    if (jadwalData[dateStr]) {
        shift = jadwalData[dateStr];
        if (shift.status === 'libur') {
            box.className = 'alert alert-success mb-0 py-2';
            box.innerHTML = '<i class="fa-solid fa-sun me-2"></i><strong>Hari Libur (Jadwal)</strong> — tidak ada shift kerja pada tanggal ini. Lembur bebas ditentukan.';
            currentShift = null;
            panel.style.display = 'block';
            return;
        }
    } else if (defaultShift) {
        shift = defaultShift;
    }

    if (shift) {
        currentShift = shift;
        box.className = 'alert alert-warning mb-0 py-2';
        box.innerHTML =
            '<i class="fa-solid fa-clock me-2"></i><strong>Shift: ' + shift.nama_shift + '</strong>' +
            ' &nbsp;|&nbsp; <span class="text-danger fw-semibold">' + shift.jam_masuk + ' – ' + shift.jam_keluar + '</span>' +
            '&nbsp; <small class="text-muted">(jam lembur harus di luar rentang ini)</small>';
        panel.style.display = 'block';
    } else {
        currentShift = null;
        panel.style.display = 'none';
    }
    validateTimes();
}

function validateTimes() {
    if (!currentShift) { clearWarnings(); return; }

    const mulai   = document.getElementById('jam_mulai').value;
    const selesai = document.getElementById('jam_selesai').value;
    if (!mulai || !selesai) { clearWarnings(); return; }

    const shiftStart = toMinutes(currentShift.jam_masuk);
    const shiftEnd   = toMinutes(currentShift.jam_keluar);
    const lemStart   = toMinutes(mulai);
    const lemEnd     = toMinutes(selesai);
    const overlap    = lemStart < shiftEnd && lemEnd > shiftStart;

    const mulaiW   = document.getElementById('mulaiWarning');
    const selesaiW = document.getElementById('selesaiWarning');
    const submitBtn = document.getElementById('submitBtn');

    if (overlap) {
        mulaiW.textContent   = 'Jam mulai berada dalam jam shift (' + currentShift.jam_masuk + '–' + currentShift.jam_keluar + ')';
        selesaiW.textContent = 'Jam selesai berada dalam jam shift. Geser ke luar rentang shift.';
        mulaiW.style.display = selesaiW.style.display = 'block';
        submitBtn.disabled = true;
        submitBtn.classList.add('disabled');
    } else {
        clearWarnings();
    }
}

function clearWarnings() {
    document.getElementById('mulaiWarning').style.display   = 'none';
    document.getElementById('selesaiWarning').style.display = 'none';
    document.getElementById('submitBtn').disabled = false;
    document.getElementById('submitBtn').classList.remove('disabled');
}

document.getElementById('tanggal').addEventListener('change', function() {
    updateShiftInfo(this.value);
});
document.getElementById('jam_mulai').addEventListener('change', validateTimes);
document.getElementById('jam_selesai').addEventListener('change', validateTimes);

// Init if old value
const initDate = document.getElementById('tanggal').value;
if (initDate) updateShiftInfo(initDate);
</script>
@endpush
