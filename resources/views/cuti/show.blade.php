@extends('layouts.app')
@section('title', 'Detail Cuti')
@section('page-title', 'Detail Pengajuan Cuti')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">{{ $cuti->no_cuti }}</h5>
    <a href="{{ route('cuti.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <h6 class="fw-bold mb-1">{{ $cuti->karyawan->nama_lengkap }}</h6>
                        <small class="text-muted">{{ $cuti->karyawan->jabatan?->nama_jabatan }} &bull; {{ $cuti->karyawan->departemen?->nama_departemen }}</small>
                    </div>
                    <div class="text-end">
                        {!! $cuti->status_badge !!}
                        <div class="mt-1"><small class="text-muted">Diajukan {{ $cuti->created_at->diffForHumans() }}</small></div>
                    </div>
                </div>
                <hr>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <small class="text-muted">Jenis Cuti</small>
                        <div class="fw-semibold">{{ $cuti->jenisCuti->nama_cuti }}</div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Jumlah Hari</small>
                        <div class="fw-bold fs-5 text-primary">{{ $cuti->jumlah_hari }} hari kerja</div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Tanggal Mulai</small>
                        <div class="fw-semibold">{{ $cuti->tanggal_mulai->isoFormat('D MMMM Y') }}</div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Tanggal Selesai</small>
                        <div class="fw-semibold">{{ $cuti->tanggal_selesai->isoFormat('D MMMM Y') }}</div>
                    </div>
                    <div class="col-12">
                        <small class="text-muted">Alasan</small>
                        <div class="p-3 bg-light rounded">{{ $cuti->alasan }}</div>
                    </div>
                    @if($cuti->dokumen_pendukung)
                    <div class="col-12">
                        <small class="text-muted">Dokumen Pendukung</small>
                        <div>
                            <a href="{{ asset('storage/'.$cuti->dokumen_pendukung) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fa-solid fa-file me-1"></i>Lihat Dokumen
                            </a>
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Info atasan (notifikasi) --}}
                @if($cuti->atasan)
                <div class="d-flex align-items-center gap-2 mb-3 p-3"
                     style="background:#f8fafc;border-radius:10px;border:1px solid #e2e8f0;">
                    <i class="fa-solid fa-bell text-muted"></i>
                    <small class="text-muted">
                        Atasan diberitahukan: <strong>{{ $cuti->atasan->nama_lengkap }}</strong>
                        ({{ $cuti->atasan->jabatan?->nama_jabatan ?? 'Atasan' }})
                    </small>
                </div>
                @endif

                {{-- Status info --}}
                @if($cuti->status !== 'pending')
                <div class="alert alert-{{ $cuti->status === 'disetujui' ? 'success' : ($cuti->status === 'dibatalkan' ? 'warning' : 'danger') }} mb-3">
                    <div class="fw-semibold mb-1">
                        @if($cuti->status === 'disetujui') <i class="fa-solid fa-check-circle me-1"></i>Disetujui
                        @elseif($cuti->status === 'dibatalkan') <i class="fa-solid fa-ban me-1"></i>Dibatalkan
                        @else <i class="fa-solid fa-xmark-circle me-1"></i>Ditolak
                        @endif
                        oleh {{ $cuti->hrd?->name ?? 'Admin/HRD' }}
                    </div>
                    <small>{{ $cuti->hrd_approved_at?->format('d M Y H:i') }}</small>
                    @if($cuti->catatan_atasan)
                    <div class="mt-2">Catatan: {{ $cuti->catatan_atasan }}</div>
                    @endif
                </div>
                @endif

                {{-- Approval action buttons (Admin/HRD atau Atasan sesuai hierarki) --}}
                @php
                    $user = auth()->user();
                    $karyawanPemohon = $cuti->karyawan;
                    $canApprove = $user->canApproveByJabatan();
                    $isAdminOrHrd = $user->isAdminOrHrd();
                    $isApprover = $user->isApproverFor($karyawanPemohon);
                    $showApprove = $canApprove && ($isAdminOrHrd || $isApprover) && $cuti->status === 'pending';
                @endphp

                @if($cuti->status === 'pending')
                    <div class="alert alert-info py-2 mt-3" style="font-size:0.82rem;">
                        <i class="fa-solid fa-clock me-1"></i> Menunggu persetujuan atasan
                    </div>
                @endif

                @if($showApprove)
                <hr>
                <div class="row g-3">
                    <div class="col-md-6">
                        <form action="{{ route('cuti.approve-atasan', $cuti) }}" method="POST">
                            @csrf
                            <p class="small text-muted mb-1">Catatan persetujuan (opsional)</p>
                            <textarea name="catatan_atasan" class="form-control form-control-sm mb-2" rows="2" placeholder="Catatan..."></textarea>
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fa-solid fa-check me-1"></i> Setujui Cuti
                            </button>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <form action="{{ route('cuti.reject-atasan', $cuti) }}" method="POST">
                            @csrf
                            <p class="small text-muted mb-1">Alasan penolakan <span class="text-danger">*</span></p>
                            <textarea name="catatan_atasan" class="form-control form-control-sm mb-2" rows="2" placeholder="Wajib diisi..." required></textarea>
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fa-solid fa-xmark me-1"></i>Tolak Cuti
                            </button>
                        </form>
                    </div>
                </div>
                @elseif($user->isStaff() && $cuti->status === 'pending')
                <hr>
                <div class="alert alert-info py-2 small">
                    <i class="fa-solid fa-info-circle me-1"></i>
                    Staff tidak memiliki izin untuk approve cuti.
                </div>
                @endif

                {{-- Jabatan tertentu: Batalkan cuti (pending, disetujui, atau ditolak) --}}
                @if($user->canApproveByJabatan() && in_array($cuti->status, ['pending', 'disetujui', 'ditolak']))
                <hr>
                <div class="d-flex align-items-start gap-3 p-3"
                     style="background:#fffbeb;border-radius:10px;border:1px solid #fde68a;">
                    <i class="fa-solid fa-triangle-exclamation text-warning mt-1"></i>
                    <div class="flex-grow-1">
                        <div class="fw-semibold text-warning mb-1">Batalkan Pengajuan Cuti</div>
                        <small class="text-muted d-block mb-2">Status cuti saat ini: <strong>{{ ucfirst($cuti->status) }}</strong></small>
                        <form action="{{ route('cuti.batalkan', $cuti) }}" method="POST">
                            @csrf
                            <textarea name="catatan_atasan" class="form-control form-control-sm mb-2" rows="2" placeholder="Alasan pembatalan (opsional)..."></textarea>
                            <button type="submit" class="btn btn-warning w-100"
                                    onclick="return confirm('Yakin ingin membatalkan pengajuan cuti ini?')">
                                <i class="fa-solid fa-ban me-1"></i>Batalkan Cuti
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
