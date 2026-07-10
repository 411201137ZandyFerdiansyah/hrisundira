@extends('layouts.app')
@section('title', 'Lembur')
@section('page-title', 'Manajemen Lembur')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Data Lembur</h5>
        <small class="text-muted">Kelola data lembur karyawan</small>
    </div>
    <a href="{{ route('lembur.create') }}" class="btn btn-primary btn-sm">
        <i class="fa-solid fa-plus me-1"></i> Tambah Lembur
    </a>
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
        {{ $lembur->links() }}
    </div>
</div>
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
function rejectLembur(id, type) {
    const route = type === 'atasan' ? `/lembur/${id}/reject-atasan` : `/lembur/${id}/reject-hrd`;
    document.getElementById('rejectFormEl').action = route;
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}
</script>
@endpush
