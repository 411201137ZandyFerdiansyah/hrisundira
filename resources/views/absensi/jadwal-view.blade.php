<!-- ╔══════════════════════════════════════════════════╗
     ║        LIHAT JADWAL KARYAWAN — External Card     ║
     ╚══════════════════════════════════════════════════╝ -->
<div id="jadwalViewSection" style="display:none;" class="mt-4">

    <div class="card" style="border-radius:14px;border:none;box-shadow:0 4px 20px rgba(37,99,235,0.1);overflow:hidden;">

        <!-- Card Header -->
        <div class="card-header border-0 d-flex align-items-center justify-content-between px-4 py-3"
             style="background:linear-gradient(135deg,#1e3a5f,#2563eb);">
            <div class="d-flex align-items-center gap-3">
                <div style="width:38px;height:38px;background:rgba(255,255,255,0.15);border-radius:9px;display:flex;align-items:center;justify-content:center;">
                    <i class="fa-solid fa-calendar-check text-white" style="font-size:1rem;"></i>
                </div>
                <div>
                    <h6 class="fw-bold text-white mb-0">Jadwal Karyawan</h6>
                    <small id="jvSubtitle" class="text-white" style="opacity:0.75;font-size:0.75rem;"></small>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('jadwalViewSection').style.display='none';"
                    class="btn btn-sm" style="background:rgba(255,255,255,0.15);color:#fff;border:none;border-radius:8px;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Filter Bar -->
        <div class="px-4 py-3 border-bottom" style="background:#f8fafc;">
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold small mb-1">Karyawan</label>
                    <select id="jvKaryawanId" class="form-select form-select-sm">
                        <option value="">-- Pilih Karyawan --</option>
                        @foreach($karyawan_list ?? [] as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold small mb-1">Bulan</label>
                    <select id="jvBulan" class="form-select form-select-sm">
                        @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $nm)
                        <option value="{{ $i+1 }}" {{ ($i+1)==now()->month ? 'selected':'' }}>{{ $nm }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold small mb-1">Tahun</label>
                    <select id="jvTahun" class="form-select form-select-sm">
                        @for($y = now()->year - 1; $y <= now()->year + 2; $y++)
                        <option value="{{ $y }}" {{ $y==now()->year ? 'selected':'' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="button" class="btn btn-primary btn-sm" onclick="loadJadwalView()">
                        <i class="fa-solid fa-magnifying-glass me-1"></i>Lihat Jadwal
                    </button>
                </div>
            </div>
        </div>

        <!-- Legend -->
        <div id="jvLegend" class="px-4 py-2 border-bottom d-flex align-items-center gap-3 flex-wrap" style="background:#fff;display:none!important;">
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
        </div>

        <div class="card-body px-4 pb-4 pt-3">

            <!-- Loading -->
            <div id="jvLoading" style="display:none;text-align:center;padding:2rem;">
                <div class="spinner-border text-primary" style="width:2rem;height:2rem;"></div>
                <p class="mt-2 text-muted small">Memuat jadwal...</p>
            </div>

            <!-- Empty -->
            <div id="jvEmpty" style="text-align:center;padding:2.5rem 0;">
                <i class="fa-solid fa-calendar-days text-muted" style="font-size:2.5rem;opacity:0.3;"></i>
                <p class="text-muted mt-2 small">Pilih karyawan dan periode, lalu klik <strong>Lihat Jadwal</strong>.</p>
            </div>

            <!-- Content -->
            <div id="jvContent" style="display:none;">

                <!-- Summary Badges -->
                <div id="jvSummary" class="d-flex flex-wrap gap-2 mb-3"></div>

                <!-- Calendar Grid -->
                <h6 class="fw-bold text-dark mb-2" style="font-size:0.9rem;">
                    <i class="fa-solid fa-calendar me-2 text-primary"></i>Kalender Jadwal
                </h6>
                <div class="jv-cal-grid mb-1">
                    @foreach(['Min','Sen','Sel','Rab','Kam','Jum','Sab'] as $d)
                    <div class="jv-day-header {{ in_array($d,['Min','Sab']) ? 'weekend' : '' }}">{{ $d }}</div>
                    @endforeach
                </div>
                <div id="jvCalGrid" class="jv-cal-grid mb-4"></div>

                <!-- Detail Table -->
                <h6 class="fw-bold text-dark mb-2" style="font-size:0.9rem;">
                    <i class="fa-solid fa-table-list me-2 text-success"></i>Detail Jadwal
                </h6>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle" style="font-size:0.82rem;">
                        <thead style="background:#0f172a;color:#fff;">
                            <tr>
                                <th class="text-center" style="width:40px;padding:10px 8px;">No</th>
                                <th style="padding:10px 8px;">Tanggal</th>
                                <th style="padding:10px 8px;">Hari</th>
                                <th style="padding:10px 8px;">Shift</th>
                                <th class="text-center" style="padding:10px 8px;">Kode</th>
                                <th style="padding:10px 8px;">Jam Masuk</th>
                                <th style="padding:10px 8px;">Jam Keluar</th>
                                <th class="text-center" style="padding:10px 8px;">Status</th>
                            </tr>
                        </thead>
                        <tbody id="jvTableBody"></tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
.jv-cal-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 4px;
}
.jv-day-header {
    text-align: center;
    font-weight: 700;
    font-size: 0.72rem;
    padding: 5px 0;
    color: #374151;
    background: #f1f5f9;
    border-radius: 6px;
}
.jv-day-header.weekend { color: #dc2626; background: #fff1f2; }
.jv-cell {
    border-radius: 8px;
    padding: 5px 4px;
    min-height: 54px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 3px;
    border: 1.5px solid #e2e8f0;
    background: #fff;
}
.jv-cell.empty-cell { background: transparent; border-color: transparent; pointer-events: none; }
.jv-cell.libur-cell        { background: #fef2f2; border-color: #fecaca; }
.jv-cell.cuti-bersama-cell { background: #fffbeb; border-color: #fde68a; }
.jv-cell.weekend-bg        { background: #fff7ed; border-color: #fed7aa; }
.jv-cell.no-jadwal { background: #f8fafc; border-color: #e2e8f0; }
.jv-date-num {
    font-weight: 700;
    font-size: 0.78rem;
    color: #0f172a;
    line-height: 1;
}
.jv-date-num.wknd { color: #dc2626; }
.jv-shift-badge {
    font-size: 0.72rem;
    font-weight: 800;
    padding: 2px 7px;
    border-radius: 5px;
    letter-spacing: 0.5px;
}
</style>

@push('scripts')
<script>
// Shared helpers — already defined in jadwal-modal, safe to reuse
function jvGetShiftAbbr(shift) {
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
function jvShiftStyle(abbr) {
    if (abbr === 'S1') return { bg:'#EDE9FE', fg:'#5B21B6' };
    if (abbr === 'S2') return { bg:'#DBEAFE', fg:'#1E40AF' };
    if (abbr === 'S3') return { bg:'#FEF3C7', fg:'#92400E' };
    if (abbr === 'S4') return { bg:'#FFEDD5', fg:'#9A3412' };
    if (abbr === 'S5') return { bg:'#FCE7F3', fg:'#BE185D' };
    if (abbr === 'S6') return { bg:'#ECFEFF', fg:'#0E7490' };
    if (abbr === 'S7') return { bg:'#ECFCCB', fg:'#4D7C0F' };
    if (abbr === 'S8') return { bg:'#FFEDD5', fg:'#C2410C' };
    if (abbr === 'REG') return { bg:'#F0FDF4', fg:'#166534' };
    return { bg:'#F1F5F9', fg:'#64748B' };
}

function showJadwalView(karyawanId, bulan, tahun) {
    // Pre-fill selects
    document.getElementById('jvKaryawanId').value = karyawanId;
    document.getElementById('jvBulan').value = bulan;
    document.getElementById('jvTahun').value = tahun;

    // Show section
    const section = document.getElementById('jadwalViewSection');
    section.style.display = '';
    section.scrollIntoView({ behavior: 'smooth', block: 'start' });

    loadJadwalView();
}

function loadJadwalView() {
    const karyawanId = document.getElementById('jvKaryawanId').value;
    const bulan  = document.getElementById('jvBulan').value;
    const tahun  = document.getElementById('jvTahun').value;

    if (!karyawanId) { alert('Pilih karyawan!'); return; }

    const section = document.getElementById('jadwalViewSection');
    section.style.display = '';

    document.getElementById('jvEmpty').style.display = 'none';
    document.getElementById('jvContent').style.display = 'none';
    document.getElementById('jvLoading').style.display = '';

    fetch(`${JADWAL_GET_URL}?karyawan_id=${karyawanId}&bulan=${bulan}&tahun=${tahun}`)
        .then(r => r.json())
        .then(res => {
            document.getElementById('jvLoading').style.display = 'none';
            document.getElementById('jvContent').style.display = '';
            document.getElementById('jvLegend').style.display = '';

            const kar = JADWAL_KARYAWAN.find(k => k.id == karyawanId);
            const bulanNama = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            document.getElementById('jvSubtitle').textContent =
                `${kar ? kar.nama_lengkap : ''} — ${bulanNama[parseInt(bulan)]} ${tahun}`;

            renderJadwalView(res.jadwal, parseInt(bulan), parseInt(tahun));
        })
        .catch(() => {
            document.getElementById('jvLoading').style.display = 'none';
            document.getElementById('jvEmpty').style.display = '';
        });
}

function renderJadwalView(jadwalMap, bulan, tahun) {
    const daysInMonth = new Date(tahun, bulan, 0).getDate();
    const firstDay = new Date(tahun, bulan - 1, 1).getDay();
    const dayNamesLong = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    const pZ = n => String(n).padStart(2,'0');
    const isWknd = (b, y, d) => { const day = new Date(y, b-1, d).getDay(); return day===0||day===6; };
    const bulanNm = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];

    // ── Calendar ──
    const grid = document.getElementById('jvCalGrid');
    grid.innerHTML = '';
    for (let i = 0; i < firstDay; i++) {
        const el = document.createElement('div');
        el.className = 'jv-cell empty-cell';
        grid.appendChild(el);
    }

    let countP=0, countS=0, countM=0, countL=0, countNone=0;

    for (let d = 1; d <= daysInMonth; d++) {
        const tgl = `${tahun}-${pZ(bulan)}-${pZ(d)}`;
        const wknd = isWknd(bulan, tahun, d);
        const j = jadwalMap[tgl];
        const isLibur = j ? j.status === 'libur' : false;
        const isCutiBersama = j ? j.status === 'cuti_bersama' : false;
        const shift = j && j.shift_id ? JADWAL_SHIFTS.find(s => s.id == j.shift_id) : null;
        const abbr = shift ? jvGetShiftAbbr(shift) : '';
        const style = abbr ? jvShiftStyle(abbr) : null;

        if (isLibur) countL++;
        else if (isCutiBersama) countP++; // CB dihitung hari kerja
        else if (abbr) countP++;
        else countNone++;

        const cell = document.createElement('div');
        let cellClass = 'jv-cell';
        if (isLibur) cellClass += ' libur-cell';
        else if (isCutiBersama) cellClass += ' cuti-bersama-cell';
        else if (wknd) cellClass += ' weekend-bg';
        else if (!j) cellClass += ' no-jadwal';
        cell.className = cellClass;

        const dateNum = document.createElement('div');
        dateNum.className = 'jv-date-num' + (wknd ? ' wknd' : '');
        dateNum.textContent = d;
        cell.appendChild(dateNum);

        if (isLibur) {
            const lb = document.createElement('span');
            lb.className = 'jv-shift-badge';
            lb.style.cssText = 'background:#FEE2E2;color:#991B1B;';
            lb.textContent = 'L';
            cell.appendChild(lb);
        } else if (isCutiBersama) {
            const cb = document.createElement('span');
            cb.className = 'jv-shift-badge';
            cb.style.cssText = 'background:#FEF9C3;color:#713F12;';
            cb.textContent = 'CB';
            cell.appendChild(cb);
        } else if (abbr && style) {
            const badge = document.createElement('span');
            badge.className = 'jv-shift-badge';
            badge.style.cssText = `background:${style.bg};color:${style.fg};`;
            badge.textContent = abbr;
            cell.appendChild(badge);
        } else {
            const dash = document.createElement('span');
            dash.style.cssText = 'font-size:0.65rem;color:#cbd5e1;';
            dash.textContent = '—';
            cell.appendChild(dash);
        }

        grid.appendChild(cell);
    }

    // ── Summary Badges ──
    const sumDiv = document.getElementById('jvSummary');
    const totalKerja = countP; // countP sekarang = semua hari kerja termasuk CB
    sumDiv.innerHTML = `
        <span class="badge" style="background:#D1FAE5;color:#065F46;">Total Hari Kerja: ${totalKerja} hari</span>
        <span class="badge" style="background:#FEE2E2;color:#991B1B;">L (Libur): ${countL} hari</span>
        ${countNone > 0 ? `<span class="badge bg-secondary">Tanpa Jadwal: ${countNone} hari</span>` : ''}
    `;

    // ── Table ──
    const tbody = document.getElementById('jvTableBody');
    const rows = [];
    let no = 1;
    for (let d = 1; d <= daysInMonth; d++) {
        const tgl = `${tahun}-${pZ(bulan)}-${pZ(d)}`;
        const wknd = isWknd(bulan, tahun, d);
        const j = jadwalMap[tgl];
        const isLibur = j ? j.status === 'libur' : false;
        const isCutiBersama2 = j ? j.status === 'cuti_bersama' : false;
        const shift = j && j.shift_id ? JADWAL_SHIFTS.find(s => s.id == j.shift_id) : null;
        const abbr = shift ? jvGetShiftAbbr(shift) : '';
        const style = abbr ? jvShiftStyle(abbr) : null;
        const dayName = dayNamesLong[new Date(tahun, bulan-1, d).getDay()];

        let rowBg = '';
        if (isLibur) rowBg = 'background:#fef2f2;';
        else if (isCutiBersama2) rowBg = 'background:#fffbeb;';
        else if (wknd && !j) rowBg = 'background:#fff7ed;';

        rows.push(`
            <tr style="${rowBg}">
                <td class="text-center text-muted" style="padding:7px 8px;">${no++}</td>
                <td style="padding:7px 8px;font-weight:600;color:${wknd?'#dc2626':'#0f172a'};">
                    ${pZ(d)} ${bulanNm[bulan]} ${tahun}
                </td>
                <td style="padding:7px 8px;color:${wknd?'#dc2626':'#64748b'};">${dayName}</td>
                <td style="padding:7px 8px;">${shift ? `<span style="font-size:0.8rem;">${shift.nama_shift}</span>` : '<span class="text-muted">—</span>'}</td>
                <td class="text-center" style="padding:7px 8px;">
                    ${isLibur
                        ? '<span class="jv-shift-badge" style="background:#FEE2E2;color:#991B1B;">L</span>'
                        : (isCutiBersama2
                            ? '<span class="jv-shift-badge" style="background:#FEF9C3;color:#713F12;">CB</span>'
                            : (abbr && style
                                ? `<span class="jv-shift-badge" style="background:${style.bg};color:${style.fg};">${abbr}</span>`
                                : '<span style="color:#cbd5e1;font-size:0.8rem;">—</span>'
                            )
                        )
                    }
                </td>
                <td style="padding:7px 8px;color:#374151;">${isCutiBersama2 ? '—' : (shift ? shift.jam_masuk.substring(0,5) : '—')}</td>
                <td style="padding:7px 8px;color:#374151;">${isCutiBersama2 ? '—' : (shift ? shift.jam_keluar.substring(0,5) : '—')}</td>
                <td class="text-center" style="padding:7px 8px;">
                    ${isLibur
                        ? '<span class="badge" style="background:#fee2e2;color:#991b1b;font-size:0.7rem;">Libur</span>'
                        : (isCutiBersama2
                            ? '<span class="badge" style="background:#fef9c3;color:#713f12;font-size:0.7rem;">Cuti Bersama</span>'
                            : (j ? '<span class="badge" style="background:#d1fae5;color:#065f46;font-size:0.7rem;">Kerja</span>'
                                  : '<span class="badge bg-secondary" style="font-size:0.7rem;">—</span>')
                        )
                    }
                </td>
            </tr>
        `);
    }
    tbody.innerHTML = rows.join('');
}
</script>
@endpush
