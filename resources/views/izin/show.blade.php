@extends('layouts.app')
@section('title', 'Detail Izin')
@section('page-title', 'Detail Pengajuan Izin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">{{ $izin->no_izin }}</h5>
    <a href="{{ route('izin.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <h6 class="fw-bold mb-1">{{ $izin->karyawan->nama_lengkap }}</h6>
                        <small class="text-muted">{{ $izin->karyawan->jabatan?->nama_jabatan }} &bull; {{ $izin->karyawan->departemen?->nama_departemen }}</small>
                    </div>
                    <div class="text-end">
                        {!! $izin->status_badge !!}
                        <div class="mt-1"><small class="text-muted">Diajukan {{ $izin->created_at->diffForHumans() }}</small></div>
                    </div>
                </div>
                <hr>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <small class="text-muted">Jenis Izin</small>
                        <div class="fw-semibold">{{ ucfirst($izin->jenis_izin) }}</div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Jumlah Hari</small>
                        <div class="fw-bold fs-5 text-primary">{{ $izin->jumlah_hari }} hari kerja</div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Tanggal Mulai</small>
                        <div class="fw-semibold">{{ $izin->tanggal_mulai->isoFormat('D MMMM Y') }}</div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Tanggal Selesai</small>
                        <div class="fw-semibold">{{ $izin->tanggal_selesai->isoFormat('D MMMM Y') }}</div>
                    </div>
                    <div class="col-12">
                        <small class="text-muted">Alasan</small>
                        <div class="p-3 bg-light rounded">{{ $izin->alasan }}</div>
                    </div>
                    @if($izin->dokumen_pendukung)
                    <div class="col-12">
                        <small class="text-muted">Dokumen Pendukung</small>
                        <div>
                            <a href="{{ asset('storage/'.$izin->dokumen_pendukung) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fa-solid fa-file me-1"></i>Lihat Dokumen
                            </a>
                        </div>
                    </div>
                    @endif
                </div>

                @if($izin->atasan)
                <div class="d-flex align-items-center gap-2 mb-3 p-3"
                     style="background:#f8fafc;border-radius:10px;border:1px solid #e2e8f0;">
                    <i class="fa-solid fa-bell text-muted"></i>
                    <small class="text-muted">
                        Atasan diberitahukan: <strong>{{ $izin->atasan->nama_lengkap }}</strong>
                        ({{ $izin->atasan->jabatan?->nama_jabatan ?? 'Atasan' }})
                    </small>
                </div>
                @endif

                @if($izin->status !== 'pending')
                <div class="alert alert-{{ $izin->status === 'disetujui' ? 'success' : ($izin->status === 'dibatalkan' ? 'warning' : 'danger') }} mb-3">
                    <div class="fw-semibold mb-1">
                        @if($izin->status === 'disetujui') <i class="fa-solid fa-check-circle me-1"></i>Disetujui
                        @elseif($izin->status === 'dibatalkan') <i class="fa-solid fa-ban me-1"></i>Dibatalkan
                        @else <i class="fa-solid fa-xmark-circle me-1"></i>Ditolak
                        @endif
                        oleh {{ $izin->hrd?->name ?? 'Admin/HRD' }}
                    </div>
                    <small>{{ $izin->hrd_approved_at?->format('d M Y H:i') }}</small>
                    @if($izin->catatan_hrd)
                    <div class="mt-2">Catatan: {{ $izin->catatan_hrd }}</div>
                    @endif
                </div>
                @endif

                {{-- Approval action buttons --}}
                @php
                    $user = auth()->user();
                    $karyawanPemohon = $izin->karyawan;
                    $canApprove = $user->canApproveByJabatan();
                    $isAdminOrHrd = $user->isAdminOrHrd();
                    $isApprover = $user->isApproverFor($karyawanPemohon);
                    $showApprove = $canApprove && ($isAdminOrHrd || $isApprover) && $izin->status === 'pending';
                @endphp

                @if($izin->status === 'pending')
                    <div class="alert alert-info py-2 mt-3" style="font-size:0.82rem;">
                        <i class="fa-solid fa-clock me-1"></i> Menunggu persetujuan atasan
                    </div>
                @endif

                @if($showApprove)
                <hr>
                <div class="row g-3">
                    <div class="col-md-6">
                        <form action="{{ route('izin.approve-atasan', $izin) }}" method="POST">
                            @csrf
                            <p class="small text-muted mb-1">Catatan persetujuan (opsional)</p>
                            <textarea name="atasan_catatan" class="form-control form-control-sm mb-2" rows="2" placeholder="Catatan..."></textarea>
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fa-solid fa-check me-1"></i> Setujui Izin
                            </button>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <form action="{{ route('izin.reject-atasan', $izin) }}" method="POST">
                            @csrf
                            <p class="small text-muted mb-1">Alasan penolakan <span class="text-danger">*</span></p>
                            <textarea name="atasan_catatan" class="form-control form-control-sm mb-2" rows="2" placeholder="Wajib diisi..." required></textarea>
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fa-solid fa-xmark me-1"></i>Tolak Izin
                            </button>
                        </form>
                    </div>
                </div>
                @endif

                @if($user->canApproveByJabatan() && in_array($izin->status, ['pending', 'disetujui', 'ditolak']))
                <hr>
                <div class="d-flex align-items-start gap-3 p-3"
                     style="background:#fffbeb;border-radius:10px;border:1px solid #fde68a;">
                    <i class="fa-solid fa-triangle-exclamation text-warning mt-1"></i>
                    <div class="flex-grow-1">
                        <div class="fw-semibold text-warning mb-1">Batalkan Pengajuan Izin</div>
                        <small class="text-muted d-block mb-2">Status izin saat ini: <strong>{{ ucfirst($izin->status) }}</strong></small>
                        <form action="{{ route('izin.batalkan', $izin) }}" method="POST">
                            @csrf
                            <textarea name="catatan_hrd" class="form-control form-control-sm mb-2" rows="2" placeholder="Alasan pembatalan (opsional)..."></textarea>
                            <button type="submit" class="btn btn-warning w-100"
                                    onclick="return confirm('Yakin ingin membatalkan pengajuan izin ini?')">
                                <i class="fa-solid fa-ban me-1"></i>Batalkan Izin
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
