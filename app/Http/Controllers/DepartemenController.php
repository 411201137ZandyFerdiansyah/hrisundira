<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Direktorat;
use App\Models\Jabatan;
use App\Models\ShiftKerja;
use App\Models\JenisCuti;
use App\Models\User;
use App\Models\Karyawan;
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
        $users = User::with('karyawan.jabatan')->orderBy('name')->get();
        
        // Get available karyawan (those without user accounts)
        $availableKaryawan = Karyawan::where('status_aktif', 'aktif')
            ->whereDoesntHave('user')
            ->orderBy('nama_lengkap')
            ->get();
        
        return view('master.pengguna', compact('users', 'availableKaryawan'));
    }

    public function updatePengguna(Request $request, User $user)
    {
        \Log::info("=== UPDATE PENGGUNA START ===");
        \Log::info("Request data:", $request->all());
        \Log::info("User ID: {$user->id}");
        \Log::info("User before update:", $user->toArray());

        $validRoles = array_merge(array_keys(User::getRoleOptions()), ['superadmin']);
        $request->validate([
            'role'        => 'required|in:' . implode(',', $validRoles),
            'is_active'   => 'boolean',
            'karyawan_id' => 'nullable|exists:karyawan,id',
        ]);

        // Validate one-to-one relationship for karyawan
        if ($request->filled('karyawan_id')) {
            $karyawanId = $request->karyawan_id;
            
            // Check if karyawan is already connected to another user
            $existingKaryawan = Karyawan::where('id', $karyawanId)
                ->where('user_id', '!=', null)
                ->where('user_id', '!=', $user->id)
                ->first();
            
            if ($existingKaryawan) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Karyawan ini sudah terhubung dengan akun lain.'
                ], 422);
            }
        }

        $systemRoles = ['superadmin', 'hrd', 'manager'];
        $newRole = $request->role;
        $oldRole = $user->role;
        $isActive = $request->boolean('is_active');

        \Log::info("Validation passed - Old Role: {$oldRole}, New Role: {$newRole}, is_active: {$isActive}");

        // Update user role first (this should always succeed)
        \Log::info("Attempting to update user role...");
        \Log::info("Update data: role={$newRole}, is_active={$isActive}");

        // Try direct DB update to bypass any model issues
        $dbUpdated = \DB::table('users')
            ->where('id', $user->id)
            ->update(['role' => $newRole, 'is_active' => $isActive]);

        \Log::info("Direct DB update result: " . ($dbUpdated ? 'SUCCESS' : 'NO CHANGES (same values)'));

        // Handle karyawan connection (user_id is in karyawan table)
        if ($request->filled('karyawan_id')) {
            $karyawanId = $request->karyawan_id;
            
            // Remove existing connection if any
            Karyawan::where('user_id', $user->id)->update(['user_id' => null]);
            
            // Set new connection
            Karyawan::where('id', $karyawanId)->update(['user_id' => $user->id]);
            
            \Log::info("Karyawan connection updated: User ID {$user->id} -> Karyawan ID {$karyawanId}");
        } elseif ($request->karyawan_id === '') {
            // Disconnect karyawan if empty value is passed
            Karyawan::where('user_id', $user->id)->update(['user_id' => null]);
            \Log::info("Karyawan disconnected from User ID {$user->id}");
        }

        // Verify with direct DB query
        $dbRole = \DB::table('users')->where('id', $user->id)->value('role');
        $dbActive = \DB::table('users')->where('id', $user->id)->value('is_active');
        \Log::info("Role in DB after update: {$dbRole}, is_active: {$dbActive}");
        \Log::info("Comparison check: dbRole({$dbRole}) === newRole({$newRole}): " . ($dbRole === $newRole ? 'true' : 'false'));
        \Log::info("Comparison check: (bool)dbActive({$dbActive}) === (bool)isActive({$isActive}): " . ((bool)$dbActive === (bool)$isActive ? 'true' : 'false'));

        // Refresh model
        $user->refresh();
        \Log::info("User after refresh:", $user->toArray());

        // Check if the values are correct (even if no rows were affected)
        // Use loose comparison for is_active to handle type differences (int vs bool)
        if ($dbRole === $newRole && (bool)$dbActive === (bool)$isActive) {
            \Log::info("Update successful - values match expected");
            return response()->json(['success' => true, 'message' => 'Role pengguna berhasil diperbarui']);
        }

        \Log::error("Values do not match. dbRole: {$dbRole}, newRole: {$newRole}, dbActive: {$dbActive}, isActive: {$isActive}");
        if (!$dbUpdated && ($dbRole !== $newRole || (bool)$dbActive !== (bool)$isActive)) {
            \Log::error("Gagal mengupdate user role untuk User ID: {$user->id}");
            return response()->json(['success' => false, 'message' => 'Gagal mengupdate role pengguna.'], 500);
        }

        \Log::info("Role user berhasil diupdate ke: {$user->role} (User ID: {$user->id})");

        // Verify role is still correct before jabatan update
        $verifyRole = \DB::table('users')->where('id', $user->id)->value('role');
        \Log::info("Role verification before jabatan update: {$verifyRole}");

        // Try to update jabatan separately (non-critical)
        if (!in_array($newRole, $systemRoles) && $user->karyawan) {
            try {
                $currentJabatan = $user->karyawan->jabatan;
                $shouldUpdateJabatan = true;

                // Special handling for dosen_tetap - preserve existing dosen jabatan
                if ($newRole === 'dosen_tetap') {
                    if ($currentJabatan && str_contains($currentJabatan->nama_jabatan, 'Dosen')) {
                        // User already has a dosen jabatan, keep it
                        $jabatan = $currentJabatan;
                        $shouldUpdateJabatan = false;
                        \Log::info("User sudah memiliki jabatan dosen: {$currentJabatan->nama_jabatan}, jabatan tetap dipertahankan");
                    } else {
                        // Find any dosen jabatan for non-dosen users
                        \Log::info("Mencari jabatan dengan pattern %Dosen% untuk role dosen_tetap");
                        $jabatan = Jabatan::where('nama_jabatan', 'like', '%Dosen%')->first();
                        if ($jabatan) {
                            \Log::info("Ditemukan jabatan: {$jabatan->nama_jabatan} (ID: {$jabatan->id})");
                        }
                    }
                } else {
                    // Find jabatan by role label (nama_jabatan) for other roles
                    $roleLabel = User::getRoleLabelByName($newRole);
                    \Log::info("Mencari jabatan untuk role: {$newRole}, label: {$roleLabel}");
                    $jabatan = Jabatan::where('nama_jabatan', $roleLabel)->first();
                }

                if ($jabatan) {
                    // Update karyawan's jabatan_id only if needed
                    if ($shouldUpdateJabatan) {
                        $user->karyawan->update(['jabatan_id' => $jabatan->id]);
                        \Log::info("Jabatan diupdate ke {$jabatan->nama_jabatan}");
                    }

                    // Auto-assign tipe_dosen based on new jabatan
                    $tipeDosen = Jabatan::getTipeDosenFromJabatan($jabatan->nama_jabatan);
                    $user->karyawan->update(['tipe_dosen' => $tipeDosen]);
                    \Log::info("Tipe dosen diupdate ke {$tipeDosen}");
                } else {
                    // Log warning if jabatan not found
                    \Log::warning("Jabatan tidak ditemukan untuk role: {$newRole} (Label: {$roleLabel})");
                }
            } catch (\Exception $e) {
                \Log::warning("Gagal mengupdate jabatan (role tetap diupdate): " . $e->getMessage());
            }
        }

        // Final verification of role
        $finalRole = \DB::table('users')->where('id', $user->id)->value('role');
        \Log::info("Final role verification: {$finalRole} (User ID: {$user->id})");

        return response()->json(['success' => true, 'message' => 'Data pengguna berhasil diperbarui.']);
    }
}
