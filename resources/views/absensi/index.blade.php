@extends('layouts.app')
@section('title', 'Absensi')
@section('page-title', 'Manajemen Absensi')

@push('styles')
<style>
.pagination-modern .page-link {
    border: 1px solid #dee2e6;
    border-radius: 8px;
    margin: 0 2px;
    color: #667eea;
    font-weight: 500;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}
.pagination-modern .page-link:hover {
    background-color: #f8f9ff;
    color: #667eea;
    border-color: #667eea;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
}
.pagination-modern .page-item.active .page-link {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    z-index: 2;
}
.pagination-modern .page-item.disabled .page-link {
    background-color: #f8f9fa;
    color: #6c757d;
    border-color: #dee2e6;
}
.pagination-modern .page-item.selected .page-link {
    background-color: #ffc107;
    color: #000;
    border-color: #ffc107;
    animation: pulse 1.5s infinite;
}
@keyframes pulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.4); }
    50% { box-shadow: 0 0 0 8px rgba(255, 193, 7, 0); }
}
.pagination-info {
    color: #6c757d;
    font-size: 0.875rem;
}
.pagination-confirm-btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 8px;
    padding: 0.5rem 1.25rem;
    font-weight: 500;
    transition: all 0.3s ease;
    display: none;
}
.pagination-confirm-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}
.pagination-confirm-btn.show {
    display: inline-flex;
    align-items: center;
}
.pagination-loading {
    display: none;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(255, 255, 255, 0.9);
    padding: 1rem 2rem;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    z-index: 1000;
}
.pagination-loading.show {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
</style>
@endpush

@section('content')
<!-- Quick Check-In/Out for employees -->
@if(auth()->user()->isKaryawanOrStaffOrAtasan() && auth()->user()->karyawan)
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
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#importModalabsensi">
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
    <div class="card-footer border-0 bg-white position-relative">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="pagination-info">
                <i class="fa-solid fa-file-lines me-2"></i>
                Menampilkan {{ $absensi->firstItem() }}–{{ $absensi->lastItem() }} dari {{ $absensi->total() }} data
            </div>
            <div class="d-flex align-items-center gap-3">
                <nav>
                    {{ $absensi->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
                </nav>
                <button type="button" class="pagination-confirm-btn" id="paginationConfirmBtn">
                    <i class="fa-solid fa-arrow-right me-2"></i>Tampilkan Halaman
                </button>
            </div>
        </div>
        <div class="pagination-loading" id="paginationLoading">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <span class="fw-semibold">Memuat halaman...</span>
        </div>
    </div>
    @endif
</div>

@php
    $shift_list = \App\Models\ShiftKerja::where('is_active', true)->get();
    
    // Filter karyawan to exclude dosen tetap and structural roles
    // Only show: Kepala Sub Bagian, Staff, and Karyawan
    $structuralRoles = ['dosen_tetap', 'kepala_bagian', 'kepala_biro', 'direktur', 
                       'ketua_prodi', 'sekretaris_prodi', 'kepala_lab', 'kepala_pusat',
                       'dekan', 'wakil_rektor', 'sekretaris_rektor', 'rektor'];
    
    $karyawan_list = \App\Models\Karyawan::where('status_aktif', 'aktif')
        ->whereHas('user', function($query) use ($structuralRoles) {
            $query->whereNotIn('role', $structuralRoles);
        })
        ->orderBy('nama_lengkap')
        ->get();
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


<!-- Standardized Import Modal -->
@include('components.import-modal', [
    'title' => 'Import Absensi',
    'routeImport' => route('absensi.import'),
    'routeTemplate' => route('absensi.template.download'),
    'templateName' => 'Absensi',
    'maxSize' => 2,
    'acceptedFormats' => '.csv,.txt',
    'module' => 'absensi'
])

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

<script>
// Pagination Select-Then-Confirm UX
let selectedPageUrl = null;
let selectedPage = null;

$(document).on('click', '[data-page-link]', function(e) {
    e.preventDefault();
    const $link = $(this);
    const page = $link.data('page');
    const url = $link.attr('href');

    // Remove previous selection
    $('.pagination-modern .page-item').removeClass('selected');
    $('.pagination-modern .page-link').removeClass('selected');

    // Add selection to clicked page
    $link.closest('.page-item').addClass('selected');
    $link.addClass('selected');

    // Store selection
    selectedPageUrl = url;
    selectedPage = page;

    // Show confirm button
    const $wrapper = $link.closest('.card-footer');
    $wrapper.find('.pagination-confirm-btn').addClass('show');

    // Show toast notification
    const toast = bootstrap.Toast.getOrCreateInstance(document.getElementById('paginationToast'));
    if (toast) {
        document.getElementById('paginationToastMessage').textContent = `Halaman ${page} dipilih. Klik "Tampilkan Halaman" untuk berpindah.`;
        toast.show();
    }
});

// Confirm button click handler
$('#paginationConfirmBtn').on('click', function() {
    if (selectedPageUrl) {
        // Show loading
        $('#paginationLoading').addClass('show');

        // Navigate after short delay
        setTimeout(function() {
            window.location.href = selectedPageUrl;
        }, 300);
    }
});

// Reset selection when clicking elsewhere
$(document).on('click', function(e) {
    if (!$(e.target).closest('[data-page-link]').length &&
        !$(e.target).closest('.pagination-confirm-btn').length) {
        $('.pagination-modern .page-item').removeClass('selected');
        $('.pagination-modern .page-link').removeClass('selected');
        $('.pagination-confirm-btn').removeClass('show');
        selectedPageUrl = null;
        selectedPage = null;
    }
});
</script>

<!-- Toast Container -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100">
    <div id="paginationToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-primary text-white">
            <i class="fa-solid fa-info-circle me-2"></i>
            <strong class="me-auto">Info Pagination</strong>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body" id="paginationToastMessage">
            Halaman dipilih.
        </div>
    </div>
</div>

@endsection
