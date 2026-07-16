@if(auth()->user()->isAdminOrHrd())
<!-- ╔══════════════════════════════════════════════════╗
     ║        MODAL INPUT JADWAL KARYAWAN               ║
     ╚══════════════════════════════════════════════════╝ -->
<div class="modal fade" id="jadwalModal" tabindex="-1" aria-labelledby="jadwalModalLabel" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;border:none;box-shadow:0 25px 60px rgba(0,0,0,0.25);">

            <!-- Header -->
            <div class="modal-header border-0 text-white" style="background:linear-gradient(135deg,#1e3a5f,#2563eb);padding:1.25rem 1.5rem;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:42px;height:42px;background:rgba(255,255,255,0.15);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                        <i class="fa-solid fa-calendar-days" style="font-size:1.2rem;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0 fw-bold" id="jadwalModalLabel">Input Jadwal Karyawan</h5>
                        <small style="opacity:0.75;">Atur jadwal shift kerja per karyawan per bulan</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-0">

                <!-- Step 1: Filter Panel -->
                <div style="background:#f8fafc;border-bottom:1px solid #e2e8f0;padding:1rem 1.5rem;">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark mb-1">
                                <i class="fa-solid fa-user-tie me-1 text-primary"></i>Karyawan
                            </label>
                            <select id="jdKaryawanId" class="form-select form-select-sm">
                                <option value="">-- Pilih Karyawan --</option>
                                @foreach($karyawan_list ?? [] as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_lengkap }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold small text-dark mb-1">
                                <i class="fa-solid fa-calendar me-1 text-primary"></i>Bulan
                            </label>
                            <select id="jdBulan" class="form-select form-select-sm">
                                @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $nm)
                                <option value="{{ $i+1 }}" {{ ($i+1)==now()->month ? 'selected':'' }}>{{ $nm }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold small text-dark mb-1">
                                <i class="fa-solid fa-calendar me-1 text-primary"></i>Tahun
                            </label>
                            <select id="jdTahun" class="form-select form-select-sm">
                                @for($y = now()->year - 1; $y <= now()->year + 2; $y++)
                                <option value="{{ $y }}" {{ $y==now()->year ? 'selected':'' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-4 d-flex gap-2">
                            <button type="button" id="btnMuatJadwal" class="btn btn-primary btn-sm flex-grow-1" onclick="muatKalender()">
                                <i class="fa-solid fa-rotate me-1"></i>Muat Kalender
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="resetJadwal()" title="Reset">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                    </div>
                    <!-- Karyawan Info -->
                    <div id="jdKaryawanInfo" class="mt-2" style="display:none;">
                        <div class="d-flex align-items-center gap-2 p-2 rounded" style="background:#eff6ff;border:1px solid #bfdbfe;">
                            <i class="fa-solid fa-circle-info text-primary"></i>
                            <span id="jdKaryawanInfoText" class="small"></span>
                        </div>
                    </div>
                </div>

                <!-- Shift Legend -->
                <div id="jdLegend" style="display:none;background:#fff;border-bottom:1px solid #e2e8f0;padding:0.6rem 1.5rem;">
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <span class="small fw-semibold text-muted">Kode Shift:</span>
                        <span class="badge" style="background:#EDE9FE;color:#5B21B6;font-size:0.72rem;">S1 = Shift 1 (8 Jam)</span>
                        <span class="badge" style="background:#DBEAFE;color:#1E40AF;font-size:0.72rem;">S2 = Shift 2 (8 Jam)</span>
                        <span class="badge" style="background:#FEF3C7;color:#92400E;font-size:0.72rem;">S3 = Shift 3 (8 Jam)</span>
                        <span class="badge" style="background:#FFEDD5;color:#9A3412;font-size:0.72rem;">S4 = Shift 4 (8 Jam)</span>
                        <span class="badge" style="background:#FCE7F3;color:#BE185D;font-size:0.72rem;">S5 = Shift 5 (5 Jam)</span>
                        <span class="badge" style="background:#ECFEFF;color:#0E7490;font-size:0.72rem;">S6 = Shift 6 (5 Jam)</span>
                        <span class="badge" style="background:#ECFCCB;color:#4D7C0F;font-size:0.72rem;">S7 = Shift 7 (6 Jam)</span>
                        <span class="badge" style="background:#FFEDD5;color:#C2410C;font-size:0.72rem;">S8 = Shift 8 (6 Jam)</span>
                        <span class="badge" style="background:#F0FDF4;color:#166534;font-size:0.72rem;">REG = Reguler</span>
                        <span class="badge" style="background:#FEF9C3;color:#713F12;font-size:0.72rem;">CB = Cuti Bersama</span>
                        <span class="badge" style="background:#FEE2E2;color:#991B1B;font-size:0.72rem;">L = Libur</span>
                        <span class="badge bg-secondary" style="font-size:0.72rem;">— = Kosong</span>
                        <span class="small text-muted ms-2 fst-italic">
                            <i class="fa-solid fa-hand-pointer me-1"></i>Klik sel untuk ganti shift
                        </span>
                    </div>
                </div>

                <!-- Loading -->
                <div id="jdLoading" style="display:none;padding:3rem;text-align:center;">
                    <div class="spinner-border text-primary" role="status" style="width:2.5rem;height:2.5rem;"></div>
                    <p class="mt-3 text-muted">Memuat jadwal...</p>
                </div>

                <!-- Empty State -->
                <div id="jdEmpty" style="padding:3rem;text-align:center;">
                    <div style="width:72px;height:72px;background:#eff6ff;border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                        <i class="fa-solid fa-calendar-days text-primary" style="font-size:1.75rem;"></i>
                    </div>
                    <h6 class="fw-semibold text-dark">Pilih Karyawan, Bulan & Tahun</h6>
                    <p class="text-muted small">Kemudian klik <strong>Muat Kalender</strong> untuk menampilkan jadwal.</p>
                </div>

                <!-- Calendar Container -->
                <div id="jdCalendarWrap" style="display:none;padding:1.25rem 1.5rem;">
                    <!-- Month Navigation -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 id="jdMonthTitle" class="fw-bold text-dark mb-0" style="font-size:1rem;"></h6>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="isiSemuaShift()" title="Isi semua hari kerja dengan shift default">
                                <i class="fa-solid fa-wand-magic-sparkles me-1"></i>Isi Shift Default
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="tandaiWeekendLibur()" title="Tandai Sabtu-Minggu sebagai libur">
                                <i class="fa-solid fa-moon me-1"></i>Tandai Weekend Libur
                            </button>
                        </div>
                    </div>

                    <!-- Day Headers -->
                    <div class="jadwal-cal-grid mb-1">
                        @foreach(['Min','Sen','Sel','Rab','Kam','Jum','Sab'] as $d)
                        <div class="jadwal-day-header {{ in_array($d,['Min','Sab']) ? 'weekend' : '' }}">{{ $d }}</div>
                        @endforeach
                    </div>

                    <!-- Calendar Grid -->
                    <div id="jdCalGrid" class="jadwal-cal-grid"></div>
                </div>


            </div>

            <!-- Footer -->
            <div class="modal-footer border-0" style="background:#f8fafc;padding:1rem 1.5rem;">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <div id="jdSaveInfo" class="small text-muted"></div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                            <i class="fa-solid fa-xmark me-1"></i>Tutup
                        </button>
                        <button type="button" id="btnSimpanJadwal" class="btn btn-success btn-sm" onclick="simpanJadwal()" style="display:none;">
                            <i class="fa-solid fa-floppy-disk me-1"></i>Simpan Jadwal
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
.jadwal-cal-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 5px;
}
.jadwal-day-header {
    text-align: center;
    font-weight: 700;
    font-size: 0.75rem;
    padding: 6px 0;
    color: #374151;
    background: #f1f5f9;
    border-radius: 6px;
}
.jadwal-day-header.weekend { color: #dc2626; background: #fff1f2; }
.jadwal-cell {
    border-radius: 10px;
    padding: 6px 5px;
    min-height: 82px;
    display: flex;
    flex-direction: column;
    gap: 4px;
    transition: all 0.15s;
    border: 1.5px solid #e2e8f0;
    background: #fff;
}
.jadwal-cell:hover { border-color: #2563eb; box-shadow: 0 2px 8px rgba(37,99,235,0.12); }
.jadwal-cell.empty { background: #f8fafc; border-color: transparent; }
.jadwal-cell.libur { background: #fef2f2; border-color: #fecaca; }
.jadwal-cell.weekend-cell { background: #fff7ed; border-color: #fed7aa; }
.jadwal-cell.has-jadwal { border-color: #6ee7b7; }
.jadwal-date-num {
    font-weight: 700;
    font-size: 0.85rem;
    color: #0f172a;
    line-height: 1;
}
.jadwal-date-num.weekend-num { color: #dc2626; }
.jadwal-cell select {
    font-size: 0.72rem;
    padding: 3px 4px;
    border-radius: 6px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    color: #374151;
    width: 100%;
    cursor: pointer;
}
.jadwal-cell select:focus { border-color: #2563eb; outline: none; box-shadow: 0 0 0 2px rgba(37,99,235,0.1); }
.jadwal-cell .status-toggle {
    font-size: 0.65rem;
    padding: 2px 5px;
    border-radius: 4px;
    cursor: pointer;
    border: none;
    font-weight: 600;
    text-align: center;
}
.jadwal-cell .status-kerja { background: #d1fae5; color: #065f46; }
.jadwal-cell .status-libur { background: #fee2e2; color: #991b1b; }
.jadwal-cell .status-cb    { background: #fef9c3; color: #713f12; }
.jadwal-cell.cuti-bersama  { background: #fffbeb; border-color: #fde68a; }
.jadwal-cell.empty { pointer-events: none; opacity: 0; }
#jdTableBody tr:hover { background: #eff6ff !important; }
</style>

@push('scripts')
<script>
const JADWAL_SHIFTS = @json($shift_list ?? []);
const JADWAL_KARYAWAN = @json($karyawan_list ?? []);
const JADWAL_GET_URL  = "{{ route('jadwal.get') }}";
const JADWAL_STORE_URL= "{{ route('jadwal.store') }}";
const CSRF_TOKEN      = "{{ csrf_token() }}";

let jdData = {}; // { 'YYYY-MM-DD': { shift_id, status } }
let jdBulan = {{ now()->month }};
let jdTahun = {{ now()->year }};
let jdKaryawanId = null;

function muatKalender() {
    jdKaryawanId = document.getElementById('jdKaryawanId').value;
    jdBulan = parseInt(document.getElementById('jdBulan').value);
    jdTahun = parseInt(document.getElementById('jdTahun').value);

    if (!jdKaryawanId) {
        alert('Pilih karyawan terlebih dahulu!');
        return;
    }

    // Show karyawan info
    const kar = JADWAL_KARYAWAN.find(k => k.id == jdKaryawanId);
    if (kar) {
        document.getElementById('jdKaryawanInfo').style.display = '';
        document.getElementById('jdKaryawanInfoText').textContent =
            `${kar.nama_lengkap} — NIK: ${kar.nik || kar.nip || '-'}`;
    }

    document.getElementById('jdEmpty').style.display = 'none';
    document.getElementById('jdCalendarWrap').style.display = 'none';
    document.getElementById('jdLegend').style.display = 'none';
    document.getElementById('jdLoading').style.display = '';
    document.getElementById('btnSimpanJadwal').style.display = 'none';

    fetch(`${JADWAL_GET_URL}?karyawan_id=${jdKaryawanId}&bulan=${jdBulan}&tahun=${jdTahun}`)
        .then(r => r.json())
        .then(res => {
            jdData = {};
            Object.entries(res.jadwal).forEach(([tgl, j]) => {
                jdData[tgl] = { shift_id: j.shift_id, status: j.status };
            });
            renderKalender();
            renderTable();
            document.getElementById('jdLoading').style.display = 'none';
            document.getElementById('jdCalendarWrap').style.display = '';
            document.getElementById('jdLegend').style.display = '';
            document.getElementById('btnSimpanJadwal').style.display = '';
        })
        .catch(() => {
            document.getElementById('jdLoading').style.display = 'none';
            document.getElementById('jdEmpty').style.display = '';
            alert('Gagal memuat data jadwal.');
        });
}

function getDaysInMonth(bulan, tahun) {
    return new Date(tahun, bulan, 0).getDate();
}
function getFirstDayOfMonth(bulan, tahun) {
    return new Date(tahun, bulan - 1, 1).getDay(); // 0=Sun
}
function padZ(n) { return String(n).padStart(2, '0'); }
function isWeekend(bulan, tahun, hari) {
    const d = new Date(tahun, bulan - 1, hari);
    return d.getDay() === 0 || d.getDay() === 6;
}
function namaBulan(b) {
    const nm = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    return nm[b];
}

function renderKalender() {
    const grid = document.getElementById('jdCalGrid');
    grid.innerHTML = '';

    const daysInMonth = getDaysInMonth(jdBulan, jdTahun);
    const firstDay = getFirstDayOfMonth(jdBulan, jdTahun);

    document.getElementById('jdMonthTitle').textContent =
        `${namaBulan(jdBulan)} ${jdTahun}`;

    // Empty cells before first day
    for (let i = 0; i < firstDay; i++) {
        const el = document.createElement('div');
        el.className = 'jadwal-cell empty';
        grid.appendChild(el);
    }

    for (let d = 1; d <= daysInMonth; d++) {
        const tgl = `${jdTahun}-${padZ(jdBulan)}-${padZ(d)}`;
        const wknd = isWeekend(jdBulan, jdTahun, d);
        const existing = jdData[tgl];
        const isLibur = existing ? existing.status === 'libur' : wknd;
        const currentShiftId = existing ? existing.shift_id : null;

        const cell = document.createElement('div');
        cell.className = 'jadwal-cell' +
            (wknd ? ' weekend-cell' : '') +
            (isLibur ? ' libur' : '') +
            (existing ? ' has-jadwal' : '');
        cell.dataset.tgl = tgl;

        // Date number
        const dateNum = document.createElement('div');
        dateNum.className = 'jadwal-date-num' + (wknd ? ' weekend-num' : '');
        const dayNames = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];
        const dayName = dayNames[new Date(jdTahun, jdBulan-1, d).getDay()];
        dateNum.innerHTML = `<span>${d}</span> <span style="font-weight:400;font-size:0.65rem;color:#94a3b8;">${dayName}</span>`;
        cell.appendChild(dateNum);

        // Shift select
        const sel = document.createElement('select');
        sel.dataset.tgl = tgl;
        if (isLibur) sel.disabled = true;

        const optLibur = document.createElement('option');
        optLibur.value = '';
        optLibur.textContent = '— Pilih Shift —';
        sel.appendChild(optLibur);

        JADWAL_SHIFTS.forEach(sh => {
            const opt = document.createElement('option');
            opt.value = sh.id;
            opt.textContent = sh.nama_shift;
            if (currentShiftId == sh.id) opt.selected = true;
            sel.appendChild(opt);
        });

        sel.addEventListener('change', () => updateCellData(tgl, cell, sel));
        cell.appendChild(sel);

        // Status toggle: 3 state — kerja → libur → cuti_bersama → kerja
        const isCutiBersama = existing && existing.status === 'cuti_bersama';
        const initStatus = isCutiBersama ? 'cuti_bersama' : (isLibur ? 'libur' : 'kerja');
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'status-toggle ' + getStatusClass(initStatus);
        btn.textContent = getStatusLabel(initStatus);
        btn.dataset.tgl = tgl;
        btn.dataset.status = initStatus;
        if (isCutiBersama) {
            sel.disabled = true;
            cell.classList.add('cuti-bersama');
            cell.classList.remove('libur');
        }
        btn.addEventListener('click', () => toggleStatus(tgl, cell, sel, btn));
        cell.appendChild(btn);

        grid.appendChild(cell);

        // Store initial data
        if (!jdData[tgl]) {
            jdData[tgl] = { shift_id: currentShiftId, status: initStatus };
        } else {
            jdData[tgl].status = initStatus;
        }
    }
}

function updateCellData(tgl, cell, sel) {
    if (!jdData[tgl]) jdData[tgl] = { status: 'kerja' };
    jdData[tgl].shift_id = sel.value || null;
    renderTable();
}

function getStatusClass(s) {
    if (s === 'libur') return 'status-libur';
    if (s === 'cuti_bersama') return 'status-cb';
    return 'status-kerja';
}
function getStatusLabel(s) {
    if (s === 'libur') return '🔴 Libur';
    if (s === 'cuti_bersama') return '🟡 Cuti Bersama';
    return '🟢 Kerja';
}

function toggleStatus(tgl, cell, sel, btn) {
    const current = btn.dataset.status;
    // Siklus: kerja → libur → cuti_bersama → kerja
    const next = current === 'kerja' ? 'libur' : (current === 'libur' ? 'cuti_bersama' : 'kerja');
    btn.dataset.status = next;
    btn.className = 'status-toggle ' + getStatusClass(next);
    btn.textContent = getStatusLabel(next);

    cell.classList.remove('libur', 'cuti-bersama');
    if (next === 'libur') {
        cell.classList.add('libur');
        sel.disabled = true;
        sel.value = '';
    } else if (next === 'cuti_bersama') {
        cell.classList.add('cuti-bersama');
        sel.disabled = true;
        sel.value = '';
    } else {
        sel.disabled = false;
    }

    if (!jdData[tgl]) jdData[tgl] = {};
    jdData[tgl].status = next;
    if (next === 'libur' || next === 'cuti_bersama') jdData[tgl].shift_id = null;
    renderTable();
}

function isiSemuaShift() {
    if (JADWAL_SHIFTS.length === 0) { alert('Tidak ada shift aktif.'); return; }
    const firstShift = JADWAL_SHIFTS[0];
    const daysInMonth = getDaysInMonth(jdBulan, jdTahun);
    for (let d = 1; d <= daysInMonth; d++) {
        const tgl = `${jdTahun}-${padZ(jdBulan)}-${padZ(d)}`;
        if (jdData[tgl] && jdData[tgl].status === 'libur') continue;
        const cell = document.querySelector(`.jadwal-cell[data-tgl="${tgl}"]`);
        if (!cell) continue;
        const sel = cell.querySelector('select');
        if (sel && !sel.disabled) {
            sel.value = firstShift.id;
            jdData[tgl] = { shift_id: firstShift.id, status: 'kerja' };
        }
    }
    renderTable();
}

function tandaiWeekendLibur() {
    const daysInMonth = getDaysInMonth(jdBulan, jdTahun);
    for (let d = 1; d <= daysInMonth; d++) {
        if (!isWeekend(jdBulan, jdTahun, d)) continue;
        const tgl = `${jdTahun}-${padZ(jdBulan)}-${padZ(d)}`;
        const cell = document.querySelector(`.jadwal-cell[data-tgl="${tgl}"]`);
        if (!cell) continue;
        const sel = cell.querySelector('select');
        const btn = cell.querySelector('.status-toggle');
        if (btn && btn.dataset.status !== 'libur') {
            toggleStatus(tgl, cell, sel, btn);
        }
    }
}

function getShiftAbbr(shift) {
    if (!shift) return '';
    const nm = shift.nama_shift.toLowerCase();
    if (nm.includes('shift 1') || nm.includes('satu') || nm.includes('one')) return 'S1';
    if (nm.includes('shift 2') || nm.includes('dua') || nm.includes('two')) return 'S2';
    if (nm.includes('shift 3') || nm.includes('tiga') || nm.includes('three')) return 'S3';
    if (nm.includes('shift 4') || nm.includes('empat') || nm.includes('four')) return 'S4';
    if (nm.includes('shift 5') || nm.includes('lima') || nm.includes('five')) return 'S5';
    if (nm.includes('shift 6') || nm.includes('enam') || nm.includes('six')) return 'S6';
    if (nm.includes('shift 7') || nm.includes('tujuh') || nm.includes('seven')) return 'S7';
    if (nm.includes('shift 8') || nm.includes('delapan') || nm.includes('eight')) return 'S8';
    if (nm.includes('reguler') || nm.includes('regular') || nm.includes('reg')) return 'REG';
    const hour = parseInt(shift.jam_masuk.split(':')[0]);
    const minute = parseInt(shift.jam_masuk.split(':')[1]);
    // Based on actual shift times from database
    if (hour === 7 && minute === 0) return 'S1';  // 07:00-15:00 (8 jam)
    if (hour === 8 && minute === 0) return 'S2'; // 08:00-16:00 (8 jam)
    if (hour === 10 && minute === 0) return 'S3'; // 10:00-18:00 (8 jam)
    if (hour === 14 && minute === 0) return 'S4'; // 14:00-22:00 (8 jam)
    if (hour >= 22 || hour < 7) return 'S4'; // Night shift
    return 'REG';
}

function getShiftStyle(abbr) {
    if (abbr === 'S1') return 'background:#EDE9FE;color:#5B21B6;';
    if (abbr === 'S2') return 'background:#DBEAFE;color:#1E40AF;';
    if (abbr === 'S3') return 'background:#FEF3C7;color:#92400E;';
    if (abbr === 'S4') return 'background:#FFEDD5;color:#9A3412;';
    if (abbr === 'S5') return 'background:#FCE7F3;color:#BE185D;';
    if (abbr === 'S6') return 'background:#ECFEFF;color:#0E7490;';
    if (abbr === 'S7') return 'background:#ECFCCB;color:#4D7C0F;';
    if (abbr === 'S8') return 'background:#FFEDD5;color:#C2410C;';
    if (abbr === 'REG') return 'background:#F0FDF4;color:#166534;border:1px dashed #86EFAC;';
    return 'background:#F1F5F9;color:#64748B;';
}


function renderTable() {
    const daysInMonth = getDaysInMonth(jdBulan, jdTahun);
    let countKerja = 0, countLibur = 0;
    for (let d = 1; d <= daysInMonth; d++) {
        const tgl = `${jdTahun}-${padZ(jdBulan)}-${padZ(d)}`;
        const data = jdData[tgl] || { status: isWeekend(jdBulan, jdTahun, d) ? 'libur' : 'kerja' };
        if (data.status === 'libur') countLibur++; else countKerja++;
    }
    document.getElementById('jdSaveInfo').textContent =
        `${countKerja} hari kerja · ${countLibur} hari libur`;
}

function simpanJadwal() {
    if (!jdKaryawanId) { alert('Pilih karyawan!'); return; }
    const daysInMonth = getDaysInMonth(jdBulan, jdTahun);
    const jadwalArr = [];

    for (let d = 1; d <= daysInMonth; d++) {
        const tgl = `${jdTahun}-${padZ(jdBulan)}-${padZ(d)}`;
        const data = jdData[tgl] || {};
        const status = data.status || (isWeekend(jdBulan, jdTahun, d) ? 'libur' : 'kerja');
        jadwalArr.push({
            tanggal:  tgl,
            status:   status,
            shift_id: status === 'libur' ? null : (data.shift_id || null),
        });
    }

    const btn = document.getElementById('btnSimpanJadwal');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';

    fetch(JADWAL_STORE_URL, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': CSRF_TOKEN,
            'Accept': 'application/json',
        },
        body: JSON.stringify({ karyawan_id: jdKaryawanId, jadwal: jadwalArr }),
    })
    .then(r => r.json())
    .then(res => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-floppy-disk me-1"></i>Simpan Jadwal';
        if (res.success) {
            showJdToast(res.message, 'success');
            document.querySelectorAll('.jadwal-cell:not(.empty)').forEach(c => c.classList.add('has-jadwal'));
            // Close modal and show external jadwal view
            const modal = bootstrap.Modal.getInstance(document.getElementById('jadwalModal'));
            if (modal) modal.hide();
            showJadwalView(jdKaryawanId, jdBulan, jdTahun);
        } else {
            showJdToast('Gagal menyimpan: ' + (res.message || 'Error'), 'danger');
        }
    })
    .catch(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-floppy-disk me-1"></i>Simpan Jadwal';
        showJdToast('Terjadi kesalahan. Coba lagi.', 'danger');
    });
}

function showJdToast(msg, type) {
    const wrap = document.createElement('div');
    wrap.style.cssText = 'position:fixed;top:20px;right:20px;z-index:99999;min-width:300px;';
    wrap.innerHTML = `<div class="alert alert-${type} alert-dismissible fade show shadow-lg" role="alert" style="border-radius:12px;font-size:0.88rem;">
        <i class="fa-solid fa-${type === 'success' ? 'check-circle' : 'circle-exclamation'} me-2"></i>${msg}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>`;
    document.body.appendChild(wrap);
    setTimeout(() => wrap.remove(), 4000);
}

function resetJadwal() {
    jdData = {};
    jdKaryawanId = null;
    document.getElementById('jdKaryawanId').value = '';
    document.getElementById('jdKaryawanInfo').style.display = 'none';
    document.getElementById('jdCalendarWrap').style.display = 'none';
    document.getElementById('jdLegend').style.display = 'none';
    document.getElementById('jdEmpty').style.display = '';
    document.getElementById('btnSimpanJadwal').style.display = 'none';
    document.getElementById('jdSaveInfo').textContent = '';
}

// Reset on modal close
document.getElementById('jadwalModal')?.addEventListener('hidden.bs.modal', resetJadwal);
</script>
@endpush
@endif
