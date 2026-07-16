<?php

namespace App\Http\Controllers;

use App\Models\Cuti;
use App\Models\JenisCuti;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CutiController extends Controller
{
    public function index(Request $request)
    {
        $user  = Auth::user();
        $query = Cuti::with(['karyawan.departemen', 'jenisCuti', 'hrd']);

        // Non-admin hanya melihat cuti milik sendiri, kecuali direktur lihat direktoratnya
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
        
        // Filter berdasarkan tanggal spesifik
        if ($request->tanggal) {
            $query->whereDate('tanggal_mulai', $request->tanggal);
        }
        
        // Filter berdasarkan bulan
        if ($request->bulan) {
            $query->whereMonth('tanggal_mulai', $request->bulan);
        }
        
        // Filter berdasarkan tahun
        if ($request->tahun) {
            $query->whereYear('tanggal_mulai', $request->tahun);
        }
        
        // Default filter jika tidak ada filter tanggal
        if (!$request->tanggal && !$request->bulan && !$request->tahun) {
            $tanggalMulai = now()->startOfMonth();
            $tanggalSelesai = now()->endOfMonth();
            $query->whereBetween('tanggal_mulai', [$tanggalMulai, $tanggalSelesai]);
        }

        $cuti          = $query->latest()->paginate(15)->withQueryString();
        $jenis_cuti    = JenisCuti::where('is_active', true)->get();
        $karyawan_list = Karyawan::where('status_aktif', 'aktif')->orderBy('nama_lengkap')->get();

        return view('cuti.index', compact('cuti', 'jenis_cuti', 'karyawan_list'));
    }

    public function create()
    {
        $jenis_cuti = JenisCuti::where('is_active', true)->get();
        $karyawan_list = Karyawan::where('status_aktif', 'aktif')->orderBy('nama_lengkap')->get();
        $user = Auth::user();
        $karyawan_saya = $user->karyawan;
        return view('cuti.create', compact('jenis_cuti', 'karyawan_list', 'karyawan_saya'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
            'jenis_cuti_id' => 'required|exists:jenis_cuti,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required|string|min:10',
        ]);

        $karyawan = Karyawan::with('user')->find($request->karyawan_id);

        // Batasi pengajuan cuti berdasarkan role
        if (!$karyawan->user?->canSubmitCuti()) {
            return back()->withInput()->with('error', 'Karyawan dengan jabatan ini tidak dapat mengajukan cuti/izin secara mandiri.');
        }

        // Auto-assign atasan berdasarkan hierarki role
        $atasan = $this->findNextApprover($karyawan);

        $mulai = Carbon::parse($request->tanggal_mulai);
        $selesai = Carbon::parse($request->tanggal_selesai);
        $jumlahHari = $mulai->diffInDaysFiltered(function(Carbon $date) {
            return !$date->isWeekend();
        }, $selesai) + 1;

        $noCuti = 'CUT-' . date('Ymd') . '-' . str_pad(Cuti::whereDate('created_at', today())->count() + 1, 3, '0', STR_PAD_LEFT);

        $data = $request->all();
        $data['no_cuti']               = $noCuti;
        $data['atasan_id']             = $atasan?->id;
        $data['current_approval_level'] = $karyawan->user?->getRoleLevel() + 1;
        $data['jumlah_hari']           = $jumlahHari;
        $data['status']                = 'pending';
        $data['atasan_status']         = 'pending_atasan';

        if ($request->hasFile('dokumen_pendukung')) {
            $data['dokumen_pendukung'] = $request->file('dokumen_pendukung')->store('cuti/dokumen', 'public');
        }

        $cuti = Cuti::create($data);

        // Jika pengaju adalah direktur (berdasarkan jabatan), bypass atasan approval (langsung ke HRD)
        if ($karyawan->jabatan && str_contains(strtolower($karyawan->jabatan->nama_jabatan), 'direktur')) {
            $cuti->update([
                'status' => 'disetujui_atasan',
                'atasan_status' => 'disetujui_atasan',
                'atasan_approved_at' => now(),
                'catatan_atasan' => 'Auto-approve: pengaju adalah Direktur',
            ]);
        }

        return redirect()->route('cuti.index')->with('success', 'Pengajuan cuti berhasil dikirim. Menunggu persetujuan Admin/HRD. Nomor: ' . $noCuti);
    }

    public function show(Cuti $cuti)
    {
        $cuti->load(['karyawan.departemen', 'jenisCuti', 'hrd']);
        return view('cuti.show', compact('cuti'));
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

        // Fallback: cari di direktorat yang sama (untuk kepala_bagian ke atas)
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

    // Admin/HRD: Setujui pengajuan cuti
    public function approveHrd(Request $request, Cuti $cuti)
    {
        $request->validate(['catatan_atasan' => 'nullable|string']);

        $cuti->update([
            'status'         => 'disetujui',
            'hrd_id'         => Auth::id(),
            'hrd_approved_at'=> now(),
            'catatan_atasan' => $request->catatan_atasan,
        ]);

        return back()->with('success', 'Pengajuan cuti berhasil disetujui.');
    }

    // Admin/HRD: Tolak pengajuan cuti
    public function rejectHrd(Request $request, Cuti $cuti)
    {
        $request->validate(['catatan_atasan' => 'required|string|min:5']);

        $cuti->update([
            'status'         => 'ditolak',
            'hrd_id'         => Auth::id(),
            'hrd_approved_at'=> now(),
            'catatan_atasan' => $request->catatan_atasan,
        ]);

        return back()->with('success', 'Pengajuan cuti berhasil ditolak.');
    }

    // Batalkan cuti (hanya jabatan tertentu yang bisa membatalkan)
    public function batalkan(Request $request, Cuti $cuti)
    {
        $user = Auth::user();
        $karyawanPemohon = $cuti->karyawan;

        // Cek apakah user bisa membatalkan berdasarkan jabatan (semua kecuali Staff)
        if (!$user->canApproveByJabatan()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk membatalkan cuti. Hanya jabatan tertentu yang bisa membatalkan.');
        }

        // Cek apakah user adalah atasan dari karyawan yang mengajukan cuti
        // atau HRD/Superadmin bisa membatalkan semua
        if (!$user->isAdminOrHrd() && !$user->isApproverFor($karyawanPemohon)) {
            return back()->with('error', 'Anda bukan atasan dari karyawan yang mengajukan cuti ini.');
        }

        $request->validate(['catatan_atasan' => 'nullable|string']);

        $cuti->update([
            'status'         => 'dibatalkan',
            'hrd_id'         => $user->id,
            'hrd_approved_at'=> now(),
            'catatan_atasan' => $request->catatan_atasan ?? 'Dibatalkan oleh ' . $user->name . '.',
        ]);

        return back()->with('success', 'Cuti berhasil dibatalkan. Karyawan dapat melakukan absensi kembali.');
    }

    // Atasan: Approve cuti (parallel approval: salah satu atasan di atas bisa approve)
    public function approveAtasan(Request $request, Cuti $cuti)
    {
        $user = Auth::user();
        $karyawanPemohon = $cuti->karyawan;

        // Cek apakah user bisa approve berdasarkan jabatan
        if (!$user->canApproveByJabatan()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk approve cuti. Hanya jabatan tertentu yang bisa approve.');
        }

        // Cek apakah user adalah atasan dari karyawan yang mengajukan cuti
        if (!$user->isAdminOrHrd() && !$user->isApproverFor($karyawanPemohon)) {
            return back()->with('error', 'Anda bukan atasan dari karyawan yang mengajukan cuti ini.');
        }

        // Cek apakah status masih pending
        if ($cuti->status !== 'pending') {
            return back()->with('error', 'Cuti sudah diproses sebelumnya.');
        }

        $request->validate(['catatan_atasan' => 'nullable|string']);

        $cuti->update([
            'status'         => 'disetujui_atasan',
            'atasan_status'  => 'disetujui_atasan',
            'atasan_approved_at' => now(),
            'catatan_atasan' => $request->catatan_atasan,
        ]);

        return back()->with('success', 'Pengajuan cuti berhasil disetujui. Menunggu validasi HRD/Admin.');
    }

    // Atasan: Tolak cuti (parallel approval)
    public function rejectAtasan(Request $request, Cuti $cuti)
    {
        $user = Auth::user();
        $karyawanPemohon = $cuti->karyawan;

        // Cek apakah user bisa approve berdasarkan jabatan
        if (!$user->canApproveByJabatan()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk menolak cuti.');
        }

        // Cek apakah user adalah atasan dari karyawan yang mengajukan cuti
        if (!$user->isAdminOrHrd() && !$user->isApproverFor($karyawanPemohon)) {
            return back()->with('error', 'Anda bukan atasan dari karyawan yang mengajukan cuti ini.');
        }

        // Cek apakah status masih pending
        if ($cuti->status !== 'pending') {
            return back()->with('error', 'Cuti sudah diproses sebelumnya.');
        }

        $request->validate(['catatan_atasan' => 'required|string|min:5']);

        $cuti->update([
            'status'         => 'ditolak',
            'atasan_status'  => 'ditolak_atasan',
            'hrd_id'         => $user->id,
            'hrd_approved_at'=> now(),
            'catatan_atasan' => $request->catatan_atasan,
        ]);

        return back()->with('success', 'Pengajuan cuti berhasil ditolak.');
    }

    public function destroy(Cuti $cuti)
    {
        if ($cuti->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan dengan status pending yang dapat dihapus.');
        }
        $cuti->delete();
        return redirect()->route('cuti.index')->with('success', 'Pengajuan cuti berhasil dihapus.');
    }
}
