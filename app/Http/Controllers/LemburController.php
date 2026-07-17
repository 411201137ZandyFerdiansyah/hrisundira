<?php

namespace App\Http\Controllers;

use App\Models\Lembur;
use App\Models\Karyawan;
use App\Models\JadwalKaryawan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LemburController extends Controller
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
        $query = Lembur::with(['karyawan', 'atasan', 'hrd']);

        // Filter berdasarkan periode 16 Juni - 15 Juli
        if ($request->has('tahun') && $request->tahun) {
            $periode = $this->getPeriodeDates($request->tahun);
            $query->whereBetween('tanggal', [$periode['mulai'], $periode['selesai']]);
        } else {
            // Default ke periode saat ini
            $periode = $this->getPeriodeDates();
            $query->whereBetween('tanggal', [$periode['mulai'], $periode['selesai']]);
        }

        if ($request->has('karyawan_id') && $request->karyawan_id) {
            $query->byKaryawan($request->karyawan_id);
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter based on user role
        $user = auth()->user();
        if ($user->isAdminOrHrd()) {
            // Admin/HRD: lihat semua
        } elseif ($user->role === 'direktur') {
            // Direktur: lihat lembur di direktorat yang sama (berdasarkan karyawan pengaju)
            $direktoratIds = \App\Models\Direktorat::where('direktur_id', $user->id)->pluck('id')->toArray();
            if (!empty($direktoratIds)) {
                $query->whereHas('karyawan.departemen', function ($q) use ($direktoratIds) {
                    $q->whereIn('direktorat_id', $direktoratIds);
                });
            }
        } elseif ($user->karyawan) {
            // Karyawan, Staff, dan Atasan: hanya melihat pengajuan milik sendiri
            // Approval tetap bisa dilakukan lewat halaman lain jika diperlukan
            $query->where('karyawan_id', $user->karyawan->id);
        }

        $lembur = $query->latest()->paginate(10);
        $karyawan = Karyawan::where('status_aktif', 'aktif')->get();

        return view('lembur.index', compact('lembur', 'karyawan'));
    }

    public function create()
    {
        $user = auth()->user();

        if (!$user->karyawan) {
            return redirect()->route('lembur.index')
                ->with('info', 'Anda belum terhubung ke data karyawan.');
        }

        $karyawan           = $user->karyawan;
        $selectedKaryawanId = $karyawan?->id;
        $defaultShift       = null;
        $jadwalList         = [];

        if ($karyawan) {
            $jadwals = JadwalKaryawan::with('shift')
                ->where('karyawan_id', $karyawan->id)
                ->where('tanggal', '>=', today()->subDays(60))
                ->where('tanggal', '<=', today())
                ->get();

            foreach ($jadwals as $j) {
                if ($j->shift) {
                    $jadwalList[$j->tanggal->format('Y-m-d')] = [
                        'nama_shift' => $j->shift->nama_shift,
                        'jam_masuk'  => substr($j->shift->jam_masuk, 0, 5),
                        'jam_keluar' => substr($j->shift->jam_keluar, 0, 5),
                        'status'     => $j->status,
                    ];
                }
            }

            if ($karyawan->shift) {
                $defaultShift = [
                    'nama_shift' => $karyawan->shift->nama_shift,
                    'jam_masuk'  => substr($karyawan->shift->jam_masuk, 0, 5),
                    'jam_keluar' => substr($karyawan->shift->jam_keluar, 0, 5),
                ];
            }
        }

        return view('lembur.create', compact('karyawan', 'selectedKaryawanId', 'jadwalList', 'defaultShift'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->karyawan) {
            return redirect()->route('lembur.index')
                ->with('info', 'Anda belum terhubung ke data karyawan.');
        }

        $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
            'tanggal'     => 'required|date|before_or_equal:today',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'tipe_hari'   => 'required|in:kerja,libur',
            'keterangan'  => 'nullable|string',
            'dokumen_pendukung' => 'sometimes|nullable|file|mimes:jpeg,jpg,png,pdf|max:2048',
        ]);

        $karyawan = Karyawan::find($request->karyawan_id);
        $periode  = date('Y-m', strtotime($request->tanggal));

        // Validasi: jam lembur tidak boleh tumpang tindih dengan shift
        $jadwal = JadwalKaryawan::with('shift')
            ->where('karyawan_id', $karyawan->id)
            ->whereDate('tanggal', $request->tanggal)
            ->first();
        $shift = $jadwal?->shift ?? $karyawan->shift;

        if ($shift && (!$jadwal || $jadwal->status !== 'libur')) {
            $shiftMasuk    = strtotime($request->tanggal . ' ' . $shift->jam_masuk);
            $shiftKeluar   = strtotime($request->tanggal . ' ' . $shift->jam_keluar);
            $lemburMulai   = strtotime($request->tanggal . ' ' . $request->jam_mulai);
            $lemburSelesai = strtotime($request->tanggal . ' ' . $request->jam_selesai);

            if ($lemburMulai < $shiftKeluar && $lemburSelesai > $shiftMasuk) {
                return back()->withInput()->with(
                    'error',
                    'Jam lembur (' . $request->jam_mulai . '–' . $request->jam_selesai .
                    ') tumpang tindih dengan jam shift (' .
                    substr($shift->jam_masuk, 0, 5) . '–' . substr($shift->jam_keluar, 0, 5) .
                    '). Pengajuan lembur harus berada di luar jam shift.'
                );
            }
        }

        // Batasi pengajuan lembur: hanya staff & kepala_sub_bagian
        if (!$karyawan->user?->canSubmitLembur()) {
            return back()->withInput()->with('error', 'Karyawan dengan jabatan ini tidak dapat mengajukan lembur.');
        }

        // Auto-assign atasan berdasarkan hierarki role
        $atasan = $this->findNextApprover($karyawan);

        // Hitung total jam aktual (desimal), lalu bulatkan ke atas (ceil)
        // Contoh: 1j30m = 1.5 jam -> ceil = 2 jam | 4j36m = 4.6 jam -> ceil = 5 jam
        $jamMulai      = strtotime($request->jam_mulai);
        $jamSelesai    = strtotime($request->jam_selesai);
        $totalJamAktual = ($jamSelesai - $jamMulai) / 3600;
        $totalJam       = (int) ceil($totalJamAktual); // dibulatkan ke atas

        // Check max 40 hours per cutoff period
        $existingHours = Lembur::byPeriode($periode)
            ->byKaryawan($request->karyawan_id)
            ->disetujui()
            ->sum('total_jam');

        if ($existingHours + $totalJam > 40) {
            return back()->withInput()->with('error', 'Total jam lembur melebihi batas maksimal 40 jam dalam periode cut-off. Sisa jam: ' . (40 - $existingHours));
        }

        // Multiplier progresif: jam ke-1 = 1.5x, jam ke-2 dst = 2.0x
        // (weighted average untuk disimpan di kolom multiplier)
        if ($totalJam <= 1) {
            $multiplier = 1.5;
        } else {
            $multiplier = (1.5 + ($totalJam - 1) * 2.0) / $totalJam;
        }

        // Create lembur record
        $lembur = new Lembur([
            'karyawan_id' => $request->karyawan_id,
            'atasan_id' => $atasan?->id,
            'current_approval_level' => $karyawan->user?->getRoleLevel() + 1, // Role-based approval hierarchy
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'total_jam' => $totalJam,
            'tipe_hari' => $request->tipe_hari,
            'multiplier' => $multiplier,
            'periode_cutoff' => $periode,
            'keterangan' => $request->keterangan,
            'status' => 'pending',
            'atasan_status' => 'pending_atasan',
        ]); // atasan hanya diberitahu, approval oleh Admin/HRD

        // Handle file upload
        if ($request->hasFile('dokumen_pendukung')) {
            $lembur->dokumen_pendukung = $request->file('dokumen_pendukung')->store('lembur/dokumen', 'public');
        }

        // Calculate upah
        $calculation = $lembur->calculateUpah();
        $lembur->upah_per_jam = $calculation['upah_per_jam'];
        $lembur->total_upah = $calculation['total_upah'];
        $lembur->save();

        return redirect()->route('lembur.index')->with('success', 'Data lembur berhasil ditambahkan. Menunggu persetujuan Admin/HRD.');
    }

    public function show(Lembur $lembur)
    {
        $lembur->load(['karyawan', 'atasan', 'hrd']);
        return view('lembur.show', compact('lembur'));
    }

    public function edit(Lembur $lembur)
    {
        $karyawan = Karyawan::where('status_aktif', 'aktif')->get();
        return view('lembur.edit', compact('lembur', 'karyawan'));
    }

    public function update(Request $request, Lembur $lembur)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'tipe_hari' => 'required|in:kerja,libur',
            'multiplier' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string',
        ]);

        $periode = date('Y-m', strtotime($request->tanggal));

        // Hitung total jam dengan pembulatan ceil
        $jamMulai       = strtotime($request->jam_mulai);
        $jamSelesai     = strtotime($request->jam_selesai);
        $totalJamAktual = ($jamSelesai - $jamMulai) / 3600;
        $totalJam       = (int) ceil($totalJamAktual);

        // Check max 40 hours per cutoff period (excluding current record)
        $existingHours = Lembur::byPeriode($periode)
            ->byKaryawan($request->karyawan_id)
            ->disetujui()
            ->where('id', '!=', $lembur->id)
            ->sum('total_jam');

        if ($existingHours + $totalJam > 40) {
            return back()->withInput()->with('error', 'Total jam lembur melebihi batas maksimal 40 jam dalam periode cut-off. Sisa jam: ' . (40 - $existingHours));
        }

        $lembur->update([
            'karyawan_id' => $request->karyawan_id,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'total_jam' => $totalJam,
            'tipe_hari' => $request->tipe_hari,
            'multiplier' => $request->multiplier,
            'periode_cutoff' => $periode,
            'keterangan' => $request->keterangan,
        ]);

        // Recalculate upah
        $calculation = $lembur->calculateUpah();
        $lembur->upah_per_jam = $calculation['upah_per_jam'];
        $lembur->total_upah = $calculation['total_upah'];
        $lembur->save();

        return redirect()->route('lembur.index')->with('success', 'Data lembur berhasil diperbarui');
    }

    // Karyawan: Halaman kamera absensi lembur
    public function showAbsensi(Lembur $lembur)
    {
        $user = auth()->user();

        if ($lembur->karyawan_id !== $user->karyawan?->id) {
            return redirect()->route('lembur.index')
                ->with('error', 'Anda tidak berhak mengakses halaman ini.');
        }
        if ($lembur->status !== 'disetujui') {
            return redirect()->route('lembur.show', $lembur)
                ->with('error', 'Absensi lembur hanya tersedia untuk lembur yang sudah disetujui.');
        }

        return view('lembur.absensi', compact('lembur'));
    }

    // Karyawan: Check-in lembur (dengan foto kamera)
    public function checkIn(Request $request, Lembur $lembur)
    {
        $user = auth()->user();

        if ($lembur->karyawan_id !== $user->karyawan?->id) {
            return redirect()->route('lembur.index')
                ->with('error', 'Anda tidak berhak melakukan check-in lembur ini.');
        }
        if ($lembur->status !== 'disetujui') {
            return redirect()->route('lembur.show', $lembur)
                ->with('error', 'Lembur belum disetujui.');
        }
        if ($lembur->jam_masuk_aktual) {
            return redirect()->route('lembur.absensi', $lembur)
                ->with('error', 'Check-in lembur sudah dilakukan.');
        }
        if (!$lembur->tanggal->isToday()) {
            return redirect()->route('lembur.show', $lembur)
                ->with('error', 'Check-in hanya bisa dilakukan pada tanggal lembur (' . $lembur->tanggal->format('d M Y') . ').');
        }

        $foto = null;
        if ($request->hasFile('foto_masuk')) {
            $foto = $request->file('foto_masuk')->store('lembur/masuk', 'public');
        } elseif ($request->foto_base64) {
            $foto = $this->saveBase64Image($request->foto_base64, 'lembur/masuk');
        }

        $lembur->update([
            'jam_masuk_aktual'  => Carbon::now()->format('H:i:s'),
            'foto_masuk_lembur' => $foto,
        ]);

        return redirect()->route('lembur.absensi', $lembur)
            ->with('success', 'Check-in lembur berhasil pukul ' . Carbon::now()->format('H:i') . '.');
    }

    // Karyawan: Check-out lembur (dengan foto kamera)
    public function checkOut(Request $request, Lembur $lembur)
    {
        $user = auth()->user();

        if ($lembur->karyawan_id !== $user->karyawan?->id) {
            return redirect()->route('lembur.index')
                ->with('error', 'Anda tidak berhak melakukan check-out lembur ini.');
        }
        if (!$lembur->jam_masuk_aktual) {
            return redirect()->route('lembur.absensi', $lembur)
                ->with('error', 'Anda belum melakukan check-in lembur.');
        }
        if ($lembur->jam_keluar_aktual) {
            return redirect()->route('lembur.absensi', $lembur)
                ->with('error', 'Check-out lembur sudah dilakukan.');
        }

        $masuk          = strtotime(Carbon::today()->format('Y-m-d') . ' ' . $lembur->jam_masuk_aktual);
        $keluar         = time();
        $totalJamAktual = round(($keluar - $masuk) / 3600, 2);

        if ($totalJamAktual <= 0) {
            return redirect()->route('lembur.absensi', $lembur)
                ->with('error', 'Jam keluar tidak valid.');
        }

        $foto = null;
        if ($request->hasFile('foto_keluar')) {
            $foto = $request->file('foto_keluar')->store('lembur/keluar', 'public');
        } elseif ($request->foto_base64) {
            $foto = $this->saveBase64Image($request->foto_base64, 'lembur/keluar');
        }

        $multiplier = $totalJamAktual <= 1
            ? ($lembur->tipe_hari === 'kerja' ? 1.5 : 2)
            : ($lembur->tipe_hari === 'kerja' ? 2   : 3);

        $lembur->jam_keluar_aktual  = Carbon::now()->format('H:i:s');
        $lembur->foto_keluar_lembur = $foto;
        $lembur->total_jam          = $totalJamAktual;
        $lembur->multiplier         = $multiplier;
        $lembur->save();

        $calc = $lembur->calculateUpah();
        $lembur->upah_per_jam = $calc['upah_per_jam'];
        $lembur->total_upah   = $calc['total_upah'];
        $lembur->save();

        return redirect()->route('lembur.absensi', $lembur)
            ->with('success',
                'Check-out lembur berhasil pukul ' . Carbon::now()->format('H:i') .
                '. Total jam aktual: ' . number_format($totalJamAktual, 2) . ' jam.');
    }

    private function saveBase64Image(string $base64, string $path): ?string
    {
        if (preg_match('/^data:image\/(\w+);base64,/', $base64, $type)) {
            $data     = substr($base64, strpos($base64, ',') + 1);
            $type     = strtolower($type[1]);
            $filename = uniqid() . '.' . $type;
            Storage::disk('public')->put($path . '/' . $filename, base64_decode($data));
            return $path . '/' . $filename;
        }
        return null;
    }

    // Cari atasan berikutnya berdasarkan hierarki role untuk level tertentu
    private function findApproverByLevel(Karyawan $karyawan, int $level): ?Karyawan
    {
        $role = array_search($level, User::ROLE_HIERARCHY);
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

    // Admin/HRD: Final approve lembur (setelah disetujui_atasan)
    public function approveHrd(Request $request, Lembur $lembur)
    {
        if (!auth()->user()->isAdminOrHrd()) {
            return back()->with('error', 'Hanya HRD/Admin yang bisa melakukan persetujuan akhir.');
        }

        if (!in_array($lembur->status, ['disetujui_atasan', 'pending'])) {
            return back()->with('error', 'Status lembur tidak memungkinkan untuk disetujui.');
        }

        $lembur->update([
            'status'          => 'disetujui',
            'hrd_id'          => auth()->id(),
            'hrd_approved_at' => now(),
        ]);

        return back()->with('success', 'Lembur berhasil disetujui (final).');
    }

    // Admin/HRD: Tolak lembur
    public function rejectHrd(Request $request, Lembur $lembur)
    {
        if (!auth()->user()->isAdminOrHrd()) {
            return back()->with('error', 'Hanya HRD/Admin yang bisa menolak lembur.');
        }

        $request->validate(['catatan' => 'nullable|string']);

        $lembur->update([
            'status'          => 'ditolak',
            'hrd_id'          => auth()->id(),
            'hrd_approved_at' => now(),
            'atasan_catatan'  => $request->catatan,
        ]);

        return back()->with('success', 'Lembur berhasil ditolak.');
    }

    // Cek apakah user adalah direktur dari direktorat tempat karyawan pengaju lembur bekerja
    private function isDirekturDariLembur(User $user, Lembur $lembur): bool
    {
        if ($user->role !== 'direktur') {
            return false;
        }

        $karyawan = Karyawan::with('departemen.direktorat')->find($lembur->karyawan_id);
        if (!$karyawan || !$karyawan->departemen || !$karyawan->departemen->direktorat) {
            return false;
        }

        return $karyawan->departemen->direktorat->direktur_id === $user->id;
    }

    // Atasan: Approve lembur (parallel approval: salah satu atasan di atas bisa approve)
    public function approveAtasan(Request $request, Lembur $lembur)
    {
        $user = auth()->user();
        $karyawanPemohon = $lembur->karyawan;

        if (!$user->canApproveByJabatan()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk approve lembur.');
        }

        if (!$user->isAdminOrHrd() && !$user->isApproverFor($karyawanPemohon)) {
            return back()->with('error', 'Anda bukan atasan dari karyawan yang mengajukan lembur ini.');
        }

        if (!in_array($lembur->status, ['pending'])) {
            return back()->with('error', 'Lembur sudah diproses sebelumnya.');
        }

        $request->validate(['catatan' => 'nullable|string']);

        $lembur->update([
            'status'             => 'disetujui_atasan',
            'atasan_status'      => 'disetujui_atasan',
            'atasan_approved_at' => now(),
            'atasan_catatan'     => $request->catatan,
        ]);

        return back()->with('success', 'Lembur disetujui. Menunggu persetujuan akhir HRD.');
    }

    // Atasan: Tolak lembur (parallel approval)
    public function rejectAtasan(Request $request, Lembur $lembur)
    {
        $user = auth()->user();
        $karyawanPemohon = $lembur->karyawan;

        if (!$user->canApproveByJabatan()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk menolak lembur.');
        }

        if (!$user->isAdminOrHrd() && !$user->isApproverFor($karyawanPemohon)) {
            return back()->with('error', 'Anda bukan atasan dari karyawan yang mengajukan lembur ini.');
        }

        if (!in_array($lembur->status, ['pending'])) {
            return back()->with('error', 'Lembur sudah diproses sebelumnya.');
        }

        $request->validate(['catatan' => 'nullable|string']);

        $lembur->update([
            'status'              => 'ditolak',
            'atasan_status'       => 'ditolak_atasan',
            'atasan_approved_at'  => now(),
            'atasan_catatan'      => $request->catatan,
        ]);

        return back()->with('success', 'Lembur berhasil ditolak.');
    }

    public function destroy(Lembur $lembur)
    {
        if ($lembur->status !== 'pending') {
            return back()->with('error', 'Hanya lembur berstatus pending yang dapat dihapus.');
        }
        $lembur->delete();
        return redirect()->route('lembur.index')->with('success', 'Data lembur berhasil dihapus.');
    }

    // Batalkan lembur (hanya jabatan tertentu yang bisa membatalkan)
    public function batalkan(Request $request, Lembur $lembur)
    {
        $user = auth()->user();

        // Cek apakah user bisa membatalkan berdasarkan jabatan (semua kecuali Staff)
        if (!$user->canApproveByJabatan()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk membatalkan lembur. Hanya jabatan tertentu yang bisa membatalkan.');
        }

        // Cek apakah user adalah atasan dari karyawan yang mengajukan lembur
        // atau HRD/Superadmin bisa membatalkan semua
        $karyawanPemohon = $lembur->karyawan;
        if (!$user->isAdminOrHrd() && !$user->isApproverFor($karyawanPemohon)) {
            return back()->with('error', 'Anda bukan atasan dari karyawan yang mengajukan lembur ini.');
        }

        // Cek apakah status bisa dibatalkan (pending atau disetujui)
        if (!in_array($lembur->status, ['pending', 'disetujui_atasan', 'disetujui'])) {
            return back()->with('error', 'Lembur dengan status ' . $lembur->status . ' tidak dapat dibatalkan.');
        }

        $request->validate(['catatan' => 'nullable|string']);

        $lembur->update([
            'status'          => 'dibatalkan',
            'hrd_id'          => $user->id,
            'hrd_approved_at' => now(),
            'atasan_catatan'  => $request->catatan ?? 'Dibatalkan oleh ' . $user->name . '.',
        ]);

        return back()->with('success', 'Lembur berhasil dibatalkan.');
    }

    public function import(Request $request)
    {
        if (!auth()->user()->isAdminOrHrd()) {
            abort(403, 'Hanya Admin/HRD yang dapat mengimport data.');
        }

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:10240',
        ]);

        $file = $request->file('file');

        try {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
            $spreadsheet = $reader->load($file->getPathname());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();
            $header = array_shift($rows);

            $imported = 0;
            $errors = [];

            DB::beginTransaction();
            foreach ($rows as $row) {
                if (empty(array_filter($row))) continue;

                $data = array_combine($header, $row);

                // Find karyawan by Nama Lengkap (bukan NIK lagi)
                $karyawan = Karyawan::where('nama_lengkap', trim($data['Nama Karyawan']))->first();
                if (!$karyawan) {
                    $errors[] = "Nama Karyawan '{$data['Nama Karyawan']}' tidak ditemukan dalam database";
                    continue;
                }

                // Validate tipe hari
                $tipeHari = strtolower($data['Tipe Hari'] ?? 'kerja');
                if (!in_array($tipeHari, ['kerja', 'libur'])) {
                    $errors[] = "Tipe Hari tidak valid untuk '{$data['Nama Karyawan']}'";
                    continue;
                }

                // Calculate total jam
                $jamMulai = strtotime($data['Tanggal'] . ' ' . $data['Jam Mulai']);
                $jamSelesai = strtotime($data['Tanggal'] . ' ' . $data['Jam Selesai']);
                $totalJamAktual = ($jamSelesai - $jamMulai) / 3600;
                $totalJam = (int) ceil($totalJamAktual);

                // Calculate multiplier
                if ($totalJam <= 1) {
                    $multiplier = $tipeHari === 'kerja' ? 1.5 : 2;
                } else {
                    $multiplier = ($tipeHari === 'kerja' ? 1.5 : 2 + ($totalJam - 1) * ($tipeHari === 'kerja' ? 2 : 3)) / $totalJam;
                }

                // Auto-assign atasan
                $atasan = $this->findNextApprover($karyawan);

                $periode = date('Y-m', strtotime($data['Tanggal']));

                // Create lembur record
                $lembur = new Lembur([
                    'karyawan_id' => $karyawan->id,
                    'atasan_id' => $atasan?->id,
                    'current_approval_level' => $karyawan->user?->getRoleLevel() + 1, // Role-based approval hierarchy
                    'tanggal' => $data['Tanggal'],
                    'jam_mulai' => $data['Jam Mulai'],
                    'jam_selesai' => $data['Jam Selesai'],
                    'total_jam' => $totalJam,
                    'tipe_hari' => $tipeHari,
                    'multiplier' => $multiplier,
                    'periode_cutoff' => $periode,
                    'keterangan' => $data['Keterangan'] ?? '',
                    'status' => 'disetujui', // Auto approve for imported data
                    'hrd_id' => auth()->id(),
                    'hrd_approved_at' => now(),
                ]);

                // Calculate upah
                $calculation = $lembur->calculateUpah();
                $lembur->upah_per_jam = $calculation['upah_per_jam'];
                $lembur->total_upah = $calculation['total_upah'];
                $lembur->save();

                $imported++;
            }
            DB::commit();

            $message = "Berhasil mengimport {$imported} data lembur." . (count($errors) > 0 ? ' ' . implode(', ', $errors) : '');

            // Return JSON response for AJAX import
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'imported' => $imported,
                    'skipped' => count($errors),
                    'errors' => $errors
                ]);
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengimport data: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Gagal mengimport data: ' . $e->getMessage());
        }
    }

    public function export(Request $request)
    {
        $query = Lembur::with(['karyawan', 'atasan', 'hrd']);

        // Apply same filters as index
        if ($request->has('tahun') && $request->tahun) {
            $periode = $this->getPeriodeDates($request->tahun);
            $query->whereBetween('tanggal', [$periode['mulai'], $periode['selesai']]);
        } else {
            $periode = $this->getPeriodeDates();
            $query->whereBetween('tanggal', [$periode['mulai'], $periode['selesai']]);
        }

        if ($request->has('karyawan_id') && $request->karyawan_id) {
            $query->byKaryawan($request->karyawan_id);
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $user = auth()->user();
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

        $lembur = $query->latest()->get();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers - menggunakan Nama Karyawan bukan NIK
        $headers = ['Nama Karyawan', 'Tanggal', 'Jam Mulai', 'Jam Selesai', 'Total Jam', 'Tipe Hari', 'Multiplier', 'Total Upah', 'Status', 'Keterangan'];
        $sheet->fromArray($headers, null, 'A1');

        // Add data
        $row = 2;
        foreach ($lembur as $l) {
            $sheet->setCellValue('A' . $row, $l->karyawan->nama_lengkap);
            $sheet->setCellValue('B' . $row, $l->tanggal->format('Y-m-d'));
            $sheet->setCellValue('C' . $row, $l->jam_mulai);
            $sheet->setCellValue('D' . $row, $l->jam_selesai);
            $sheet->setCellValue('E' . $row, $l->total_jam);
            $sheet->setCellValue('F' . $row, $l->tipe_hari === 'kerja' ? 'Hari Kerja' : 'Hari Libur');
            $sheet->setCellValue('G' . $row, $l->multiplier);
            $sheet->setCellValue('H' . $row, $l->total_upah);
            $sheet->setCellValue('I' . $row, $l->status);
            $sheet->setCellValue('J' . $row, $l->keterangan);
            $row++;
        }

        // Style headers
        $sheet->getStyle('A1:J1')->getFont()->setBold(true);
        $sheet->getStyle('A1:J1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFE0E0E0');

        // Auto size columns
        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'export-lembur-' . date('YmdHis') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    public function downloadTemplate()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers - menggunakan Nama Karyawan bukan NIK
        $headers = ['Nama Karyawan', 'Tanggal', 'Jam Mulai', 'Jam Selesai', 'Tipe Hari', 'Keterangan'];
        $sheet->fromArray($headers, null, 'A1');

        // Get sample data
        $sampleKaryawan = Karyawan::where('status_aktif', 'aktif')->first();

        // Add example row
        $exampleData = [
            $sampleKaryawan ? $sampleKaryawan->nama_lengkap : 'NAMA KARYAWAN',
            now()->format('Y-m-d'),
            '18:00',
            '21:00',
            'kerja',
            'Lembur untuk menyelesaikan project'
        ];
        $sheet->fromArray($exampleData, null, 'A2');

        // Style headers - make it more prominent
        $headerStyle = $sheet->getStyle('A1:F1');
        $headerStyle->getFont()->setBold(true)->setSize(11);
        $headerStyle->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF4472C4');
        $headerStyle->getFont()->getColor()->setARGB('FFFFFFFF');

        // Auto size columns
        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Add instructions in comment
        $sheet->getCell('A1')->getComment()->setText('Masukkan nama lengkap karyawan seperti di database');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'template-import-lembur-' . date('YmdHis') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }
}
