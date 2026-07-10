<?php

namespace App\Http\Controllers;

use App\Models\Rekrutmen;
use App\Models\Pelamar;
use App\Models\Departemen;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RekrutmenController extends Controller
{
    public function index(Request $request)
    {
        $query = Rekrutmen::with(['departemen', 'jabatan', 'pelamar']);

        if ($request->status) $query->where('status', $request->status);
        if ($request->departemen_id) $query->where('departemen_id', $request->departemen_id);

        $rekrutmen = $query->latest()->paginate(12)->withQueryString();
        $departemen = Departemen::where('is_active', true)->get();

        return view('rekrutmen.index', compact('rekrutmen', 'departemen'));
    }

    public function create()
    {
        $departemen = Departemen::where('is_active', true)->get();
        $jabatan = Jabatan::where('is_active', true)->with('departemen')->get();
        return view('rekrutmen.create', compact('departemen', 'jabatan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_posisi' => 'required|string|max:100',
            'departemen_id' => 'required|exists:departemen,id',
            'deskripsi_pekerjaan' => 'required|string',
            'persyaratan' => 'required|string',
            'tanggal_buka' => 'required|date',
            'tanggal_tutup' => 'required|date|after_or_equal:tanggal_buka',
        ]);

        $data = $request->all();
        $data['dibuat_oleh'] = Auth::id();

        Rekrutmen::create($data);

        return redirect()->route('rekrutmen.index')->with('success', 'Lowongan berhasil ditambahkan.');
    }

    public function show(Rekrutmen $rekrutmen)
    {
        $rekrutmen->load(['departemen', 'jabatan', 'dibuatOleh', 'pelamar']);
        $stats = [
            'total'           => $rekrutmen->pelamar->count(),
            'applied'         => $rekrutmen->pelamar->where('status', 'applied')->count(),
            'screening'       => $rekrutmen->pelamar->where('status', 'screening')->count(),
            'test_invitation' => $rekrutmen->pelamar->where('status', 'test_invitation')->count(),
            'interview'       => $rekrutmen->pelamar->where('status', 'interview')->count(),
            'offering'        => $rekrutmen->pelamar->where('status', 'offering')->count(),
            'approved'        => $rekrutmen->pelamar->where('status', 'approved')->count(),
            'sk_pengangkatan' => $rekrutmen->pelamar->where('status', 'sk_pengangkatan')->count(),
            'hired'           => $rekrutmen->pelamar->where('status', 'hired')->count(),
            'rejected'        => $rekrutmen->pelamar->where('status', 'rejected')->count(),
        ];
        return view('rekrutmen.show', compact('rekrutmen', 'stats'));
    }

    public function edit(Rekrutmen $rekrutmen)
    {
        $departemen = Departemen::where('is_active', true)->get();
        $jabatan = Jabatan::where('is_active', true)->with('departemen')->get();
        return view('rekrutmen.edit', compact('rekrutmen', 'departemen', 'jabatan'));
    }

    public function update(Request $request, Rekrutmen $rekrutmen)
    {
        $request->validate([
            'judul_posisi' => 'required|string|max:100',
            'tanggal_buka' => 'required|date',
            'tanggal_tutup' => 'required|date|after_or_equal:tanggal_buka',
        ]);

        $rekrutmen->update($request->all());

        return redirect()->route('rekrutmen.index')->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function destroy(Rekrutmen $rekrutmen)
    {
        $rekrutmen->delete();
        return redirect()->route('rekrutmen.index')->with('success', 'Lowongan berhasil dihapus.');
    }

    public function storePelamar(Request $request, Rekrutmen $rekrutmen)
    {
        $request->validate([
            'nama_lengkap' => 'required|string',
            'email' => 'required|email',
        ]);

        $data = $request->all();
        $data['rekrutmen_id'] = $rekrutmen->id;

        if ($request->hasFile('cv_path')) {
            $data['cv_path'] = $request->file('cv_path')->store('rekrutmen/cv', 'public');
        }

        Pelamar::create($data);

        return back()->with('success', 'Data pelamar berhasil ditambahkan.');
    }

    public function updatePelamar(Request $request, Pelamar $pelamar)
    {
        $user = Auth::user();
        if (!$user->canApprove()) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah status pelamar.');
        }

        $request->validate([
            'status'            => 'required|in:applied,screening,test_invitation,interview,offering,approved,sk_pengangkatan,hired,rejected',
            'tanggal_interview' => 'nullable|date',
            'link_meet'         => 'nullable|url|max:500',
            'link_offering'     => 'nullable|url|max:500',
        ]);

        $data = $request->only(['status', 'catatan', 'tanggal_interview', 'link_meet', 'link_offering']);

        if ($request->status === 'test_invitation') {
            $data['test_confirmation']   = 'pending';
            $data['pesan_undangan_test'] = null;
            $data['jawaban_soal']        = null;
        }
        if ($request->status === 'interview') {
            $data['interview_confirmation'] = 'pending';
        }
        if ($request->status === 'offering') {
            $data['offering_status']      = 'pending';
            $data['file_offering_letter'] = null;
        }

        $pelamar->update($data);
        return back()->with('success', 'Status pelamar berhasil diperbarui.');
    }

    public function destroyPelamar(Pelamar $pelamar)
    {
        $user = Auth::user();
        if (!$user->isAdminOrHrd()) {
            abort(403, 'Hanya Admin/HRD yang dapat menghapus data pelamar.');
        }

        foreach (['cv_path','ktp_path','ijazah_path','transkrip_path','file_english_test','file_kepribadian_test'] as $col) {
            if ($pelamar->$col) Storage::disk('public')->delete($pelamar->$col);
        }

        $pelamar->delete();
        return back()->with('success', 'Data pelamar berhasil dihapus.');
    }

    public function updateHasilTest(Request $request, Pelamar $pelamar)
    {
        if (!Auth::user()->canApprove()) abort(403);

        $request->validate([
            'link_gsuite_test'     => 'nullable|url',
            'file_english_test'    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'file_kepribadian_test'=> 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'link_hasil_lainnya'   => 'nullable|url',
        ]);

        $data = [
            'link_gsuite_test'   => $request->link_gsuite_test,
            'link_hasil_lainnya' => $request->link_hasil_lainnya,
        ];

        if ($request->hasFile('file_english_test')) {
            if ($pelamar->file_english_test) Storage::disk('public')->delete($pelamar->file_english_test);
            $data['file_english_test'] = $request->file('file_english_test')->store('rekrutmen/test', 'public');
        }
        if ($request->hasFile('file_kepribadian_test')) {
            if ($pelamar->file_kepribadian_test) Storage::disk('public')->delete($pelamar->file_kepribadian_test);
            $data['file_kepribadian_test'] = $request->file('file_kepribadian_test')->store('rekrutmen/test', 'public');
        }

        $pelamar->update($data);
        return back()->with('success', 'Hasil test berhasil disimpan.');
    }

    public function kirimLinkSoal(Request $request, Pelamar $pelamar)
    {
        if (!Auth::user()->isAdminOrHrd()) abort(403);
        $request->validate([
            'link_url'   => 'required|array|min:1',
            'link_url.*' => 'required|url|max:500',
            'link_judul' => 'nullable|array',
        ]);

        $links = [];
        foreach ($request->link_url as $i => $url) {
            if (empty($url)) continue;
            $links[] = [
                'judul' => $request->link_judul[$i] ?? ('Soal ' . ($i + 1)),
                'url'   => $url,
            ];
        }

        $pelamar->update(['link_gsuite_test' => json_encode($links)]);
        return back()->with('success', count($links) . ' link soal berhasil dikirim ke pelamar ' . $pelamar->nama_lengkap . '.');
    }

    public function uploadSk(Request $request, Pelamar $pelamar)
    {
        if (!Auth::user()->canApprove()) abort(403);
        $request->validate([
            'file_sk_pengangkatan' => 'required|file|mimes:pdf|max:10240',
        ]);

        if ($pelamar->file_sk_pengangkatan) Storage::disk('public')->delete($pelamar->file_sk_pengangkatan);
        $pelamar->update([
            'file_sk_pengangkatan' => $request->file('file_sk_pengangkatan')->store('rekrutmen/sk', 'public'),
        ]);
        return back()->with('success', 'SK Pengangkatan berhasil diupload.');
    }
}
