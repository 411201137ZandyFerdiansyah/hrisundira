<?php

namespace App\Http\Controllers;

use App\Models\Reimbursement;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ReimbursementController extends Controller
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

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Reimbursement::with(['karyawan.departemen', 'approvedBy']);

        if (!$user->isAdminOrHrd() && $user->karyawan) {
            $query->where('karyawan_id', $user->karyawan->id);
        }

        if ($request->status) $query->where('status', $request->status);
        if ($request->kategori) $query->where('kategori', $request->kategori);
        if ($request->karyawan_id) $query->where('karyawan_id', $request->karyawan_id);
        
        // Filter berdasarkan periode 16 Juni - 15 Juli
        if ($request->tahun) {
            $periode = $this->getPeriodeDates($request->tahun);
            $query->whereBetween('tanggal_pengeluaran', [$periode['mulai'], $periode['selesai']]);
        } else {
            // Default ke periode saat ini
            $periode = $this->getPeriodeDates();
            $query->whereBetween('tanggal_pengeluaran', [$periode['mulai'], $periode['selesai']]);
        }

        $reimbursement = $query->latest()->paginate(15)->withQueryString();
        $karyawan_list = Karyawan::where('status_aktif', 'aktif')->orderBy('nama_lengkap')->get();

        $summary = [
            'pending' => Reimbursement::where('status', 'pending')->sum('jumlah'),
            'disetujui' => Reimbursement::where('status', 'disetujui')->sum('jumlah'),
            'dibayar' => Reimbursement::where('status', 'dibayar')->sum('jumlah'),
        ];

        return view('reimbursement.index', compact('reimbursement', 'karyawan_list', 'summary'));
    }

    public function create()
    {
        $karyawan_list = Karyawan::where('status_aktif', 'aktif')->orderBy('nama_lengkap')->get();
        $user = Auth::user();
        return view('reimbursement.create', compact('karyawan_list', 'user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
            'kategori' => 'required',
            'tanggal_pengeluaran' => 'required|date',
            'jumlah' => 'required|numeric|min:1000',
            'keterangan' => 'required|string',
        ]);

        $noReimb = 'RMB-' . date('Ymd') . '-' . str_pad(Reimbursement::whereDate('created_at', today())->count() + 1, 3, '0', STR_PAD_LEFT);

        $data = $request->all();
        $data['no_reimbursement'] = $noReimb;
        $data['status'] = 'pending';

        if ($request->hasFile('bukti_path')) {
            $data['bukti_path'] = $request->file('bukti_path')->store('reimbursement/bukti', 'public');
        }

        Reimbursement::create($data);

        return redirect()->route('reimbursement.index')->with('success', 'Pengajuan reimbursement berhasil. No: ' . $noReimb);
    }

    public function show(Reimbursement $reimbursement)
    {
        $reimbursement->load(['karyawan.departemen', 'approvedBy']);
        return view('reimbursement.show', compact('reimbursement'));
    }

    public function approve(Request $request, Reimbursement $reimbursement)
    {
        $reimbursement->update([
            'status' => 'disetujui',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'catatan_atasan' => $request->catatan_atasan,
        ]);
        return back()->with('success', 'Reimbursement berhasil disetujui.');
    }

    public function reject(Request $request, Reimbursement $reimbursement)
    {
        $request->validate(['catatan_atasan' => 'required|string']);
        $reimbursement->update([
            'status' => 'ditolak',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'catatan_atasan' => $request->catatan_atasan,
        ]);
        return back()->with('success', 'Reimbursement berhasil ditolak.');
    }

    public function bayar(Reimbursement $reimbursement)
    {
        $reimbursement->update(['status' => 'dibayar', 'tanggal_bayar' => today()]);
        return back()->with('success', 'Reimbursement telah ditandai sebagai dibayar.');
    }

    public function destroy(Reimbursement $reimbursement)
    {
        if ($reimbursement->status !== 'pending') {
            return back()->with('error', 'Hanya reimbursement dengan status pending yang dapat dihapus.');
        }
        if ($reimbursement->bukti_path) Storage::disk('public')->delete($reimbursement->bukti_path);
        $reimbursement->delete();
        return redirect()->route('reimbursement.index')->with('success', 'Data reimbursement berhasil dihapus.');
    }

    // Batalkan reimbursement (hanya jabatan tertentu yang bisa membatalkan)
    public function batalkan(Request $request, Reimbursement $reimbursement)
    {
        $user = Auth::user();

        // Cek apakah user bisa membatalkan berdasarkan jabatan (semua kecuali Staff)
        if (!$user->canApproveByJabatan()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk membatalkan reimbursement. Hanya jabatan tertentu yang bisa membatalkan.');
        }

        // Cek apakah status bisa dibatalkan (pending, disetujui, atau ditolak)
        if (!in_array($reimbursement->status, ['pending', 'disetujui', 'ditolak'])) {
            return back()->with('error', 'Reimbursement dengan status ' . $reimbursement->status . ' tidak dapat dibatalkan.');
        }

        $request->validate(['catatan_atasan' => 'nullable|string']);

        $reimbursement->update([
            'status'          => 'dibatalkan',
            'approved_by'     => $user->id,
            'approved_at'     => now(),
            'catatan_atasan'  => $request->catatan_atasan ?? 'Dibatalkan oleh ' . $user->name . '.',
        ]);

        return back()->with('success', 'Reimbursement berhasil dibatalkan.');
    }
}
