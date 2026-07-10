@extends('layouts.app')
@section('title', 'Data Karyawan')
@section('page-title', 'Data Karyawan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Manajemen Karyawan</h5>
        <small class="text-muted">Total {{ $karyawan->total() }} karyawan terdaftar</small>
    </div>
    @if(auth()->user()->isAdminOrHrd())
    <div class="d-flex gap-2">
        <a href="{{ route('karyawan.idcard') }}" class="btn btn-outline-primary">
            <i class="fa-solid fa-id-card me-1"></i> ID Card
        </a>
        <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#importModal">
            <i class="fa-solid fa-file-import me-1"></i> Import
        </button>
        <a href="{{ route('karyawan.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i> Tambah Karyawan
        </a>
    </div>
    @endif
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2">
            <!-- Baris 1 -->
            <div class="col-md-3">
                <label class="form-label small">Cari Karyawan</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Nama, NIP, email..." value="{{ request('search') }}">
            </div>
            
            <!-- Filter Huruf A-Z -->
            <div class="col-md-6">
                <label class="form-label small">Filter Nama (Huruf Awal)</label>
                <div class="d-flex flex-wrap gap-1">
                    <a href="{{ request()->fullUrlWithQuery(['huruf' => null, 'page' => null]) }}" class="btn btn-sm {{ request('huruf') ? 'btn-outline-secondary' : 'btn-primary' }}">Semua</a>
                    @foreach(range('A', 'Z') as $huruf)
                        <a href="{{ request()->fullUrlWithQuery(['huruf' => $huruf, 'page' => null]) }}" 
                           class="btn btn-sm {{ request('huruf') == $huruf ? 'btn-primary' : 'btn-outline-secondary' }}">
                            {{ $huruf }}
                        </a>
                    @endforeach
                </div>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Departemen</label>
                <select name="departemen_id" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach($departemen as $d)
                        <option value="{{ $d->id }}" {{ request('departemen_id') == $d->id ? 'selected' : '' }}>{{ $d->nama_departemen }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Status</label>
                <select name="status_aktif" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="aktif" {{ request('status_aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status_aktif') == 'nonaktif' ? 'selected' : '' }}>Non-aktif</option>
                    <option value="resign" {{ request('status_aktif') == 'resign' ? 'selected' : '' }}>Resign</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Tipe</label>
                <select name="status_karyawan" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="tetap">Tetap</option>
                    <option value="kontrak">Kontrak</option>
                    <option value="magang">Magang</option>
                    <option value="probasi">Probasi</option>
                </select>
            </div>
            
            <!-- Baris 2 -->
            <div class="col-md-2">
                <label class="form-label small">Tanggal Bergabung</label>
                <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ request('tanggal') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Bulan Bergabung</label>
                <select name="bulan" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $n)
                        <option value="{{ $i+1 }}" {{ request('bulan') == $i+1 ? 'selected' : '' }}>{{ $n }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Tahun Bergabung</label>
                <select name="tahun" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @for($y = now()->year; $y >= now()->year-10; $y--)
                        <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1 align-items-end">
                <button type="submit" class="btn btn-primary btn-sm flex-fill"><i class="fa-solid fa-search"></i> Cari</button>
                <a href="{{ route('karyawan.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-xmark"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center py-2">
        <div>
            @if(request('selected_count') > 0)
                <span class="badge bg-primary">{{ request('selected_count') }} karyawan dipilih</span>
            @endif
        </div>
        @if(auth()->user()->isAdminOrHrd())
        <button type="button" class="btn btn-sm btn-danger" id="bulkDeleteBtn" style="display:none;" onclick="confirmBulkDelete()">
            <i class="fa-solid fa-trash me-1"></i> Hapus Terpilih
        </button>
        @endif
    </div>
    <div class="table-responsive" style="overflow-x:auto;">
        <table class="table table-hover table-bordered mb-0 align-middle"
                   style="font-size:0.78rem;white-space:nowrap;min-width:1800px;">
                <thead>
                    {{-- Baris 1: Group header --}}
                    <tr style="font-size:0.72rem;text-transform:uppercase;letter-spacing:.04em;">
                        <th colspan="4" class="text-center"
                            style="background:#dbeafe;color:#1e40af;border-color:#93c5fd;">
                            <i class="fa-solid fa-user me-1"></i> Data Pribadi
                        </th>
                        <th colspan="5" class="text-center"
                            style="background:#dcfce7;color:#166534;border-color:#86efac;">
                            <i class="fa-solid fa-briefcase me-1"></i> Data Kepegawaian
                        </th>
                        <th colspan="5" class="text-center"
                            style="background:#fef9c3;color:#854d0e;border-color:#fde047;">
                            <i class="fa-solid fa-file-lines me-1"></i> Data Administratif
                        </th>
                        <th colspan="2" class="text-center"
                            style="background:#e0f2fe;color:#075985;border-color:#7dd3fc;">
                            <i class="fa-solid fa-image me-1"></i> Foto &amp; Akun Sistem
                        </th>
                        <th rowspan="2" class="text-center align-middle"
                            style="background:#f1f5f9;min-width:90px;">Aksi</th>
                        <th rowspan="2" class="text-center align-middle" style="width:40px;">
                            <input type="checkbox" class="form-check-input" id="selectAll" onchange="toggleAll()">
                        </th>
                    </tr>
                    {{-- Baris 2: Column header --}}
                    <tr style="background:#f8fafc;">
                        {{-- Data Pribadi --}}
                        <th style="min-width:140px;">Nama Lengkap</th>
                        <th style="min-width:100px;">NIP</th>
                        <th style="min-width:140px;">NIK</th>
                        <th style="min-width:90px;">Jenis Kelamin</th>
                    {{-- Data Kepegawaian --}}
                    <th style="min-width:140px;">Departemen</th>
                    <th style="min-width:130px;">Jabatan</th>
                    <th style="min-width:90px;">Status Aktif</th>
                    <th style="min-width:90px;">Tipe</th>
                    <th style="min-width:100px;">Tgl. Masuk</th>
                    {{-- Data Administratif --}}
                    <th style="min-width:130px;">No. BPJS Kes.</th>
                    <th style="min-width:130px;">No. BPJS TK</th>
                    <th style="min-width:130px;">NPWP</th>
                    <th style="min-width:130px;">No. Rekening</th>
                    <th style="min-width:90px;">Bank</th>
                    {{-- Foto & Akun --}}
                    <th style="min-width:70px;" class="text-center">Foto</th>
                    <th style="min-width:120px;" class="text-center">Akun Login</th>
                        {{-- Aksi (dari rowspan) --}}
                        <th></th>
                        {{-- Checkbox (dari rowspan) --}}
                        <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($karyawan as $k)
                @php
                    $statusColor = ['aktif'=>'success','nonaktif'=>'secondary','resign'=>'warning','phk'=>'danger'][$k->status_aktif] ?? 'secondary';
                    $tipeColor   = ['tetap'=>'primary','kontrak'=>'info','magang'=>'warning','probasi'=>'secondary'][$k->status_karyawan] ?? 'secondary';
                @endphp
                <tr>
                    {{-- Data Pribadi --}}
                    <td class="fw-semibold">{{ $k->nama_lengkap }}</td>
                    <td><code style="font-size:0.78rem;">{{ $k->nip }}</code></td>
                    <td>{{ $k->nik ?: '<span class="text-muted">-</span>' }}</td>
                    <td>{{ $k->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>

                    {{-- Data Kepegawaian --}}
                    <td>{{ $k->departemen?->nama_departemen ?? '-' }}</td>
                    <td>{{ $k->jabatan?->nama_jabatan ?? '-' }}</td>
                    <td><span class="badge bg-{{ $statusColor }}">{{ ucfirst($k->status_aktif) }}</span></td>
                    <td><span class="badge bg-{{ $tipeColor }}">{{ ucfirst($k->status_karyawan) }}</span></td>
                    <td>{{ $k->tanggal_masuk->format('d M Y') }}</td>

                    {{-- Data Administratif --}}
                    <td>{{ $k->no_bpjs_kesehatan ?: '-' }}</td>
                    <td>{{ $k->no_bpjs_tk ?: '-' }}</td>
                    <td>{{ $k->npwp ?: '-' }}</td>
                    <td>{{ $k->no_rekening ?: '-' }}</td>
                    <td>{{ $k->nama_bank ?: '-' }}</td>

                    {{-- Foto --}}
                    <td class="text-center">
                        @if($k->foto)
                            <img src="{{ asset('storage/'.$k->foto) }}"
                                 style="width:36px;height:36px;border-radius:50%;object-fit:cover;border:2px solid #e2e8f0;">
                        @else
                            <div style="width:36px;height:36px;border-radius:50%;background:{{ ['#dbeafe','#dcfce7','#fef3c7','#fce7f3'][crc32($k->nama_lengkap) % 4] }};color:#374151;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.85rem;margin:0 auto;">
                                {{ strtoupper(substr($k->nama_lengkap, 0, 1)) }}
                            </div>
                        @endif
                    </td>

                    {{-- Akun Login --}}
                    <td class="text-center">
                        @if($k->user)
                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                <i class="fa-solid fa-circle-check me-1"></i>Ada
                            </span>
                        @else
                            <span class="badge bg-light text-muted border">Belum Ada</span>
                        @endif
                    </td>

                    {{-- Aksi --}}
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('karyawan.show', $k) }}" class="btn btn-outline-info" title="Detail">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            @if(auth()->user()->isAdminOrHrd())
                            <a href="{{ route('karyawan.edit', $k) }}" class="btn btn-outline-warning" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="{{ route('karyawan.destroy', $k) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus karyawan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                    {{-- Checkbox --}}
                    <td class="text-center">
                        <input type="checkbox" class="form-check-input row-checkbox" value="{{ $k->id }}" onchange="updateSelectedCount()">
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="18" class="text-center py-5 text-muted">
                        <i class="fa-solid fa-users fa-3x mb-3 d-block opacity-25"></i>
                        Tidak ada data karyawan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($karyawan->hasPages())
    <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Menampilkan {{ $karyawan->firstItem() }}-{{ $karyawan->lastItem() }} dari {{ $karyawan->total() }} karyawan
            </div>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    {{-- Previous Button --}}
                    @if($karyawan->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link rounded">
                                <i class="fa-solid fa-chevron-left"></i>
                                <span class="d-none d-sm-inline ms-1">Previous</span>
                            </span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link rounded" href="{{ $karyawan->previousPageUrl() }}">
                                <i class="fa-solid fa-chevron-left"></i>
                                <span class="d-none d-sm-inline ms-1">Previous</span>
                            </a>
                        </li>
                    @endif

                    {{-- Page Numbers --}}
                    @if($karyawan->lastPage() <= 7)
                        @for($i = 1; $i <= $karyawan->lastPage(); $i++)
                            <li class="page-item {{ $karyawan->currentPage() == $i ? 'active' : '' }}">
                                <a class="page-link rounded" href="{{ $karyawan->url($i) }}">{{ $i }}</a>
                            </li>
                        @endfor
                    @else
                        {{-- Complex pagination logic --}}
                        @if($karyawan->currentPage() <= 3)
                            @for($i = 1; $i <= 5; $i++)
                                <li class="page-item {{ $karyawan->currentPage() == $i ? 'active' : '' }}">
                                    <a class="page-link rounded" href="{{ $karyawan->url($i) }}">{{ $i }}</a>
                                </li>
                            @endfor
                            <li class="page-item disabled">
                                <span class="page-link rounded">...</span>
                            </li>
                            <li class="page-item">
                                <a class="page-link rounded" href="{{ $karyawan->url($karyawan->lastPage()) }}">{{ $karyawan->lastPage() }}</a>
                            </li>
                        @elseif($karyawan->currentPage() >= $karyawan->lastPage() - 2)
                            <li class="page-item">
                                <a class="page-link rounded" href="{{ $karyawan->url(1) }}">1</a>
                            </li>
                            <li class="page-item disabled">
                                <span class="page-link rounded">...</span>
                            </li>
                            @for($i = $karyawan->lastPage() - 4; $i <= $karyawan->lastPage(); $i++)
                                <li class="page-item {{ $karyawan->currentPage() == $i ? 'active' : '' }}">
                                    <a class="page-link rounded" href="{{ $karyawan->url($i) }}">{{ $i }}</a>
                                </li>
                            @endfor
                        @else
                            <li class="page-item">
                                <a class="page-link rounded" href="{{ $karyawan->url(1) }}">1</a>
                            </li>
                            <li class="page-item disabled">
                                <span class="page-link rounded">...</span>
                            </li>
                            <li class="page-item">
                                <a class="page-link rounded" href="{{ $karyawan->url($karyawan->currentPage() - 1) }}">{{ $karyawan->currentPage() - 1 }}</a>
                            </li>
                            <li class="page-item active">
                                <span class="page-link rounded">{{ $karyawan->currentPage() }}</span>
                            </li>
                            <li class="page-item">
                                <a class="page-link rounded" href="{{ $karyawan->url($karyawan->currentPage() + 1) }}">{{ $karyawan->currentPage() + 1 }}</a>
                            </li>
                            <li class="page-item disabled">
                                <span class="page-link rounded">...</span>
                            </li>
                            <li class="page-item">
                                <a class="page-link rounded" href="{{ $karyawan->url($karyawan->lastPage()) }}">{{ $karyawan->lastPage() }}</a>
                            </li>
                        @endif
                    @endif

                    {{-- Next Button --}}
                    @if($karyawan->hasMorePages())
                        <li class="page-item">
                            <a class="page-link rounded" href="{{ $karyawan->nextPageUrl() }}">
                                <span class="d-none d-sm-inline me-1">Next</span>
                                <i class="fa-solid fa-chevron-right"></i>
                            </a>
                        </li>
                    @else
                        <li class="page-item disabled">
                            <span class="page-link rounded">
                                <span class="d-none d-sm-inline me-1">Next</span>
                                <i class="fa-solid fa-chevron-right"></i>
                            </span>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
    </div>
    @endif
</div>

<form id="bulkDeleteForm" action="/karyawan/bulk-delete" method="POST" style="display:none;">
    @csrf
    <input type="hidden" name="ids" id="selectedIds">
</form>

<!-- Modal Import Karyawan -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">
                    <i class="fa-solid fa-file-import me-2 text-success"></i>Import Data Karyawan
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('karyawan.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info py-2" style="font-size:0.85rem;">
                        <i class="fa-solid fa-circle-info me-2"></i>
                        <strong>Format file:</strong> Excel (.xlsx, .xls) atau CSV<br>
                        <strong>Kolom wajib:</strong> nip, nama_lengkap, departemen, jabatan
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih File</label>
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                        <div class="form-text">Maksimal 10MB</div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('karyawan.import.template') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fa-solid fa-download me-1"></i>Download Template
                        </a>
                        <div>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">
                                <i class="fa-solid fa-upload me-1"></i>Import
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Tampilkan Error Import -->
@if(session('import_errors') && count(session('import_errors')) > 0)
<div class="modal fade" id="importErrorModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title fw-bold">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>Baris yang Dilewati saat Import
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning py-2 mb-3">
                    <strong>{{ count(session('import_errors')) }} baris</strong> dilewati karena error.
                </div>
                <div style="max-height:300px;overflow-y:auto;">
                    <ul class="list-group list-group-flush" style="font-size:0.85rem;">
                        @foreach(session('import_errors') as $error)
                        <li class="list-group-item py-2">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new bootstrap.Modal(document.getElementById('importErrorModal')).show();
    });
</script>
@endpush
@endif

<script>
function toggleAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.row-checkbox');
    checkboxes.forEach(cb => cb.checked = selectAll.checked);
    updateSelectedCount();
}

function updateSelectedCount() {
    const checkboxes = document.querySelectorAll('.row-checkbox:checked');
    const count = checkboxes.length;
    const deleteBtn = document.getElementById('bulkDeleteBtn');
    const selectedIdsInput = document.getElementById('selectedIds');

    if (count > 0) {
        deleteBtn.style.display = 'inline-block';
        const ids = Array.from(checkboxes).map(cb => cb.value);
        selectedIdsInput.value = ids.join(',');
    } else {
        deleteBtn.style.display = 'none';
        selectedIdsInput.value = '';
    }
}

function confirmBulkDelete() {
    const checkboxes = document.querySelectorAll('.row-checkbox:checked');
    const count = checkboxes.length;
    if (confirm(`Apakah Anda yakin ingin menghapus ${count} karyawan terpilih? Tindakan ini tidak dapat dibatalkan.`)) {
        document.getElementById('bulkDeleteForm').submit();
    }
}
</script>

@endsection
