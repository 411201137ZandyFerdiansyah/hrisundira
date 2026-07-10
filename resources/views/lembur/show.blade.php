@extends('layouts.app')
@section('title', 'Detail Lembur')
@section('page-title', 'Detail Lembur')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Detail Lembur</h5>
        <small class="text-muted">Informasi lengkap data lembur</small>
    </div>
    <a href="{{ route('lembur.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-user me-2 text-primary"></i>Data Karyawan</h6></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Nama Lengkap</label>
                        <div class="fw-semibold">{{ $lembur->karyawan->nama_lengkap }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">NIP</label>
                        <div class="fw-semibold">{{ $lembur->karyawan->nip }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Departemen</label>
                        <div>{{ $lembur->karyawan->departemen->nama_departemen ?? '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Jabatan</label>
                        <div>{{ $lembur->karyawan->jabatan->nama_jabatan ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-clock me-2 text-success"></i>Waktu Lembur</h6></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Tanggal</label>
                        <div class="fw-semibold">{{ $lembur->tanggal->format('d F Y') }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Tipe Hari</label>
                        <div>
                            <span class="badge {{ $lembur->tipe_hari == 'kerja' ? 'bg-primary-subtle text-primary' : 'bg-warning-subtle text-warning' }}">
                                {{ $lembur->tipe_hari == 'kerja' ? 'Hari Kerja' : 'Hari Libur' }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Jam Mulai</label>
                        <div class="fw-semibold">{{ $lembur->jam_mulai }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Jam Selesai</label>
                        <div class="fw-semibold">{{ $lembur->jam_selesai }}</div>
                    </div>
                </div>
            </div>
        </div>

        @if(auth()->user()->isAdminOrHrd())
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-calculator me-2 text-warning"></i>Perhitungan Upah</h6></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Gaji Pokok</label>
                        <div class="fw-semibold">Rp {{ number_format($lembur->karyawan->gaji_pokok, 0, ',', '.') }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Upah per Jam (1/173)</label>
                        <div class="fw-semibold">Rp {{ number_format($lembur->upah_per_jam, 0, ',', '.') }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Total Jam (Dibulatkan)</label>
                        <div class="fw-semibold h5">{{ (int) ceil($lembur->total_jam) }} jam</div>
                        <small class="text-muted">Jam ke-1 = ×1.5 | Jam ke-2 dst = ×2.0</small>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Periode Cut-Off</label>
                        <div class="fw-semibold">{{ $lembur->periode_cutoff }}</div>
                    </div>
                    <div class="col-md-12">
                        <hr>
                        <label class="text-muted small">Total Upah Lembur</label>
                        <div class="fw-bold h3 text-success">Rp {{ number_format($lembur->total_upah, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if($lembur->keterangan)
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-comment me-2 text-info"></i>Keterangan</h6></div>
            <div class="card-body">
                <p class="mb-0">{{ $lembur->keterangan }}</p>
            </div>
        </div>
        @endif

        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-clipboard-check me-2 text-purple"></i>Status &amp; Approval</h6></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Status</label>
                        <div>{!! $lembur->status_badge !!}</div>
                    </div>
                    @if($lembur->atasan)
                    <div class="col-md-6">
                        <label class="text-muted small">Atasan (Persetujuan Pertama)</label>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-user-tie text-muted fa-sm"></i>
                            <span>{{ $lembur->atasan->nama_lengkap }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Status Atasan</label>
                        <div>
                            @if($lembur->atasan_status === 'disetujui_atasan')
                                <span class="badge" style="background:#fef3c7;color:#92400e;">Disetujui Atasan</span>
                                @if($lembur->atasan_approved_at)
                                <small class="text-muted d-block">{{ $lembur->atasan_approved_at->format('d/m/Y H:i') }}</small>
                                @endif
                            @elseif($lembur->atasan_status === 'ditolak_atasan')
                                <span class="badge bg-danger">Ditolak Atasan</span>
                            @else
                                <span class="badge bg-secondary">Menunggu</span>
                            @endif
                        </div>
                    </div>
                    @endif
                    @if($lembur->hrd)
                    <div class="col-md-6">
                        <label class="text-muted small">Diproses HRD oleh</label>
                        <div>{{ $lembur->hrd->name }}</div>
                    </div>
                    @endif
                    @if($lembur->hrd_approved_at)
                    <div class="col-md-6">
                        <label class="text-muted small">Waktu Approval HRD</label>
                        <div>{{ $lembur->hrd_approved_at->format('d/m/Y H:i') }}</div>
                    </div>
                    @endif
                    @if($lembur->atasan_catatan)
                    <div class="col-12">
                        <label class="text-muted small">Catatan</label>
                        <div class="p-2 bg-light rounded">{{ $lembur->atasan_catatan }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold">Aksi</h6></div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    @php $user = auth()->user(); @endphp

                    {{-- ATASAN / DIREKTUR: approve/reject saat pending --}}
                    @if($user->isApproverFor($lembur->karyawan) && $lembur->status === 'pending')
                        <div class="alert alert-info py-2 mb-0" style="font-size:0.82rem;">
                            <i class="fa-solid fa-info-circle me-1"></i> Persetujuan Atasan
                        </div>
                        <form action="{{ route('lembur.approve-atasan', $lembur) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="fa-solid fa-thumbs-up me-1"></i> Setujui (Teruskan ke HRD)
                            </button>
                        </form>
                        <form action="{{ route('lembur.reject-atasan', $lembur) }}" method="POST">
                            @csrf
                            <textarea name="catatan" class="form-control form-control-sm mb-2" rows="2"
                                      placeholder="Alasan penolakan (opsional)..."></textarea>
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fa-solid fa-xmark me-1"></i> Tolak
                            </button>
                        </form>
                    @endif

                    {{-- HRD: final approve setelah atasan setujui --}}
                    @if($user->isAdminOrHrd() && $lembur->status === 'disetujui_atasan')
                        <div class="alert alert-warning py-2 mb-0" style="font-size:0.82rem;">
                            <i class="fa-solid fa-check-circle me-1"></i> Persetujuan Tahap 2 (HRD) — sudah disetujui atasan
                        </div>
                        <form action="{{ route('lembur.approve-hrd', $lembur) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fa-solid fa-check-double me-1"></i> Setujui Final (HRD)
                            </button>
                        </form>
                        <form action="{{ route('lembur.reject-hrd', $lembur) }}" method="POST">
                            @csrf
                            <textarea name="catatan" class="form-control form-control-sm mb-2" rows="2"
                                      placeholder="Alasan penolakan (opsional)..."></textarea>
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fa-solid fa-xmark me-1"></i> Tolak
                            </button>
                        </form>
                    @endif

                    {{-- HRD: approve langsung saat masih pending --}}
                    @if($user->isAdminOrHrd() && $lembur->status === 'pending')
                        <form action="{{ route('lembur.approve-hrd', $lembur) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fa-solid fa-check me-1"></i> Setujui (HRD)
                            </button>
                        </form>
                        <form action="{{ route('lembur.reject-hrd', $lembur) }}" method="POST">
                            @csrf
                            <textarea name="catatan" class="form-control form-control-sm mb-2" rows="2"
                                      placeholder="Alasan penolakan (opsional)..."></textarea>
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fa-solid fa-xmark me-1"></i> Tolak
                            </button>
                        </form>
                    @endif

                    {{-- Batalkan: atasan/HRD --}}
                    @if($user->canApproveByJabatan() && in_array($lembur->status, ['pending', 'disetujui_atasan', 'disetujui']))
                        <hr class="my-1">
                        <form action="{{ route('lembur.batalkan', $lembur) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin membatalkan pengajuan lembur ini?')">
                            @csrf
                            <textarea name="catatan" class="form-control form-control-sm mb-2" rows="2"
                                      placeholder="Alasan pembatalan (opsional)..."></textarea>
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="fa-solid fa-ban me-1"></i> Batalkan Lembur
                            </button>
                        </form>
                    @endif
                    @if($lembur->status === 'pending')
                    <form action="{{ route('lembur.destroy', $lembur) }}" method="POST"
                          onsubmit="return confirm('Hapus data lembur ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="fa-solid fa-trash me-1"></i> Hapus
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
