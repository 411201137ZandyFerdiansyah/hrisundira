@extends('layouts.app')
@section('title', 'Absensi')
@section('page-title', 'Manajemen Absensi')

@section('content')
<!-- Quick Check-In/Out for employees -->
@if(auth()->user()->isKaryawan() && auth()->user()->karyawan)
@php
    $myAbsensiToday = \App\Models\Absensi::where('karyawan_id', auth()->user()->karyawan->id)->whereDate('tanggal', today())->first();
@endphp
<div class="card mb-4 border-primary border-2">
    <div class="card-body py-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h6 class="fw-bold mb-1"><i class="fa-solid fa-fingerprint me-2 text-primary"></i>Absensi Hari Ini</h6>
                <small class="text-muted">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</small>
            </div>
            <div class="col-md-6 text-md-end mt-2 mt-md-0">
                @if(!$myAbsensiToday)
                    <form action="{{ route('absensi.checkin') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="fa-solid fa-right-to-bracket me-1"></i> Check-In Sekarang
                        </button>
                    </form>
                @elseif(!$myAbsensiToday->jam_keluar)
                    <div class="mb-2">
                        <span class="badge bg-success p-2">
                            <i class="fa-solid fa-clock me-1"></i>Check-in: {{ $myAbsensiToday->jam_masuk }}
                        </span>
                        @if($myAbsensiToday->clock_in_at)
                        <small class="text-muted d-block">{{ $myAbsensiToday->clock_in_formatted }}</small>
                        @endif
                    </div>
                    <form action="{{ route('absensi.checkout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger">
                            <i class="fa-solid fa-right-from-bracket me-1"></i> Check-Out Sekarang
                        </button>
                    </form>
                @else
                    <div>
                        <span class="badge bg-success me-2 p-2">
                            <i class="fa-solid fa-clock me-1"></i>Masuk: {{ $myAbsensiToday->jam_masuk }}
                        </span>
                        @if($myAbsensiToday->clock_in_at)
                        <small class="text-muted d-block">{{ $myAbsensiToday->clock_in_formatted }}</small>
                        @endif
                    </div>
                    <div>
                        <span class="badge bg-info p-2">
                            <i class="fa-solid fa-clock me-1"></i>Keluar: {{ $myAbsensiToday->jam_keluar }}
                        </span>
                        @if($myAbsensiToday->clock_out_at)
                        <small class="text-muted d-block">{{ $myAbsensiToday->clock_out_formatted }}</small>
                        @endif
                        @if($myAbsensiToday->duration)
                        <small class="text-primary d-block"><i class="fa-solid fa-hourglass-half me-1"></i>Durasi: {{ $myAbsensiToday->duration }}</small>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card text-center py-3">
            <div class="fw-bold fs-3 text-success">{{ $stats['hadir'] }}</div>
            <small class="text-muted">Hadir Hari Ini</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center py-3">
            <div class="fw-bold fs-3 text-danger">{{ $stats['alpha'] }}</div>
            <small class="text-muted">Alpha</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center py-3">
            <div class="fw-bold fs-3 text-primary">{{ $stats['cuti'] }}</div>
            <small class="text-muted">Cuti</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center py-3">
            <div class="fw-bold fs-3 text-info">{{ $stats['izin'] }}</div>
            <small class="text-muted">Izin/Sakit</small>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-semibold mb-0">Daftar Absensi</h6>
    <div class="d-flex gap-2">
        <a href="{{ route('absensi.rekap') }}" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-table me-1"></i>Rekap Bulanan</a>
        @if(auth()->user()->isAdminOrHrd())
        <button type="button" class="btn btn-info btn-sm text-white" onclick="toggleJadwalSection()">
            <i class="fa-solid fa-calendar-days me-1"></i>Jadwal Karyawan
        </button>
        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#timesheetModal">
            <i class="fa-solid fa-file-excel me-1"></i>Download Timesheet
        </button>
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#importModal">
            <i class="fa-solid fa-file-arrow-up me-1"></i>Import CSV
        </button>
        <a href="{{ route('absensi.create') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus me-1"></i>Input Manual</a>
        @endif
    </div>
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label small text-muted">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" class="form-control form-control-sm" value="{{ request('tanggal_mulai') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted">Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai" class="form-control form-control-sm" value="{{ request('tanggal_selesai') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted">Karyawan</label>
                <select name="karyawan_id" class="form-select form-select-sm">
                    <option value="">Semua Karyawan</option>
                    @foreach($karyawan_list as $k)
                        <option value="{{ $k->id }}" {{ request('karyawan_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_lengkap }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(['hadir','terlambat','alpha','izin','sakit','cuti','libur'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-fill"><i class="fa-solid fa-search me-1"></i>Filter</button>
                <a href="{{ route('absensi.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-xmark"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Karyawan</th>
                    <th>Tanggal</th>
                    <th>Check-In</th>
                    <th>Foto Masuk</th>
                    <th>Check-Out</th>
                    <th>Foto Keluar</th>
                    <th>Durasi</th>
                    <th>Terlambat</th>
                    <th>Status</th>
                    @if(auth()->user()->isAdminOrHrd())
                    <th>Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($absensi as $a)
                <tr>
                    <td>
                        <div class="fw-semibold" style="font-size:0.85rem;">{{ $a->karyawan->nama_lengkap }}</div>
                        <small class="text-muted">{{ $a->karyawan->departemen?->nama_departemen }}</small>
                    </td>
                    <td style="font-size:0.85rem;">{{ $a->tanggal->format('d M Y') }}</td>
                    <td>
                        <div style="font-size:0.85rem;">{{ $a->jam_masuk ?? '-' }}</div>
                        @if($a->clock_in_at)
                        <small class="text-muted" style="font-size:0.7rem;">{{ $a->clock_in_formatted }}</small>
                        @endif
                    </td>
                    <td>
                        @if($a->foto_masuk)
                        <a href="{{ asset('storage/'.$a->foto_masuk) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Lihat Foto Masuk">
                            <i class="fa-solid fa-image"></i>
                        </a>
                        @else
                        -
                        @endif
                    </td>
                    <td>
                        <div style="font-size:0.85rem;">{{ $a->jam_keluar ?? '-' }}</div>
                        @if($a->clock_out_at)
                        <small class="text-muted" style="font-size:0.7rem;">{{ $a->clock_out_formatted }}</small>
                        @endif
                    </td>
                    <td>
                        @if($a->foto_keluar)
                        <a href="{{ asset('storage/'.$a->foto_keluar) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Lihat Foto Keluar">
                            <i class="fa-solid fa-image"></i>
                        </a>
                        @else
                        -
                        @endif
                    </td>
                    <td>
                        @if($a->duration)
                        <div style="font-size:0.85rem;">{{ $a->duration }}</div>
                        @else
                        <div style="font-size:0.85rem;">{{ $a->jam_kerja > 0 ? $a->jam_kerja . ' jam' : '-' }}</div>
                        @endif
                    </td>
                    <td>
                        @if($a->menit_terlambat > 0)
                            <span class="text-warning fw-semibold">{{ $a->menit_terlambat }} mnt</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{!! $a->status_label !!}</td>
                    @if(auth()->user()->isAdminOrHrd())
                    <td>
                        <form action="{{ route('absensi.destroy', $a) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-outline-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                    @endif
                </tr>
                @empty
                <tr><td colspan="10" class="text-center py-5 text-muted">
                    <i class="fa-solid fa-calendar-days fa-3x mb-3 d-block opacity-25"></i>
                    Tidak ada data absensi untuk tanggal ini
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($absensi->hasPages())
    <div class="card-footer">{{ $absensi->links() }}</div>
    @endif
</div>

@php
    $shift_list = \App\Models\ShiftKerja::where('is_active', true)->get();
    $karyawan_list = \App\Models\Karyawan::where('status_aktif', 'aktif')->orderBy('nama_lengkap')->get();
@endphp

@include('absensi.jadwal-inline')

@if(auth()->user()->isAdminOrHrd())
<!-- Timesheet Download Modal -->
<div class="modal fade" id="timesheetModal" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#059669,#047857);">
                <h6 class="modal-title fw-bold text-white">
                    <i class="fa-solid fa-file-excel me-2"></i>Download Laporan Timesheet
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('absensi.timesheet.download') }}" method="GET">
                <div class="modal-body">
                    <div class="alert alert-info py-2 mb-3">
                        <i class="fa-solid fa-info-circle me-2"></i>
                        <strong>Format Excel:</strong> Laporan Timesheet berisi data kehadiran (H, TL, A, I, S) per karyawan per hari dalam rentang tanggal yang dipilih.
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Dari Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_mulai" class="form-control" required
                                value="{{ now()->startOfMonth()->format('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Sampai Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_selesai" class="form-control" required
                                value="{{ now()->format('Y-m-d') }}">
                        </div>
                    </div>

                    <div class="mt-3 p-3 rounded" style="background:#f8fafc;border:1px solid #e2e8f0;">
                        <p class="fw-semibold text-muted small mb-2">Keterangan Kolom:</p>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge" style="background:#D1FAE5;color:#065F46;">H = Hadir</span>
                            <span class="badge" style="background:#FEF3C7;color:#92400E;">TL = Terlambat</span>
                            <span class="badge" style="background:#FEE2E2;color:#991B1B;">A = Alpha</span>
                            <span class="badge" style="background:#DBEAFE;color:#1E40AF;">I = Izin</span>
                            <span class="badge" style="background:#EDE9FE;color:#5B21B6;">S = Sakit</span>
                            <span class="badge" style="background:#FEF9C3;color:#713F12;">C = Cuti</span>
                            <span class="badge bg-secondary">- = Hari Libur</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="fa-solid fa-download me-1"></i>Download Excel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Import CSV Modal -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#4f46e5,#7c3aed);">
                <h6 class="modal-title fw-bold text-white">
                    <i class="fa-solid fa-file-arrow-up me-2"></i>Import Absensi via CSV
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

                <div class="alert alert-info py-2 mb-3" style="font-size:0.85rem;">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    <strong>Cara Pakai:</strong>
                    <ol class="mb-0 mt-1 ps-3">
                        <li>Download template → isi data absensi di Excel/Google Sheets</li>
                        <li>Simpan sebagai <strong>.CSV</strong> → Upload di sini</li>
                        <li>Data yang sudah ada akan di-<em>update</em>, data baru akan di-<em>insert</em></li>
                    </ol>
                </div>

                {{-- Download Template --}}
                <div class="mb-3 p-3 rounded" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                    <div class="fw-semibold small mb-2"><i class="fa-solid fa-download me-1 text-success"></i>Langkah 1: Download Template</div>
                    <form action="{{ route('absensi.template.download') }}" method="GET" class="d-flex gap-2 align-items-end">
                        <div>
                            <label class="form-label small text-muted mb-1">Tanggal (opsional, untuk pre-fill)</label>
                            <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ now()->format('Y-m-d') }}">
                        </div>
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="fa-solid fa-file-csv me-1"></i>Download Template CSV
                        </button>
                    </form>
                    <div class="mt-2" style="font-size:0.78rem;" class="text-muted">
                        Template berisi daftar semua karyawan aktif. Kolom: <code>nip, nama_karyawan, tanggal, jam_masuk, jam_keluar, status, keterangan</code>
                    </div>
                </div>

                {{-- Upload CSV --}}
                <div class="p-3 rounded" style="background:#faf5ff;border:1px solid #ddd6fe;">
                    <div class="fw-semibold small mb-2"><i class="fa-solid fa-upload me-1 text-purple" style="color:#7c3aed;"></i>Langkah 2: Upload CSV yang sudah diisi</div>
                    <form action="{{ route('absensi.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2">
                            <input type="file" name="file_csv" class="form-control form-control-sm" accept=".csv,.txt" required>
                            <div class="form-text">Maksimal 2MB. Format: .csv</div>
                        </div>
                        <div class="p-2 rounded mb-2" style="background:#fef9c3;border:1px solid #fde047;font-size:0.78rem;">
                            <strong>Status valid:</strong> hadir, terlambat, alpha, izin, sakit, libur, cuti<br>
                            <strong>Format jam:</strong> HH:MM (contoh: 08:00, 17:00)<br>
                            <strong>Format tanggal:</strong> YYYY-MM-DD (contoh: {{ now()->format('Y-m-d') }})
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            <i class="fa-solid fa-file-import me-1"></i>Import Sekarang
                        </button>
                    </form>
                </div>

            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Tampilkan error detail dari import --}}
@if(session('import_errors'))
<div class="alert alert-warning alert-dismissible fade show mt-3" role="alert">
    <strong><i class="fa-solid fa-triangle-exclamation me-1"></i>Beberapa baris dilewati:</strong>
    <ul class="mb-0 mt-1 ps-3" style="font-size:0.85rem;">
        @foreach(session('import_errors') as $err)
        <li>{{ $err }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@endsection
