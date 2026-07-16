<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JadwalShiftBulanan;
use App\Models\Karyawan;
use App\Models\ShiftKerja;
use App\Models\Jabatan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class JadwalShiftController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;
        
        // Get employees who use shift (based on their job position)
        $jabatanShift = array_merge(
            ['Karyawan', 'Staff', 'Kepala Sub Bagian', 'Teknisi'],
            Jabatan::DOSEN_JABATAN_NAMES
        );
        $karyawanList = Karyawan::where('status_aktif', 'aktif')
            ->whereHas('jabatan', function($query) use ($jabatanShift) {
                $query->whereIn('nama_jabatan', $jabatanShift);
            })
            ->with(['jabatan', 'departemen'])
            ->get();

        // Get all shifts
        $shifts = ShiftKerja::where('status', 'aktif')->get();

        // Get existing schedules for the month
        $tanggalMulai = Carbon::create($tahun, $bulan, 1);
        $tanggalSelesai = $tanggalMulai->copy()->endOfMonth();
        
        $existingSchedules = JadwalShiftBulanan::whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])
            ->get()
            ->keyBy(function($item) {
                return $item->karyawan_id . '_' . $item->tanggal->format('Y-m-d');
            });

        // Check if month is locked (past month)
        $isLocked = $tanggalMulai < now()->startOfMonth();

        return view('jadwal_shift.index', compact(
            'karyawanList',
            'shifts',
            'existingSchedules',
            'bulan',
            'tahun',
            'tanggalMulai',
            'tanggalSelesai',
            'isLocked'
        ));
    }

    public function updateShift(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
            'tanggal' => 'required|date',
            'shift_kerja_id' => 'nullable|exists:shift_kerja,id',
            'is_khusus' => 'boolean',
        ]);

        $tanggal = Carbon::parse($request->tanggal);
        
        // Prevent editing past months
        if ($tanggal->startOfMonth() < now()->startOfMonth()) {
            return response()->json(['success' => false, 'message' => 'Tidak dapat mengedit jadwal bulan lampau.'], 403);
        }

        $jadwal = JadwalShiftBulanan::updateOrCreate(
            [
                'karyawan_id' => $request->karyawan_id,
                'tanggal' => $tanggal,
            ],
            [
                'shift_kerja_id' => $request->shift_kerja_id,
                'is_khusus' => $request->is_khusus ?? false,
                'updated_by' => auth()->id(),
            ]
        );

        return response()->json(['success' => true, 'jadwal' => $jadwal]);
    }

    public function copyFromPreviousMonth(Request $request)
    {
        $request->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020|max:2100',
        ]);

        $currentMonth = Carbon::create($request->tahun, $request->bulan, 1);
        $previousMonth = $currentMonth->copy()->subMonth();

        // Get schedules from previous month
        $previousSchedules = JadwalShiftBulanan::whereYear('tanggal', $previousMonth->year)
            ->whereMonth('tanggal', $previousMonth->month)
            ->get();

        $copiedCount = 0;
        
        foreach ($previousSchedules as $prevSchedule) {
            // Calculate corresponding date in current month
            $dayOfMonth = $prevSchedule->tanggal->day;
            $newDate = $currentMonth->copy()->day($dayOfMonth);
            
            // Check if date is valid (handles cases like Feb 30)
            if ($newDate->month == $currentMonth->month) {
                // Check if schedule already exists
                $existing = JadwalShiftBulanan::where('karyawan_id', $prevSchedule->karyawan_id)
                    ->where('tanggal', $newDate)
                    ->first();
                
                if (!$existing) {
                    JadwalShiftBulanan::create([
                        'karyawan_id' => $prevSchedule->karyawan_id,
                        'shift_kerja_id' => $prevSchedule->shift_kerja_id,
                        'tanggal' => $newDate,
                        'is_khusus' => $prevSchedule->is_khusus,
                        'created_by' => auth()->id(),
                        'updated_by' => auth()->id(),
                    ]);
                    $copiedCount++;
                }
            }
        }

        return redirect()->back()->with('success', "Berhasil menyalin {$copiedCount} jadwal dari bulan sebelumnya.");
    }

    public function generateSchedule(Request $request)
    {
        $request->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020|max:2100',
            'shift_kerja_id' => 'required|exists:shift_kerja,id',
        ]);

        $tanggalMulai = Carbon::create($request->tahun, $request->bulan, 1);
        $tanggalSelesai = $tanggalMulai->copy()->endOfMonth();

        // Get employees who use shift
        $jabatanShift = array_merge(
            ['Karyawan', 'Staff', 'Kepala Sub Bagian', 'Teknisi'],
            Jabatan::DOSEN_JABATAN_NAMES
        );
        $karyawanList = Karyawan::where('status_aktif', 'aktif')
            ->whereHas('jabatan', function($query) use ($jabatanShift) {
                $query->whereIn('nama_jabatan', $jabatanShift);
            })
            ->get();

        $generatedCount = 0;

        foreach ($karyawanList as $karyawan) {
            for ($date = $tanggalMulai->copy(); $date <= $tanggalSelesai; $date->addDay()) {
                // Skip weekends (Saturday=6, Sunday=0)
                if ($date->dayOfWeek === 0 || $date->dayOfWeek === 6) {
                    continue;
                }

                // Check if schedule already exists
                $existing = JadwalShiftBulanan::where('karyawan_id', $karyawan->id)
                    ->where('tanggal', $date)
                    ->first();

                if (!$existing) {
                    JadwalShiftBulanan::create([
                        'karyawan_id' => $karyawan->id,
                        'shift_kerja_id' => $request->shift_kerja_id,
                        'tanggal' => $date,
                        'is_khusus' => false,
                        'created_by' => auth()->id(),
                        'updated_by' => auth()->id(),
                    ]);
                    $generatedCount++;
                }
            }
        }

        return redirect()->back()->with('success', "Berhasil generate {$generatedCount} jadwal shift.");
    }

    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'schedules' => 'required|array',
            'schedules.*.karyawan_id' => 'required|exists:karyawan,id',
            'schedules.*.tanggal' => 'required|date',
            'schedules.*.shift_kerja_id' => 'nullable|exists:shift_kerja,id',
        ]);

        $updatedCount = 0;

        foreach ($request->schedules as $scheduleData) {
            $tanggal = Carbon::parse($scheduleData['tanggal']);
            
            // Prevent editing past months
            if ($tanggal->startOfMonth() >= now()->startOfMonth()) {
                JadwalShiftBulanan::updateOrCreate(
                    [
                        'karyawan_id' => $scheduleData['karyawan_id'],
                        'tanggal' => $tanggal,
                    ],
                    [
                        'shift_kerja_id' => $scheduleData['shift_kerja_id'],
                        'is_khusus' => $scheduleData['is_khusus'] ?? false,
                        'updated_by' => auth()->id(),
                    ]
                );
                $updatedCount++;
            }
        }

        return response()->json(['success' => true, 'updated' => $updatedCount]);
    }
}
