@extends('layouts.app')
@section('title', 'Preview Payroll')
@section('page-title', 'Preview Payroll')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Preview Payroll</h5>
        <small class="text-muted">Periode: {{ $tanggalMulai->format('d/m/Y') }} - {{ $tanggalSelesai->format('d/m/Y') }}</small>
    </div>
    <a href="{{ route('payroll.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="alert alert-info">
    <i class="fa-solid fa-info-circle me-2"></i>
    <strong>Data Absensi REALTIME:</strong> Berikut adalah ringkasan kehadiran karyawan berdasarkan data absensi yang ada di sistem.
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        <th>Departemen</th>
                        <th class="text-center">Hari Kerja</th>
                        <th class="text-center">Hadir</th>
                        <th class="text-center">Alpha</th>
                        <th class="text-center">Izin</th>
                        <th class="text-center">Terlambat</th>
                        <th class="text-center">Tunj. Kehadiran</th>
                        <th class="text-center">Jam Lembur</th>
                        <th class="text-center">Gaji Bersih</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($previewData as $data)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $data['karyawan']->nama_lengkap }}</div>
                                <small class="text-muted">{{ $data['karyawan']->nip }}</small>
                            </td>
                            <td>{{ $data['karyawan']->departemen->nama_departemen ?? '-' }}</td>
                            <td class="text-center">{{ $data['hari_kerja'] }}</td>
                            <td class="text-center">
                                <span class="badge bg-success" title="Fisik: {{ $data['hari_hadir'] }} + Cuti: {{ $data['hari_cuti_dihitung_hadir'] ?? 0 }}">
                                    {{ $data['hari_hadir_efektif'] ?? $data['hari_hadir'] }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-danger">{{ $data['hari_alpha'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-warning">{{ $data['hari_izin'] }}</span>
                            </td>
                            <td class="text-center">
                                @if($data['jumlah_terlambat'] > 0)
                                <span class="badge bg-warning-subtle text-warning">{{ $data['jumlah_terlambat'] }}x</span>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <small class="text-muted">Rp {{ number_format($data['tunjangan_kehadiran'], 0, ',', '.') }}</small>
                            </td>
                            <td class="text-center">{{ number_format($data['jam_lembur'], 1) }} jam</td>
                            <td class="text-center fw-bold text-success">Rp {{ number_format($data['gaji_bersih'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                Belum ada data karyawan aktif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        <form action="{{ route('payroll.generate') }}" method="POST">
            @csrf
            <input type="hidden" name="tanggal_mulai" value="{{ $tanggalMulai->format('Y-m-d') }}">
            <input type="hidden" name="tanggal_selesai" value="{{ $tanggalSelesai->format('Y-m-d') }}">
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-gears me-1"></i> Generate Payroll
            </button>
        </form>
    </div>
</div>
@endsection
