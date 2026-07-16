@extends('layouts.app')
@section('title', 'Payroll')
@section('page-title', 'Manajemen Payroll')

@section('content')
@php 
    $periodeDate = Carbon\Carbon::parse($periode . '-16');
    $periodeMulai = $periodeDate->format('d F Y');
    $periodeSelesai = $periodeDate->copy()->addMonth()->subDay()->format('d F Y');
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Payroll</h5>
        <small class="text-muted">Periode: <strong>{{ $periodeMulai }} - {{ $periodeSelesai }}</strong></small>
    </div>
    @if(auth()->user()->isAdminOrHrd())
    <div class="d-flex gap-2">
        <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#generateModal">
            <i class="fa-solid fa-gears me-1"></i> Generate Payroll
        </button>
        <form action="{{ route('payroll.bulk-approve') }}" method="POST">
            @csrf
            <input type="hidden" name="periode" value="{{ $periode }}">
            <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Setujui semua payroll periode ini?')">
                <i class="fa-solid fa-check-double me-1"></i>Setujui Semua
            </button>
        </form>
    </div>
    @endif
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card text-center py-3">
            <div class="fw-bold fs-4 text-primary">{{ $payroll->total() }}</div>
            <small class="text-muted">Total Karyawan</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center py-3">
            <div class="fw-bold fs-5 text-success">Rp {{ number_format($summary['total_gaji'], 0, ',', '.') }}</div>
            <small class="text-muted">Total Pengeluaran Gaji</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center py-3">
            <div class="fw-bold fs-4 text-warning">{{ $summary['sudah_bayar'] }} / {{ $summary['total_karyawan'] }}</div>
            <small class="text-muted">Sudah Dibayar</small>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted">Periode Cut-Off</label>
                <input type="month" name="periode" class="form-control form-control-sm" value="{{ $periode }}">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(['draft','diproses','disetujui','dibayar'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter me-1"></i>Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>No. Slip</th>
                    <th>Karyawan</th>
                    <th>Gaji Pokok</th>
                    <th>Tunjangan</th>
                    <th>Potongan</th>
                    <th class="text-success">Gaji Bersih</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payroll as $p)
                <tr>
                    <td><code style="font-size:0.8rem;">{{ $p->no_slip }}</code></td>
                    <td>
                        @if($p->karyawan)
                            <div class="fw-semibold" style="font-size:0.85rem;">{{ $p->karyawan->nama_lengkap }}</div>
                            <small class="text-muted">{{ $p->karyawan->departemen?->nama_departemen }}</small>
                        @else
                            <div class="fw-semibold text-danger" style="font-size:0.85rem;">Karyawan tidak ditemukan</div>
                            <small class="text-muted">ID: {{ $p->karyawan_id }}</small>
                        @endif
                    </td>
                    <td style="font-size:0.85rem;">Rp {{ number_format($p->gaji_pokok, 0, ',', '.') }}</td>
                    <td style="font-size:0.85rem;">Rp {{ number_format($p->tunjangan_transport + $p->tunjangan_makan + ($p->tunjangan_jabatan_struktural ?? 0) + ($p->tunjangan_jabatan_fungsional ?? 0) + $p->tunjangan_lainnya, 0, ',', '.') }}</td>
                    <td style="font-size:0.85rem;" class="text-danger">-Rp {{ number_format($p->total_potongan, 0, ',', '.') }}</td>
                    <td class="fw-bold text-success">Rp {{ number_format($p->gaji_bersih, 0, ',', '.') }}</td>
                    <td>{!! $p->status_badge !!}</td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('payroll.show', $p) }}" class="btn btn-outline-info"><i class="fa-solid fa-eye"></i></a>
                            @if(auth()->user()->isAdminOrHrd())
                                @if($p->status !== 'dibayar')
                                <a href="{{ route('payroll.edit', $p) }}" class="btn btn-outline-warning" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                @endif
                                @if($p->status === 'draft')
                                    <form action="{{ route('payroll.approve', $p) }}" method="POST">
                                        @csrf <button class="btn btn-outline-success" title="Setujui"><i class="fa-solid fa-check"></i></button>
                                    </form>
                                @elseif($p->status === 'disetujui')
                                    <form action="{{ route('payroll.bayar', $p) }}" method="POST">
                                        @csrf <button class="btn btn-outline-primary" title="Tandai Dibayar"><i class="fa-solid fa-money-bill"></i></button>
                                    </form>
                                @endif
                                @if($p->status !== 'dibayar')
                                <form action="{{ route('payroll.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                                @endif
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-5 text-muted">
                    <i class="fa-solid fa-money-bill-wave fa-3x mb-3 d-block opacity-25"></i>
                    Belum ada data payroll untuk periode ini
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payroll->hasPages())
    <div class="card-footer">{{ $payroll->links() }}</div>
    @endif
</div>

<!-- Generate Modal -->
<div class="modal fade" id="generateModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('payroll.preview') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h6 class="modal-title fw-bold"><i class="fa-solid fa-gears me-2"></i>Generate Payroll</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <p class="text-muted mb-3">Sistem akan menghitung gaji otomatis berdasarkan data absensi REALTIME karyawan.</p>
                    <div class="alert alert-info mb-3">
                        <i class="fa-solid fa-info-circle me-2"></i>
                        <strong>Perhitungan Berdasarkan:</strong><br>
                        <small>
                        • Data Absensi (Hadir, Terlambat, Alpha, Izin, Sakit)<br>
                        • Lembur yang sudah disetujui<br>
                        • Cuti/Izin yang sudah disetujui<br>
                        • Tunjangan Kehadiran dihitung per kehadiran (bukan tetap)
                        </small>
                    </div>
                    <div class="alert alert-success mb-3">
                        <i class="fa-solid fa-check-circle me-2"></i>
                        <strong>Periode Cut-Off:</strong> 16 tanggal bulan ini s/d 15 tanggal bulan selanjutnya
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info"><i class="fa-solid fa-eye me-1"></i>Preview Data Absensi</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
