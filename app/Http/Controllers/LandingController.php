<?php

namespace App\Http\Controllers;

use App\Models\Rekrutmen;
use App\Models\Karyawan;
use App\Models\Departemen;
use App\Models\Pengumuman;
use App\Models\LandingPageSetting;
use Carbon\Carbon;

class LandingController extends Controller
{
    public function index()
    {
        $lowongan = Rekrutmen::with(['departemen', 'jabatan'])
            ->where('status', 'aktif')
            ->whereDate('tanggal_tutup', '>=', Carbon::today())
            ->latest()
            ->get();

        $pengumuman = Pengumuman::where('is_active', true)
            ->whereDate('tanggal_mulai', '<=', Carbon::today())
            ->where(function ($q) {
                $q->whereNull('tanggal_selesai')
                  ->orWhereDate('tanggal_selesai', '>=', Carbon::today());
            })
            ->whereIn('target_role', ['all'])
            ->orderByRaw("CASE prioritas WHEN 'urgent' THEN 1 WHEN 'tinggi' THEN 2 WHEN 'normal' THEN 3 WHEN 'rendah' THEN 4 ELSE 5 END")
            ->take(4)
            ->get();

        $stats = [
            'total_karyawan'  => Karyawan::where('status_aktif', 'aktif')->count(),
            'total_departemen'=> Departemen::where('is_active', true)->count(),
            'total_lowongan'  => $lowongan->count(),
        ];

        $settings = LandingPageSetting::getSettings();

        return view('landing', compact('lowongan', 'pengumuman', 'stats', 'settings'));
    }
}
