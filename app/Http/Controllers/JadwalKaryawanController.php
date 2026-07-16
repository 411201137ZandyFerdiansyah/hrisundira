<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\JadwalKaryawan;
use App\Models\Karyawan;
use App\Models\ShiftKerja;
use Illuminate\Http\Request;
use Carbon\Carbon;

class JadwalKaryawanController extends Controller
{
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
        ];
    }

    public function getByKaryawanBulan(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
            'tahun'       => 'required|integer|min:2020',
        ]);

        $periode = $this->getPeriodeDates($request->tahun);

        $jadwal = JadwalKaryawan::with('shift')
            ->where('karyawan_id', $request->karyawan_id)
            ->whereBetween('tanggal', [$periode['mulai'], $periode['selesai']])
            ->get()
            ->keyBy(fn($j) => Carbon::parse($j->tanggal)->format('Y-m-d'));

        $result = $jadwal->map(fn($j) => [
            'tanggal'   => Carbon::parse($j->tanggal)->format('Y-m-d'),
            'shift_id'  => $j->shift_id,
            'status'    => $j->status,
            'keterangan'=> $j->keterangan,
            'shift_nama'=> $j->shift?->nama_shift,
        ]);

        return response()->json(['jadwal' => $result]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
            'jadwal'      => 'required|array',
            'jadwal.*.tanggal' => 'required|date',
            'jadwal.*.status'  => 'required|in:kerja,libur,cuti_bersama',
        ]);

        $saved = 0;
        $cutiBersamaInserted = 0;

        foreach ($request->jadwal as $item) {
            JadwalKaryawan::updateOrCreate(
                [
                    'karyawan_id' => $request->karyawan_id,
                    'tanggal'     => $item['tanggal'],
                ],
                [
                    'shift_id'    => $item['shift_id'] ?? null,
                    'status'      => $item['status'],
                    'keterangan'  => $item['keterangan'] ?? 'Cuti Bersama',
                ]
            );

            // Jika status cuti_bersama → auto-insert absensi 'cuti' dihitung hadir
            // Cuti Bersama sudah di-set dihitung_hadir=true di jenis_cuti
            if ($item['status'] === 'cuti_bersama') {
                Absensi::updateOrCreate(
                    [
                        'karyawan_id' => $request->karyawan_id,
                        'tanggal'     => $item['tanggal'],
                    ],
                    [
                        'shift_id'       => $item['shift_id'] ?? null,
                        'status'         => 'cuti',
                        'jam_masuk'      => null,
                        'jam_keluar'     => null,
                        'menit_terlambat'=> 0,
                        'potongan_penuh' => false,
                        'jam_kerja'      => 0,
                        'keterangan'     => 'Cuti Bersama (otomatis dari jadwal)',
                    ]
                );
                $cutiBersamaInserted++;
            }

            $saved++;
        }

        $msg = "Jadwal berhasil disimpan ({$saved} hari).";
        if ($cutiBersamaInserted > 0) {
            $msg .= " {$cutiBersamaInserted} hari Cuti Bersama otomatis tercatat di absensi.";
        }

        return response()->json([
            'success' => true,
            'message' => $msg,
        ]);
    }

    public function index(Request $request)
    {
        $karyawanId = $request->karyawan_id;
        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        // Filter karyawan to exclude dosen tetap and structural roles
        // Only show: Kepala Sub Bagian, Staff, and Karyawan
        $structuralRoles = ['dosen_tetap', 'kepala_bagian', 'kepala_biro', 'direktur', 
                           'ketua_prodi', 'sekretaris_prodi', 'kepala_lab', 'kepala_pusat',
                           'dekan', 'wakil_rektor', 'sekretaris_rektor', 'rektor'];
        
        $karyawanList = Karyawan::where('status_aktif', 'aktif')
            ->whereHas('user', function($query) use ($structuralRoles) {
                $query->whereNotIn('role', $structuralRoles);
            })
            ->orderBy('nama_lengkap')
            ->get();
            
        $shiftList    = ShiftKerja::where('is_active', true)->get();

        $jadwalList = [];
        $karyawanSelected = null;

        if ($karyawanId) {
            $karyawanSelected = Karyawan::find($karyawanId);
            
            // Check if selected karyawan should have jadwal
            // Only staff, karyawan, and kepala sub bagian can have jadwal
            if ($karyawanSelected && $karyawanSelected->user) {
                $userRole = $karyawanSelected->user->role;
                if (!in_array($userRole, $structuralRoles)) {
                    $jadwalList = JadwalKaryawan::with('shift')
                        ->where('karyawan_id', $karyawanId)
                        ->whereMonth('tanggal', $bulan)
                        ->whereYear('tanggal', $tahun)
                        ->orderBy('tanggal')
                        ->get();
                }
            }
        }

        return view('jadwal.index', compact(
            'karyawanList', 'shiftList', 'jadwalList',
            'karyawanSelected', 'bulan', 'tahun', 'karyawanId'
        ));
    }

    public function saya(Request $request)
    {
        $karyawan = auth()->user()->karyawan;
        if (!$karyawan) {
            return redirect()->route('dashboard')->with('error', 'Data karyawan tidak ditemukan.');
        }

        // Periode payroll: 16 bulan sebelumnya - 15 bulan ini
        $periode = $request->periode ?? now()->format('Y-m');
        $tahun = (int) substr($periode, 0, 4);
        $bulan = (int) substr($periode, 5, 2);
        
        $tanggalMulai = Carbon::create($tahun, $bulan, 16);
        $tanggalSelesai = Carbon::create($tahun, $bulan, 15)->addMonth();
        
        // Untuk backward compatibility
        if ($request->has('bulan') || $request->has('tahun')) {
            $bulan = (int) ($request->bulan ?? now()->month);
            $tahun = (int) ($request->tahun ?? now()->year);
            $tanggalMulai = Carbon::create($tahun, $bulan, 1);
            $tanggalSelesai = Carbon::create($tahun, $bulan, 1)->endOfMonth();
        }

        $jadwal = JadwalKaryawan::with('shift')
            ->where('karyawan_id', $karyawan->id)
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])
            ->orderBy('tanggal')
            ->get()
            ->keyBy(fn($j) => Carbon::parse($j->tanggal)->format('Y-m-d'));

        // Jadwal hari ini
        $jadwalHariIni = $jadwal->get(now()->format('Y-m-d'));

        return view('jadwal.saya', compact(
            'karyawan', 'jadwal', 'bulan', 'tahun', 'jadwalHariIni',
            'tanggalMulai', 'tanggalSelesai', 'periode'
        ));
    }

    public function getByBulan(Request $request)
    {
        $request->validate([
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2020',
        ]);

        $jadwal = JadwalKaryawan::with('shift')
            ->whereMonth('tanggal', $request->bulan)
            ->whereYear('tanggal', $request->tahun)
            ->get();

        $grouped = [];
        foreach ($jadwal as $j) {
            $kid = (string) $j->karyawan_id;
            $tgl = Carbon::parse($j->tanggal)->format('Y-m-d');
            $grouped[$kid][$tgl] = [
                'shift_id'   => $j->shift_id,
                'status'     => $j->status,
                'shift_nama' => $j->shift?->nama_shift,
            ];
        }

        return response()->json(['data' => $grouped]);
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
            'bulan'       => 'required|integer|between:1,12',
            'tahun'       => 'required|integer|min:2020',
        ]);

        $deleted = JadwalKaryawan::where('karyawan_id', $request->karyawan_id)
            ->whereMonth('tanggal', $request->bulan)
            ->whereYear('tanggal', $request->tahun)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => "Jadwal berhasil dihapus ({$deleted} hari).",
        ]);
    }
}
