@extends('layouts.app')
@section('title', 'Detail Reimbursement')
@section('page-title', 'Detail Reimbursement')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">{{ $reimbursement->no_reimbursement }}</h5>
    <a href="{{ route('reimbursement.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
</div>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between mb-4">
                    <div>
                        <h6 class="fw-bold mb-1">{{ $reimbursement->karyawan->nama_lengkap }}</h6>
                        <small class="text-muted">{{ $reimbursement->karyawan->jabatan?->nama_jabatan }} &bull; {{ $reimbursement->karyawan->departemen?->nama_departemen }}</small>
                    </div>
                    {!! $reimbursement->status_badge !!}
                </div>
                <hr>
                <div class="row g-3 mb-4">
                    <div class="col-md-6"><small class="text-muted">Kategori</small>
                        <div class="fw-semibold">{{ $reimbursement->kategori_label }}</div></div>
                    <div class="col-md-6"><small class="text-muted">Tanggal Pengeluaran</small>
                        <div class="fw-semibold">{{ $reimbursement->tanggal_pengeluaran->isoFormat('D MMMM Y') }}</div></div>
                    <div class="col-12"><small class="text-muted">Jumlah</small>
                        <div class="fw-bold fs-4 text-primary">Rp {{ number_format($reimbursement->jumlah, 0, ',', '.') }}</div></div>
                    <div class="col-12"><small class="text-muted">Keterangan</small>
                        <div class="p-3 bg-light rounded">{{ $reimbursement->keterangan }}</div></div>
                    @if($reimbursement->bukti_path)
                    <div class="col-12"><small class="text-muted">Bukti Pengeluaran</small>
                        <div><a href="{{ asset('storage/'.$reimbursement->bukti_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="fa-solid fa-file me-1"></i>Lihat Bukti</a></div></div>
                    @endif
                </div>

                @if($reimbursement->status !== 'pending')
                <div class="alert alert-{{ in_array($reimbursement->status, ['disetujui','dibayar']) ? 'success' : 'danger' }}">
                    <div class="fw-semibold">{{ ucfirst($reimbursement->status) }} oleh {{ $reimbursement->approvedBy?->name }}</div>
                    <small>{{ $reimbursement->approved_at?->format('d M Y H:i') }}</small>
                    @if($reimbursement->catatan_atasan)
                    <div class="mt-1">{{ $reimbursement->catatan_atasan }}</div>
                    @endif
                </div>
                @endif

                @if($reimbursement->status === 'pending' && auth()->user()->canApprove())
                <hr>
                <div class="row g-3">
                    <div class="col-md-6">
                        <form action="{{ route('reimbursement.approve', $reimbursement) }}" method="POST">
                            @csrf
                            <textarea name="catatan_atasan" class="form-control form-control-sm mb-2" rows="2" placeholder="Catatan..."></textarea>
                            <button class="btn btn-success w-100"><i class="fa-solid fa-check me-1"></i>Setujui</button>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <form action="{{ route('reimbursement.reject', $reimbursement) }}" method="POST">
                            @csrf
                            <textarea name="catatan_atasan" class="form-control form-control-sm mb-2" rows="2" placeholder="Alasan penolakan..." required></textarea>
                            <button class="btn btn-danger w-100"><i class="fa-solid fa-xmark me-1"></i>Tolak</button>
                        </form>
                    </div>
                </div>
                @endif

                @if($reimbursement->status === 'disetujui' && auth()->user()->isAdminOrHrd())
                <div class="mt-3">
                    <form action="{{ route('reimbursement.bayar', $reimbursement) }}" method="POST">
                        @csrf
                        <button class="btn btn-primary w-100"><i class="fa-solid fa-money-bill me-1"></i>Tandai Sudah Dibayar</button>
                    </form>
                </div>
                @endif

                {{-- Jabatan tertentu: Batalkan reimbursement --}}
                @if(auth()->user()->canApproveByJabatan() && in_array($reimbursement->status, ['pending', 'disetujui', 'ditolak']))
                <hr>
                <div class="d-flex align-items-start gap-3 p-3"
                     style="background:#fffbeb;border-radius:10px;border:1px solid #fde68a;">
                    <i class="fa-solid fa-triangle-exclamation text-warning mt-1"></i>
                    <div class="flex-grow-1">
                        <div class="fw-semibold text-warning mb-1">Batalkan Pengajuan Reimbursement</div>
                        <small class="text-muted d-block mb-2">Status saat ini: <strong>{{ ucfirst($reimbursement->status) }}</strong></small>
                        <form action="{{ route('reimbursement.batalkan', $reimbursement) }}" method="POST">
                            @csrf
                            <textarea name="catatan_atasan" class="form-control form-control-sm mb-2" rows="2" placeholder="Alasan pembatalan (opsional)..."></textarea>
                            <button type="submit" class="btn btn-warning w-100"
                                    onclick="return confirm('Yakin ingin membatalkan pengajuan reimbursement ini?')">
                                <i class="fa-solid fa-ban me-1"></i>Batalkan Reimbursement
                            </button>
                        </form>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
