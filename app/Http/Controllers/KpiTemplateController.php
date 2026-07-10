<?php

namespace App\Http\Controllers;

use App\Models\KpiTemplate;
use App\Models\KpiTemplateItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KpiTemplateController extends Controller
{
    public function index()
    {
        $templates = KpiTemplate::with(['dibuatOleh', 'items'])
            ->orderByDesc('tahun')->orderBy('kuartal')
            ->paginate(15);
        return view('kpi.template.index', compact('templates'));
    }

    public function create()
    {
        return view('kpi.template.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_template' => 'required|string|max:255',
            'tahun'         => 'required|integer|min:2020',
            'kuartal'       => 'required|in:Q1,Q2,Q3,Q4',
            'deskripsi'     => 'nullable|string',
            'indikator'     => 'required|array|min:1',
            'indikator.*.nama'    => 'required|string',
            'indikator.*.bobot'   => 'required|numeric|min:1|max:100',
            'indikator.*.satuan'  => 'nullable|string|max:50',
            'indikator.*.target'  => 'required|numeric|min:0',
            'indikator.*.keterangan' => 'nullable|string',
        ]);

        $bulanAwal = match($request->kuartal) {
            'Q1' => '01', 'Q2' => '04', 'Q3' => '07', 'Q4' => '10',
        };

        $template = KpiTemplate::create([
            'nama_template' => $request->nama_template,
            'periode'       => $request->tahun . '-' . $bulanAwal,
            'tahun'         => $request->tahun,
            'kuartal'       => $request->kuartal,
            'deskripsi'     => $request->deskripsi,
            'is_active'     => true,
            'dibuat_oleh'   => Auth::id(),
        ]);

        foreach ($request->indikator as $idx => $item) {
            KpiTemplateItem::create([
                'kpi_template_id' => $template->id,
                'indikator'       => $item['nama'],
                'satuan'          => $item['satuan'] ?? null,
                'bobot'           => $item['bobot'],
                'target_default'  => $item['target'],
                'keterangan'      => $item['keterangan'] ?? null,
                'urutan'          => $idx + 1,
            ]);
        }

        return redirect()->route('kpi.template.index')
            ->with('success', 'Template KPI berhasil dibuat.');
    }

    public function show(KpiTemplate $template)
    {
        $template->load(['items', 'dibuatOleh', 'kpiKaryawan.karyawan']);
        return view('kpi.template.show', compact('template'));
    }

    public function destroy(KpiTemplate $template)
    {
        $template->delete();
        return redirect()->route('kpi.template.index')
            ->with('success', 'Template KPI berhasil dihapus.');
    }

    public function toggleActive(KpiTemplate $template)
    {
        $template->update(['is_active' => !$template->is_active]);
        return back()->with('success', 'Status template berhasil diubah.');
    }
}
