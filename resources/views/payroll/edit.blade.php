@extends('layouts.app')
@section('title', 'Edit Payroll')
@section('page-title', 'Edit Payroll')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Edit Payroll - {{ $payroll->no_slip }}</h5>
        <small class="text-muted">{{ $payroll->karyawan->nama_lengkap }} - {{ $payroll->periode_cutoff }}</small>
    </div>
    <a href="{{ route('payroll.show', $payroll) }}" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-semibold">Edit Data Payroll</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('payroll.update', $payroll) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Karyawan Info (Read-only) -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label class="form-label text-muted small">Nama Karyawan</label>
                                <input type="text" class="form-control" value="{{ $payroll->karyawan->nama_lengkap }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label class="form-label text-muted small">NIP</label>
                                <input type="text" class="form-control" value="{{ $payroll->karyawan->nip }}" readonly>
                            </div>
                        </div>
                    </div>

                    <!-- Penghasilan -->
@php
    $kar           = $payroll->karyawan;
    $indeksKary    = (float)($kar->indeks_tunjangan_kehadiran ?? 0);
    $gajiPokokKary = (float)($kar->gaji_pokok ?? 0);
    $tjPendKary    = (float)($kar->tunjangan_pendidikan ?? 0);
    $tjJabStrKary  = (float)($kar->tunjangan_jabatan_struktural ?? 0);
    $tjJabFunKary  = (float)($kar->tunjangan_jabatan_fungsional ?? 0);
    $hariHadirVal        = (int)($payroll->hari_hadir ?? 0);
    $hariHadirEfektifVal  = (int)($payroll->hari_hadir_efektif ?? $hariHadirVal);
    $hariCutiDihitungVal  = (int)($payroll->hari_cuti_dihitung_hadir ?? 0);
    $tjKehadiranCalc = $indeksKary * $hariHadirEfektifVal;
@endphp

                    <h6 class="fw-bold text-success mb-3"><i class="fa-solid fa-plus me-2"></i>PENGHASILAN</h6>

                    @if($indeksKary <= 0)
                    <div class="alert alert-warning d-flex align-items-center mb-3">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>
                        <div><strong>Perhatian:</strong> Indeks Tunjangan Kehadiran belum diisi pada Data Karyawan. Lengkapi terlebih dahulu sebelum menyimpan payroll.</div>
                    </div>
                    @endif

                    {{-- Debug info --}}
                    <div class="alert alert-info py-2 mb-3" style="font-size:0.8rem;">
                        <i class="fa-solid fa-circle-info me-1"></i>
                        <strong>Info Perhitungan (dari Data Karyawan):</strong><br>
                        Gaji Pokok: <strong>Rp {{ number_format($gajiPokokKary, 0, ',', '.') }}</strong> &nbsp;|
                        Indeks/hr: <strong>Rp {{ number_format($indeksKary, 0, ',', '.') }}</strong> &nbsp;|
                        Hari Hadir Fisik: <strong>{{ $hariHadirVal }}</strong> &nbsp;+
                        Cuti Dihitung Hadir: <strong>{{ $hariCutiDihitungVal }}</strong> &nbsp;=
                        <strong class="text-success">Hari Hadir Efektif: {{ $hariHadirEfektifVal }}</strong> &nbsp;|&nbsp;
                        T.Kehadiran: <strong>Rp {{ number_format($tjKehadiranCalc, 0, ',', '.') }}</strong><br>
                        T.Jabatan: <strong>Rp {{ number_format($tjJabStrKary, 0, ',', '.') }}</strong> &nbsp;|
                        T.Pendidikan: <strong>Rp {{ number_format($tjPendKary, 0, ',', '.') }}</strong> &nbsp;|
                        Basis BPJS TK: <strong>Rp {{ number_format($tjKehadiranCalc + $gajiPokokKary + $tjJabStrKary + $tjPendKary, 0, ',', '.') }}</strong> &nbsp;|
                        BPJS TK (4.24%): <strong>Rp {{ number_format(round(($tjKehadiranCalc + $gajiPokokKary + $tjJabStrKary + $tjPendKary) * 0.0424), 0, ',', '.') }}</strong>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted small">Gaji Pokok <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle" style="font-size:0.65rem;">Data Karyawan</span></label>
                                <input type="number" name="gaji_pokok" id="gaji_pokok" class="form-control bg-light" value="{{ $gajiPokokKary }}" step="0.01" readonly required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted small">Tunjangan Pendidikan <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle" style="font-size:0.65rem;">Data Karyawan</span></label>
                                <input type="number" name="tunjangan_pendidikan" id="tunjangan_pendidikan" class="form-control bg-light" value="{{ $tjPendKary }}" step="0.01" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted small">Tunjangan Kehadiran <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:0.65rem;">Indeks × Hari Hadir Efektif</span></label>
                                <div class="row g-1 mb-1">
                                    <div class="col-7">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text" style="font-size:0.75rem;">Indeks/hr</span>
                                            <input type="text" id="indeks_tunjangan_kehadiran" class="form-control bg-light" value="{{ $indeksKary }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-5">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text" style="font-size:0.75rem;">Hari Efektif</span>
                                            <input type="text" id="hari_hadir_display" class="form-control bg-light" value="{{ $hariHadirEfektifVal }}" readonly title="Hadir fisik: {{ $hariHadirVal }} + Cuti dihitung hadir: {{ $hariCutiDihitungVal }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">= Rp</span>
                                    <input type="text" id="tunjangan_kehadiran_preview" class="form-control bg-light fw-semibold" value="Rp 0" readonly>
                                </div>
                                <input type="hidden" name="tunjangan_kehadiran" id="tunjangan_kehadiran" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted small">Tunjangan Jabatan Struktural <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle" style="font-size:0.65rem;">Data Karyawan</span></label>
                                <input type="number" name="tunjangan_jabatan_struktural" id="tunjangan_jabatan_struktural" class="form-control bg-light" value="{{ $tjJabStrKary }}" step="0.01" readonly>
                            </div>
                        </div>

                        <!-- BPJS Ditanggung Yayasan (masuk sebagai tunjangan) -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted small">BPJS TK <em>(Ditanggung Yayasan)</em> <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:0.65rem;">4.24% Auto</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" id="bpjs_tk_yayasan_preview" class="form-control bg-light" value="Rp 0" readonly>
                                </div>
                                <small class="text-muted">4.24% dari (T.Kehadiran + Gaji Pokok + T.Jabatan Str + T.Jabatan Fun + T.Pendidikan)</small>
                                <input type="hidden" name="bpjs_tk_jht_perusahaan" id="bpjs_tk_jht_perusahaan" value="{{ $payroll->bpjs_tk_jht_perusahaan }}">
                                <input type="hidden" name="bpjs_tk_jp_perusahaan" id="bpjs_tk_jp_perusahaan" value="{{ $payroll->bpjs_tk_jp_perusahaan }}">
                                <input type="hidden" name="bpjs_tk_jkk_perusahaan" id="bpjs_tk_jkk_perusahaan" value="{{ $payroll->bpjs_tk_jkk_perusahaan }}">
                                <input type="hidden" name="bpjs_tk_jkm_perusahaan" id="bpjs_tk_jkm_perusahaan" value="{{ $payroll->bpjs_tk_jkm_perusahaan }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted small">BPJS Kesehatan <em>(Ditanggung Yayasan)</em> <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:0.65rem;">4% Auto</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" id="bpjs_kes_yayasan_preview" class="form-control bg-light" value="Rp 0" readonly>
                                </div>
                                <small class="text-muted">4% dari (Gaji Pokok + Tunjangan Kehadiran)</small>
                                <input type="hidden" name="bpjs_kesehatan_perusahaan" id="bpjs_kesehatan_perusahaan" value="{{ $payroll->bpjs_kesehatan_perusahaan }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted small">Tunjangan Jabatan Fungsional <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle" style="font-size:0.65rem;">Data Karyawan</span></label>
                                <input type="number" name="tunjangan_jabatan_fungsional" id="tunjangan_jabatan_fungsional" class="form-control bg-light" value="{{ $tjJabFunKary }}" step="0.01" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Tunjangan Transport</label>
                                <input type="number" name="tunjangan_transport" id="tunjangan_transport" class="form-control" value="{{ $payroll->tunjangan_transport }}" step="0.01">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Tunjangan Makan</label>
                                <input type="number" name="tunjangan_makan" id="tunjangan_makan" class="form-control" value="{{ $payroll->tunjangan_makan }}" step="0.01">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted small">Lembur (Auto)</label>
                                <input type="text" class="form-control bg-light" value="Rp {{ number_format($payroll->upah_lembur, 0, ',', '.') }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Tunjangan Lainnya</label>
                                <input type="number" name="bonus" class="form-control" value="{{ $payroll->bonus }}" step="0.01">
                                <small class="text-muted">Bonus dan tunjangan lainnya</small>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Potongan -->
                    <h6 class="fw-bold text-danger mb-3"><i class="fa-solid fa-minus me-2"></i>POTONGAN</h6>
                    <div class="row g-3 mb-4">
                        <!-- PPh 21 -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">PPh 21 <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle" style="font-size:0.65rem;">Manual</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="pph21" id="pph21" class="form-control" value="{{ $payroll->pph21 ?? 0 }}" step="1" min="0">
                                </div>
                                <small class="text-muted">Isi manual jika ada potongan PPh 21</small>
                            </div>
                        </div>

                        <!-- BPJS Ditanggung Yayasan (info dengan tanda *) -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted small">BPJS TK <em>(Ditanggung Yayasan)</em> <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:0.65rem;">4.24% Auto</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" id="bpjs_tk_yayasan_potongan_preview" class="form-control bg-light" value="Rp 0" readonly>
                                </div>
                                <small class="text-muted">4.24% dari (Gaji Pokok + Tunjangan Kehadiran)</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted small">BPJS Kesehatan <em>(Ditanggung Yayasan)</em> <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:0.65rem;">4% Auto</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" id="bpjs_kes_yayasan_potongan_preview" class="form-control bg-light" value="Rp 0" readonly>
                                </div>
                                <small class="text-muted">4% dari (Gaji Pokok + Tunjangan Kehadiran)</small>
                            </div>
                        </div>

                        <!-- BPJS Ditanggung Pribadi (selalu auto) -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted small">BPJS TK <em>(Ditanggung Pribadi)</em> <span class="badge bg-warning-subtle text-warning border border-warning-subtle" style="font-size:0.65rem;">2% Auto</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" id="bpjs_tk_pribadi_preview" class="form-control bg-light" value="Rp 0" readonly>
                                </div>
                                <small class="text-muted">2% dari (Gaji Pokok + Tunjangan Kehadiran)</small>
                                <input type="hidden" name="bpjs_tk_jht_karyawan" id="bpjs_tk_jht_karyawan" value="{{ $payroll->bpjs_tk_jht_karyawan }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted small">BPJS Kesehatan <em>(Ditanggung Pribadi)</em> <span class="badge bg-warning-subtle text-warning border border-warning-subtle" style="font-size:0.65rem;">1% Auto</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" id="bpjs_kes_pribadi_preview" class="form-control bg-light" value="Rp 0" readonly>
                                </div>
                                <small class="text-muted">1% dari (Gaji Pokok + Tunjangan Kehadiran)</small>
                                <input type="hidden" name="bpjs_kesehatan_karyawan" id="bpjs_kesehatan_karyawan" value="{{ $payroll->bpjs_kesehatan_karyawan }}">
                            </div>
                        </div>

                        <!-- Lainnya -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted small">Potongan Alpha (Auto)</label>
                                <input type="text" class="form-control bg-light" value="Rp {{ number_format($payroll->potongan_alpha, 0, ',', '.') }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted small">Potongan Terlambat (Auto)</label>
                                <input type="text" class="form-control bg-light" value="Rp {{ number_format($payroll->potongan_terlambat, 0, ',', '.') }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted small">Potongan Cuti (Auto)</label>
                                <input type="text" class="form-control bg-light" value="Rp {{ number_format($payroll->potongan_cuti, 0, ',', '.') }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Potongan Pinjaman</label>
                                <input type="number" name="potongan_pinjaman" class="form-control" value="{{ $payroll->potongan_pinjaman }}" step="0.01">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Potongan Lainnya</label>
                                <input type="number" name="potongan_lainnya" class="form-control" value="{{ $payroll->potongan_lainnya }}" step="0.01">
                                <small class="text-muted">Potongan lainnya (Telat, Alfa, Izin, dll)</small>
                            </div>
                        </div>
                    </div>

                    <!-- Catatan BPJS -->
                    <div class="alert alert-light border mb-4">
                        <small class="text-muted fst-italic">
                            <sup>*)</sup> langsung disetorkan ke Pemerintah <em>setelah aktif</em>
                        </small>
                    </div>

                    <!-- Catatan -->
                    <div class="form-group mb-4">
                        <label class="form-label">Catatan</label>
                        <textarea name="catatan" class="form-control" rows="3">{{ $payroll->catatan ?? '' }}</textarea>
                    </div>

                    <!-- Summary -->
                    @php
                        $sumBpjsTkYayasan  = ($payroll->bpjs_tk_jht_perusahaan  ?? 0)
                                           + ($payroll->bpjs_tk_jp_perusahaan   ?? 0)
                                           + ($payroll->bpjs_tk_jkk_perusahaan  ?? 0)
                                           + ($payroll->bpjs_tk_jkm_perusahaan  ?? 0);
                        $sumBpjsKesYayasan = ($payroll->bpjs_kesehatan_perusahaan ?? 0);
                        $sumBpjsTkPribadi  = ($payroll->bpjs_tk_jht_karyawan     ?? 0);
                        $sumBpjsKesPribadi = ($payroll->bpjs_kesehatan_karyawan   ?? 0);
                        $sumPotonganLain   = ($payroll->potongan_alpha     ?? 0)
                                           + ($payroll->potongan_terlambat ?? 0)
                                           + ($payroll->potongan_cuti      ?? 0)
                                           + ($payroll->potongan_pinjaman  ?? 0)
                                           + ($payroll->potongan_lainnya   ?? 0);
                        // Total Potongan = PPh21 + BPJS Yayasan + BPJS Pribadi + Potongan lain
                        $sumTotalPotongan  = ($payroll->pph21 ?? 0)
                                           + $sumBpjsTkYayasan + $sumBpjsKesYayasan
                                           + $sumBpjsTkPribadi + $sumBpjsKesPribadi
                                           + $sumPotonganLain;
                        $sumTHP            = $payroll->total_pendapatan - $sumTotalPotongan;
                    @endphp
                    <div class="alert alert-light border">
                        <h6 class="fw-bold mb-3">Rincian Perhitungan (data tersimpan):</h6>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Total Penerimaan:</span>
                            <span class="fw-bold text-success">Rp {{ number_format($payroll->total_pendapatan, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1 ps-3 small text-muted">
                            <span>↳ PPh 21:</span>
                            <span class="text-danger">-Rp {{ number_format($payroll->pph21 ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1 ps-3 small text-muted">
                            <span>↳ BPJS TK Yayasan (4.24%):</span>
                            <span class="text-danger">-Rp {{ number_format($sumBpjsTkYayasan, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1 ps-3 small text-muted">
                            <span>↳ BPJS KS Yayasan (4%):</span>
                            <span class="text-danger">-Rp {{ number_format($sumBpjsKesYayasan, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1 ps-3 small text-muted">
                            <span>↳ BPJS TK Pribadi (2%):</span>
                            <span class="text-danger">-Rp {{ number_format($sumBpjsTkPribadi, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1 ps-3 small text-muted">
                            <span>↳ BPJS KS Pribadi (1%):</span>
                            <span class="text-danger">-Rp {{ number_format($sumBpjsKesPribadi, 0, ',', '.') }}</span>
                        </div>
                        @if($sumPotonganLain > 0)
                        <div class="d-flex justify-content-between mb-1 ps-3 small text-muted">
                            <span>↳ Potongan lain:</span>
                            <span class="text-danger">-Rp {{ number_format($sumPotonganLain, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-bold">Total Potongan:</span>
                            <span class="fw-bold text-danger">Rp {{ number_format($sumTotalPotongan, 0, ',', '.') }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold">THP = Penerimaan &minus; Total Potongan:</span>
                            <span class="fw-bold text-success fs-5">Rp {{ number_format($sumTHP, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="fa-solid fa-save me-1"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('payroll.show', $payroll) }}" class="btn btn-outline-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Nilai murni dari PHP (integer/float, bukan string format lokal)
var hariHadir         = {{ (int)$payroll->hari_hadir }};
var hariHadirEfektif  = {{ (int)($payroll->hari_hadir_efektif ?? $payroll->hari_hadir ?? 0) }};
var hariCutiDihitung  = {{ (int)($payroll->hari_cuti_dihitung_hadir ?? 0) }};
var indeksKary = {{ (float)($payroll->karyawan->indeks_tunjangan_kehadiran ?? 0) }};
var gajiPokokKary = {{ (float)($payroll->karyawan->gaji_pokok ?? 0) }};
var tjPendKary    = {{ (float)($payroll->karyawan->tunjangan_pendidikan ?? 0) }};
var tjJabStrKary  = {{ (float)($payroll->karyawan->tunjangan_jabatan_struktural ?? 0) }};
var tjJabFunKary  = {{ (float)($payroll->karyawan->tunjangan_jabatan_fungsional ?? 0) }};

function fmt(angka) {
    return 'Rp ' + Math.round(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function hitungBPJS() {
    // Semua nilai dari PHP variables (bukan dari DOM input yang bisa format lokal)
    console.log('=== hitungBPJS ===');
    console.log('gajiPokokKary:', gajiPokokKary, 'indeksKary:', indeksKary, 'hariHadir:', hariHadir, 'hariHadirEfektif:', hariHadirEfektif, 'cutiDihitung:', hariCutiDihitung);
    console.log('tjJabStrKary:', tjJabStrKary, 'tjPendKary:', tjPendKary);
    var gajiPokok      = gajiPokokKary;
    var tjJabatanStr   = tjJabStrKary;
    var tjJabatanFun   = tjJabFunKary;
    var tjPendidikan   = tjPendKary;

    // Tunjangan Kehadiran = indeks × Hari Hadir Efektif (hadir fisik + cuti dihitung hadir)
    var tunjanganKehadiran = indeksKary * hariHadirEfektif;
    document.getElementById('tunjangan_kehadiran_preview').value = Math.round(tunjanganKehadiran).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    document.getElementById('tunjangan_kehadiran').value = tunjanganKehadiran;

    // Basis BPJS TK = Tunjangan Kehadiran + Gaji Pokok + T.Jabatan Str + T.Jabatan Fun + T.Pendidikan
    // Basis BPJS KS = Gaji Pokok + Tunjangan Kehadiran
    var bpjsTkBasis  = tunjanganKehadiran + gajiPokok + tjJabatanStr + tjJabatanFun + tjPendidikan;
    var bpjsKesBasis = gajiPokok + tunjanganKehadiran;

    // ── BPJS TK Yayasan: 4.24% dari basis TK ────────────────────────────────
    // JHT 3.7% + JKK 0.24% + JKM 0.3% = 4.24%  (JP tidak termasuk dalam 4.24%)
    var bpjsTkJht     = Math.round(bpjsTkBasis * 0.037);   // JHT 3.7%
    var bpjsTkJp      = 0;                                  // JP  0% (tidak masuk 4.24%)
    var bpjsTkJkk     = Math.round(bpjsTkBasis * 0.0024);  // JKK 0.24%
    var bpjsTkJkm     = Math.round(bpjsTkBasis * 0.003);   // JKM 0.3%
    var bpjsTkYayasan = bpjsTkJht + bpjsTkJp + bpjsTkJkk + bpjsTkJkm; // Total 4.24%

    // ── BPJS KS Yayasan: 4% dari basis KS ───────────────────────────────────
    var bpjsKesYayasan = Math.round(bpjsKesBasis * 0.04);

    // Penghasilan preview
    document.getElementById('bpjs_tk_yayasan_preview').value          = fmt(bpjsTkYayasan);
    document.getElementById('bpjs_kes_yayasan_preview').value         = fmt(bpjsKesYayasan);
    // Potongan preview
    document.getElementById('bpjs_tk_yayasan_potongan_preview').value  = fmt(bpjsTkYayasan);
    document.getElementById('bpjs_kes_yayasan_potongan_preview').value = fmt(bpjsKesYayasan);
    // Hidden inputs
    document.getElementById('bpjs_kesehatan_perusahaan').value = bpjsKesYayasan;
    document.getElementById('bpjs_tk_jht_perusahaan').value    = bpjsTkJht;
    document.getElementById('bpjs_tk_jp_perusahaan').value     = bpjsTkJp;
    document.getElementById('bpjs_tk_jkk_perusahaan').value    = bpjsTkJkk;
    document.getElementById('bpjs_tk_jkm_perusahaan').value    = bpjsTkJkm;

    // ── BPJS Pribadi: TK 2% dari basis TK, KS 1% dari basis KS ─────────────
    var bpjsTkPribadi  = Math.round(bpjsTkBasis * 0.02);
    var bpjsKesPribadi = Math.round(bpjsKesBasis * 0.01);

    document.getElementById('bpjs_tk_pribadi_preview').value  = fmt(bpjsTkPribadi);
    document.getElementById('bpjs_kes_pribadi_preview').value = fmt(bpjsKesPribadi);
    document.getElementById('bpjs_tk_jht_karyawan').value     = bpjsTkPribadi;
    document.getElementById('bpjs_kesehatan_karyawan').value  = bpjsKesPribadi;
}

document.addEventListener('DOMContentLoaded', function() {
    hitungBPJS();
    ['gaji_pokok','tunjangan_jabatan_struktural','tunjangan_jabatan_fungsional','tunjangan_pendidikan','indeks_tunjangan_kehadiran']
        .forEach(function(id) {
            var el = document.getElementById(id);
            if (el) el.addEventListener('input', hitungBPJS);
        });
});
</script>
@endsection
