@extends('layouts.app')
@section('title', 'Lembur')
@section('page-title', 'Manajemen Lembur')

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
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Data Lembur</h5>
        <small class="text-muted">Kelola data lembur karyawan</small>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#importModallembur">
            <i class="fa-solid fa-file-excel me-1"></i> Import
        </button>
        <a href="{{ route('lembur.export') }}" class="btn btn-info btn-sm text-white">
            <i class="fa-solid fa-download me-1"></i> Export
        </a>
        <a href="{{ route('lembur.create') }}" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-plus me-1"></i> Tambah Lembur
        </a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('lembur.index') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <select name="periode" class="form-select">
                    <option value="">Semua Periode</option>
                    @for($i = 0; $i < 12; $i++)
                        @php $periode = date('Y-m', strtotime("-$i months")) @endphp
                        <option value="{{ $periode }}" {{ request('periode') == $periode ? 'selected' : '' }}>
                            {{ date('F Y', strtotime($periode)) }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <select name="karyawan_id" class="form-select">
                    <option value="">Semua Karyawan</option>
                    @foreach($karyawan as $k)
                        <option value="{{ $k->id }}" {{ request('karyawan_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_lengkap }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Atasan</option>
                    <option value="disetujui_atasan" {{ request('status') == 'disetujui_atasan' ? 'selected' : '' }}>Disetujui Atasan</option>
                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui HRD</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="fa-solid fa-filter me-1"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Tipe</th>
                        <th>Total Jam</th>
                        <th>Multiplier</th>
                        @if(auth()->user()->isAdminOrHrd())
                        <th>Total Upah</th>
                        @endif
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lembur as $l)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $l->karyawan->nama_lengkap }}</div>
                                <small class="text-muted">{{ $l->karyawan->nip }}</small>
                            </td>
                            <td>{{ $l->tanggal->format('d/m/Y') }}</td>
                            <td>
                                <small>{{ $l->jam_mulai }} - {{ $l->jam_selesai }}</small>
                            </td>
                            <td>
                                <span class="badge {{ $l->tipe_hari == 'kerja' ? 'bg-primary-subtle text-primary' : 'bg-warning-subtle text-warning' }}">
                                    {{ $l->tipe_hari == 'kerja' ? 'Hari Kerja' : 'Hari Libur' }}
                                </span>
                            </td>
                            <td>{{ number_format($l->total_jam, 2) }} jam</td>
                            <td>x{{ number_format($l->multiplier, 1) }}</td>
                            @if(auth()->user()->isAdminOrHrd())
                            <td>Rp {{ number_format($l->total_upah, 0, ',', '.') }}</td>
                            @endif
                            <td>
                                {!! $l->status_badge !!}
                                @if($l->status === 'pending')
                                    <div class="small text-muted mt-1">Menunggu persetujuan atasan</div>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap align-items-center">
                                    <a href="{{ route('lembur.show', $l) }}" class="btn btn-outline-primary btn-sm" title="Detail">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    {{-- Atasan/Direktur: approve saat pending --}}
                                    @if(auth()->user()->isApproverFor($l->karyawan) && $l->status === 'pending')
                                        <form action="{{ route('lembur.approve-atasan', $l) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-warning btn-sm" title="Setujui (Atasan/Direktur)">
                                                <i class="fa-solid fa-thumbs-up"></i>
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-outline-danger btn-sm" title="Tolak"
                                                onclick="rejectLembur({{ $l->id }}, 'atasan')">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    @endif

                                    {{-- HRD/Admin: final approve setelah atasan setujui --}}
                                    @if(auth()->user()->isAdminOrHrd() && $l->status === 'disetujui_atasan')
                                        <form action="{{ route('lembur.approve-hrd', $l) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-success btn-sm" title="Setujui Final (HRD)">
                                                <i class="fa-solid fa-check-double"></i>
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-outline-danger btn-sm" title="Tolak"
                                                onclick="rejectLembur({{ $l->id }}, 'hrd')">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    @endif

                                    {{-- HRD/Admin: approve langsung saat masih pending (bypass atasan) --}}
                                    @if(auth()->user()->isAdminOrHrd() && $l->status === 'pending')
                                        <form action="{{ route('lembur.approve-hrd', $l) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-success btn-sm" title="Setujui (HRD)">
                                                <i class="fa-solid fa-check"></i>
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-outline-danger btn-sm" title="Tolak"
                                                onclick="rejectLembur({{ $l->id }}, 'hrd')">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    @endif

                                    {{-- Hapus hanya saat pending --}}
                                    @if($l->status === 'pending')
                                    <form action="{{ route('lembur.destroy', $l) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus data lembur ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isAdminOrHrd() ? 9 : 8 }}" class="text-center py-5">
                                <i class="fa-solid fa-clock fa-3x text-muted opacity-25 mb-3"></i>
                                <p class="text-muted mb-0">Belum ada data lembur</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($lembur->hasPages())
        <div class="card-footer border-0 bg-white position-relative">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="pagination-info">
                    <i class="fa-solid fa-file-lines me-2"></i>
                    Menampilkan {{ $lembur->firstItem() }}–{{ $lembur->lastItem() }} dari {{ $lembur->total() }} data
                </div>
                <div class="d-flex align-items-center gap-3">
                    <nav>
                        {{ $lembur->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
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
</div>

<!-- Standardized Import Modal -->
@include('components.import-modal', [
    'title' => 'Import Data Lembur',
    'routeImport' => route('lembur.import'),
    'routeTemplate' => route('lembur.template'),
    'templateName' => 'Lembur',
    'maxSize' => 10,
    'acceptedFormats' => '.xlsx,.xls',
    'module' => 'lembur'
])

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="rejectFormEl" method="POST">
            @csrf
            <div class="modal-content" style="border-radius:14px;overflow:hidden;">
                <div class="modal-header" style="background:#fff1f2;border-bottom:1px solid #fecdd3;">
                    <h6 class="modal-title fw-bold text-danger"><i class="fa-solid fa-xmark-circle me-2"></i>Tolak Pengajuan Lembur</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Alasan Penolakan (opsional)</label>
                    <textarea name="catatan" class="form-control" rows="3" placeholder="Tambahkan alasan..."></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger"><i class="fa-solid fa-xmark me-1"></i>Tolak</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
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

function rejectLembur(id, type) {
    const route = type === 'atasan' ? `/lembur/${id}/reject-atasan` : `/lembur/${id}/reject-hrd`;
    document.getElementById('rejectFormEl').action = route;
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}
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
@endpush
