<?php

namespace App\Http\Controllers;

use App\Models\Kpi;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KpiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Kpi::with(['karyawan.departemen', 'penilai']);

        if ($user->isKaryawanOrStaffOrAtasan() && $user->karyawan) {
            $query->where('karyawan_id', $user->karyawan->id);
        }

        if ($request->tahun) $query->where('tahun', $request->tahun);
        if ($request->kuartal) $query->where('kuartal', $request->kuartal);
        if ($request->karyawan_id) $query->where('karyawan_id', $request->karyawan_id);

        $kpi = $query->latest()->paginate(15)->withQueryString();
        $karyawan_list = Karyawan::where('status_aktif', 'aktif')->orderBy('nama_lengkap')->get();

        return view('kpi.index', compact('kpi', 'karyawan_list'));
    }

    public function create()
    {
        $karyawan_list = Karyawan::where('status_aktif', 'aktif')->orderBy('nama_lengkap')->get();
        return view('kpi.create', compact('karyawan_list'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
            'tahun' => 'required|integer',
            'kuartal' => 'required|in:Q1,Q2,Q3,Q4',
            'indikator' => 'required|string',
            'target' => 'required|numeric|min:0',
            'bobot' => 'required|numeric|min:1|max:100',
        ]);

        $data = $request->all();
        $data['periode'] = $request->tahun . '-' . $request->kuartal;
        $data['penilai_id'] = Auth::id();
        $data['realisasi'] = $request->realisasi ?? 0;

        $nilai = $data['target'] > 0 ? min(100, ($data['realisasi'] / $data['target']) * 100) : 0;
        $data['nilai'] = round($nilai, 2);
        $data['nilai_akhir'] = round($nilai * $data['bobot'] / 100, 2);
        $data['predikat'] = $this->getPredikat($nilai);

        Kpi::create($data);

        return redirect()->route('kpi.index')->with('success', 'Data KPI berhasil ditambahkan.');
    }

    public function show(Kpi $kpi)
    {
        $kpi->load(['karyawan.departemen', 'karyawan.jabatan', 'penilai']);
        return view('kpi.show', compact('kpi'));
    }

    public function edit(Kpi $kpi)
    {
        $karyawan_list = Karyawan::where('status_aktif', 'aktif')->orderBy('nama_lengkap')->get();
        return view('kpi.edit', compact('kpi', 'karyawan_list'));
    }

    public function update(Request $request, Kpi $kpi)
    {
        $request->validate([
            'realisasi' => 'required|numeric|min:0',
            'catatan' => 'nullable|string',
        ]);

        $nilai = $kpi->target > 0 ? min(100, ($request->realisasi / $kpi->target) * 100) : 0;
        $nilai_akhir = round($nilai * $kpi->bobot / 100, 2);

        $kpi->update([
            'realisasi' => $request->realisasi,
            'nilai' => round($nilai, 2),
            'nilai_akhir' => $nilai_akhir,
            'predikat' => $this->getPredikat($nilai),
            'catatan' => $request->catatan,
            'status' => $request->status ?? $kpi->status,
        ]);

        return redirect()->route('kpi.index')->with('success', 'Data KPI berhasil diperbarui.');
    }

    public function destroy(Kpi $kpi)
    {
        $kpi->delete();
        return redirect()->route('kpi.index')->with('success', 'Data KPI berhasil dihapus.');
    }

    private function getPredikat(float $nilai): string
    {
        if ($nilai >= 90) return 'sangat_baik';
        if ($nilai >= 75) return 'baik';
        if ($nilai >= 60) return 'cukup';
        if ($nilai >= 40) return 'kurang';
        return 'sangat_kurang';
    }
}
