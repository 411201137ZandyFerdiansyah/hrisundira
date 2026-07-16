@extends('layouts.app')
@section('title', 'Pengajuan Cuti')
@section('page-title', 'Manajemen Cuti')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Pengajuan Cuti</h5>
        <small class="text-muted">Kelola pengajuan dan persetujuan cuti karyawan</small>
    </div>
    <a href="{{ route('cuti.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus me-1"></i> Ajukan Cuti
    </a>
</div>

@php
$bulanNama = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
@endphp

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            @if(auth()->user()->isAdminOrHrd() || auth()->user()->isManager())
            <div class="col-md-2">
                <select name="karyawan_id" class="form-select form-select-sm">
                    <option value="">Semua Karyawan</option>
                    @foreach($karyawan_list as $k)
                        <option value="{{ $k->id }}" {{ request('karyawan_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_lengkap }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(['pending','disetujui','ditolak','dibatalkan'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            
            {{-- Filter Tanggal --}}
            <div class="col-md-2">
                <label class="form-label small">Tanggal</label>
                <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ request('tanggal') }}" placeholder="Pilih tanggal">
            </div>
            
            {{-- Filter Bulan --}}
            <div class="col-md-2">
                <label class="form-label small">Bulan</label>
                <select name="bulan" class="form-select form-select-sm">
                    <option value="">Semua Bulan</option>
                    @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $n)
                        <option value="{{ $i+1 }}" {{ request('bulan') == $i+1 ? 'selected' : '' }}>{{ $n }}</option>
                    @endforeach
                </select>
            </div>
            
            {{-- Filter Tahun --}}
            <div class="col-md-2">
                <label class="form-label small">Tahun</label>
                <select name="tahun" class="form-select form-select-sm">
                    <option value="">Semua Tahun</option>
                    @for($y = now()->year; $y >= now()->year-5; $y--)
                        <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-fill"><i class="fa-solid fa-search"></i></button>
                <a href="{{ route('cuti.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-xmark"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>No. Cuti</th>
                    <th>Karyawan</th>
                    <th>Jenis Cuti</th>
                    <th>Tanggal</th>
                    <th>Hari</th>
                    <th>Alasan</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cuti as $c)
                <tr>
                    <td><code style="font-size:0.8rem;">{{ $c->no_cuti }}</code></td>
                    <td>
                        <div class="fw-semibold" style="font-size:0.85rem;">{{ $c->karyawan->nama_lengkap }}</div>
                        <small class="text-muted">{{ $c->karyawan->departemen?->nama_departemen }}</small>
                    </td>
                    <td style="font-size:0.85rem;">{{ $c->jenisCuti->nama_cuti }}</td>
                    <td style="font-size:0.82rem;">
                        {{ $c->tanggal_mulai->format('d M Y') }}<br>
                        <small class="text-muted">s/d {{ $c->tanggal_selesai->format('d M Y') }}</small>
                    </td>
                    <td class="text-center"><span class="badge bg-light text-dark border">{{ $c->jumlah_hari }} hari</span></td>
                    <td style="font-size:0.82rem;">{{ Str::limit($c->alasan, 40) }}</td>
                    <td>
                        {!! $c->status_badge !!}
                        @if($c->status === 'pending')
                            <div class="small text-muted mt-1">Menunggu persetujuan atasan</div>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-flex gap-1 justify-content-center flex-wrap">
                            <a href="{{ route('cuti.show', $c) }}" class="btn btn-outline-info btn-sm" title="Detail"><i class="fa-solid fa-eye"></i></a>
                            @if($c->status === 'pending' && auth()->user()->canApproveByJabatan() && (auth()->user()->isAdminOrHrd() || auth()->user()->isApproverFor($c->karyawan)))
                                <button class="btn btn-outline-success btn-sm" title="Setujui" onclick="approveForm({{ $c->id }})"><i class="fa-solid fa-check"></i></button>
                                <button class="btn btn-outline-danger btn-sm" title="Tolak" onclick="rejectForm({{ $c->id }})"><i class="fa-solid fa-xmark"></i></button>
                            @endif
                            @if(in_array($c->status, ['pending', 'disetujui', 'ditolak']) && auth()->user()->canApproveByJabatan() && (auth()->user()->isAdminOrHrd() || auth()->user()->isApproverFor($c->karyawan)))
                                <button class="btn btn-outline-warning btn-sm" title="Batalkan" onclick="batalkanForm({{ $c->id }})"><i class="fa-solid fa-ban"></i></button>
                            @endif
                            @if($c->status === 'pending' && (auth()->user()->isKaryawanOrStaffOrAtasan() && auth()->user()->karyawan?->id === $c->karyawan_id))
                            <form action="{{ route('cuti.destroy', $c) }}" method="POST" onsubmit="return confirm('Hapus pengajuan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-5 text-muted">
                    <i class="fa-solid fa-calendar-xmark fa-3x mb-3 d-block opacity-25"></i>
                    Tidak ada data pengajuan cuti
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($cuti->hasPages())
    <div class="card-footer">{{ $cuti->links() }}</div>
    @endif
</div>

<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="approveFormEl" method="POST">
            @csrf
            <div class="modal-content" style="border-radius:14px;overflow:hidden;">
                <div class="modal-header" style="background:#f0fdf4;border-bottom:1px solid #bbf7d0;">
                    <h6 class="modal-title fw-bold text-success"><i class="fa-solid fa-check-circle me-2"></i>Setujui Pengajuan Cuti</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Catatan (opsional)</label>
                    <textarea name="catatan_atasan" class="form-control" rows="3" placeholder="Tambahkan catatan persetujuan..."></textarea>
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
                    <h6 class="modal-title fw-bold text-danger"><i class="fa-solid fa-xmark-circle me-2"></i>Tolak Pengajuan Cuti</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                    <textarea name="catatan_atasan" class="form-control" rows="3" placeholder="Wajib diisi..." required></textarea>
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
                    <h6 class="modal-title fw-bold text-warning"><i class="fa-solid fa-ban me-2"></i>Batalkan Cuti</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning py-2 small mb-3">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>
                        Setelah dibatalkan, karyawan dapat melakukan absensi kembali.
                    </div>
                    <label class="form-label">Alasan Pembatalan (opsional)</label>
                    <textarea name="catatan_atasan" class="form-control" rows="3" placeholder="Tambahkan alasan pembatalan..."></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning"><i class="fa-solid fa-ban me-1"></i>Batalkan Cuti</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function approveForm(id) {
    document.getElementById('approveFormEl').action = `/cuti/${id}/approve-hrd`;
    new bootstrap.Modal(document.getElementById('approveModal')).show();
}
function rejectForm(id) {
    document.getElementById('rejectFormEl').action = `/cuti/${id}/reject-hrd`;
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}
function batalkanForm(id) {
    document.getElementById('batalkanFormEl').action = `/cuti/${id}/batalkan`;
    new bootstrap.Modal(document.getElementById('batalkanModal')).show();
}
</script>
@endpush
