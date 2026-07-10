<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Direktorat;
use App\Models\Jabatan;
use App\Models\ShiftKerja;
use App\Models\JenisCuti;
use App\Models\User;
use Illuminate\Http\Request;

class DepartemenController extends Controller
{
    public function index()
    {
        $departemen = Departemen::withCount('karyawan')->with(['jabatan', 'direktorat'])->get();
        $direktorat = Direktorat::where('is_active', true)->get();
        return view('master.departemen', compact('departemen', 'direktorat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:departemen',
            'nama_departemen' => 'required|string|max:100',
            'direktorat_id' => 'nullable|exists:direktorat,id',
        ]);
        Departemen::create($request->all());
        return back()->with('success', 'Departemen berhasil ditambahkan.');
    }

    public function update(Request $request, Departemen $departemen)
    {
        $request->validate([
            'kode' => 'required|unique:departemen,kode,' . $departemen->id,
            'nama_departemen' => 'required|string|max:100',
            'direktorat_id' => 'nullable|exists:direktorat,id',
        ]);
        $departemen->update($request->all());
        return back()->with('success', 'Departemen berhasil diperbarui.');
    }

    public function destroy(Departemen $departemen)
    {
        if ($departemen->karyawan()->count() > 0) {
            return back()->with('error', 'Departemen tidak dapat dihapus karena masih ada karyawan.');
        }
        $departemen->delete();
        return back()->with('success', 'Departemen berhasil dihapus.');
    }

    public function jabatan()
    {
        $jabatan = Jabatan::with('departemen.direktorat')->orderBy('departemen_id')->get();
        $departemen = Departemen::where('is_active', true)->with('direktorat')->get();
        $direktorat = Direktorat::where('is_active', true)->get();
        return view('master.jabatan', compact('jabatan', 'departemen', 'direktorat'));
    }

    public function storeJabatan(Request $request)
    {
        $request->validate([
            'kode' => 'nullable|string|max:50|unique:jabatan',
            'nama_jabatan' => 'required|string|max:100',
            'departemen_id' => 'required|exists:departemen,id',
        ]);

        $data = $request->all();
        if (empty($data['kode'])) {
            $data['kode'] = $this->generateJabatanKode($data['nama_jabatan'], $data['departemen_id']);
        }

        Jabatan::create($data);
        return back()->with('success', 'Jabatan berhasil ditambahkan.');
    }

    public function generateDefaultJabatan()
    {
        if (!auth()->user()->isAdminOrHrd()) {
            abort(403, 'Hanya Admin/HRD yang dapat menjalankan aksi ini.');
        }

        $defaultJabatans = ['Staff', 'Kepala Sub Bagian', 'Kepala Bagian', 'Kepala Biro', 'Direktur'];
        $departemenList = Departemen::where('is_active', true)->get();
        $created = 0;
        $skipped = 0;

        foreach ($departemenList as $departemen) {
            foreach ($defaultJabatans as $namaJabatan) {
                $kode = $this->generateJabatanKode($namaJabatan, $departemen->id);

                if (Jabatan::where('kode', $kode)->exists()) {
                    $skipped++;
                    continue;
                }

                Jabatan::create([
                    'kode' => $kode,
                    'nama_jabatan' => $namaJabatan,
                    'departemen_id' => $departemen->id,
                    'gaji_min' => 0,
                    'gaji_max' => 0,
                    'is_active' => true,
                ]);
                $created++;
            }
        }

        return redirect()->route('master.jabatan')
            ->with('success', "Berhasil membuat {$created} jabatan default. {$skipped} dilewati karena sudah ada.");
    }

    private function generateJabatanKode(string $namaJabatan, int $departemenId): string
    {
        $departemen = Departemen::with('direktorat')->findOrFail($departemenId);
        $deptCode = $departemen->kode ?? strtoupper(substr($departemen->nama_departemen, 0, 10));

        $singkatan = match (strtolower($namaJabatan)) {
            'staff' => 'STF',
            'kepala sub bagian' => 'KSB',
            'kepala bagian' => 'KB',
            'kepala biro' => 'KBI',
            'direktur' => 'DIR',
            'dekan' => 'DKN',
            'wakil rektor' => 'WR',
            'rektor' => 'REK',
            default => strtoupper(implode('', array_map(fn($w) => $w[0] ?? '', explode(' ', $namaJabatan)))),
        };

        $base = trim($deptCode) . '-' . $singkatan;
        $kode = $base;
        $counter = 1;
        while (Jabatan::where('kode', $kode)->exists()) {
            $kode = $base . '-' . $counter;
            $counter++;
        }

        return $kode;
    }

    public function updateJabatan(Request $request, Jabatan $jabatan)
    {
        $request->validate([
            'kode' => 'required|string|max:50|unique:jabatan,kode,' . $jabatan->id,
            'nama_jabatan' => 'required|string|max:100',
        ]);
        $jabatan->update($request->all());
        return back()->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function destroyJabatan(Jabatan $jabatan)
    {
        if ($jabatan->karyawan()->count() > 0) {
            return back()->with('error', 'Jabatan tidak dapat dihapus karena masih ada karyawan.');
        }
        $jabatan->delete();
        return back()->with('success', 'Jabatan berhasil dihapus.');
    }

    public function shift()
    {
        $shift = ShiftKerja::all();
        return view('master.shift', compact('shift'));
    }

    public function storeShift(Request $request)
    {
        $request->validate([
            'nama_shift' => 'required',
            'jam_masuk' => 'required',
            'jam_keluar' => 'required',
        ]);
        ShiftKerja::create($request->all());
        return back()->with('success', 'Shift kerja berhasil ditambahkan.');
    }

    public function updateShift(Request $request, ShiftKerja $shift)
    {
        $shift->update($request->all());
        return back()->with('success', 'Shift kerja berhasil diperbarui.');
    }

    public function destroyShift(ShiftKerja $shift)
    {
        $shift->delete();
        return back()->with('success', 'Shift kerja berhasil dihapus.');
    }

    public function jenisCuti()
    {
        $jenis_cuti = JenisCuti::all();
        return view('master.jenis-cuti', compact('jenis_cuti'));
    }

    public function storeJenisCuti(Request $request)
    {
        $request->validate(['nama_cuti' => 'required|string']);
        JenisCuti::create(array_merge($request->only(['nama_cuti','max_hari_pertahun','keterangan']), [
            'perlu_dokumen'  => $request->boolean('perlu_dokumen'),
            'potong_gaji'    => $request->boolean('potong_gaji'),
            'dihitung_hadir' => $request->boolean('dihitung_hadir'),
            'is_active'      => true,
        ]));
        return back()->with('success', 'Jenis cuti berhasil ditambahkan.');
    }

    public function updateJenisCuti(Request $request, JenisCuti $jenisCuti)
    {
        $jenisCuti->update(array_merge($request->only(['nama_cuti','max_hari_pertahun','keterangan']), [
            'perlu_dokumen'  => $request->boolean('perlu_dokumen'),
            'potong_gaji'    => $request->boolean('potong_gaji'),
            'dihitung_hadir' => $request->boolean('dihitung_hadir'),
            'is_active'      => $request->boolean('is_active'),
        ]));
        return back()->with('success', 'Jenis cuti berhasil diperbarui.');
    }

    public function pengguna()
    {
        $users = User::with('karyawan')->orderBy('name')->paginate(20);
        return view('master.pengguna', compact('users'));
    }

    public function updatePengguna(Request $request, User $user)
    {
        $validRoles = array_merge(array_keys(User::getRoleOptions()), ['superadmin']);
        $request->validate([
            'role'      => 'required|in:' . implode(',', $validRoles),
            'is_active' => 'boolean',
        ]);
        $user->update($request->only(['role', 'is_active']));
        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }
}
