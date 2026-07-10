@extends('layouts.app')
@section('title', 'Slip Gaji')
@section('page-title', 'Slip Gaji')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Slip Gaji - {{ $payroll->no_slip }}</h5>
        <small class="text-muted">{{ $payroll->nama_bulan }} {{ $payroll->tahun }}</small>
    </div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-print me-1"></i>Cetak</button>
        <a href="{{ route('payroll.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card" id="slipGaji">
            <div class="card-body p-4">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                    <div>
                        <div class="fw-bold fs-5 text-primary">SLIP GAJI KARYAWAN</div>
                        <div class="text-muted">{{ $payroll->nama_bulan }} {{ $payroll->tahun }}</div>
                    </div>
                    <div class="text-end">
                        <div class="fw-semibold">{{ $payroll->no_slip }}</div>
                        {!! $payroll->status_badge !!}
                    </div>
                </div>

                <!-- Karyawan Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless mb-0">
                            <tr><td class="text-muted" width="120">Nama</td><td class="fw-semibold">: {{ $payroll->karyawan->nama_lengkap }}</td></tr>
                            <tr><td class="text-muted">NIP</td><td>: {{ $payroll->karyawan->nip }}</td></tr>
                            <tr><td class="text-muted">Jabatan</td><td>: {{ $payroll->karyawan->jabatan?->nama_jabatan ?? '-' }}</td></tr>
                            <tr><td class="text-muted">Departemen</td><td>: {{ $payroll->karyawan->departemen?->nama_departemen ?? '-' }}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless mb-0">
                            <tr><td class="text-muted" width="120">Bank</td><td>: {{ $payroll->karyawan->nama_bank ?? '-' }}</td></tr>
                            <tr><td class="text-muted">No. Rekening</td><td>: {{ $payroll->karyawan->no_rekening ?? '-' }}</td></tr>
                            <tr><td class="text-muted">Periode</td><td>: {{ $payroll->nama_bulan }} {{ $payroll->tahun }}</td></tr>
                            <tr><td class="text-muted">No. Slip</td><td>: {{ $payroll->no_slip }}</td></tr>
                        </table>
                    </div>
                </div>

                <!-- Kehadiran Breakdown -->
                <div class="mb-4 p-3 rounded" style="background:#f0f9ff;border:1px solid #bae6fd;">
                    <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-calendar-check me-2"></i>Rincian Kehadiran</h6>
                    <div class="row text-center g-3">
                        <div class="col-3">
                            <div class="text-muted small">Hari Kerja</div>
                            <div class="fw-bold fs-5">{{ $payroll->hari_kerja }}</div>
                        </div>
                        <div class="col-3">
                            <div class="text-muted small">Hadir Efektif</div>
                            <div class="fw-bold fs-5 text-success">{{ $payroll->hari_hadir_efektif ?? $payroll->hari_hadir }}</div>
                            @if(($payroll->hari_cuti_dihitung_hadir ?? 0) > 0)
                            <div style="font-size:0.68rem;" class="text-muted">
                                Fisik: {{ $payroll->hari_hadir }} + Cuti: {{ $payroll->hari_cuti_dihitung_hadir }}
                            </div>
                            @endif
                        </div>
                        <div class="col-3">
                            <div class="text-muted small">Alpha</div>
                            <div class="fw-bold fs-5 text-danger">{{ $payroll->hari_alpha }}</div>
                        </div>
                        <div class="col-3">
                            <div class="text-muted small">Izin/Cuti</div>
                            <div class="fw-bold fs-5 text-warning">{{ $payroll->hari_izin }}</div>
                        </div>
                    </div>
                    @if($payroll->jumlah_terlambat > 0)
                    <hr class="my-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">Terlambat</span>
                        <span class="badge bg-warning">{{ $payroll->jumlah_terlambat }}x ({{ $payroll->total_menit_terlambat }} menit)</span>
                    </div>
                    @endif
                </div>

                <!-- Komponen Gaji -->
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded">
                            <h6 class="fw-bold text-success mb-3"><i class="fa-solid fa-plus me-2"></i>PENGHASILAN</h6>
                            <table class="table table-sm table-borderless mb-0">
                                <tr><td>Gaji Pokok</td><td class="text-end fw-semibold">Rp {{ number_format($payroll->gaji_pokok, 0, ',', '.') }}</td></tr>
                                <tr><td>Tunjangan Pendidikan</td><td class="text-end">Rp {{ number_format($payroll->tunjangan_pendidikan ?? 0, 0, ',', '.') }}</td></tr>
                                @if($payroll->tunjangan_kehadiran > 0)
                                <tr><td>Tunjangan Kehadiran</td><td class="text-end">Rp {{ number_format($payroll->tunjangan_kehadiran, 0, ',', '.') }}</td></tr>
                                @endif
                                @if(($payroll->tunjangan_jabatan_struktural ?? 0) > 0)
                                <tr><td>Tunjangan Jabatan Struktural</td><td class="text-end">Rp {{ number_format($payroll->tunjangan_jabatan_struktural, 0, ',', '.') }}</td></tr>
                                @endif
                                <tr><td>Tunjangan Jabatan Fungsional</td><td class="text-end">Rp {{ number_format($payroll->tunjangan_jabatan_fungsional ?? 0, 0, ',', '.') }}</td></tr>
                                @if($payroll->bpjs_tk_jht_perusahaan + $payroll->bpjs_tk_jp_perusahaan + $payroll->bpjs_tk_jkk_perusahaan + $payroll->bpjs_tk_jkm_perusahaan > 0)
                                <tr><td>BPJS TK <em>(Ditanggung Yayasan)</em><sup>*)</sup></td><td class="text-end">Rp {{ number_format($payroll->bpjs_tk_jht_perusahaan + $payroll->bpjs_tk_jp_perusahaan + $payroll->bpjs_tk_jkk_perusahaan + $payroll->bpjs_tk_jkm_perusahaan, 0, ',', '.') }}</td></tr>
                                @endif
                                @if($payroll->bpjs_kesehatan_perusahaan > 0)
                                <tr><td>BPJS Kesehatan <em>(Ditanggung Yayasan)</em><sup>*)</sup></td><td class="text-end">Rp {{ number_format($payroll->bpjs_kesehatan_perusahaan, 0, ',', '.') }}</td></tr>
                                @endif
                                @if($payroll->tunjangan_transport > 0)
                                <tr><td>Tunjangan Transport</td><td class="text-end">Rp {{ number_format($payroll->tunjangan_transport, 0, ',', '.') }}</td></tr>
                                @endif
                                @if($payroll->tunjangan_makan > 0)
                                <tr><td>Tunjangan Makan</td><td class="text-end">Rp {{ number_format($payroll->tunjangan_makan, 0, ',', '.') }}</td></tr>
                                @endif
                                @if($payroll->upah_lembur > 0)
                                <tr><td>Lembur</td><td class="text-end">Rp {{ number_format($payroll->upah_lembur, 0, ',', '.') }}</td></tr>
                                @endif
                                @if($payroll->bonus > 0)
                                <tr><td>Tunjangan Lainnya</td><td class="text-end">Rp {{ number_format($payroll->bonus, 0, ',', '.') }}</td></tr>
                                @endif
                                <tr class="border-top border-dark"><td class="fw-bold">Total Penerimaan</td><td class="text-end fw-bold">Rp {{ number_format($payroll->total_pendapatan, 0, ',', '.') }}</td></tr>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded">
                            <h6 class="fw-bold text-danger mb-3"><i class="fa-solid fa-minus me-2"></i>POTONGAN</h6>
                            @php
                                $bpjsTkYayasan  = ($payroll->bpjs_tk_jht_perusahaan  ?? 0)
                                                + ($payroll->bpjs_tk_jp_perusahaan   ?? 0)
                                                + ($payroll->bpjs_tk_jkk_perusahaan  ?? 0)
                                                + ($payroll->bpjs_tk_jkm_perusahaan  ?? 0);
                                $bpjsKesYayasan = ($payroll->bpjs_kesehatan_perusahaan ?? 0);
                                $bpjsTkPribadi  = ($payroll->bpjs_tk_jht_karyawan     ?? 0);
                                $bpjsKesPribadi = ($payroll->bpjs_kesehatan_karyawan   ?? 0);
                                $potonganLain   = ($payroll->potongan_alpha     ?? 0)
                                                + ($payroll->potongan_terlambat ?? 0)
                                                + ($payroll->potongan_cuti      ?? 0)
                                                + ($payroll->potongan_pinjaman  ?? 0)
                                                + ($payroll->potongan_lainnya   ?? 0);
                                // Total Potongan = BPJS Yayasan + BPJS Pribadi + Potongan lain (PPh21 manual, tidak masuk otomatis)
                                $totalPotonganSlip = $bpjsTkYayasan + $bpjsKesYayasan
                                                   + $bpjsTkPribadi + $bpjsKesPribadi
                                                   + $potonganLain;
                            @endphp
                            <table class="table table-sm table-borderless mb-0">
                                @if($bpjsTkYayasan > 0)
                                <tr><td>BPJS TK <em>(Ditanggung Yayasan)</em></td><td class="text-end">Rp {{ number_format($bpjsTkYayasan, 0, ',', '.') }}</td></tr>
                                @endif
                                @if($bpjsKesYayasan > 0)
                                <tr><td>BPJS Kesehatan <em>(Ditanggung Yayasan)</em></td><td class="text-end">Rp {{ number_format($bpjsKesYayasan, 0, ',', '.') }}</td></tr>
                                @endif
                                <tr><td>BPJS TK <em>(Ditanggung Pribadi)</em></td><td class="text-end">Rp {{ number_format($bpjsTkPribadi, 0, ',', '.') }}</td></tr>
                                <tr><td>BPJS Kesehatan <em>(Ditanggung Pribadi)</em></td><td class="text-end">Rp {{ number_format($bpjsKesPribadi, 0, ',', '.') }}</td></tr>
                                @if($potonganLain > 0)
                                <tr><td>Potongan <small class="text-muted">(Telat, Alfa, Cuti, dll)</small></td><td class="text-end">Rp {{ number_format($potonganLain, 0, ',', '.') }}</td></tr>
                                @endif
                                <tr class="border-top border-dark"><td class="fw-bold">Total Potongan</td><td class="text-end fw-bold text-danger">Rp {{ number_format($totalPotonganSlip, 0, ',', '.') }}</td></tr>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Total Gaji Diterima (THP) -->
                @php
                    // THP = Total Penghasilan - Total Potongan (BPJS Yayasan ada di kedua sisi → cancel out)
                    $thp = $payroll->total_pendapatan - $totalPotonganSlip;
                @endphp
                <div class="mt-4 p-4 rounded text-center" style="background:linear-gradient(135deg,#2563eb,#7c3aed);">
                    <div class="text-white opacity-75 mb-1">TOTAL GAJI DITERIMA (THP)</div>
                    <div class="text-white opacity-75 mb-2" style="font-size:0.9rem;">
                        Rp {{ number_format($payroll->total_pendapatan, 0, ',', '.') }} &minus; Rp {{ number_format($totalPotonganSlip, 0, ',', '.') }}
                    </div>
                    <div class="fw-bold text-white" style="font-size:1.8rem;">Rp {{ number_format($thp, 0, ',', '.') }}</div>
                    @if($payroll->tanggal_bayar)
                    <div class="text-white opacity-75 mt-1" style="font-size:0.85rem;">Dibayarkan: {{ $payroll->tanggal_bayar->format('d M Y') }}</div>
                    @endif
                </div>

                @if(auth()->user()->isAdminOrHrd())
                <div class="d-flex gap-2 mt-4">
                    @if($payroll->status === 'draft')
                    <form action="{{ route('payroll.approve', $payroll) }}" method="POST" class="flex-fill">
                        @csrf <button class="btn btn-success w-100"><i class="fa-solid fa-check me-1"></i>Setujui</button>
                    </form>
                    @elseif($payroll->status === 'disetujui')
                    <form action="{{ route('payroll.bayar', $payroll) }}" method="POST" class="flex-fill">
                        @csrf <button class="btn btn-primary w-100"><i class="fa-solid fa-money-bill me-1"></i>Tandai Dibayar</button>
                    </form>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    #sidebar, .topbar, .btn, .card-footer, form { display: none !important; }
    #main-content { margin-left: 0 !important; }
    .content-area { padding: 0 !important; }
    #slipGaji { box-shadow: none !important; border: none !important; }
}
</style>
@endsection
