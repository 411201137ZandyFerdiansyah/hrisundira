@extends('layouts.app')
@section('title', 'Data Izin')
@section('page-title', 'Data Izin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Pengajuan Izin</h5>
        <small class="text-muted">Total {{ $izin->total() }} pengajuan</small>
    </div>
    @if(auth()->user()->karyawan?->user?->canSubmitCuti())
    <a href="{{ route('izin.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus me-1"></i>Ajukan Izin
    </a>
    @endif
</div>

<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Atasan</option>
                    <option value="disetujui_atasan" {{ request('status') == 'disetujui_atasan' ? 'selected' : '' }}>Disetujui Atasan</option>
                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui HRD</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            @if(auth()->user()->isAdminOrHrd())
            <div class="col-md-3">
                <select name="karyawan_id" class="form-select">
                    <option value="">Semua Karyawan</option>
                    @foreach($karyawan_list as $k)
                    <option value="{{ $k->id }}" {{ request('karyawan_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_lengkap }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-2">
                <select name="bulan" class="form-select">
                    <option value="">Bulan</option>
                    @for($i=1; $i<=12; $i++)
                    <option value="{{ $i }}" {{ request('bulan') == $i ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$i,1)) }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="tahun" class="form-control" value="{{ request('tahun', now()->year) }}" placeholder="Tahun">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-secondary w-100"><i class="fa-solid fa-filter me-1"></i>Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>No Izin</th>
                    <th>Karyawan</th>
                    <th>Jenis</th>
                    <th>Tanggal</th>
                    <th>Hari</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($izin as $i)
                <tr>
                    <td><code>{{ $i->no_izin }}</code></td>
                    <td>
                        <div class="fw-semibold">{{ $i->karyawan->nama_lengkap }}</div>
                        <small class="text-muted">{{ $i->karyawan->jabatan?->nama_jabatan }}</small>
                    </td>
                    <td>{{ ucfirst($i->jenis_izin) }}</td>
                    <td>
                        {{ $i->tanggal_mulai->format('d M Y') }}<br>
                        <small class="text-muted">s/d {{ $i->tanggal_selesai->format('d M Y') }}</small>
                    </td>
                    <td class="text-center"><span class="badge bg-light text-dark border">{{ $i->jumlah_hari }} hari</span></td>
                    <td>
                        {!! $i->status_badge !!}
                        @if($i->status === 'pending')
                            <div class="small text-muted mt-1">Menunggu persetujuan atasan</div>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-flex gap-1 justify-content-center flex-wrap">
                            <a href="{{ route('izin.show', $i) }}" class="btn btn-outline-info btn-sm" title="Detail"><i class="fa-solid fa-eye"></i></a>
                            @if($i->status === 'pending' && auth()->user()->canApproveByJabatan() && (auth()->user()->isAdminOrHrd() || auth()->user()->isApproverFor($i->karyawan)))
                                <button class="btn btn-outline-success btn-sm" title="Setujui" onclick="approveForm({{ $i->id }})"><i class="fa-solid fa-check"></i></button>
                                <button class="btn btn-outline-danger btn-sm" title="Tolak" onclick="rejectForm({{ $i->id }})"><i class="fa-solid fa-xmark"></i></button>
                            @endif
                            @if(in_array($i->status, ['pending', 'disetujui', 'ditolak']) && auth()->user()->canApproveByJabatan() && (auth()->user()->isAdminOrHrd() || auth()->user()->isApproverFor($i->karyawan)))
                                <button class="btn btn-outline-warning btn-sm" title="Batalkan" onclick="batalkanForm({{ $i->id }})"><i class="fa-solid fa-ban"></i></button>
                            @endif
                            @if($i->status === 'pending' && auth()->user()->karyawan?->id === $i->karyawan_id)
                            <form action="{{ route('izin.destroy', $i) }}" method="POST" onsubmit="return confirm('Hapus pengajuan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5 text-muted">
                    <i class="fa-solid fa-clipboard-list fa-3x mb-3 d-block opacity-25"></i>
                    Tidak ada data pengajuan izin
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($izin->hasPages())
    <div class="card-footer">{{ $izin->links() }}</div>
    @endif
</div>

<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="approveFormEl" method="POST">
            @csrf
            <div class="modal-content" style="border-radius:14px;overflow:hidden;">
                <div class="modal-header" style="background:#f0fdf4;border-bottom:1px solid #bbf7d0;">
                    <h6 class="modal-title fw-bold text-success"><i class="fa-solid fa-check-circle me-2"></i>Setujui Pengajuan Izin</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Catatan (opsional)</label>
                    <textarea name="atasan_catatan" class="form-control" rows="3" placeholder="Tambahkan catatan persetujuan..."></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success"><i class="fa-solid fa-check me-1"></i>Setujui</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="rejectFormEl" method="POST">
            @csrf
            <div class="modal-content" style="border-radius:14px;overflow:hidden;">
                <div class="modal-header" style="background:#fff1f2;border-bottom:1px solid #fecdd3;">
                    <h6 class="modal-title fw-bold text-danger"><i class="fa-solid fa-xmark-circle me-2"></i>Tolak Pengajuan Izin</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                    <textarea name="atasan_catatan" class="form-control" rows="3" placeholder="Wajib diisi..." required></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger"><i class="fa-solid fa-xmark me-1"></i>Tolak</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Batalkan Modal -->
<div class="modal fade" id="batalkanModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="batalkanFormEl" method="POST">
            @csrf
            <div class="modal-content" style="border-radius:14px;overflow:hidden;">
                <div class="modal-header" style="background:#fffbeb;border-bottom:1px solid #fde68a;">
                    <h6 class="modal-title fw-bold text-warning"><i class="fa-solid fa-ban me-2"></i>Batalkan Pengajuan Izin</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Alasan Pembatalan</label>
                    <textarea name="catatan_hrd" class="form-control" rows="3" placeholder="Opsional..."></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning"><i class="fa-solid fa-ban me-1"></i>Batalkan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function approveForm(id) {
    document.getElementById('approveFormEl').action = '/izin/' + id + '/approve-atasan';
    new bootstrap.Modal(document.getElementById('approveModal')).show();
}
function rejectForm(id) {
    document.getElementById('rejectFormEl').action = '/izin/' + id + '/reject-atasan';
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}
function batalkanForm(id) {
    document.getElementById('batalkanFormEl').action = '/izin/' + id + '/batalkan';
    new bootstrap.Modal(document.getElementById('batalkanModal')).show();
}
</script>
@endpush
