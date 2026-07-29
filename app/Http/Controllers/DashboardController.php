<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Absensi;
use App\Models\Cuti;
use App\Models\Payroll;
use App\Models\Rekrutmen;
use App\Models\Reimbursement;
use App\Models\Pengumuman;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today();
        $bulan = $today->month;
        $tahun = $today->year;

        $stats = [
            'total_karyawan' => Karyawan::where('status_aktif', 'aktif')->count(),
            'hadir_hari_ini' => Absensi::whereDate('tanggal', $today)->whereIn('status', ['hadir', 'terlambat'])->count(),
            'cuti_pending' => Cuti::where('status', 'pending')->count(),
            'reimbursement_pending' => Reimbursement::where('status', 'pending')->count(),
            'rekrutmen_aktif' => Rekrutmen::where('status', 'aktif')->count(),
            'payroll_bulan_ini' => Payroll::where('bulan', $bulan)->where('tahun', $tahun)->count(),
        ];

        $absensi_chart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $absensi_chart[] = [
                'date' => $date->format('d M'),
                'hadir' => Absensi::whereDate('tanggal', $date)->whereIn('status', ['hadir', 'terlambat'])->count(),
                'alpha' => Absensi::whereDate('tanggal', $date)->where('status', 'alpha')->count(),
            ];
        }

        $cuti_bulan_ini = Cuti::where('status', 'pending')
            ->with(['karyawan', 'jenisCuti'])
            ->latest()
            ->take(5)
            ->get();

        $pengumuman = Pengumuman::where('is_active', true)
            ->whereDate('tanggal_mulai', '<=', $today)
            ->where(function($q) use ($today) {
                $q->whereNull('tanggal_selesai')->orWhereDate('tanggal_selesai', '>=', $today);
            })
            ->orderByRaw("CASE prioritas WHEN 'urgent' THEN 1 WHEN 'tinggi' THEN 2 WHEN 'normal' THEN 3 WHEN 'rendah' THEN 4 ELSE 5 END")
            ->take(5)
            ->get();

        $karyawan_baru = Karyawan::with(['departemen', 'jabatan'])
            ->where('status_aktif', 'aktif')
            ->latest()
            ->take(5)
            ->get();

        if ($user->karyawan) {
            $karyawan = $user->karyawan;
            $absensi_saya = Absensi::where('karyawan_id', $karyawan->id)
                ->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->get();
            $stats['hadir_saya'] = $absensi_saya->whereIn('status', ['hadir', 'terlambat'])->count();
            $stats['alpha_saya'] = $absensi_saya->where('status', 'alpha')->count();
            $stats['cuti_saya'] = Cuti::where('karyawan_id', $karyawan->id)->where('status', 'disetujui')
                ->whereYear('tanggal_mulai', $tahun)->sum('jumlah_hari');
        }

        return view('dashboard', compact('stats', 'absensi_chart', 'cuti_bulan_ini', 'pengumuman', 'karyawan_baru'));
    }
}
