@extends('layouts.app')

@section('title', 'Jadwal Saya')
@section('page-title', 'Jadwal Saya')

@php
$bulanNama = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$dayNames  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
$dayShort  = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];

// Periode payroll: 16 bulan sebelumnya - 15 bulan ini
if (isset($tanggalMulai) && isset($tanggalSelesai)) {
    $periodeStart = $tanggalMulai;
    $periodeEnd = $tanggalSelesai;
    $periodeLabel = $tanggalMulai->format('d') . ' ' . $bulanNama[$tanggalMulai->month] . ' - ' . $tanggalSelesai->format('d') . ' ' . $bulanNama[$tanggalSelesai->month] . ' ' . $tanggalSelesai->year;
} else {
    // Fallback ke bulanan
    $periodeStart = \Carbon\Carbon::createFromDate($tahun, $bulan, 1);
    $periodeEnd = \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth();
    $periodeLabel = $bulanNama[$bulan] . ' ' . $tahun;
}

$daysInPeriod = $periodeStart->diffInDays($periodeEnd) + 1;
$firstDay    = $periodeStart->dayOfWeek;
$today       = now()->format('Y-m-d');
$isThisPeriod = now()->between($periodeStart, $periodeEnd);

// Count stats
$countHariMasuk = 0; $countLibur = 0; $countCuti = 0; $countSakit = 0; $countKosong = 0;
$currentDate = clone $periodeStart;
while ($currentDate <= $periodeEnd) {
    $tgl = $currentDate->format('Y-m-d');
    $j   = $jadwal->get($tgl);
    if (!$j) { 
        $countKosong++; 
    } elseif ($j->status === 'libur') { 
        $countLibur++; 
    } elseif ($j->status === 'cuti_bersama') { 
        $countCuti++; 
    } else {
        // Cek apakah ada jadwal shift (hari masuk)
        if ($j->shift) {
            $countHariMasuk++;
        } else {
            $countKosong++;
        }
    }
    $currentDate->addDay();
}

function shiftAbbr($shift) {
    if (!$shift) return null;
    $nm = strtolower($shift->nama_shift);
    if (str_contains($nm,'fleksibel') || str_contains($nm,'flex')) return 'F';
    if (str_contains($nm,'satu') || str_contains($nm,'one')) return 'S1';
    if (str_contains($nm,'pagi') || str_contains($nm,'morning')) return 'P';
    if (str_contains($nm,'siang') || str_contains($nm,'afternoon')) return 'Si';
    if (str_contains($nm,'sore') || str_contains($nm,'evening')) return 'So';
    if (str_contains($nm,'malam') || str_contains($nm,'night')) return 'M';
    $h = (int) explode(':', $shift->jam_masuk)[0];
    if ($h >= 5 && $h < 10) return 'P';
    if ($h >= 10 && $h < 14) return 'Si';
    if ($h >= 14 && $h < 18) return 'So';
    return 'M';
}
function shiftColor($abbr) {
    return match($abbr) {
        'F'  => ['bg'=>'#F0FDF4','fg'=>'#166534'],
        'S1' => ['bg'=>'#EDE9FE','fg'=>'#5B21B6'],
        'P'  => ['bg'=>'#DBEAFE','fg'=>'#1E40AF'],
        'Si' => ['bg'=>'#FEF3C7','fg'=>'#92400E'],
        'So' => ['bg'=>'#FFEDD5','fg'=>'#9A3412'],
        'M'  => ['bg'=>'#1E293B','fg'=>'#E2E8F0'],
        default => ['bg'=>'#F1F5F9','fg'=>'#64748B'],
    };
}
@endphp

@section('content')
<div class="container-fluid py-2">

{{-- ── Header Info ─────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">

  {{-- Karyawan Card --}}
  <div class="col-md-4">
    <div class="card h-100" style="border:none;border-radius:14px;box-shadow:0 4px 18px rgba(37,99,235,0.1);overflow:hidden;">
      <div class="d-flex align-items-center p-4 gap-3" style="background:linear-gradient(135deg,#1e3a5f,#1d4ed8);">
        <div style="width:52px;height:52px;border-radius:50%;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;">
          <i class="fa-solid fa-user text-white" style="font-size:1.3rem;"></i>
        </div>
        <div>
          <h6 class="fw-bold text-white mb-0">{{ $karyawan->nama_lengkap }}</h6>
          <small class="text-white" style="opacity:0.75;">{{ $karyawan->jabatan?->nama_jabatan ?? '-' }}</small><br>
          <small class="text-white" style="opacity:0.6;font-size:0.7rem;">NIP: {{ $karyawan->nip }}</small>
        </div>
      </div>
      <div class="p-3" style="background:#f8fafc;">
        <div class="d-flex justify-content-between small">
          <span class="text-muted">Departemen</span>
          <span class="fw-semibold">{{ $karyawan->departemen?->nama_departemen ?? '-' }}</span>
        </div>
        <hr class="my-2">
        <div class="d-flex justify-content-between small">
          <span class="text-muted">Shift Default</span>
          <span class="fw-semibold">{{ $karyawan->shift?->nama_shift ?? 'Tidak ada' }}</span>
        </div>
      </div>
    </div>
  </div>

  {{-- Jadwal Hari Ini --}}
  <div class="col-md-4">
    @if($isThisPeriod)
    @php
      $hariIniLibur = $jadwalHariIni && $jadwalHariIni->status === 'libur';
      $hariIniAbbr  = $jadwalHariIni && !$hariIniLibur ? shiftAbbr($jadwalHariIni->shift) : null;
      $hariIniColor = $hariIniAbbr ? shiftColor($hariIniAbbr) : null;
    @endphp
    <div class="card h-100" style="border:none;border-radius:14px;box-shadow:0 4px 18px rgba(0,0,0,0.07);
      {{ $hariIniLibur ? 'border-left:4px solid #dc2626!important;' : ($hariIniAbbr ? 'border-left:4px solid #1d4ed8!important;' : '') }}">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <p class="small text-muted mb-0">JADWAL HARI INI</p>
            <h6 class="fw-bold mb-0">{{ $dayNames[now()->dayOfWeek] }}, {{ now()->format('d') }} {{ $bulanNama[now()->month] }} {{ now()->year }}</h6>
          </div>
          @if($hariIniLibur)
            <span class="badge" style="background:#FEE2E2;color:#991B1B;font-size:0.8rem;padding:7px 12px;">LIBUR</span>
          @elseif($hariIniAbbr)
            <span class="badge" style="background:{{ $hariIniColor['bg'] }};color:{{ $hariIniColor['fg'] }};font-size:1.1rem;padding:8px 14px;font-weight:900;">{{ $hariIniAbbr }}</span>
          @else
            <span class="badge bg-secondary" style="font-size:0.8rem;padding:7px 12px;">TIDAK ADA</span>
          @endif
        </div>
        @if($hariIniLibur)
          <p class="text-danger mb-0"><i class="fa-solid fa-umbrella-beach me-2"></i>Hari ini libur. Nikmati istirahatmu!</p>
        @elseif($jadwalHariIni?->shift)
          <div class="row g-2 text-center">
            <div class="col-6">
              <div style="background:#f0f9ff;border-radius:8px;padding:8px;">
                <div class="small text-muted">Masuk</div>
                <div class="fw-bold text-primary">{{ substr($jadwalHariIni->shift->jam_masuk, 0, 5) }}</div>
              </div>
            </div>
            <div class="col-6">
              <div style="background:#f0fdf4;border-radius:8px;padding:8px;">
                <div class="small text-muted">Keluar</div>
                <div class="fw-bold text-success">{{ substr($jadwalHariIni->shift->jam_keluar, 0, 5) }}</div>
              </div>
            </div>
          </div>
          <p class="small text-muted mt-2 mb-0"><i class="fa-solid fa-clock me-1"></i>{{ $jadwalHariIni->shift->nama_shift }}</p>
        @else
          <p class="text-muted mb-0"><i class="fa-solid fa-calendar-xmark me-2"></i>Jadwal belum diatur oleh admin.</p>
        @endif
      </div>
    </div>
    @else
    <div class="card h-100" style="border:none;border-radius:14px;box-shadow:0 4px 18px rgba(0,0,0,0.07);">
      <div class="card-body d-flex align-items-center justify-content-center p-4">
        <div class="text-center text-muted">
          <i class="fa-solid fa-calendar-days" style="font-size:2rem;opacity:0.3;"></i>
          <p class="mt-2 small">Sedang melihat periode lain</p>
        </div>
      </div>
    </div>
    @endif
  </div>

  {{-- Stats --}}
  <div class="col-md-4">
    <div class="card h-100" style="border:none;border-radius:14px;box-shadow:0 4px 18px rgba(0,0,0,0.07);">
      <div class="card-body p-4">
        <p class="small text-muted fw-semibold mb-3">RINGKASAN PERIODE {{ strtoupper($periodeLabel) }}</p>
        <div class="row g-2">
          <div class="col-6">
            <div class="text-center p-2" style="background:#D1FAE5;border-radius:10px;">
              <div style="font-size:1.4rem;font-weight:900;color:#065F46;">{{ $countHariMasuk }}</div>
              <div style="font-size:0.72rem;color:#065F46;font-weight:600;">Hari Masuk</div>
            </div>
          </div>
          <div class="col-6">
            <div class="text-center p-2" style="background:#FEE2E2;border-radius:10px;">
              <div style="font-size:1.4rem;font-weight:900;color:#991B1B;">{{ $countLibur }}</div>
              <div style="font-size:0.72rem;color:#991B1B;font-weight:600;">Libur</div>
            </div>
          </div>
          <div class="col-6">
            <div class="text-center p-2" style="background:#FEF3C7;border-radius:10px;">
              <div style="font-size:1.4rem;font-weight:900;color:#92400E;">{{ $countCuti }}</div>
              <div style="font-size:0.72rem;color:#92400E;font-weight:600;">Cuti</div>
            </div>
          </div>
          <div class="col-6">
            <div class="text-center p-2" style="background:#DBEAFE;border-radius:10px;">
              <div style="font-size:1.4rem;font-weight:900;color:#1E40AF;">{{ $countSakit }}</div>
              <div style="font-size:0.72rem;color:#1E40AF;font-weight:600;">Sakit</div>
            </div>
          </div>
        </div>
        <hr class="my-3">
        <div class="d-flex justify-content-between small">
          <span class="text-muted">Total Hari Periode</span>
          <span class="fw-bold text-primary">{{ $countHariMasuk + $countLibur + $countCuti + $countSakit + $countKosong }} hari</span>
        </div>
        @if($countKosong > 0)
        <div class="d-flex justify-content-between small mt-1">
          <span class="text-muted">Belum Diatur</span>
          <span class="fw-bold text-warning">{{ $countKosong }} hari</span>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>

{{-- ── Period Selector + Calendar ───────────────────────────────── --}}
<div class="card" style="border:none;border-radius:14px;box-shadow:0 4px 18px rgba(0,0,0,0.07);overflow:hidden;">

  <div class="d-flex align-items-center justify-content-between px-4 py-3"
       style="background:linear-gradient(135deg,#0f172a,#1e293b);">
    <div class="d-flex align-items-center gap-2">
      <i class="fa-solid fa-calendar-days text-white"></i>
      <span class="fw-bold text-white">Kalender Jadwal — {{ $periodeLabel }}</span>
    </div>
    {{-- Period Navigation --}}
    <div class="d-flex gap-2 align-items-center">
      {{-- Previous Period --}}
      <a href="{{ route('jadwal.saya', ['periode' => $periodeStart->copy()->subMonth()->format('Y-m')]) }}" 
         class="btn btn-outline-light btn-sm rounded" title="Periode Sebelumnya">
        <i class="fa-solid fa-chevron-left"></i>
      </a>
      
      {{-- Quick Period Selector --}}
      <div class="dropdown">
        <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
          <i class="fa-solid fa-calendar me-1"></i>Pilih Periode
        </button>
        <ul class="dropdown-menu dropdown-menu-end" style="max-height:300px;overflow-y:auto;">
          @for($i = -6; $i <= 6; $i++)
          @php
            $p = now()->copy()->addMonths($i);
            $pStart = $p->copy()->day(16);
            $pEnd = $p->copy()->addMonth()->day(15);
            $pLabel = $pStart->format('d') . ' ' . $bulanNama[$pStart->month] . ' - ' . $pEnd->format('d') . ' ' . $bulanNama[$pEnd->month] . ' ' . $pEnd->year;
            $pValue = $p->format('Y-m');
            $isActive = isset($periode) && $periode === $pValue;
          @endphp
          <li>
            <a class="dropdown-item {{ $isActive ? 'active' : '' }}" 
               href="{{ route('jadwal.saya', ['periode' => $pValue]) }}">
              {{ $pLabel }}
              @if($i == 0)<span class="badge bg-primary ms-2">Sekarang</span>@endif
            </a>
          </li>
          @endfor
        </ul>
      </div>
      
      {{-- Next Period --}}
      <a href="{{ route('jadwal.saya', ['periode' => $periodeStart->copy()->addMonth()->format('Y-m')]) }}" 
         class="btn btn-outline-light btn-sm rounded" title="Periode Selanjutnya">
        <i class="fa-solid fa-chevron-right"></i>
      </a>
    </div>
  </div>

  <div class="p-4">

    {{-- Day Headers --}}
    <div class="jds-grid mb-2">
      @foreach($dayShort as $idx => $d)
      <div class="jds-header {{ in_array($idx, [0,6]) ? 'weekend' : '' }}">{{ $d }}</div>
      @endforeach
    </div>

    {{-- Calendar Grid --}}
    <div class="jds-grid">
      @php
        $currentDate = clone $periodeStart;
        $emptyCells = $currentDate->dayOfWeek;
      @endphp
      
      {{-- Empty cells before period starts --}}
      @for($i = 0; $i < $emptyCells; $i++)
        <div></div>
      @endfor

      {{-- Days in period --}}
      @while($currentDate <= $periodeEnd)
        @php
          $tgl = $currentDate->format('Y-m-d');
          $dayIdx = $currentDate->dayOfWeek;
          $isWknd = in_array($dayIdx, [0, 6]);
          $isToday = $tgl === $today;
          $j = $jadwal->get($tgl);
          $isLibur = $j && $j->status === 'libur';
          $isCutiBersama = $j && $j->status === 'cuti_bersama';
          $abbr = ($j && !$isLibur && !$isCutiBersama) ? shiftAbbr($j->shift) : null;
          $color = $abbr ? shiftColor($abbr) : null;
          $dayNum = $currentDate->day;
          
          // Highlight period boundaries
          $isPeriodStart = $currentDate->format('Y-m-d') === $periodeStart->format('Y-m-d');
          $isPeriodEnd = $currentDate->format('Y-m-d') === $periodeEnd->format('Y-m-d');
        @endphp
        <div class="jds-cell {{ $isToday ? 'today' : '' }} {{ $isLibur ? 'libur' : '' }} {{ $isCutiBersama ? 'cuti-bersama' : '' }} {{ $isWknd && !$j ? 'wknd' : '' }} {{ $isPeriodStart ? 'period-start' : '' }} {{ $isPeriodEnd ? 'period-end' : '' }}">
          <div class="jds-date {{ $isWknd ? 'wknd-text' : '' }} {{ $isToday ? 'today-text' : '' }} {{ $isPeriodStart || $isPeriodEnd ? 'period-boundary' : '' }}">
            {{ $dayNum }}
            @if($isPeriodStart)<small style="font-size:0.55rem;display:block;">{{ $bulanNama[$currentDate->month] }}</small>@endif
          </div>
          @if($isLibur)
            <span class="jds-badge" style="background:#FEE2E2;color:#991B1B;">L</span>
          @elseif($isCutiBersama)
            <span class="jds-badge" style="background:#FEF9C3;color:#713F12;">CB</span>
          @elseif($abbr)
            <span class="jds-badge" style="background:{{ $color['bg'] }};color:{{ $color['fg'] }};">{{ $abbr }}</span>
          @else
            <span style="font-size:0.6rem;color:#cbd5e1;">—</span>
          @endif
          @if($isToday)
            <div style="position:absolute;bottom:3px;left:50%;transform:translateX(-50%);width:5px;height:5px;border-radius:50%;background:#1d4ed8;"></div>
          @endif
        </div>
        @php
          $currentDate->addDay();
        @endphp
      @endwhile
    </div>

    {{-- Legend --}}
    <div class="d-flex gap-3 mt-3 flex-wrap">
      <span class="small text-muted fw-semibold">Keterangan:</span>
      <span class="jds-legend" style="background:#EDE9FE;color:#5B21B6;">S1 = Shift Satu</span>
      <span class="jds-legend" style="background:#DBEAFE;color:#1E40AF;">P = Shift Pagi</span>
      <span class="jds-legend" style="background:#FEF3C7;color:#92400E;">Si = Shift Siang</span>
      <span class="jds-legend" style="background:#FFEDD5;color:#9A3412;">So = Shift Sore</span>
      <span class="jds-legend" style="background:#F0FDF4;color:#166534;">F = Fleksibel</span>
      <span class="jds-legend" style="background:#1E293B;color:#E2E8F0;">M = Shift Malam</span>
      <span class="jds-legend" style="background:#FEF9C3;color:#713F12;">CB = Cuti Bersama</span>
      <span class="jds-legend" style="background:#FEE2E2;color:#991B1B;">L = Libur</span>
      <span class="jds-legend today-legend">● Hari Ini</span>
    </div>
  </div>
</div>

{{-- ── Detail Table ─────────────────────────────────────────────── --}}
@if($jadwal->count() > 0)
<div class="card mt-3" style="border:none;border-radius:14px;box-shadow:0 4px 18px rgba(0,0,0,0.07);">
  <div class="card-header border-0 px-4 py-3" style="background:#f8fafc;">
    <h6 class="fw-bold mb-0"><i class="fa-solid fa-list-check me-2 text-primary"></i>Detail Jadwal {{ $bulanNama[$bulan] }} {{ $tahun }}</h6>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-sm table-hover align-middle mb-0" style="font-size:0.83rem;">
        <thead style="background:#0f172a;color:#fff;">
          <tr>
            <th style="padding:10px 12px;width:40px;" class="text-center">No</th>
            <th style="padding:10px 12px;">Tanggal</th>
            <th style="padding:10px 12px;">Hari</th>
            <th style="padding:10px 12px;">Shift</th>
            <th style="padding:10px 12px;" class="text-center">Kode</th>
            <th style="padding:10px 12px;">Jam Masuk</th>
            <th style="padding:10px 12px;">Jam Keluar</th>
            <th style="padding:10px 12px;" class="text-center">Status</th>
          </tr>
        </thead>
        <tbody>
          @php $no = 1 @endphp
          @php
            $currentDate = clone $periodeStart;
            $no = 1;
          @endphp
          @while($currentDate <= $periodeEnd)
            @php
              $tgl    = $currentDate->format('Y-m-d');
              $dayIdx = $currentDate->dayOfWeek;
              $j      = $jadwal->get($tgl);
              if (!$j) { 
                $currentDate->addDay(); 
                continue; 
              }
              $isLibur = $j->status === 'libur';
              $isWknd  = in_array($dayIdx, [0, 6]);
              $abbr    = !$isLibur ? shiftAbbr($j->shift) : null;
              $color   = $abbr ? shiftColor($abbr) : null;
              $isToday = $tgl === $today;
            @endphp
            <tr style="{{ $isLibur ? 'background:#fef2f2;' : ($isToday ? 'background:#eff6ff;' : ($isWknd ? 'background:#fff7ed;' : '')) }}">
              <td class="text-center text-muted" style="padding:8px 12px;">{{ $no++ }}</td>
              <td style="padding:8px 12px;font-weight:{{ $isToday ? '700' : '500' }};color:{{ $isWknd ? '#dc2626' : '#0f172a' }};">
                {{ $currentDate->isoFormat('D MMM YYYY') }}
                @if($isToday) <span class="badge" style="background:#1d4ed8;color:#fff;font-size:0.65rem;">Hari ini</span>@endif
              </td>
              <td style="padding:8px 12px;color:{{ $isWknd ? '#dc2626' : '#64748b' }};">
                {{ $dayNames[$dayIdx] }}
              </td>
              <td style="padding:8px 12px;">{{ $j->shift?->nama_shift ?? '—' }}</td>
              <td class="text-center" style="padding:8px 12px;">
                @if($isLibur)
                  <span style="display:inline-block;padding:2px 8px;border-radius:5px;background:#FEE2E2;color:#991B1B;font-weight:800;font-size:0.72rem;">L</span>
                @elseif($abbr)
                  <span style="display:inline-block;padding:2px 8px;border-radius:5px;background:{{ $color['bg'] }};color:{{ $color['fg'] }};font-weight:800;font-size:0.72rem;">{{ $abbr }}</span>
                @else
                  <span class="text-muted">—</span>
                @endif
              </td>
              <td style="padding:8px 12px;color:#374151;">{{ $j->shift ? substr($j->shift->jam_masuk, 0, 5) : '—' }}</td>
              <td style="padding:8px 12px;color:#374151;">{{ $j->shift ? substr($j->shift->jam_keluar, 0, 5) : '—' }}</td>
              <td class="text-center" style="padding:8px 12px;">
                @if($isLibur)
                  <span class="badge" style="background:#fee2e2;color:#991b1b;font-size:0.7rem;">Libur</span>
                @else
                  <span class="badge" style="background:#d1fae5;color:#065f46;font-size:0.7rem;">Kerja</span>
                @endif
              </td>
            </tr>
            @php
              $currentDate->addDay();
            @endphp
          @endwhile
        </tbody>
      </table>
    </div>
  </div>
</div>
@else
<div class="card mt-3" style="border:none;border-radius:14px;box-shadow:0 4px 18px rgba(0,0,0,0.07);">
  <div class="card-body text-center py-5">
    <i class="fa-solid fa-calendar-xmark text-muted" style="font-size:2.5rem;opacity:0.3;"></i>
    <p class="text-muted mt-3">Belum ada jadwal untuk periode <strong>{{ $periodeLabel }}</strong>.</p>
    <p class="small text-muted">Hubungi HRD/Admin untuk mengatur jadwal Anda.</p>
  </div>
</div>
@endif

</div>

@push('styles')
<style>
.jds-grid {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 5px;
}
.jds-header {
  text-align: center;
  font-size: 0.72rem;
  font-weight: 700;
  padding: 6px 0;
  color: #374151;
  background: #f1f5f9;
  border-radius: 6px;
}
.jds-header.weekend { color: #dc2626; background: #fff1f2; }
.jds-cell {
  position: relative;
  border-radius: 10px;
  padding: 6px 4px;
  min-height: 60px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 4px;
  border: 1.5px solid #e2e8f0;
  background: #fff;
  transition: box-shadow 0.15s;
}
.jds-cell.today {
  border-color: #1d4ed8 !important;
  box-shadow: 0 0 0 2px rgba(29,78,216,0.2);
  background: #f0f6ff;
}
.jds-cell.libur         { background: #fef2f2; border-color: #fecaca; }
.jds-cell.cuti-bersama  { background: #fffbeb; border-color: #fde68a; }
.jds-cell.wknd          { background: #fff7ed; border-color: #fed7aa; }
.jds-cell.period-start { border-left: 3px solid #10b981; }
.jds-cell.period-end   { border-right: 3px solid #ef4444; }
.jds-date {
  font-weight: 700;
  font-size: 0.82rem;
  color: #0f172a;
  line-height: 1;
}
.jds-date.wknd-text      { color: #dc2626; }
.jds-date.today-text     { color: #1d4ed8; }
.jds-date.period-boundary { color: #059669; font-weight: 700; }
.jds-badge {
  font-size: 0.72rem;
  font-weight: 900;
  padding: 2px 7px;
  border-radius: 5px;
  letter-spacing: 0.5px;
}
.jds-legend {
  display: inline-block;
  padding: 2px 8px;
  border-radius: 5px;
  font-size: 0.72rem;
  font-weight: 700;
}
.today-legend {
  color: #1d4ed8;
  background: #eff6ff;
}
</style>
@endpush
@endsection
