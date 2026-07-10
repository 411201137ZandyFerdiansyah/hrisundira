<?php

namespace App\Http\Controllers;

use App\Models\Cuti;
use App\Models\Izin;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CutiIzinController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Query Cuti
        $cutiQuery = Cuti::with(['karyawan.departemen', 'jenisCuti', 'hrd']);

        // Query Izin
        $izinQuery = Izin::with(['karyawan.departemen', 'hrd']);

        if (!$user->isAdminOrHrd()) {
            if ($user->role === 'direktur') {
                $direktoratIds = \App\Models\Direktorat::where('direktur_id', $user->id)->pluck('id')->toArray();
                if (!empty($direktoratIds)) {
                    $cutiQuery->whereHas('karyawan.departemen', function ($q) use ($direktoratIds) {
                        $q->whereIn('direktorat_id', $direktoratIds);
                    });
                    $izinQuery->whereHas('karyawan.departemen', function ($q) use ($direktoratIds) {
                        $q->whereIn('direktorat_id', $direktoratIds);
                    });
                }
            } elseif ($user->isAtasan()) {
                // Atasan melihat pengajuan dari karyawan di departemen atau direktorat yang sama
                $myKaryawan = $user->karyawan;
                if ($myKaryawan && $myKaryawan->departemen) {
                    $departemenId = $myKaryawan->departemen_id;
                    $direktoratId = $myKaryawan->departemen->direktorat_id;
                    $cutiQuery->whereHas('karyawan', function ($q) use ($departemenId, $direktoratId) {
                        $q->where('departemen_id', $departemenId)
                          ->orWhereHas('departemen', function ($d) use ($direktoratId) {
                              $d->where('direktorat_id', $direktoratId);
                          });
                    });
                    $izinQuery->whereHas('karyawan', function ($q) use ($departemenId, $direktoratId) {
                        $q->where('departemen_id', $departemenId)
                          ->orWhereHas('departemen', function ($d) use ($direktoratId) {
                              $d->where('direktorat_id', $direktoratId);
                          });
                    });
                } else {
                    $cutiQuery->where('karyawan_id', 0);
                    $izinQuery->where('karyawan_id', 0);
                }
            } elseif ($user->karyawan) {
                $cutiQuery->where('karyawan_id', $user->karyawan->id);
                $izinQuery->where('karyawan_id', $user->karyawan->id);
            } else {
                $cutiQuery->where('karyawan_id', 0);
                $izinQuery->where('karyawan_id', 0);
            }
        }

        if ($request->status) {
            $cutiQuery->where('status', $request->status);
            $izinQuery->where('status', $request->status);
        }
        if ($request->bulan) {
            $cutiQuery->whereMonth('tanggal_mulai', $request->bulan);
            $izinQuery->whereMonth('tanggal_mulai', $request->bulan);
        }
        if ($request->tahun) {
            $cutiQuery->whereYear('tanggal_mulai', $request->tahun);
            $izinQuery->whereYear('tanggal_mulai', $request->tahun);
        } else {
            $cutiQuery->whereYear('tanggal_mulai', now()->year);
            $izinQuery->whereYear('tanggal_mulai', now()->year);
        }

        $user = Auth::user();
        $myKaryawanId = $user->karyawan?->id;

        // Pisahkan: pengajuan pribadi vs pengajuan karyawan lain untuk diapprove
        $cutiSayaQuery = clone $cutiQuery;
        $cutiLainQuery = clone $cutiQuery;

        if ($myKaryawanId) {
            $cutiSayaQuery->where('karyawan_id', $myKaryawanId);
            $cutiLainQuery->where('karyawan_id', '!=', $myKaryawanId);
        } else {
            $cutiSayaQuery->where('karyawan_id', 0);
            // Jika user tidak punya karyawan, tampilkan semua yang lain untuk direktur/atasan
        }

        $cutiSaya = $cutiSayaQuery->latest()->paginate(10, ['*'], 'cutisaya_page')->withQueryString();
        $cutiLain = $cutiLainQuery->latest()->paginate(10, ['*'], 'cutilain_page')->withQueryString();

        $karyawan_list = Karyawan::where('status_aktif', 'aktif')->orderBy('nama_lengkap')->get();

        return view('cuti_izin.index', compact('cutiSaya', 'cutiLain', 'karyawan_list'));
    }
}
