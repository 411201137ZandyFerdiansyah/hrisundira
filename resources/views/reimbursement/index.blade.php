@extends('layouts.app')
@section('title', 'Reimbursement')
@section('page-title', 'Reimbursement & Klaim Biaya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Reimbursement</h5>
        <small class="text-muted">Pengajuan dan persetujuan klaim biaya</small>
    </div>
    <a href="{{ route('reimbursement.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus me-1"></i>Ajukan Reimbursement
    </a>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card text-center py-3">
            <div class="fw-bold fs-5 text-warning">Rp {{ number_format($summary['pending'], 0, ',', '.') }}</div>
            <small class="text-muted">Menunggu Persetujuan</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center py-3">
            <div class="fw-bold fs-5 text-success">Rp {{ number_format($summary['disetujui'], 0, ',', '.') }}</div>
            <small class="text-muted">Disetujui (Belum Dibayar)</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center py-3">
            <div class="fw-bold fs-5 text-primary">Rp {{ number_format($summary['dibayar'], 0, ',', '.') }}</div>
            <small class="text-muted">Sudah Dibayar</small>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            @if(auth()->user()->canApprove())
            <div class="col-md-3">
                <select name="karyawan_id" class="form-select form-select-sm">
                    <option value="">Semua Karyawan</option>
                    @foreach($karyawan_list as $k)
                        <option value="{{ $k->id }}" {{ request('karyawan_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_lengkap }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-2">
                <select name="kategori" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach(['transportasi','makan','akomodasi','kesehatan','perjalanan_dinas','lainnya'] as $k)
                        <option value="{{ $k }}" {{ request('kategori') == $k ? 'selected' : '' }}>{{ str_replace('_',' ',ucfirst($k)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(['pending','disetujui','ditolak','dibayar'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-fill"><i class="fa-solid fa-search"></i></button>
                <a href="{{ route('reimbursement.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-xmark"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>No. Reimb.</th>
                    <th>Karyawan</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reimbursement as $r)
                <tr>
                    <td><code style="font-size:0.8rem;">{{ $r->no_reimbursement }}</code></td>
                    <td>
                        <div class="fw-semibold" style="font-size:0.85rem;">{{ $r->karyawan->nama_lengkap }}</div>
                        <small class="text-muted">{{ $r->karyawan->departemen?->nama_departemen }}</small>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border" style="font-size:0.78rem;">
                            {{ $r->kategori_label }}
                        </span>
                    </td>
                    <td style="font-size:0.85rem;">{{ $r->tanggal_pengeluaran->format('d M Y') }}</td>
                    <td class="fw-semibold text-primary">Rp {{ number_format($r->jumlah, 0, ',', '.') }}</td>
                    <td style="font-size:0.82rem;">{{ Str::limit($r->keterangan, 35) }}</td>
                    <td>{!! $r->status_badge !!}</td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('reimbursement.show', $r) }}" class="btn btn-outline-info"><i class="fa-solid fa-eye"></i></a>
                            @if($r->status === 'pending' && auth()->user()->canApproveByJabatan())
                                <button class="btn btn-outline-success" onclick="approveRmb({{ $r->id }})" title="Setujui"><i class="fa-solid fa-check"></i></button>
                                <button class="btn btn-outline-danger" onclick="rejectRmb({{ $r->id }})" title="Tolak"><i class="fa-solid fa-xmark"></i></button>
                            @endif
                            @if(in_array($r->status, ['pending', 'disetujui', 'ditolak']) && auth()->user()->canApproveByJabatan())
                                <button class="btn btn-outline-warning" onclick="batalkanRmb({{ $r->id }})" title="Batalkan"><i class="fa-solid fa-ban"></i></button>
                            @endif
                            @if($r->status === 'disetujui' && auth()->user()->isAdminOrHrd())
                                <form action="{{ route('reimbursement.bayar', $r) }}" method="POST">
                                    @csrf <button class="btn btn-outline-primary" title="Bayar"><i class="fa-solid fa-money-bill"></i></button>
                                </form>
                            @endif
                            @if($r->status === 'pending')
                            <form action="{{ route('reimbursement.destroy', $r) }}" method="POST" onsubmit="return confirm('Hapus?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-5 text-muted">
                    <i class="fa-solid fa-receipt fa-3x mb-3 d-block opacity-25"></i>
                    Tidak ada data reimbursement
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($reimbursement->hasPages())
    <div class="card-footer">{{ $reimbursement->links() }}</div>
    @endif
</div>

<!-- Modals -->
<div class="modal fade" id="approveRmbModal" tabindex="-1">
    <div class="modal-dialog"><form id="approveRmbForm" method="POST">@csrf
        <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title fw-bold">Setujui Reimbursement</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <textarea name="catatan_atasan" class="form-control" rows="3" placeholder="Catatan (opsional)..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success"><i class="fa-solid fa-check me-1"></i>Setujui</button>
            </div>
        </div>
    </form></div>
</div>

<div class="modal fade" id="rejectRmbModal" tabindex="-1">
    <div class="modal-dialog"><form id="rejectRmbForm" method="POST">@csrf
        <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title fw-bold text-danger">Tolak Reimbursement</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <textarea name="catatan_atasan" class="form-control" rows="3" placeholder="Alasan penolakan (wajib)..." required></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger"><i class="fa-solid fa-xmark me-1"></i>Tolak</button>
            </div>
        </div>
    </form></div>
</div>

<div class="modal fade" id="batalkanRmbModal" tabindex="-1">
    <div class="modal-dialog"><form id="batalkanRmbForm" method="POST">@csrf
        <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title fw-bold text-warning">Batalkan Reimbursement</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <textarea name="catatan_atasan" class="form-control" rows="3" placeholder="Alasan pembatalan (opsional)..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning"><i class="fa-solid fa-ban me-1"></i>Batalkan</button>
            </div>
        </div>
    </form></div>
</div>
@endsection

@push('scripts')
<script>
function approveRmb(id) {
    document.getElementById('approveRmbForm').action = `/reimbursement/${id}/approve`;
    new bootstrap.Modal(document.getElementById('approveRmbModal')).show();
}
function rejectRmb(id) {
    document.getElementById('rejectRmbForm').action = `/reimbursement/${id}/reject`;
    new bootstrap.Modal(document.getElementById('rejectRmbModal')).show();
}
function batalkanRmb(id) {
    document.getElementById('batalkanRmbForm').action = `/reimbursement/${id}/batalkan`;
    new bootstrap.Modal(document.getElementById('batalkanRmbModal')).show();
}
</script>
@endpush
