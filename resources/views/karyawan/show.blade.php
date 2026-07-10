@extends('layouts.app')
@section('title', 'Detail Karyawan')
@section('page-title', 'Detail Karyawan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">{{ $karyawan->nama_lengkap }}</h5>
        <small class="text-muted">{{ $karyawan->jabatan?->nama_jabatan }} &bull; {{ $karyawan->departemen?->nama_departemen }}</small>
    </div>
    <div class="d-flex gap-2">
        @if(auth()->user()->isAdminOrHrd())
        <a href="{{ route('karyawan.edit', $karyawan) }}" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen me-1"></i>Edit</a>
        @endif
        <a href="{{ route('karyawan.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-body text-center py-4">
                @if($karyawan->foto)
                    <img src="{{ asset('storage/'.$karyawan->foto) }}" style="width:100px;height:100px;border-radius:50%;object-fit:cover;border:4px solid #e2e8f0;" class="mb-3">
                @else
                    <div style="width:100px;height:100px;border-radius:50%;background:#dbeafe;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:2.5rem;font-weight:700;color:#2563eb;">
                        {{ strtoupper(substr($karyawan->nama_lengkap, 0, 1)) }}
                    </div>
                @endif
                <h6 class="fw-bold mb-1">{{ $karyawan->nama_lengkap }}</h6>
                <p class="text-muted mb-2" style="font-size:0.875rem;">{{ $karyawan->jabatan?->nama_jabatan ?? '-' }}</p>
                <span class="badge bg-{{ ['aktif'=>'success','nonaktif'=>'secondary','resign'=>'warning','phk'=>'danger'][$karyawan->status_aktif] ?? 'secondary' }} me-1">{{ ucfirst($karyawan->status_aktif) }}</span>
                <span class="badge bg-info">{{ ucfirst($karyawan->status_karyawan) }}</span>
                <hr>
                <div class="row text-center">
                    <div class="col-4">
                        <div class="fw-bold text-primary">{{ $karyawan->absensi->count() }}</div>
                        <small class="text-muted">Absensi</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning">{{ $karyawan->cuti->count() }}</div>
                        <small class="text-muted">Cuti</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-success">{{ $karyawan->payroll->count() }}</div>
                        <small class="text-muted">Payroll</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h6 class="mb-0 fw-semibold">Informasi Kepegawaian</h6></div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted">NIP</td><td class="fw-semibold">{{ $karyawan->nip }}</td></tr>
                    <tr><td class="text-muted">Departemen</td><td>{{ $karyawan->departemen?->nama_departemen ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Jabatan</td><td>{{ $karyawan->jabatan?->nama_jabatan ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Tgl. Masuk</td><td>{{ $karyawan->tanggal_masuk->format('d M Y') }}</td></tr>
                    <tr><td class="text-muted">Masa Kerja</td><td>{{ $karyawan->masa_kerja }}</td></tr>
                    <tr><td class="text-muted">Gaji Pokok</td><td class="fw-bold text-success">Rp {{ number_format($karyawan->gaji_pokok, 0, ',', '.') }}</td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="fa-solid fa-user me-2 text-primary"></i>Data Pribadi</h6></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <small class="text-muted">NIK</small>
                        <div>{{ $karyawan->nik ?? '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Jenis Kelamin</small>
                        <div>{{ $karyawan->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Tempat, Tgl Lahir</small>
                        <div>{{ $karyawan->tempat_lahir ?? '-' }}, {{ $karyawan->tanggal_lahir?->format('d M Y') ?? '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Umur</small>
                        <div>{{ $karyawan->umur }} tahun</div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">No. Telepon</small>
                        <div>{{ $karyawan->no_telepon ?? '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Email</small>
                        <div>{{ $karyawan->email ?? '-' }}</div>
                    </div>
                    <div class="col-12">
                        <small class="text-muted">Alamat</small>
                        <div>{{ $karyawan->alamat ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Absensi Bulan Ini -->
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold"><i class="fa-solid fa-fingerprint me-2 text-success"></i>Absensi Bulan Ini</h6>
                <a href="{{ route('absensi.index', ['karyawan_id' => $karyawan->id]) }}" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Tanggal</th><th>Masuk</th><th>Keluar</th><th>Jam Kerja</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($karyawan->absensi->take(7) as $a)
                        <tr>
                            <td style="font-size:0.82rem;">{{ $a->tanggal->format('d M Y') }}</td>
                            <td style="font-size:0.82rem;">{{ $a->jam_masuk ?? '-' }}</td>
                            <td style="font-size:0.82rem;">{{ $a->jam_keluar ?? '-' }}</td>
                            <td style="font-size:0.82rem;">{{ $a->jam_kerja > 0 ? $a->jam_kerja . ' jam' : '-' }}</td>
                            <td>{!! $a->status_label !!}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-2">Tidak ada data absensi</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Riwayat Cuti -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold"><i class="fa-solid fa-calendar-xmark me-2 text-danger"></i>Riwayat Cuti</h6>
                <a href="{{ route('cuti.index', ['karyawan_id' => $karyawan->id]) }}" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>No. Cuti</th><th>Jenis</th><th>Periode</th><th>Hari</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($karyawan->cuti->take(5) as $c)
                        <tr>
                            <td><code style="font-size:0.78rem;">{{ $c->no_cuti }}</code></td>
                            <td style="font-size:0.82rem;">{{ $c->jenisCuti->nama_cuti }}</td>
                            <td style="font-size:0.82rem;">{{ $c->tanggal_mulai->format('d M') }} - {{ $c->tanggal_selesai->format('d M Y') }}</td>
                            <td style="font-size:0.82rem;">{{ $c->jumlah_hari }} hari</td>
                            <td>{!! $c->status_badge !!}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-2">Tidak ada riwayat cuti</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
