<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Karyawan;
use App\Models\Absensi;
use App\Models\Lembur;
use App\Models\Cuti;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->periode ?? $this->getCurrentPeriode();
        $user = Auth::user();

        $query = Payroll::with(['karyawan.departemen', 'karyawan.jabatan']);

        if (!$user->isAdminOrHrd() && $user->karyawan) {
            $query->where('karyawan_id', $user->karyawan->id);
        }

        $query->where('periode_cutoff', $periode);
        if ($request->status) $query->where('status', $request->status);

        $payroll = $query->paginate(15)->withQueryString();

        $summary = [
            'total_gaji' => Payroll::where('periode_cutoff', $periode)->sum('gaji_bersih'),
            'total_karyawan' => Payroll::where('periode_cutoff', $periode)->count(),
            'sudah_bayar' => Payroll::where('periode_cutoff', $periode)->where('status', 'dibayar')->count(),
        ];

        return view('payroll.index', compact('payroll', 'periode', 'summary'));
    }

    /**
     * Helper function untuk mendapatkan periode 16 Juni - 15 Juli
     */
    private function getPeriodeDates($tahun = null)
    {
        $tahun = $tahun ?? now()->year;
        
        // Periode: 16 Juni - 15 Juli
        $tanggalMulai = Carbon::create($tahun, 6, 16);
        $tanggalSelesai = Carbon::create($tahun, 7, 15);
        
        // Jika sebelum 16 Juni, gunakan tahun sebelumnya
        if (now() < $tanggalMulai) {
            $tanggalMulai = Carbon::create($tahun - 1, 6, 16);
            $tanggalSelesai = Carbon::create($tahun - 1, 7, 15);
        }
        
        return [
            'mulai' => $tanggalMulai,
            'selesai' => $tanggalSelesai,
            'tahun' => $tanggalMulai->year,
            'periode' => $tanggalMulai->format('Y-m'),
        ];
    }

    private function getCurrentPeriode()
    {
        $periode = $this->getPeriodeDates();
        return $periode['periode'];
    }

    private function getPeriodeRange($periode)
    {
        $periodeDates = $this->getPeriodeDates(substr($periode, 0, 4));
        return [
            'mulai' => $periodeDates['mulai']->format('d F Y'),
            'selesai' => $periodeDates['selesai']->format('d F Y'),
        ];
    }

    /**
     * Shared calculation logic for a single karyawan within a date range
     * Returns all payroll components based on REALTIME attendance, lembur, and cuti data
     */
    private function calculateForKaryawan(Karyawan $karyawan, Carbon $tanggalMulai, Carbon $tanggalSelesai): array
    {
        // Get absensi for the period
        $absensi = Absensi::where('karyawan_id', $karyawan->id)
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])
            ->get();

        // Get approved lembur for the period (no check-in/out required)
        $lemburCompleted = Lembur::where('karyawan_id', $karyawan->id)
            ->where('status', 'disetujui')
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])
            ->get();

        // Get approved cuti for the period (with jenisCuti relation for dihitung_hadir flag)
        $cutiApproved = Cuti::with('jenisCuti')
            ->where('karyawan_id', $karyawan->id)
            ->where('status', 'disetujui')
            ->whereBetween('tanggal_mulai', [$tanggalMulai, $tanggalSelesai])
            ->get();

        // Count attendance stats
        $hariHadir       = $absensi->whereIn('status', ['hadir', 'terlambat'])->count();
        $hariAlpha       = $absensi->where('status', 'alpha')->count();
        $hariIzinAbsensi = $absensi->whereIn('status', ['izin', 'sakit'])->count();

        // Calculate total working hours (for hourly employees)
        $totalJamKerja = $absensi->whereIn('status', ['hadir', 'terlambat'])->sum('jam_kerja') ?? 0;

        // Hari terlambat yang melewati batas_terlambat → potongan_penuh=true
        // Hari ini TIDAK dihitung untuk tunjangan kehadiran (setara tidak hadir untuk tunjangan)
        $hariPotonganPenuh = $absensi->where('status', 'terlambat')->where('potongan_penuh', true)->count();

        // Pisahkan cuti berdasarkan flag dihitung_hadir:
        // dihitung_hadir = true  → tunjangan kehadiran TIDAK dipotong (dihitung sebagai hadir)
        // dihitung_hadir = false → tunjangan kehadiran DIPOTONG (tidak dihitung hadir)
        $hariCutiDihitungHadir = 0;
        $hariCutiTidakHadir    = 0;
        foreach ($cutiApproved as $cuti) {
            if ($cuti->jenisCuti && $cuti->jenisCuti->dihitung_hadir) {
                $hariCutiDihitungHadir += $cuti->jumlah_hari;
            } else {
                $hariCutiTidakHadir += $cuti->jumlah_hari;
            }
        }

        $hariIzinCuti = $cutiApproved->sum('jumlah_hari');
        $hariIzin     = $hariIzinAbsensi + $hariIzinCuti;

        // Hari efektif hadir untuk tunjangan kehadiran:
        // = hari hadir fisik + hari cuti dihitung hadir - hari potongan penuh (terlambat > batas)
        // Hari potongan penuh: hadir secara fisik tapi tunjangan kehadiran hari itu dipotong 100%
        $hariHadirEfektif = max(0, ($hariHadir + $hariCutiDihitungHadir) - $hariPotonganPenuh);

        // Apply maximum working day limits for lecturers
        if ($karyawan->tipe_dosen) {
            switch ($karyawan->tipe_dosen) {
                case 'tetap_a':
                    $hariHadirEfektif = min($hariHadirEfektif, 16);
                    break;
                case 'tetap_b':
                    $hariHadirEfektif = min($hariHadirEfektif, 12);
                    break;
                case 'homebase':
                    // No attendance requirement for homebase lecturers
                    $hariHadirEfektif = 0;
                    break;
            }
        }

        // Late arrival stats (REALTIME from absensi.menit_terlambat)
        $jumlahTerlambat      = $absensi->where('status', 'terlambat')->count();
        // Terlambat biasa (08:15–batas): kena potongan 30% indeks
        $jumlahTerlambatBiasa = $absensi->where('status', 'terlambat')->where('potongan_penuh', false)->count();
        // Terlambat penuh (>batas/10:00): sudah dikurangi dari hariHadirEfektif, tidak kena 30% lagi
        // $hariPotonganPenuh sudah dihitung di atas
        $totalMenitTerlambat  = $absensi->sum('menit_terlambat');

        // Calculate working days dynamically based on date range
        $hariKerja = $tanggalMulai->diffInDays($tanggalSelesai) + 1;
        // Subtract weekends (Saturday=6, Sunday=0)
        $weekendDays = 0;
        $current = $tanggalMulai->copy();
        while ($current <= $tanggalSelesai) {
            if ($current->dayOfWeek === 0 || $current->dayOfWeek === 6) {
                $weekendDays++;
            }
            $current->addDay();
        }
        $hariKerja -= $weekendDays;
        $hariKerja = max(1, $hariKerja); // Minimum 1 day

        // Lembur totals (from COMPLETED lembur with actual hours)
        $totalJamLembur = $lemburCompleted->sum('total_jam');
        $totalUpahLembur = $lemburCompleted->sum('total_upah');

        // Base salary components - REALTIME from Data Karyawan
        // Check if employee is hourly-based (indeks_per_jam > 0)
        $isHourly = ($karyawan->indeks_per_jam ?? 0) > 0;

        if ($isHourly) {
            // Hourly employee: Calculate based on hours worked
            $gajiPokok = $karyawan->indeks_per_jam * $totalJamKerja;
            $tunjanganKehadiran = 0; // Hourly employees don't get attendance allowance
            $tunjanganTransport = 0; // Hourly employees don't get fixed transport allowance
            $tunjanganMakan = 0; // Hourly employees don't get fixed meal allowance
            $tunjanganJabatanStr = 0;
            $tunjanganJabatanFun = 0;
        } else {
            // Regular employee: Standard calculation
            // Gaji Pokok: Full amount dari data karyawan (tidak pro-rata)
            $gajiPokok = $karyawan->gaji_pokok;

            $tunjanganTransport        = $karyawan->tunjangan_transport;
            $tunjanganMakan            = $karyawan->tunjangan_makan;
            $tunjanganJabatanStr       = $karyawan->tunjangan_jabatan_struktural ?? 0;
            $tunjanganJabatanFun       = $karyawan->tunjangan_jabatan_fungsional ?? 0;

            // Tunjangan Kehadiran: Indeks × Hari Hadir Efektif
            // Hari Hadir Efektif = hadir fisik + cuti yang dihitung hadir (cuti tahunan, sakit, melahirkan, bersama, perbaikan jam kerja)
            // Izin Lainnya (dihitung_hadir=false) TETAP memotong tunjangan kehadiran
            $indeksTunjanganKehadiran = $karyawan->indeks_tunjangan_kehadiran ?? 100000;
            $tunjanganKehadiran = $indeksTunjanganKehadiran * $hariHadirEfektif;
        }

        // Deductions
        // Alpha: (gaji pokok / hari kerja) * hari alpha
        $gajiPokokPerHari = $gajiPokok / $hariKerja;
        $potonganAlpha = $hariAlpha > 0 ? ($gajiPokokPerHari * $hariAlpha) : 0;

        // Terlambat biasa (08:15 s/d batas maks shift): potong 30% indeks tunjangan kehadiran per hari
        // Terlambat penuh (>batas maks / 10:00): sudah dipotong 100% via pengurangan hariHadirEfektif, tidak kena 30% lagi
        $potonganTerlambat = $jumlahTerlambatBiasa > 0 ? ($indeksTunjanganKehadiran * 0.30) * $jumlahTerlambatBiasa : 0;

        // Cuti with potong_gaji flag
        $potonganCuti = 0;
        foreach ($cutiApproved as $cuti) {
            if ($cuti->jenisCuti && $cuti->jenisCuti->potong_gaji) {
                $potonganCuti += ($gajiPokok / $hariKerja) * $cuti->jumlah_hari;
            }
        }

        // BPJS calculations
        // Basis BPJS TK  = Tunjangan Kehadiran + Gaji Pokok + Tunjangan Jabatan + Tunjangan Pendidikan
        // Basis BPJS KS  = Gaji Pokok + Tunjangan Kehadiran (tetap)
        $tunjanganPendidikan = $karyawan->tunjangan_pendidikan ?? 0;
        $bpjsTkBasis  = $tunjanganKehadiran + $gajiPokok + $tunjanganJabatanStr + $tunjanganJabatanFun + $tunjanganPendidikan;
        $bpjsKesBasis = $gajiPokok + $tunjanganKehadiran;

        // BPJS Pribadi (Karyawan) - selalu dihitung otomatis dari basis
        $bpjsTkJhtKary = round($bpjsTkBasis * 0.02);    // BPJS TK Pribadi: 2%
        $bpjsKesKary   = round($bpjsKesBasis * 0.01);   // BPJS KS Pribadi: 1%

        // BPJS Yayasan (Ditanggung Perusahaan) - dihitung otomatis dari persentase
        // BPJS TK Yayasan: 4.24% dari basis TK
        // BPJS KS Yayasan: 4.00% dari basis KS
        $bpjsKesPerush = round($bpjsKesBasis * 0.04);     // BPJS KS Yayasan: 4%
        $bpjsTkPerush  = round($bpjsTkBasis * 0.0424);   // BPJS TK Yayasan total: 4.24%

        // Detail BPJS TK Yayasan (breakdown = 4.24%: JHT 3.7% + JKK 0.24% + JKM 0.3%)
        $bpjsTkJhtPerush = round($bpjsTkBasis * 0.037);   // JHT 3.7%
        $bpjsTkJpPerush  = 0;                              // JP  0% (tidak masuk 4.24%)
        $bpjsTkJkkPerush = round($bpjsTkBasis * 0.0024);  // JKK 0.24%
        $bpjsTkJkmPerush = round($bpjsTkBasis * 0.003);   // JKM 0.3%

        // JP (Jaminan Pensiun) Pribadi - default 0
        $bpjsTkJpKary = 0;

        // Total BPJS Yayasan (masuk di Penghasilan sekaligus di Potongan → cancel out di THP)
        $totalBpjsYayasan = $bpjsKesPerush + $bpjsTkPerush;

        // Total BPJS Pribadi (dipotong dari gaji karyawan)
        $totalBpjsPribadi = $bpjsKesKary + $bpjsTkJhtKary + $bpjsTkJpKary;

        // Total Penghasilan (termasuk BPJS Yayasan sebagai komponen tunjangan)
        $totalPendapatan = $gajiPokok + $tunjanganTransport + $tunjanganMakan
            + $tunjanganJabatanStr + $tunjanganJabatanFun
            + $tunjanganKehadiran + $totalUpahLembur + $totalBpjsYayasan;

        // PPh21: diisi manual oleh HRD di form edit payroll (tidak dikalkulasi otomatis)
        $pph21 = 0;

        // Total Potongan = PPh21 + BPJS Yayasan + BPJS Pribadi + Potongan lain
        // BPJS Yayasan masuk di kedua sisi → THP bersih tidak berubah karena cancel out
        $totalPotongan = $pph21
            + $totalBpjsYayasan
            + $totalBpjsPribadi
            + $potonganAlpha + $potonganTerlambat + $potonganCuti;

        // total_potongan_tampil = total_potongan (sudah include BPJS Yayasan)
        $totalPotonganTampil = $totalPotongan;

        // THP = Total Penghasilan - Total Potongan
        $gajiBersih = $totalPendapatan - $totalPotongan;

        return [
            'hari_kerja' => $hariKerja,
            'hari_hadir' => $hariHadir,
            'hari_hadir_efektif' => $hariHadirEfektif,
            'hari_cuti_dihitung_hadir' => $hariCutiDihitungHadir,
            'hari_cuti_tidak_hadir' => $hariCutiTidakHadir,
            'hari_alpha' => $hariAlpha,
            'hari_izin' => $hariIzin,
            'hari_potongan_penuh' => $hariPotonganPenuh,
            'jumlah_terlambat' => $jumlahTerlambat,
            'total_menit_terlambat' => $totalMenitTerlambat,
            'total_jam_kerja' => $totalJamKerja,
            'jam_lembur' => $totalJamLembur,
            'upah_lembur' => $totalUpahLembur,
            'gaji_pokok' => $gajiPokok,
            'tunjangan_transport' => $tunjanganTransport,
            'tunjangan_makan' => $tunjanganMakan,
            'tunjangan_jabatan_struktural' => $tunjanganJabatanStr,
            'tunjangan_jabatan_fungsional' => $tunjanganJabatanFun,
            'tunjangan_kehadiran'          => $tunjanganKehadiran,
            'potongan_alpha' => $potonganAlpha,
            'potongan_terlambat' => $potonganTerlambat,
            'potongan_cuti' => $potonganCuti,
            'bpjs_kesehatan_karyawan' => $bpjsKesKary,
            'bpjs_kesehatan_perusahaan' => $bpjsKesPerush,
            'bpjs_tk_jht_karyawan' => $bpjsTkJhtKary,
            'bpjs_tk_jht_perusahaan' => $bpjsTkJhtPerush,
            'bpjs_tk_jp_karyawan' => $bpjsTkJpKary,
            'bpjs_tk_jp_perusahaan' => $bpjsTkJpPerush,
            'bpjs_tk_jkk_perusahaan' => $bpjsTkJkkPerush,
            'bpjs_tk_jkm_perusahaan' => $bpjsTkJkmPerush,
            'pph21' => $pph21,
            'total_pendapatan' => $totalPendapatan,
            'total_potongan' => $totalPotongan,
            'total_potongan_tampil' => $totalPotonganTampil,
            'total_bpjs_yayasan' => $totalBpjsYayasan,
            'gaji_bersih' => $gajiBersih,
        ];
    }

    public function preview(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $tanggalMulai = Carbon::parse($request->tanggal_mulai);
        $tanggalSelesai = Carbon::parse($request->tanggal_selesai);

        $karyawan_list = Karyawan::where('status_aktif', 'aktif')->get();
        $previewData = [];

        foreach ($karyawan_list as $karyawan) {
            $calc = $this->calculateForKaryawan($karyawan, $tanggalMulai, $tanggalSelesai);
            $previewData[] = [
                'karyawan' => $karyawan,
                'hari_kerja' => $calc['hari_kerja'],
                'hari_hadir' => $calc['hari_hadir'],
                'hari_hadir_efektif' => $calc['hari_hadir_efektif'],
                'hari_cuti_dihitung_hadir' => $calc['hari_cuti_dihitung_hadir'],
                'hari_alpha' => $calc['hari_alpha'],
                'hari_izin' => $calc['hari_izin'],
                'jumlah_terlambat' => $calc['jumlah_terlambat'],
                'total_menit_terlambat' => $calc['total_menit_terlambat'],
                'jam_lembur' => $calc['jam_lembur'],
                'upah_lembur' => $calc['upah_lembur'],
                'tunjangan_kehadiran' => $calc['tunjangan_kehadiran'],
                'gaji_pokok' => $calc['gaji_pokok'],
                'total_pendapatan' => $calc['total_pendapatan'],
                'total_potongan' => $calc['total_potongan'],
                'gaji_bersih' => $calc['gaji_bersih'],
            ];
        }

        return view('payroll.preview', compact('previewData', 'tanggalMulai', 'tanggalSelesai'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $tanggalMulai = Carbon::parse($request->tanggal_mulai);
        $tanggalSelesai = Carbon::parse($request->tanggal_selesai);

        $karyawan_list = Karyawan::where('status_aktif', 'aktif')->get();
        $totalGenerated = 0;

        foreach ($karyawan_list as $karyawan) {
            $calc = $this->calculateForKaryawan($karyawan, $tanggalMulai, $tanggalSelesai);

            $periode = $tanggalSelesai->format('Y-m');
            $bulan = $tanggalSelesai->month;
            $tahun = $tanggalSelesai->year;

            $noSlip = 'SLP-' . str_replace('-', '', $periode) . '-' . str_pad($karyawan->id, 4, '0', STR_PAD_LEFT);

            // Check if payroll exists for this periode_cutoff
            $existingPayroll = Payroll::where('karyawan_id', $karyawan->id)
                ->where('periode_cutoff', $periode)
                ->first();

            $payrollData = [
                'no_slip' => $noSlip,
                'karyawan_id' => $karyawan->id,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'periode_cutoff' => $periode,
                'gaji_pokok' => $calc['gaji_pokok'],
                'tunjangan_transport' => $calc['tunjangan_transport'],
                'tunjangan_makan' => $calc['tunjangan_makan'],
                'tunjangan_jabatan_struktural' => $calc['tunjangan_jabatan_struktural'],
                'tunjangan_jabatan_fungsional' => $calc['tunjangan_jabatan_fungsional'],
                'tunjangan_kehadiran'          => $calc['tunjangan_kehadiran'],
                'tunjangan_lainnya'            => $calc['upah_lembur'],
                'hari_kerja' => $calc['hari_kerja'],
                'hari_hadir' => $calc['hari_hadir'],
                'hari_hadir_efektif' => $calc['hari_hadir_efektif'],
                'hari_cuti_dihitung_hadir' => $calc['hari_cuti_dihitung_hadir'],
                'hari_alpha' => $calc['hari_alpha'],
                'hari_izin' => $calc['hari_izin'],
                'jumlah_terlambat' => $calc['jumlah_terlambat'],
                'total_menit_terlambat' => $calc['total_menit_terlambat'],
                'jam_lembur' => $calc['jam_lembur'],
                'upah_lembur' => $calc['upah_lembur'],
                'bonus' => 0,
                'potongan_alpha' => round($calc['potongan_alpha'], 2),
                'potongan_terlambat' => round($calc['potongan_terlambat'], 2),
                'potongan_cuti' => round($calc['potongan_cuti'], 2),
                'potongan_pinjaman' => 0,
                'potongan_lainnya' => 0,
                'bpjs_kesehatan_karyawan' => round($calc['bpjs_kesehatan_karyawan'], 2),
                'bpjs_kesehatan_perusahaan' => round($calc['bpjs_kesehatan_perusahaan'], 2),
                'bpjs_tk_jht_karyawan' => round($calc['bpjs_tk_jht_karyawan'], 2),
                'bpjs_tk_jht_perusahaan' => round($calc['bpjs_tk_jht_perusahaan'], 2),
                'bpjs_tk_jp_karyawan' => round($calc['bpjs_tk_jp_karyawan'], 2),
                'bpjs_tk_jp_perusahaan' => round($calc['bpjs_tk_jp_perusahaan'], 2),
                'bpjs_tk_jkk_perusahaan' => round($calc['bpjs_tk_jkk_perusahaan'], 2),
                'bpjs_tk_jkm_perusahaan' => round($calc['bpjs_tk_jkm_perusahaan'], 2),
                'pph21' => round($calc['pph21'], 2),
                'total_pendapatan' => round($calc['total_pendapatan'], 2),
                'total_potongan' => round($calc['total_potongan'], 2),
                'total_potongan_tampil' => round($calc['total_potongan_tampil'], 2),
                'total_bpjs_yayasan' => round($calc['total_bpjs_yayasan'], 2),
                'gaji_bersih' => round($calc['gaji_bersih'], 2),
                'status' => 'draft',
                'dibuat_oleh' => Auth::id(),
            ];

            if ($existingPayroll) {
                // Update existing payroll - exclude no_slip to avoid unique constraint violation
                $updateData = $payrollData;
                unset($updateData['no_slip']);
                // Ensure periode_cutoff is always updated
                $updateData['periode_cutoff'] = $periode;
                $existingPayroll->update($updateData);
            } else {
                // Create new payroll
                Payroll::create($payrollData);
            }
            $totalGenerated++;
        }

        return redirect()->route('payroll.index', ['periode' => $periode])
            ->with('success', "Payroll berhasil digenerate untuk {$totalGenerated} karyawan dari {$tanggalMulai->format('d/m/Y')} s/d {$tanggalSelesai->format('d/m/Y')}.");
    }

    public function show(Payroll $payroll)
    {
        $payroll->load(['karyawan.departemen', 'karyawan.jabatan', 'dibuatOleh', 'disetujuiOleh']);
        return view('payroll.show', compact('payroll'));
    }

    public function edit(Payroll $payroll)
    {
        if ($payroll->status === 'dibayar') {
            return back()->with('error', 'Payroll yang sudah dibayar tidak dapat diedit.');
        }
        $payroll->load(['karyawan.departemen', 'karyawan.jabatan']);

        // Jika hari_hadir_efektif belum tersimpan (payroll lama), recalculate dari data terkini
        if (($payroll->hari_hadir_efektif ?? 0) === 0 && ($payroll->hari_hadir ?? 0) > 0) {
            $tanggalMulai   = Carbon::parse($payroll->periode_cutoff . '-16');
            $tanggalSelesai = $tanggalMulai->copy()->addMonth()->subDay();
            $calc = $this->calculateForKaryawan($payroll->karyawan, $tanggalMulai, $tanggalSelesai);
            $payroll->hari_hadir_efektif      = $calc['hari_hadir_efektif'];
            $payroll->hari_cuti_dihitung_hadir = $calc['hari_cuti_dihitung_hadir'];
            $payroll->tunjangan_kehadiran      = $calc['tunjangan_kehadiran'];
            $payroll->save();
        }

        return view('payroll.edit', compact('payroll'));
    }

    public function update(Request $request, Payroll $payroll)
    {
        if ($payroll->status === 'dibayar') {
            return back()->with('error', 'Payroll yang sudah dibayar tidak dapat diedit.');
        }

        $request->validate([
            'gaji_pokok' => 'required|numeric|min:0',
            'tunjangan_pendidikan' => 'nullable|numeric|min:0',
            'tunjangan_jabatan_struktural' => 'nullable|numeric|min:0',
            'tunjangan_jabatan_fungsional' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'potongan_pinjaman' => 'nullable|numeric|min:0',
            'potongan_lainnya' => 'nullable|numeric|min:0',
            'catatan' => 'nullable|string',
            // BPJS Yayasan (Ditanggung Perusahaan - tidak dipotong dari gaji)
            'bpjs_tk_jht_perusahaan' => 'nullable|numeric|min:0',
            'bpjs_tk_jp_perusahaan' => 'nullable|numeric|min:0',
            'bpjs_tk_jkk_perusahaan' => 'nullable|numeric|min:0',
            'bpjs_tk_jkm_perusahaan' => 'nullable|numeric|min:0',
            'bpjs_kesehatan_perusahaan' => 'nullable|numeric|min:0',
            // BPJS Pribadi (Dipotong dari gaji)
            'bpjs_tk_jht_karyawan' => 'nullable|numeric|min:0',
            'bpjs_tk_jp_karyawan' => 'nullable|numeric|min:0',
            'bpjs_kesehatan_karyawan' => 'nullable|numeric|min:0',
            // PPh 21
            'pph21' => 'nullable|numeric|min:0',
            'tunjangan_kehadiran' => 'nullable|numeric|min:0',
        ]);

        // Get values — komponen dari Data Karyawan (realtime), tidak dari form input
        $karyawan              = $payroll->karyawan;
        $gajiPokok             = (float) ($request->gaji_pokok ?? 0);
        $tunjanganPendidikan   = (float) ($request->tunjangan_pendidikan ?? 0);
        $tunjanganJabatanStr   = (float) ($karyawan->tunjangan_jabatan_struktural ?? 0);
        $tunjanganJabatanFun   = (float) ($karyawan->tunjangan_jabatan_fungsional ?? 0);
        $tunjanganTransport    = (float) ($payroll->tunjangan_transport ?? 0);
        $tunjanganMakan        = (float) ($payroll->tunjangan_makan ?? 0);
        $tunjanganKehadiran    = (float) ($request->tunjangan_kehadiran ?? $payroll->tunjangan_kehadiran ?? 0);
        $upahLembur            = (float) ($payroll->upah_lembur ?? 0);
        $bonus                 = (float) ($request->bonus ?? 0);
        $potonganPinjaman      = (float) ($request->potongan_pinjaman ?? 0);
        $potonganLainnya       = (float) ($request->potongan_lainnya ?? 0);
        $pph21                 = (float) ($request->pph21 ?? 0);

        // ── BPJS Basis ────────────────────────────────────────────────────────────
        // Basis BPJS TK = Tunjangan Kehadiran + Gaji Pokok + T.Jabatan Struktural + T.Jabatan Fungsional + T.Pendidikan
        // Basis BPJS KS = Tunjangan Kehadiran + Gaji Pokok + T.Jabatan Struktural + T.Jabatan Fungsional + T.Pendidikan
        $bpjsTkBasis  = $tunjanganKehadiran + $gajiPokok + $tunjanganJabatanStr + $tunjanganJabatanFun + $tunjanganPendidikan;
        $bpjsKesBasis = $gajiPokok + $tunjanganKehadiran;

        // ── BPJS Yayasan: dihitung OTOMATIS ───────────────────────────────────────
        // BPJS TK Yayasan = 4.24%: JHT 3.7% + JKK 0.24% + JKM 0.3% (JP tidak masuk)
        $bpjsTkJhtPerusahaan  = round($bpjsTkBasis * 0.037);   // JHT  3.7%
        $bpjsTkJpPerusahaan   = 0;                              // JP   0% (tidak masuk 4.24%)
        $bpjsTkJkkPerusahaan  = round($bpjsTkBasis * 0.0024);  // JKK  0.24%
        $bpjsTkJkmPerusahaan  = round($bpjsTkBasis * 0.003);   // JKM  0.3%
        $bpjsTkPerusahaan     = $bpjsTkJhtPerusahaan + $bpjsTkJpPerusahaan
                                + $bpjsTkJkkPerusahaan + $bpjsTkJkmPerusahaan; // = 4.24%
        // BPJS KS Yayasan = 4.00% dari basis KS
        $bpjsKesPerusahaan    = round($bpjsKesBasis * 0.04);

        // ── BPJS Pribadi: selalu dihitung otomatis ────────────────────────────────
        $bpjsTkJhtKaryawan = round($bpjsTkBasis * 0.02);   // TK Pribadi 2%
        $bpjsKesKaryawan   = round($bpjsKesBasis * 0.01);  // KS Pribadi 1%
        $bpjsTkJpKaryawan  = 0;

        // ── Totals ───────────────────────────────────────────────────────────────
        $totalBpjsYayasan  = $bpjsKesPerusahaan + $bpjsTkPerusahaan;
        $totalBpjsPribadi  = $bpjsKesKaryawan + $bpjsTkJhtKaryawan;

        // Total Pendapatan = semua penghasilan + BPJS Yayasan (tunjangan dari perusahaan)
        $totalPendapatan = $gajiPokok
            + $tunjanganPendidikan
            + $tunjanganJabatanStr
            + $tunjanganJabatanFun
            + $tunjanganTransport
            + $tunjanganMakan
            + $tunjanganKehadiran
            + $upahLembur
            + $bonus
            + $totalBpjsYayasan;

        // Total Potongan = PPh21 + BPJS Yayasan + BPJS Pribadi + Potongan lain
        // BPJS Yayasan masuk di kedua sisi → cancel out di THP
        $totalPotongan = $pph21
            + $totalBpjsYayasan
            + $totalBpjsPribadi
            + (float) ($payroll->potongan_alpha ?? 0)
            + (float) ($payroll->potongan_terlambat ?? 0)
            + (float) ($payroll->potongan_cuti ?? 0)
            + $potonganPinjaman
            + $potonganLainnya;

        // total_potongan_tampil = total_potongan (sudah include BPJS Yayasan)
        $totalPotonganTampil = $totalPotongan;

        // THP = Total Pendapatan - Total Potongan
        $gajiBersih = $totalPendapatan - $totalPotongan;

        $payroll->update([
            'gaji_pokok'                  => $gajiPokok,
            'tunjangan_pendidikan'        => $tunjanganPendidikan,
            'tunjangan_jabatan_struktural'=> $tunjanganJabatanStr,
            'tunjangan_jabatan_fungsional'=> $tunjanganJabatanFun,
            'tunjangan_kehadiran'         => $tunjanganKehadiran,
            'bonus'                       => $bonus,
            'potongan_pinjaman'           => $potonganPinjaman,
            'potongan_lainnya'            => $potonganLainnya,
            'catatan'                     => $request->catatan,
            // BPJS Yayasan (auto dari persentase)
            'bpjs_tk_jht_perusahaan'      => $bpjsTkJhtPerusahaan,
            'bpjs_tk_jp_perusahaan'       => $bpjsTkJpPerusahaan,
            'bpjs_tk_jkk_perusahaan'      => $bpjsTkJkkPerusahaan,
            'bpjs_tk_jkm_perusahaan'      => $bpjsTkJkmPerusahaan,
            'bpjs_kesehatan_perusahaan'   => $bpjsKesPerusahaan,
            // BPJS Pribadi (manual / fallback auto)
            'bpjs_tk_jht_karyawan'        => $bpjsTkJhtKaryawan,
            'bpjs_tk_jp_karyawan'         => $bpjsTkJpKaryawan,
            'bpjs_kesehatan_karyawan'     => $bpjsKesKaryawan,
            // PPh21
            'pph21'                       => $pph21,
            // Totals
            'total_pendapatan'            => round($totalPendapatan, 2),
            'total_potongan'              => round($totalPotongan, 2),
            'total_potongan_tampil'       => round($totalPotonganTampil, 2),
            'total_bpjs_yayasan'          => round($totalBpjsYayasan, 2),
            'gaji_bersih'                 => round($gajiBersih, 2),
            'status'                      => 'draft',
        ]);

        return redirect()->route('payroll.index', ['periode' => $payroll->periode_cutoff])
            ->with('success', 'Data payroll berhasil diperbarui.');
    }

    public function approve(Payroll $payroll)
    {
        $payroll->update(['status' => 'disetujui', 'disetujui_oleh' => Auth::id()]);
        return back()->with('success', 'Payroll berhasil disetujui.');
    }

    public function bayar(Payroll $payroll)
    {
        $payroll->update(['status' => 'dibayar', 'tanggal_bayar' => today()]);
        return back()->with('success', 'Payroll telah ditandai sebagai dibayar.');
    }

    public function bulkApprove(Request $request)
    {
        Payroll::where('periode_cutoff', $request->periode)
            ->where('status', 'draft')->update(['status' => 'disetujui', 'disetujui_oleh' => Auth::id()]);
        return back()->with('success', 'Semua payroll periode ini telah disetujui.');
    }

    public function destroy(Payroll $payroll)
    {
        if ($payroll->status === 'dibayar') {
            return back()->with('error', 'Payroll yang sudah dibayar tidak dapat dihapus.');
        }
        $payroll->delete();
        return redirect()->route('payroll.index')->with('success', 'Data payroll berhasil dihapus.');
    }
}
