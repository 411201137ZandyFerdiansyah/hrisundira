<?php

namespace App\Http\Controllers;

use App\Models\Izin;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class IzinController extends Controller
{
    public function index(Request $request)
    {
        $user  = Auth::user();
        $query = Izin::with(['karyawan.departemen', 'hrd']);

        // Non-admin hanya melihat izin milik sendiri, kecuali direktur lihat direktoratnya
        if (!$user->isAdminOrHrd()) {
            if ($user->role === 'direktur') {
                $direktoratIds = \App\Models\Direktorat::where('direktur_id', $user->id)->pluck('id')->toArray();
                if (!empty($direktoratIds)) {
                    $query->whereHas('karyawan.departemen', function ($q) use ($direktoratIds) {
                        $q->whereIn('direktorat_id', $direktoratIds);
                    });
                }
            } elseif ($user->karyawan) {
                $query->where('karyawan_id', $user->karyawan->id);
            }
        }

        if ($request->status)      $query->where('status', $request->status);
        if ($request->karyawan_id) $query->where('karyawan_id', $request->karyawan_id);
        if ($request->bulan)       $query->whereMonth('tanggal_mulai', $request->bulan);
        if ($request->tahun)       $query->whereYear('tanggal_mulai', $request->tahun ?? now()->year);

        $izin          = $query->latest()->paginate(15)->withQueryString();
        $karyawan_list = Karyawan::where('status_aktif', 'aktif')->orderBy('nama_lengkap')->get();

        return view('izin.index', compact('izin', 'karyawan_list'));
    }

    public function create()
    {
        $karyawan_list = Karyawan::where('status_aktif', 'aktif')->orderBy('nama_lengkap')->get();
        $user = Auth::user();
        $karyawan_saya = $user->karyawan;
        return view('izin.create', compact('karyawan_list', 'karyawan_saya'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
            'jenis_izin' => 'required|in:sakit,dinas,pribadi,keluarga,lainnya',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required|string|min:10',
        ]);

        $karyawan = Karyawan::with('user')->find($request->karyawan_id);

        // Batasi pengajuan izin berdasarkan role (staff sampai direktur)
        if (!$karyawan->user?->canSubmitCuti()) {
            return back()->withInput()->with('error', 'Karyawan dengan jabatan ini tidak dapat mengajukan izin.');
        }

        // Auto-assign atasan berdasarkan hierarki role
        $atasan = $this->findNextApprover($karyawan);

        $mulai = Carbon::parse($request->tanggal_mulai);
        $selesai = Carbon::parse($request->tanggal_selesai);
        $jumlahHari = $mulai->diffInDaysFiltered(function(Carbon $date) {
            return !$date->isWeekend();
        }, $selesai) + 1;

        $noIzin = 'IZN-' . date('Ymd') . '-' . str_pad(Izin::whereDate('created_at', today())->count() + 1, 3, '0', STR_PAD_LEFT);

        $data = $request->all();
        $data['no_izin']               = $noIzin;
        $data['atasan_id']             = $atasan?->id;
        $data['current_approval_level'] = $karyawan->user?->getRoleLevel() + 1;
        $data['jumlah_hari']           = $jumlahHari;
        $data['status']                = 'pending';
        $data['atasan_status']         = 'pending_atasan';

        if ($request->hasFile('dokumen_pendukung')) {
            $data['dokumen_pendukung'] = $request->file('dokumen_pendukung')->store('izin/dokumen', 'public');
        }

        $izin = Izin::create($data);

        // Jika pengaju adalah direktur (berdasarkan jabatan), bypass atasan approval (langsung ke HRD)
        if ($karyawan->jabatan && str_contains(strtolower($karyawan->jabatan->nama_jabatan), 'direktur')) {
            $izin->update([
                'status' => 'disetujui_atasan',
                'atasan_status' => 'disetujui_atasan',
                'atasan_approved_at' => now(),
                'atasan_catatan' => 'Auto-approve: pengaju adalah Direktur',
            ]);
        }

        return redirect()->route('izin.index')->with('success', 'Pengajuan izin berhasil dikirim. Menunggu persetujuan. Nomor: ' . $noIzin);
    }

    public function show(Izin $izin)
    {
        $izin->load(['karyawan.departemen', 'hrd']);
        return view('izin.show', compact('izin'));
    }

    // Cari atasan berikutnya berdasarkan hierarki role untuk level tertentu
    private function findApproverByLevel(Karyawan $karyawan, int $level): ?Karyawan
    {
        $role = array_search($level, \App\Models\User::ROLE_HIERARCHY);
        if (!$role) return null;

        // Cari di departemen yang sama dulu
        $atasan = Karyawan::where('departemen_id', $karyawan->departemen_id)
            ->where('status_aktif', 'aktif')
            ->where('id', '!=', $karyawan->id)
            ->whereHas('user', function($q) use ($role) {
                $q->where('role', $role);
            })
            ->first();

        // Fallback: cari di direktorat yang sama
        if (!$atasan && $karyawan->departemen && $karyawan->departemen->direktorat_id) {
            $atasan = Karyawan::where('status_aktif', 'aktif')
                ->where('id', '!=', $karyawan->id)
                ->whereHas('departemen', function($q) use ($karyawan) {
                    $q->where('direktorat_id', $karyawan->departemen->direktorat_id);
                })
                ->whereHas('user', function($q) use ($role) {
                    $q->where('role', $role);
                })
                ->first();
        }

        return $atasan;
    }

    // Cari atasan berikutnya berdasarkan hierarki role
    private function findNextApprover(Karyawan $karyawan): ?Karyawan
    {
        $nextLevel = $karyawan->user?->getNextApproverLevel();
        if (!$nextLevel) return null;
        return $this->findApproverByLevel($karyawan, $nextLevel);
    }

    // Admin/HRD: Setujui pengajuan izin
    public function approveHrd(Request $request, Izin $izin)
    {
        $request->validate(['catatan_hrd' => 'nullable|string']);

        $izin->update([
            'status'         => 'disetujui',
            'hrd_id'         => Auth::id(),
            'hrd_approved_at'=> now(),
            'catatan_hrd'    => $request->catatan_hrd,
        ]);

        return back()->with('success', 'Pengajuan izin berhasil disetujui.');
    }

    // Admin/HRD: Tolak pengajuan izin
    public function rejectHrd(Request $request, Izin $izin)
    {
        $request->validate(['catatan_hrd' => 'required|string|min:5']);

        $izin->update([
            'status'         => 'ditolak',
            'hrd_id'         => Auth::id(),
            'hrd_approved_at'=> now(),
            'catatan_hrd'    => $request->catatan_hrd,
        ]);

        return back()->with('success', 'Pengajuan izin berhasil ditolak.');
    }

    // Batalkan izin
    public function batalkan(Request $request, Izin $izin)
    {
        $user = Auth::user();
        $karyawanPemohon = $izin->karyawan;

        if (!$user->canApproveByJabatan()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk membatalkan izin.');
        }

        if (!$user->isAdminOrHrd() && !$user->isApproverFor($karyawanPemohon)) {
            return back()->with('error', 'Anda bukan atasan dari karyawan yang mengajukan izin ini.');
        }

        $request->validate(['catatan_hrd' => 'nullable|string']);

        $izin->update([
            'status'         => 'dibatalkan',
            'hrd_id'         => $user->id,
            'hrd_approved_at'=> now(),
            'catatan_hrd'    => $request->catatan_hrd ?? 'Dibatalkan oleh ' . $user->name . '.',
        ]);

        return back()->with('success', 'Izin berhasil dibatalkan.');
    }

    // Atasan: Approve izin (parallel approval: salah satu atasan di atas bisa approve)
    public function approveAtasan(Request $request, Izin $izin)
    {
        $user = Auth::user();
        $karyawanPemohon = $izin->karyawan;

        if (!$user->canApproveByJabatan()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk approve izin.');
        }

        if (!$user->isAdminOrHrd() && !$user->isApproverFor($karyawanPemohon)) {
            return back()->with('error', 'Anda bukan atasan dari karyawan yang mengajukan izin ini.');
        }

        if ($izin->status !== 'pending') {
            return back()->with('error', 'Izin sudah diproses sebelumnya.');
        }

        $request->validate(['atasan_catatan' => 'nullable|string']);

        $izin->update([
            'status'            => 'disetujui_atasan',
            'atasan_status'     => 'disetujui_atasan',
            'atasan_approved_at'=> now(),
            'atasan_catatan'    => $request->atasan_catatan,
        ]);

        return back()->with('success', 'Pengajuan izin berhasil disetujui. Menunggu validasi HRD/Admin.');
    }

    // Atasan: Tolak izin (parallel approval)
    public function rejectAtasan(Request $request, Izin $izin)
    {
        $user = Auth::user();
        $karyawanPemohon = $izin->karyawan;

        if (!$user->canApproveByJabatan()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk menolak izin.');
        }

        if (!$user->isAdminOrHrd() && !$user->isApproverFor($karyawanPemohon)) {
            return back()->with('error', 'Anda bukan atasan dari karyawan yang mengajukan izin ini.');
        }

        if ($izin->status !== 'pending') {
            return back()->with('error', 'Izin sudah diproses sebelumnya.');
        }

        $request->validate(['atasan_catatan' => 'required|string|min:5']);

        $izin->update([
            'status'            => 'ditolak',
            'atasan_status'     => 'ditolak_atasan',
            'atasan_approved_at'=> now(),
            'atasan_catatan'    => $request->atasan_catatan,
        ]);

        return back()->with('success', 'Pengajuan izin berhasil ditolak.');
    }

    public function destroy(Izin $izin)
    {
        if ($izin->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan dengan status pending yang dapat dihapus.');
        }
        $izin->delete();
        return redirect()->route('izin.index')->with('success', 'Pengajuan izin berhasil dihapus.');
    }
}
