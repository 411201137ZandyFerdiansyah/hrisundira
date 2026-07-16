{{-- REWRITTEN BELOW --}}
@if(auth()->user()->isAdminOrHrd())

{{-- ══════════════════════════════════════════════════════ --}}
{{--   JADWAL KARYAWAN — Inline Landscape Table Section    --}}
{{-- ══════════════════════════════════════════════════════ --}}
<div id="jadwalSection" style="display:none;" class="mt-3">
  <div class="card" style="border-radius:14px;border:none;box-shadow:0 6px 28px rgba(37,99,235,0.12);overflow:hidden;">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between px-4 py-3"
         style="background:linear-gradient(135deg,#1e3a5f,#1d4ed8);">
      <div class="d-flex align-items-center gap-3">
        <div style="width:38px;height:38px;background:rgba(255,255,255,0.15);border-radius:9px;display:flex;align-items:center;justify-content:center;">
          <i class="fa-solid fa-table-columns text-white" style="font-size:1rem;"></i>
        </div>
        <div>
          <h6 class="fw-bold text-white mb-0">Jadwal Kerja Karyawan</h6>
          <small id="jtPeriodeLabel" class="text-white" style="opacity:0.75;font-size:0.74rem;"></small>
        </div>
      </div>
      <button type="button" onclick="document.getElementById('jadwalSection').style.display='none';"
              style="background:rgba(255,255,255,0.15);color:#fff;border:none;border-radius:8px;padding:5px 10px;cursor:pointer;">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    {{-- Control Bar --}}
    <div style="background:#f8fafc;border-bottom:2px solid #e2e8f0;padding:0.875rem 1.25rem;">
      <div class="row g-2 align-items-end">
        <div class="col-auto">
          <label class="form-label fw-semibold small mb-1"><i class="fa-solid fa-calendar me-1 text-primary"></i>Bulan</label>
          <select id="jtBulan" class="form-select form-select-sm" onchange="onPeriodeChange()" style="min-width:130px;">
            @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $nm)
            <option value="{{ $i+1 }}" {{ ($i+1)==now()->month ? 'selected':'' }}>{{ $nm }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-auto">
          <label class="form-label fw-semibold small mb-1"><i class="fa-solid fa-calendar me-1 text-primary"></i>Tahun</label>
          <select id="jtTahun" class="form-select form-select-sm" onchange="onPeriodeChange()">
            @for($y = now()->year - 1; $y <= now()->year + 2; $y++)
            <option value="{{ $y }}" {{ $y==now()->year ? 'selected':'' }}>{{ $y }}</option>
            @endfor
          </select>
        </div>
        <div class="col-auto">
          <label class="form-label fw-semibold small mb-1"><i class="fa-solid fa-user-plus me-1 text-success"></i>Tambah Karyawan</label>
          <div class="d-flex gap-2">
            <select id="jtAddKaryawan" class="form-select form-select-sm" style="min-width:200px;">
              <option value="">-- Pilih Karyawan --</option>
              @foreach($karyawan_list ?? [] as $k)
              <option value="{{ $k->id }}">{{ $k->nama_lengkap }}</option>
              @endforeach
            </select>
            <button type="button" class="btn btn-success btn-sm" onclick="addKaryawanRow()" style="white-space:nowrap;">
              <i class="fa-solid fa-plus me-1"></i>Tambah Baris
            </button>
          </div>
        </div>
        <div class="col-auto ms-auto d-flex gap-2 align-items-end">
          <button type="button" class="btn btn-outline-primary btn-sm" onclick="loadSemuaKaryawan()">
            <i class="fa-solid fa-users me-1"></i>Muat Semua
          </button>
          <button type="button" id="jtSaveBtn" class="btn btn-primary btn-sm" onclick="saveAllJadwal()">
            <i class="fa-solid fa-floppy-disk me-1"></i>Simpan Semua
          </button>
        </div>
      </div>

      {{-- Legend --}}
      <div class="d-flex align-items-center gap-2 mt-2 flex-wrap">
        <span class="small fw-semibold text-muted">Kode Shift:</span>
        <span class="jt-legend-badge" style="background:#EDE9FE;color:#5B21B6;">S1 = Shift 1 (8 Jam)</span>
        <span class="jt-legend-badge" style="background:#DBEAFE;color:#1E40AF;">S2 = Shift 2 (8 Jam)</span>
        <span class="jt-legend-badge" style="background:#FEF3C7;color:#92400E;">S3 = Shift 3 (8 Jam)</span>
        <span class="jt-legend-badge" style="background:#FFEDD5;color:#9A3412;">S4 = Shift 4 (8 Jam)</span>
        <span class="jt-legend-badge" style="background:#FCE7F3;color:#BE185D;">S5 = Shift 5 (5 Jam)</span>
        <span class="jt-legend-badge" style="background:#ECFEFF;color:#0E7490;">S6 = Shift 6 (5 Jam)</span>
        <span class="jt-legend-badge" style="background:#ECFCCB;color:#4D7C0F;">S7 = Shift 7 (6 Jam)</span>
        <span class="jt-legend-badge" style="background:#FFEDD5;color:#C2410C;">S8 = Shift 8 (6 Jam)</span>
        <span class="jt-legend-badge" style="background:#F0FDF4;color:#166534;">REG = Reguler</span>
        <span class="jt-legend-badge" style="background:#FEF9C3;color:#713F12;">CB = Cuti Bersama</span>
        <span class="jt-legend-badge" style="background:#FEE2E2;color:#991B1B;">L = Libur</span>
        <span class="jt-legend-badge" style="background:#F1F5F9;color:#94A3B8;">— = Kosong</span>
        <span class="small text-muted ms-2 fst-italic">
          <i class="fa-solid fa-hand-pointer me-1"></i>Klik sel untuk ganti shift
        </span>
      </div>
    </div>

    {{-- Table Wrapper --}}
    <div style="overflow-x:auto;overflow-y:visible;">
      <div id="jtEmpty" style="text-align:center;padding:3rem;display:none;">
        <i class="fa-solid fa-calendar-xmark text-muted" style="font-size:2.5rem;opacity:0.3;"></i>
        <p class="text-muted mt-2 small">Tambahkan karyawan menggunakan tombol di atas.</p>
      </div>
      <div id="jtLoading" style="text-align:center;padding:2rem;display:none;">
        <div class="spinner-border text-primary spinner-border-sm me-2"></div>
        <span class="text-muted small">Memuat jadwal...</span>
      </div>
      <table id="jtTable" class="jt-table" style="display:none;">
        <thead id="jtThead"></thead>
        <tbody id="jtTbody"></tbody>
      </table>
    </div>

    {{-- Footer --}}
    <div id="jtFooter" style="background:#f8fafc;border-top:1px solid #e2e8f0;padding:0.75rem 1.25rem;display:none;">
      <div class="d-flex justify-content-between align-items-center">
        <span id="jtFooterText" class="small text-muted"></span>
        <button type="button" class="btn btn-primary btn-sm" onclick="saveAllJadwal()">
          <i class="fa-solid fa-floppy-disk me-1"></i>Simpan Semua Jadwal
        </button>
      </div>
    </div>

  </div>
</div>

<style>
.jt-legend-badge {
  display:inline-block;padding:2px 8px;border-radius:5px;font-size:0.72rem;font-weight:700;
}
.jt-table {
  border-collapse: separate;
  border-spacing: 0;
  width: max-content;
  min-width: 100%;
}
.jt-table th, .jt-table td {
  border-bottom: 1px solid #e2e8f0;
  border-right: 1px solid #e2e8f0;
}
.jt-table thead tr th {
  background: #0f172a;
  color: #fff;
  white-space: nowrap;
  padding: 0;
  font-size: 0.73rem;
  text-align: center;
}
.jt-th-date { min-width:32px; padding:4px 2px !important; }
.jt-th-date.weekend { background:#7f1d1d !important; }
.jt-th-fixed {
  position: sticky;
  z-index: 5;
  background: #0f172a !important;
}
.jt-th-no  { left: 0;    min-width:40px; width:40px; }
.jt-th-nama{ left: 40px; min-width:170px; width:170px; border-right: 2px solid #334155 !important; }
.jt-th-sum { background:#064e3b !important; min-width:48px; padding:4px 4px !important; }
.jt-th-libur { background:#7f1d1d !important; min-width:48px; padding:4px 4px !important; }
.jt-th-aksi  { background:#1e293b !important; min-width:88px; padding:4px 6px !important; }

.jt-table tbody tr:hover .jt-td-nama,
.jt-table tbody tr:hover .jt-td-no {
  background: #eff6ff !important;
}
.jt-table tbody tr:hover { background: #f8fafc; }
.jt-row-saved { background:#fafbff; }
.jt-row-saved .jt-td-no,
.jt-row-saved .jt-td-nama { background:#f0f4ff !important; }
.jt-td-no {
  position: sticky; left: 0; z-index: 2;
  background: #fff;
  text-align: center; font-size: 0.78rem; color: #64748b;
  border-right: 1px solid #e2e8f0;
  padding: 6px 4px;
  min-width: 40px;
}
.jt-td-nama {
  position: sticky; left: 40px; z-index: 2;
  background: #fff;
  font-size: 0.82rem; font-weight: 600;
  padding: 5px 10px;
  min-width: 170px; max-width: 170px;
  border-right: 2px solid #e2e8f0 !important;
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.jt-cell {
  display: inline-block;
  width: 26px; height: 22px; line-height: 22px;
  border-radius: 4px;
  font-size: 0.68rem; font-weight: 800;
  cursor: pointer; text-align: center;
  transition: transform 0.08s, opacity 0.08s;
  user-select: none;
}
.jt-cell:hover { transform: scale(1.15); opacity: 0.9; }
.jt-cell.locked { cursor:default !important; pointer-events:none !important; opacity:0.82; }
.jt-td-date  { padding: 3px 2px !important; text-align: center; }
.jt-td-date.wknd-col { background: #fff8f8; }
.jt-td-sum   { text-align: center; font-weight: 700; font-size: 0.82rem; color:#065f46; padding: 4px; }
.jt-td-libur { text-align: center; font-weight: 700; font-size: 0.82rem; color:#991b1b; padding: 4px; }
.jt-td-aksi  { text-align: center; padding: 4px 5px; white-space: nowrap; min-width:88px; }
.jt-btn { border:none; border-radius:5px; padding:3px 8px; cursor:pointer; font-size:0.72rem; font-weight:600; }
.jt-btn-save  { background:#d1fae5; color:#065f46; }
.jt-btn-remove{ background:#fef2f2; color:#dc2626; }
.jt-btn-edit  { background:#eff6ff; color:#1d4ed8; }
.jt-btn-del   { background:#fef2f2; color:#dc2626; }
</style>

@push('scripts')
<script>
// ─── Constants ───────────────────────────────────────────────
const JT_SHIFTS      = @json($shift_list ?? []);
const JT_KARYAWAN    = @json($karyawan_list ?? []);
const JT_GET_URL     = "{{ route('jadwal.get') }}";
const JT_STORE_URL   = "{{ route('jadwal.store') }}";
const JT_DESTROY_URL = "{{ route('jadwal.destroy') }}";
const JT_MONTH_URL   = "{{ route('jadwal.month') }}";
const JT_CSRF        = "{{ csrf_token() }}";

const JT_BULAN_NAMA  = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
const JT_DAY_SHORT   = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];
// Cycle: null → (shift abbr dari DB) → CB → L → null
// Dibangun dinamis dari JT_SHIFTS saat runtime
let JT_CYCLE = [];
const JT_STYLE       = {
  'S1': { bg:'#EDE9FE', fg:'#5B21B6' },
  'S2': { bg:'#DBEAFE', fg:'#1E40AF' },
  'S3': { bg:'#FEF3C7', fg:'#92400E' },
  'S4': { bg:'#FFEDD5', fg:'#9A3412' },
  'S5': { bg:'#FCE7F3', fg:'#BE185D' },
  'S6': { bg:'#ECFEFF', fg:'#0E7490' },
  'S7': { bg:'#ECFCCB', fg:'#4D7C0F' },
  'S8': { bg:'#FFEDD5', fg:'#C2410C' },
  'REG': { bg:'#F0FDF4', fg:'#166534' },
  'CB': { bg:'#FEF9C3', fg:'#713F12' },
  'L': { bg:'#FEE2E2', fg:'#991B1B' },
  null: { bg:'#F1F5F9', fg:'#CBD5E1' },
};

// ─── State ───────────────────────────────────────────────────
const JT_DATA        = {};  // { karyawanId: { 'YYYY-MM-DD': 'P'|'S'|'M'|'L'|null } }
const JT_ROWS        = [];  // ordered list of karyawanId in table
const JT_SAVED_STATE = {};  // { karyawanId: true|false } — true = read-only saved mode
let jtBulan = {{ now()->month }};
let jtTahun = {{ now()->year }};
let jtHeaderBuilt = false;

// ─── Helpers ─────────────────────────────────────────────────
function jtPadZ(n){ return String(n).padStart(2,'0'); }
function jtDaysInMonth(b, y){ return new Date(y, b, 0).getDate(); }
function jtIsWknd(b, y, d){ const dw = new Date(y, b-1, d).getDay(); return dw===0||dw===6; }
function jtDateStr(b, y, d){ return `${y}-${jtPadZ(b)}-${jtPadZ(d)}`; }

function jtShiftAbbr(shift){
  if(!shift) return null;
  const nm = shift.nama_shift.toLowerCase();
  if(nm.includes('shift 1')||nm.includes('satu')||nm.includes('one')) return 'S1';
  if(nm.includes('shift 2')||nm.includes('dua')||nm.includes('two')) return 'S2';
  if(nm.includes('shift 3')||nm.includes('tiga')||nm.includes('three')) return 'S3';
  if(nm.includes('shift 4')||nm.includes('empat')||nm.includes('four')) return 'S4';
  if(nm.includes('shift 5')||nm.includes('lima')||nm.includes('five')) return 'S5';
  if(nm.includes('shift 6')||nm.includes('enam')||nm.includes('six')) return 'S6';
  if(nm.includes('shift 7')||nm.includes('tujuh')||nm.includes('seven')) return 'S7';
  if(nm.includes('shift 8')||nm.includes('delapan')||nm.includes('eight')) return 'S8';
  if(nm.includes('reguler')||nm.includes('regular')||nm.includes('reg')) return 'REG';
  const h = parseInt(shift.jam_masuk.split(':')[0]);
  const m = parseInt(shift.jam_masuk.split(':')[1]);
  // Based on actual shift times from database
  if(h===7 && m===0) return 'S1';  // 07:00-15:00 (8 jam)
  if(h===8 && m===0) return 'S2'; // 08:00-16:00 (8 jam)
  if(h===10 && m===0) return 'S3'; // 10:00-18:00 (8 jam)
  if(h===14 && m===0) return 'S4'; // 14:00-22:00 (8 jam)
  if(h>=22 || h<7) return 'S4'; // Night shift
  return 'REG';
}

function jtBuildCycle(){
  // Build cycle from actual shifts: null → each shift abbr → CB → L → null
  const abbrs = [...new Set(JT_SHIFTS.map(s => jtShiftAbbr(s)).filter(Boolean))];
  JT_CYCLE = [null, ...abbrs, 'CB', 'L'];
}

function jtShiftIdFromAbbr(abbr){
  if(!abbr || abbr==='L' || abbr==='CB') return null;
  const sh = JT_SHIFTS.find(s => jtShiftAbbr(s) === abbr);
  return sh ? sh.id : null;
}

function jtToast(msg, type){
  const w = document.createElement('div');
  w.style.cssText='position:fixed;top:20px;right:20px;z-index:99999;min-width:300px;';
  w.innerHTML=`<div class="alert alert-${type} alert-dismissible fade show shadow-lg" role="alert"
    style="border-radius:12px;font-size:0.875rem;">
    <i class="fa-solid fa-${type==='success'?'check-circle':'circle-exclamation'} me-2"></i>${msg}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>`;
  document.body.appendChild(w);
  setTimeout(()=>w.remove(), 4500);
}

// ─── Init ────────────────────────────────────────────────────
jtBuildCycle();

// ─── Section Toggle ───────────────────────────────────────────
function toggleJadwalSection(){
  const sec = document.getElementById('jadwalSection');
  if(sec.style.display==='none'){
    sec.style.display='';
    sec.scrollIntoView({behavior:'smooth', block:'start'});
    buildTableHeaders();
  } else {
    sec.style.display='none';
  }
}

// ─── Period Change ────────────────────────────────────────────
function onPeriodeChange(){
  jtBulan = parseInt(document.getElementById('jtBulan').value);
  jtTahun = parseInt(document.getElementById('jtTahun').value);
  jtHeaderBuilt = false;
  // Clear table and reload all existing rows for new period
  const existingIds = [...JT_ROWS];
  JT_ROWS.length = 0;
  Object.keys(JT_DATA).forEach(k => delete JT_DATA[k]);
  document.getElementById('jtTbody').innerHTML = '';
  buildTableHeaders();
  if(existingIds.length > 0){
    showJtLoading(true);
    let done = 0;
    existingIds.forEach(kid => {
      fetchAndAddRow(kid, ()=>{ done++; if(done===existingIds.length) showJtLoading(false); });
    });
  }
}

// ─── Build Table Headers ──────────────────────────────────────
function buildTableHeaders(){
  if(jtHeaderBuilt) return;
  jtHeaderBuilt = true;

  const days = jtDaysInMonth(jtBulan, jtTahun);
  document.getElementById('jtPeriodeLabel').textContent =
    `${JT_BULAN_NAMA[jtBulan]} ${jtTahun}  ·  ${days} hari`;

  let html = '<tr>';
  html += `<th class="jt-th-fixed jt-th-no" style="padding:8px 4px;">No</th>`;
  html += `<th class="jt-th-fixed jt-th-nama" style="padding:8px 10px;text-align:left;">Nama Karyawan</th>`;

  for(let d=1; d<=days; d++){
    const wk = jtIsWknd(jtBulan, jtTahun, d);
    const dn = JT_DAY_SHORT[new Date(jtTahun, jtBulan-1, d).getDay()];
    html += `<th class="jt-th-date${wk?' weekend':''}" data-d="${d}">
      <div style="font-weight:700;line-height:1.2;">${d}</div>
      <div style="font-size:0.6rem;opacity:0.75;font-weight:400;">${dn}</div>
    </th>`;
  }

  html += `<th class="jt-th-sum">Kerja</th>`;
  html += `<th class="jt-th-libur">Libur</th>`;
  html += `<th class="jt-th-aksi">Aksi</th>`;
  html += '</tr>';

  document.getElementById('jtThead').innerHTML = html;
  document.getElementById('jtTable').style.display = '';
  document.getElementById('jtEmpty').style.display = JT_ROWS.length === 0 ? '' : 'none';
  document.getElementById('jtFooter').style.display = '';
}

// ─── Add Row ──────────────────────────────────────────────────
function addKaryawanRow(){
  const sel = document.getElementById('jtAddKaryawan');
  const kid = sel.value;
  if(!kid){ jtToast('Pilih karyawan terlebih dahulu!','warning'); return; }
  if(JT_ROWS.includes(kid)){ jtToast('Karyawan sudah ada di tabel!','warning'); return; }
  buildTableHeaders();
  showJtLoading(true);
  fetchAndAddRow(kid, ()=>{ showJtLoading(false); sel.value=''; });
}

function fetchAndAddRow(kid, cb){
  fetch(`${JT_GET_URL}?karyawan_id=${kid}&bulan=${jtBulan}&tahun=${jtTahun}`)
    .then(r=>r.json())
    .then(res=>{
      JT_DATA[kid] = {};
      const days = jtDaysInMonth(jtBulan, jtTahun);
      // Set defaults (weekend = Libur, weekday = null)
      for(let d=1; d<=days; d++){
        const tgl = jtDateStr(jtBulan, jtTahun, d);
        JT_DATA[kid][tgl] = jtIsWknd(jtBulan, jtTahun, d) ? 'L' : null;
      }
      // Override with fetched data
      const jadwalEntries = Object.entries(res.jadwal||{});
      jadwalEntries.forEach(([tgl, j])=>{
        if(j.status==='cuti_bersama'){
          JT_DATA[kid][tgl] = 'CB';
        } else if(j.status==='libur'){
          JT_DATA[kid][tgl] = 'L';
        } else if(j.shift_id){
          const sh = JT_SHIFTS.find(s=>s.id==j.shift_id);
          JT_DATA[kid][tgl] = sh ? jtShiftAbbr(sh) : null;
        } else {
          JT_DATA[kid][tgl] = null;
        }
      });
      JT_ROWS.push(kid);
      // Start as saved if DB data exists
      JT_SAVED_STATE[kid] = jadwalEntries.length > 0;
      renderRow(kid);
      updateFooter();
      document.getElementById('jtEmpty').style.display='none';
      if(cb) cb();
    })
    .catch(()=>{ jtToast('Gagal memuat jadwal karyawan.','danger'); if(cb) cb(); });
}

function renderRow(kid){
  const kar = JT_KARYAWAN.find(k=>k.id==kid);
  const days = jtDaysInMonth(jtBulan, jtTahun);
  const rowNo = JT_ROWS.indexOf(kid) + 1;

  const tr = document.createElement('tr');
  tr.id = `jt-row-${kid}`;

  // No
  const tdNo = document.createElement('td');
  tdNo.className = 'jt-td-no';
  tdNo.textContent = rowNo;
  tr.appendChild(tdNo);

  // Name
  const tdNama = document.createElement('td');
  tdNama.className = 'jt-td-nama';
  tdNama.title = kar ? kar.nama_lengkap : kid;
  tdNama.innerHTML = kar
    ? `<div style="font-weight:600;">${kar.nama_lengkap}</div>
       <div style="font-size:0.7rem;color:#94a3b8;font-weight:400;">${kar.nip||kar.nik||''}</div>`
    : kid;
  tr.appendChild(tdNama);

  // Date cells
  for(let d=1; d<=days; d++){
    const tgl  = jtDateStr(jtBulan, jtTahun, d);
    const wknd = jtIsWknd(jtBulan, jtTahun, d);
    const val  = JT_DATA[kid][tgl];

    const td = document.createElement('td');
    td.className = 'jt-td-date' + (wknd ? ' wknd-col' : '');

    const cell = makeCellEl(val);
    cell.addEventListener('click', ()=> cycleCell(kid, tgl, cell));
    td.appendChild(cell);
    tr.appendChild(td);
  }

  // Kerja summary
  const tdK = document.createElement('td');
  tdK.className = 'jt-td-sum';
  tdK.id = `jt-kerja-${kid}`;
  tr.appendChild(tdK);

  // Libur summary
  const tdL = document.createElement('td');
  tdL.className = 'jt-td-libur';
  tdL.id = `jt-libur-${kid}`;
  tr.appendChild(tdL);

  // Action cell
  const tdAksi = document.createElement('td');
  tdAksi.className = 'jt-td-aksi';
  tdAksi.id = `jt-aksi-${kid}`;
  tr.appendChild(tdAksi);

  document.getElementById('jtTbody').appendChild(tr);
  calcRowSummary(kid);
  updateRowActions(kid);
  applyRowState(kid);
}

function makeCellEl(val){
  const s = JT_STYLE[val] || JT_STYLE[null];
  const el = document.createElement('span');
  el.className = 'jt-cell';
  el.style.background = s.bg;
  el.style.color = s.fg;
  el.textContent = val || '—';
  return el;
}

// ─── Row State Management ────────────────────────────────────
function applyRowState(kid){
  const row = document.getElementById(`jt-row-${kid}`);
  if(!row) return;
  const saved = !!JT_SAVED_STATE[kid];
  // Toggle row class
  if(saved) row.classList.add('jt-row-saved');
  else row.classList.remove('jt-row-saved');
  // Toggle cell interactivity
  row.querySelectorAll('.jt-cell').forEach(c=>{
    if(saved) c.classList.add('locked');
    else c.classList.remove('locked');
  });
  updateRowActions(kid);
}

function updateRowActions(kid){
  const td = document.getElementById(`jt-aksi-${kid}`);
  if(!td) return;
  const saved = !!JT_SAVED_STATE[kid];
  if(saved){
    td.innerHTML = `
      <button class="jt-btn jt-btn-edit me-1" onclick="editRow(${kid})" title="Edit jadwal">
        <i class="fa-solid fa-pen-to-square me-1"></i>Edit
      </button>
      <button class="jt-btn jt-btn-del" onclick="deleteRow(${kid})" title="Hapus dari database">
        <i class="fa-solid fa-trash me-1"></i>Hapus
      </button>`;
  } else {
    td.innerHTML = `
      <button class="jt-btn jt-btn-save me-1" onclick="saveRow(${kid})" title="Simpan baris ini">
        <i class="fa-solid fa-floppy-disk me-1"></i>Simpan
      </button>
      <button class="jt-btn jt-btn-remove" onclick="removeRow(${kid})" title="Hapus baris">
        <i class="fa-solid fa-xmark"></i>
      </button>`;
  }
}

function setSaved(kid){
  JT_SAVED_STATE[kid] = true;
  applyRowState(kid);
}

function editRow(kid){
  JT_SAVED_STATE[kid] = false;
  applyRowState(kid);
}

function jtValToStatus(val){
  if(val==='L')  return 'libur';
  if(val==='CB') return 'cuti_bersama';
  return 'kerja';
}

function saveRow(kid){
  const days = jtDaysInMonth(jtBulan, jtTahun);
  const jadwalArr = [];
  for(let d=1; d<=days; d++){
    const tgl = jtDateStr(jtBulan, jtTahun, d);
    const val = JT_DATA[kid]?.[tgl];
    jadwalArr.push({
      tanggal:  tgl,
      status:   jtValToStatus(val),
      shift_id: (val && val!=='L' && val!=='CB') ? jtShiftIdFromAbbr(val) : null,
    });
  }
  const btn = document.querySelector(`#jt-aksi-${kid} .jt-btn-save`);
  if(btn){ btn.disabled=true; btn.innerHTML='<span class="spinner-border spinner-border-sm"></span>'; }

  fetch(JT_STORE_URL,{
    method:'POST',
    headers:{'Content-Type':'application/json','X-CSRF-TOKEN':JT_CSRF,'Accept':'application/json'},
    body: JSON.stringify({karyawan_id: kid, jadwal: jadwalArr}),
  }).then(r=>r.json()).then(res=>{
    if(res.success){ jtToast(res.message,'success'); setSaved(kid); }
    else { jtToast('Gagal menyimpan: '+(res.message||'Error'),'danger'); updateRowActions(kid); }
  }).catch(()=>{ jtToast('Terjadi kesalahan.','danger'); updateRowActions(kid); });
}

function deleteRow(kid){
  if(!confirm('Hapus seluruh jadwal karyawan ini untuk bulan ini dari database?')) return;
  const kar = JT_KARYAWAN.find(k=>k.id==kid);
  fetch(JT_DESTROY_URL,{
    method:'DELETE',
    headers:{'Content-Type':'application/json','X-CSRF-TOKEN':JT_CSRF,'Accept':'application/json'},
    body: JSON.stringify({karyawan_id: kid, bulan: jtBulan, tahun: jtTahun}),
  }).then(r=>r.json()).then(res=>{
    if(res.success){
      jtToast(res.message+` (${kar?kar.nama_lengkap:''})`,'success');
      removeRow(kid);
    } else {
      jtToast('Gagal menghapus jadwal.','danger');
    }
  }).catch(()=> jtToast('Terjadi kesalahan.','danger'));
}

// ─── Cycle Cell ───────────────────────────────────────────────
function cycleCell(kid, tgl, el){
  const cur = JT_DATA[kid][tgl];
  const idx = JT_CYCLE.indexOf(cur);
  const nxt = JT_CYCLE[(idx+1) % JT_CYCLE.length];
  JT_DATA[kid][tgl] = nxt;
  const s = JT_STYLE[nxt] || JT_STYLE[null];
  el.style.background = s.bg;
  el.style.color = s.fg;
  el.textContent = nxt || '—';
  calcRowSummary(kid);
}

// ─── Summary ──────────────────────────────────────────────────
function calcRowSummary(kid){
  let kerja=0, libur=0;
  Object.values(JT_DATA[kid]||{}).forEach(v=>{
    if(v==='L') libur++;
    else if(v==='CB') kerja++; // CB dihitung sebagai hari kerja (terhitung hadir)
    else if(v!==null) kerja++;
  });
  const ek = document.getElementById(`jt-kerja-${kid}`);
  const el = document.getElementById(`jt-libur-${kid}`);
  if(ek) ek.textContent = kerja;
  if(el) el.textContent = libur;
}

function updateFooter(){
  const txt = JT_ROWS.length > 0
    ? `${JT_ROWS.length} karyawan · Klik sel untuk edit shift`
    : '';
  document.getElementById('jtFooterText').textContent = txt;
}

// ─── Remove Row ───────────────────────────────────────────────
function removeRow(kid){
  const idx = JT_ROWS.indexOf(kid);
  if(idx !== -1) JT_ROWS.splice(idx, 1);
  delete JT_DATA[kid];
  document.getElementById(`jt-row-${kid}`)?.remove();
  // Renumber
  JT_ROWS.forEach((k, i)=>{
    const no = document.querySelector(`#jt-row-${k} .jt-td-no`);
    if(no) no.textContent = i+1;
  });
  if(JT_ROWS.length===0) document.getElementById('jtEmpty').style.display='';
  updateFooter();
}

// ─── Load All Karyawan ────────────────────────────────────────
function loadSemuaKaryawan(){
  buildTableHeaders();
  // Clear existing
  const prev = [...JT_ROWS];
  prev.forEach(k=> removeRow(k));
  JT_ROWS.length = 0;

  const all = JT_KARYAWAN;
  if(all.length===0){ jtToast('Tidak ada karyawan aktif.','warning'); return; }
  showJtLoading(true);
  let done = 0;
  all.forEach(k=>{
    fetchAndAddRow(k.id, ()=>{
      done++;
      if(done===all.length){ showJtLoading(false); updateFooter(); }
    });
  });
}

// ─── Save All ─────────────────────────────────────────────────
function saveAllJadwal(){
  if(JT_ROWS.length===0){ jtToast('Tidak ada jadwal untuk disimpan.','warning'); return; }

  const btn = document.getElementById('jtSaveBtn');
  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';

  const days = jtDaysInMonth(jtBulan, jtTahun);
  const promises = JT_ROWS.map(kid=>{
    const jadwalArr = [];
    for(let d=1; d<=days; d++){
      const tgl = jtDateStr(jtBulan, jtTahun, d);
      const val = JT_DATA[kid]?.[tgl];
      jadwalArr.push({
        tanggal:  tgl,
        status:   jtValToStatus(val),
        shift_id: (val && val!=='L' && val!=='CB') ? jtShiftIdFromAbbr(val) : null,
      });
    }
    return fetch(JT_STORE_URL, {
      method:'POST',
      headers:{'Content-Type':'application/json','X-CSRF-TOKEN':JT_CSRF,'Accept':'application/json'},
      body: JSON.stringify({karyawan_id: kid, jadwal: jadwalArr}),
    }).then(r=>r.json());
  });

  Promise.all(promises).then(results=>{
    btn.disabled = false;
    btn.innerHTML = '<i class="fa-solid fa-floppy-disk me-1"></i>Simpan Semua';
    const ok = results.every(r=>r.success);
    jtToast(
      ok ? `Jadwal ${JT_ROWS.length} karyawan berhasil disimpan!`
         : 'Sebagian jadwal gagal disimpan, coba ulangi.',
      ok ? 'success' : 'warning'
    );
    // Mark all rows as saved — section stays open
    if(ok) [...JT_ROWS].forEach(setSaved);
  }).catch(()=>{
    btn.disabled = false;
    btn.innerHTML = '<i class="fa-solid fa-floppy-disk me-1"></i>Simpan Semua';
    jtToast('Terjadi kesalahan saat menyimpan.','danger');
  });
}

// ─── Loading state ────────────────────────────────────────────
function showJtLoading(show){
  document.getElementById('jtLoading').style.display = show ? '' : 'none';
}

// ─── Auto-load on Page Ready ────────────────────────────────
document.addEventListener('DOMContentLoaded', autoLoadJadwal);

function autoLoadJadwal(){
  fetch(`${JT_MONTH_URL}?bulan=${jtBulan}&tahun=${jtTahun}`)
    .then(r=>r.json())
    .then(res=>{
      const grouped = res.data || {};
      const kids = Object.keys(grouped);
      if(kids.length === 0) return;

      // Show section silently (no scroll)
      const sec = document.getElementById('jadwalSection');
      sec.style.display = '';
      buildTableHeaders();
      showJtLoading(true);

      const days = jtDaysInMonth(jtBulan, jtTahun);
      kids.forEach(kid=>{
        if(JT_ROWS.includes(kid)) return;
        // Build JT_DATA
        JT_DATA[kid] = {};
        for(let d=1; d<=days; d++){
          const tgl = jtDateStr(jtBulan, jtTahun, d);
          JT_DATA[kid][tgl] = jtIsWknd(jtBulan, jtTahun, d) ? 'L' : null;
        }
        const jadwalEntries = Object.entries(grouped[kid] || {});
        jadwalEntries.forEach(([tgl, j])=>{
          if(j.status === 'cuti_bersama'){
            JT_DATA[kid][tgl] = 'CB';
          } else if(j.status === 'libur'){
            JT_DATA[kid][tgl] = 'L';
          } else if(j.shift_id){
            const sh = JT_SHIFTS.find(s=>s.id==j.shift_id);
            JT_DATA[kid][tgl] = sh ? jtShiftAbbr(sh) : null;
          } else {
            JT_DATA[kid][tgl] = null;
          }
        });
        JT_ROWS.push(kid);
        JT_SAVED_STATE[kid] = true;  // all DB data starts as saved
        renderRow(kid);
      });

      showJtLoading(false);
      updateFooter();
      document.getElementById('jtEmpty').style.display = 'none';
    })
    .catch(()=>{ /* silent fail on page load */ });
}
</script>
@endpush
@endif
