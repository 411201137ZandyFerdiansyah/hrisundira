@extends('layouts.app')
@section('title', 'Rekap Absensi')
@section('page-title', 'Rekap Absensi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Rekap Absensi</h5>
    <a href="{{ route('absensi.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
</div>

<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="form-control form-control-sm" value="{{ $tanggalMulai->format('Y-m-d') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-control form-control-sm" value="{{ $tanggalSelesai->format('Y-m-d') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter me-1"></i>Tampilkan</button>
            </div>
            <div class="col-md-2">
                <a href="{{ request()->url() }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-refresh me-1"></i>Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h6 class="mb-0 fw-semibold">Rekap Absensi</h6>
        <small class="text-muted">{{ $tanggalMulai->format('d F Y') }} - {{ $tanggalSelesai->format('d F Y') }}</small>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-bordered mb-0">
            <thead>
                <tr class="text-center">
                    <th class="text-start">Karyawan</th>
                    <th class="text-start">Departemen</th>
                    <th style="background:#dcfce7;">Hadir</th>
                    <th style="background:#fef9c3;">Terlambat</th>
                    <th style="background:#fee2e2;">Alpha</th>
                    <th style="background:#e0f2fe;">Izin</th>
                    <th style="background:#f0fdf4;">Sakit</th>
                    <th style="background:#ede9fe;">Cuti</th>
                    <th>Jam Kerja</th>
                </tr>
            </thead>
            <tbody>
                @forelse($karyawan as $k)
                @php
                    $abs = $k->absensi;
                    $hadir = $abs->whereIn('status', ['hadir'])->count();
                    $terlambat = $abs->where('status','terlambat')->count();
                    $alpha = $abs->where('status','alpha')->count();
                    $izin = $abs->where('status','izin')->count();
                    $sakit = $abs->where('status','sakit')->count();
                    $cuti = $abs->where('status','cuti')->count();
                    $jamKerja = $abs->sum('jam_kerja');
                @endphp
                <tr>
                    <td>
                        <div class="fw-semibold" style="font-size:0.85rem;">{{ $k->nama_lengkap }}</div>
                        <small class="text-muted">{{ $k->nip }}</small>
                    </td>
                    <td style="font-size:0.85rem;">{{ $k->departemen?->nama_departemen ?? '-' }}</td>
                    <td class="text-center fw-bold text-success">{{ $hadir + $terlambat }}</td>
                    <td class="text-center fw-bold text-warning">{{ $terlambat }}</td>
                    <td class="text-center fw-bold text-danger">{{ $alpha }}</td>
                    <td class="text-center fw-bold text-info">{{ $izin }}</td>
                    <td class="text-center fw-bold text-secondary">{{ $sakit }}</td>
                    <td class="text-center fw-bold text-primary">{{ $cuti }}</td>
                    <td class="text-center">{{ $jamKerja }} jam</td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center py-4 text-muted">Tidak ada data karyawan aktif</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
