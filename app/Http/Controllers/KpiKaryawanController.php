<?php

namespace App\Http\Controllers;

use App\Models\KpiKaryawan;
use App\Models\KpiKaryawanItem;
use App\Models\KpiTemplate;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KpiKaryawanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = KpiKaryawan::with(['karyawan.departemen', 'template', 'penilai']);

        // Karyawan & staff hanya lihat milik sendiri
        if ($user->isStaff()) {
            if ($user->karyawan) {
                $query->where('karyawan_id', $user->karyawan->id);
            }
        }
        // Atasan lihat bawahan yang perlu dinilai + milik sendiri
        elseif ($user->isAtasan()) {
            $query->where(function ($q) use ($user) {
                if ($user->karyawan) {
                    $q->where('karyawan_id', $user->karyawan->id);
                }
                $q->orWhere('status', 'submitted');
            });
        }

        if ($request->tahun) $query->where('tahun', $request->tahun);
        if ($request->kuartal) $query->where('kuartal', $request->kuartal);
        if ($request->karyawan_id && $user->canApproveByJabatan()) {
            $query->where('karyawan_id', $request->karyawan_id);
        }
        if ($request->status) $query->where('status', $request->status);

        $kpiList = $query->orderByDesc('tahun')->orderBy('kuartal')->paginate(15)->withQueryString();
        $karyawanList = Karyawan::where('status_aktif', 'aktif')->orderBy('nama_lengkap')->get();

        return view('kpi.karyawan.index', compact('kpiList', 'karyawanList'));
    }

    public function create()
    {
        $user = Auth::user();
        $templates = KpiTemplate::where('is_active', true)->orderByDesc('tahun')->get();

        // Karyawan hanya bisa buat untuk diri sendiri
        $karyawanList = [];
        if ($user->isAdminOrHrd() || $user->isManager()) {
            $karyawanList = Karyawan::where('status_aktif', 'aktif')->orderBy('nama_lengkap')->get();
        }

        return view('kpi.karyawan.create', compact('templates', 'karyawanList'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'kpi_template_id' => 'required|exists:kpi_template,id',
            'karyawan_id'     => 'nullable|exists:karyawan,id',
        ]);

        $karyawanId = ($user->isAdminOrHrd() || $user->isManager())
            ? $request->karyawan_id
            : $user->karyawan?->id;

        if (!$karyawanId) {
            return back()->with('error', 'Data karyawan tidak ditemukan.');
        }

        $template = KpiTemplate::with('items')->findOrFail($request->kpi_template_id);

        // Cek sudah ada atau belum
        $exists = KpiKaryawan::where('karyawan_id', $karyawanId)
            ->where('kpi_template_id', $template->id)->exists();
        if ($exists) {
            return back()->with('error', 'KPI dengan template ini sudah ada untuk karyawan tersebut.');
        }

        $kpi = KpiKaryawan::create([
            'karyawan_id'    => $karyawanId,
            'kpi_template_id'=> $template->id,
            'periode'        => $template->periode,
            'tahun'          => $template->tahun,
            'kuartal'        => $template->kuartal,
            'status'         => 'draft',
        ]);

        // Buat items dari template
        foreach ($template->items as $item) {
            KpiKaryawanItem::create([
                'kpi_karyawan_id'     => $kpi->id,
                'kpi_template_item_id'=> $item->id,
                'target'              => $item->target_default,
                'realisasi'           => 0,
            ]);
        }

        return redirect()->route('kpi.karyawan.show', $kpi)
            ->with('success', 'KPI berhasil dibuat. Silakan isi capaian Anda.');
    }

    public function show(KpiKaryawan $kpiKaryawan)
    {
        $kpiKaryawan->load(['karyawan.jabatan', 'template', 'items.templateItem', 'penilai']);
        return view('kpi.karyawan.show', compact('kpiKaryawan'));
    }

    // Karyawan isi realisasi & submit
    public function edit(KpiKaryawan $kpiKaryawan)
    {
        $user = Auth::user();

        // Hanya karyawan pemilik atau admin/hrd bisa edit
        if (!$user->isAdminOrHrd() && $user->karyawan?->id !== $kpiKaryawan->karyawan_id) {
            abort(403);
        }

        if ($kpiKaryawan->status !== 'draft') {
            return redirect()->route('kpi.karyawan.show', $kpiKaryawan)
                ->with('error', 'KPI sudah disubmit, tidak bisa diedit.');
        }

        $kpiKaryawan->load(['items.templateItem', 'template']);
        return view('kpi.karyawan.edit', compact('kpiKaryawan'));
    }

    public function update(Request $request, KpiKaryawan $kpiKaryawan)
    {
        $user = Auth::user();

        if (!$user->isAdminOrHrd() && $user->karyawan?->id !== $kpiKaryawan->karyawan_id) {
            abort(403);
        }

        $request->validate([
            'catatan_karyawan' => 'nullable|string',
            'items'            => 'required|array',
            'items.*.id'       => 'required|exists:kpi_karyawan_item,id',
            'items.*.realisasi'=> 'required|numeric|min:0',
            'items.*.bukti'    => 'nullable|string',
        ]);

        foreach ($request->items as $itemData) {
            KpiKaryawanItem::where('id', $itemData['id'])
                ->where('kpi_karyawan_id', $kpiKaryawan->id)
                ->update([
                    'realisasi' => $itemData['realisasi'],
                    'bukti'     => $itemData['bukti'] ?? null,
                ]);
        }

        $kpiKaryawan->update(['catatan_karyawan' => $request->catatan_karyawan]);

        return redirect()->route('kpi.karyawan.show', $kpiKaryawan)
            ->with('success', 'Capaian KPI berhasil disimpan.');
    }

    // Karyawan submit KPI untuk dinilai
    public function submit(KpiKaryawan $kpiKaryawan)
    {
        $user = Auth::user();

        if (!$user->isAdminOrHrd() && $user->karyawan?->id !== $kpiKaryawan->karyawan_id) {
            abort(403);
        }

        if ($kpiKaryawan->status !== 'draft') {
            return back()->with('error', 'KPI sudah disubmit sebelumnya.');
        }

        $kpiKaryawan->update([
            'status'       => 'submitted',
            'submitted_at' => now(),
        ]);

        return redirect()->route('kpi.karyawan.show', $kpiKaryawan)
            ->with('success', 'KPI berhasil disubmit. Menunggu penilaian atasan.');
    }

    // Atasan/HRD beri nilai
    public function nilai(Request $request, KpiKaryawan $kpiKaryawan)
    {
        $user = Auth::user();

        if (!$user->canApproveByJabatan()) {
            abort(403, 'Anda tidak memiliki izin untuk menilai KPI.');
        }

        if ($kpiKaryawan->status !== 'submitted') {
            return back()->with('error', 'KPI belum disubmit oleh karyawan.');
        }

        $kpiKaryawan->load('items.templateItem');
        return view('kpi.karyawan.nilai', compact('kpiKaryawan'));
    }

    public function simpanNilai(Request $request, KpiKaryawan $kpiKaryawan)
    {
        $user = Auth::user();

        if (!$user->canApproveByJabatan()) {
            abort(403);
        }

        $request->validate([
            'catatan_penilai' => 'nullable|string',
            'items'           => 'required|array',
            'items.*.id'      => 'required|exists:kpi_karyawan_item,id',
            'items.*.nilai'   => 'required|numeric|min:0|max:100',
            'items.*.catatan' => 'nullable|string',
        ]);

        $nilaiTotal = 0;
        $totalBobot = 0;

        foreach ($request->items as $itemData) {
            $item = KpiKaryawanItem::with('templateItem')
                ->where('id', $itemData['id'])
                ->where('kpi_karyawan_id', $kpiKaryawan->id)
                ->first();

            if ($item) {
                $bobot      = $item->templateItem->bobot ?? 0;
                $nilaiAkhir = round($itemData['nilai'] * $bobot / 100, 2);

                $item->update([
                    'nilai'           => $itemData['nilai'],
                    'nilai_akhir'     => $nilaiAkhir,
                    'catatan_penilai' => $itemData['catatan'] ?? null,
                ]);

                $nilaiTotal += $nilaiAkhir;
                $totalBobot += $bobot;
            }
        }

        // Normalize jika total bobot tidak 100
        if ($totalBobot > 0 && $totalBobot != 100) {
            $nilaiTotal = round($nilaiTotal / $totalBobot * 100, 2);
        }

        $kpiKaryawan->update([
            'status'          => 'dinilai',
            'penilai_id'      => $user->id,
            'dinilai_at'      => now(),
            'nilai_total'     => $nilaiTotal,
            'predikat'        => KpiKaryawan::getPredikatFromNilai($nilaiTotal),
            'catatan_penilai' => $request->catatan_penilai,
        ]);

        return redirect()->route('kpi.karyawan.show', $kpiKaryawan)
            ->with('success', 'Penilaian KPI berhasil disimpan.');
    }
}
