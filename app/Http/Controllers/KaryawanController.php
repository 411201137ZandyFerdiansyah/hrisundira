<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Departemen;
use App\Models\Jabatan;
use App\Models\ShiftKerja;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $query = Karyawan::with(['departemen', 'jabatan', 'user']);

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nip', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->departemen_id) $query->where('departemen_id', $request->departemen_id);
        if ($request->status_aktif) $query->where('status_aktif', $request->status_aktif);
        if ($request->status_karyawan) $query->where('status_karyawan', $request->status_karyawan);
        
        // Filter berdasarkan huruf awal nama
        if ($request->huruf) {
            $query->where('nama_lengkap', 'like', $request->huruf . '%');
        }
        
        // Filter berdasarkan tanggal bergabung spesifik
        if ($request->tanggal) {
            $query->whereDate('tanggal_bergabung', $request->tanggal);
        }
        
        // Filter berdasarkan bulan bergabung
        if ($request->bulan) {
            $query->whereMonth('tanggal_bergabung', $request->bulan);
        }
        
        // Filter berdasarkan tahun bergabung
        if ($request->tahun) {
            $query->whereYear('tanggal_bergabung', $request->tahun);
        }

        $karyawan = $query->latest()->paginate(15)->withQueryString();
        $departemen = Departemen::where('is_active', true)->get();

        return view('karyawan.index', compact('karyawan', 'departemen'));
    }

    public function create()
    {
        $departemen = Departemen::where('is_active', true)->get();
        $jabatan = Jabatan::where('is_active', true)->with('departemen')->get();
        return view('karyawan.create', compact('departemen', 'jabatan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:karyawan',
            'nama_lengkap' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_masuk' => 'required|date',
            'departemen_id' => 'required|exists:departemen,id',
            'jabatan_id' => 'required|exists:jabatan,id',
            'gaji_pokok' => 'required|numeric|min:0',
            'email' => 'nullable|email',
            'nik' => 'nullable|unique:karyawan',
        ]);

        $data = $request->except(['foto', 'create_account', 'user_password']);
        $data['gaji_pokok'] = $request->gaji_pokok ?? 0;
        $data['tunjangan_transport'] = $request->tunjangan_transport ?? 0;
        $data['tunjangan_makan'] = $request->tunjangan_makan ?? 0;
        $data['indeks_per_jam'] = $request->indeks_per_jam ?? 0;

        // Auto-assign tipe_dosen based on jabatan
        $jabatan = Jabatan::find($request->jabatan_id);
        if ($jabatan) {
            $data['tipe_dosen'] = Jabatan::getTipeDosenFromJabatan($jabatan->nama_jabatan);
        }

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('karyawan/foto', 'public');
        }

        if ($request->boolean('create_account') && $request->email) {
            // Default role for new accounts - will sync from jabatan automatically
            $user = User::create([
                'name' => $request->nama_lengkap,
                'email' => $request->email,
                'password' => Hash::make($request->user_password ?? 'password123'),
                'role' => 'karyawan', // Legacy column, will sync with Spatie
            ]);
            // Assign Spatie role based on jabatan
            $jabatan = Jabatan::find($request->jabatan_id);
            if ($jabatan && Jabatan::isDosenJabatan($jabatan->nama_jabatan)) {
                $user->assignRole('dosen_tetap');
            } else {
                $user->assignRole('karyawan');
            }
            $data['user_id'] = $user->id;
        }

        Karyawan::create($data);

        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    public function show(Karyawan $karyawan)
    {
        $karyawan->load(['departemen', 'jabatan', 'user', 'absensi' => function($q) {
            $q->whereMonth('tanggal', now()->month)->latest();
        }, 'cuti' => function($q) { $q->latest()->take(5); }, 'payroll' => function($q) { $q->latest()->take(3); }]);

        return view('karyawan.show', compact('karyawan'));
    }

    public function edit(Karyawan $karyawan)
    {
        $departemen = Departemen::where('is_active', true)->get();
        $jabatan = Jabatan::where('is_active', true)->with('departemen')->get();
        return view('karyawan.edit', compact('karyawan', 'departemen', 'jabatan'));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $request->validate([
            'nip' => 'required|unique:karyawan,nip,' . $karyawan->id,
            'nama_lengkap' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_masuk' => 'required|date',
            'departemen_id' => 'required|exists:departemen,id',
            'jabatan_id' => 'required|exists:jabatan,id',
            'gaji_pokok' => 'required|numeric|min:0',
            'nik' => 'nullable|unique:karyawan,nik,' . $karyawan->id,
        ]);

        $data = $request->except(['foto']);
        $data['indeks_per_jam'] = $request->indeks_per_jam ?? 0;

        // Auto-assign tipe_dosen based on jabatan
        $jabatan = Jabatan::find($request->jabatan_id);
        if ($jabatan) {
            $data['tipe_dosen'] = Jabatan::getTipeDosenFromJabatan($jabatan->nama_jabatan);
        }

        if ($request->hasFile('foto')) {
            if ($karyawan->foto) Storage::disk('public')->delete($karyawan->foto);
            $data['foto'] = $request->file('foto')->store('karyawan/foto', 'public');
        }

        $karyawan->update($data);

        // Note: Role synchronization is now handled in the pengguna menu
        // When admin changes role in pengguna menu, jabatan is automatically updated
        // This method only updates karyawan data, not user role

        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(Karyawan $karyawan)
    {
        if ($karyawan->foto) Storage::disk('public')->delete($karyawan->foto);
        $karyawan->delete();
        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil dihapus.');
    }

    public function createAkun(Request $request, Karyawan $karyawan)
    {
        if ($karyawan->user_id) {
            return back()->with('error', 'Karyawan ini sudah memiliki akun login.');
        }

        $validRoles = array_keys(User::getRoleOptions());

        $request->validate([
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|in:' . implode(',', $validRoles),
        ]);

        $role = $request->role;
        $karyawan->load('jabatan');
        if (Jabatan::isDosenJabatan($karyawan->jabatan?->nama_jabatan)) {
            $role = 'dosen_tetap';
        }

        $user = User::create([
            'name'     => $karyawan->nama_lengkap,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $role,
        ]);

        $karyawan->update(['user_id' => $user->id]);

        // Auto-assign tipe_dosen based on jabatan
        $tipeDosen = Jabatan::getTipeDosenFromJabatan($karyawan->jabatan?->nama_jabatan);
        $karyawan->update(['tipe_dosen' => $tipeDosen]);

        return back()->with('success', 'Akun login berhasil dibuat untuk ' . $karyawan->nama_lengkap . '.');
    }

    public function resetPassword(Request $request, Karyawan $karyawan)
    {
        if (!$karyawan->user_id) {
            return back()->with('error', 'Karyawan ini belum memiliki akun login.');
        }

        $validRoles = array_keys(User::getRoleOptions());

        $request->validate([
            'new_password' => 'required|min:6',
            'role'         => 'nullable|in:' . implode(',', $validRoles),
        ]);

        $updateData = ['password' => Hash::make($request->new_password)];
        if ($request->role) {
            $updateData['role'] = $request->role;
        }

        $karyawan->user->update($updateData);

        return back()->with('success', 'Password akun ' . $karyawan->nama_lengkap . ' berhasil direset.');
    }

    public function getJabatanByDept(Request $request)
    {
        $jabatan = Jabatan::where('departemen_id', $request->departemen_id)->where('is_active', true)->get();
        return response()->json($jabatan);
    }

    public function idcard(Request $request)
    {
        $query = Karyawan::with(['departemen', 'jabatan']);

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nip', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->departemen_id) $query->where('departemen_id', $request->departemen_id);
        if ($request->status_aktif) $query->where('status_aktif', $request->status_aktif);

        $karyawan = $query->get();
        $departemen = Departemen::where('is_active', true)->get();

        return view('karyawan.idcard', compact('karyawan', 'departemen'));
    }

    public function idcardPdf(Request $request)
    {
        $query = Karyawan::with(['departemen', 'jabatan']);

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nip', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->departemen_id) $query->where('departemen_id', $request->departemen_id);
        if ($request->status_aktif) $query->where('status_aktif', $request->status_aktif);

        $karyawan = $query->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('karyawan.idcard-css', compact('karyawan'))
            ->setPaper([0, 0, 204.09, 323.15], 'portrait') // ISO 7810/ID-1 Portrait: 54mm x 85.6mm in points (1mm = 3.7795pt)
            ->setOptions([
                'isHtml5ParserEnabled' => true, // Enable for accurate rendering
                'isRemoteEnabled' => true, // Enable for background image loading
                'defaultFont' => 'sans-serif',
            ]);

        return $pdf->download('id-card-karyawan-' . now()->format('Y-m-d') . '.pdf');
    }

    public function idcardCssPdf(Request $request)
    {
        $query = Karyawan::with(['departemen', 'jabatan']);

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nip', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->departemen_id) $query->where('departemen_id', $request->departemen_id);
        if ($request->status_aktif) $query->where('status_aktif', $request->status_aktif);

        $karyawan = $query->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('karyawan.idcard-css', compact('karyawan'))
            ->setPaper([0, 0, 204.09, 323.15], 'portrait') // ISO 7810/ID-1 Portrait: 54mm x 85.6mm in points (1mm = 3.7795pt)
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'sans-serif',
            ]);

        return $pdf->download('id-card-css-karyawan-' . now()->format('Y-m-d') . '.pdf');
    }

    public function idcardSinglePdf($id)
    {
        $karyawan = Karyawan::with(['departemen', 'jabatan'])->findOrFail($id);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('karyawan.idcard-css', ['karyawan' => collect([$karyawan])])
            ->setPaper([0, 0, 204.09, 323.15], 'portrait') // ISO 7810/ID-1 Portrait: 54mm x 85.6mm in points (1mm = 3.7795pt)
            ->setOptions([
                'isHtml5ParserEnabled' => true, // Enable for accurate rendering
                'isRemoteEnabled' => true, // Enable for background image loading
                'defaultFont' => 'sans-serif',
            ]);

        return $pdf->download('id-card-' . $karyawan->nip . '.pdf');
    }

    /* ─── Import Karyawan dari Excel ─── */
    public function import(Request $request)
    {
        if (!auth()->user()->isAdminOrHrd()) {
            abort(403, 'Hanya Admin/HRD yang dapat mengimport data.');
        }

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();

        try {
            $data = [];
            if ($extension === 'csv') {
                $handle = fopen($file->getPathname(), 'r');
                $header = fgetcsv($handle);
                while (($row = fgetcsv($handle)) !== false) {
                    $data[] = array_combine($header, $row);
                }
                fclose($handle);
            } else {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
                $spreadsheet = $reader->load($file->getPathname());
                $worksheet = $spreadsheet->getActiveSheet();
                $rows = $worksheet->toArray();
                $header = array_shift($rows);
                foreach ($rows as $row) {
                    if (empty(array_filter($row))) continue;
                    $data[] = array_combine($header, $row);
                }
            }

            $departemenMap = Departemen::where('is_active', true)->pluck('id', 'nama_departemen')->toArray();
            $jabatanMap = Jabatan::where('is_active', true)->pluck('id', 'nama_jabatan')->toArray();

            $imported = 0;
            $accountsCreated = 0;
            $skipped = [];

            foreach ($data as $index => $row) {
                $rowNum = $index + 2;

                // Validasi kolom wajib
                if (empty($row['nip']) || empty($row['nama_lengkap']) || empty($row['departemen']) || empty($row['jabatan'])) {
                    $skipped[] = "Baris {$rowNum}: NIP, Nama, Departemen, atau Jabatan kosong";
                    continue;
                }

                // Cek duplikat NIP
                if (Karyawan::where('nip', $row['nip'])->exists()) {
                    $skipped[] = "Baris {$rowNum}: NIP {$row['nip']} sudah terdaftar";
                    continue;
                }

                // Mapping departemen & jabatan
                $departemenId = $departemenMap[$row['departemen']] ?? null;
                $jabatanId = $jabatanMap[$row['jabatan']] ?? null;

                if (!$departemenId) {
                    $skipped[] = "Baris {$rowNum}: Departemen '{$row['departemen']}' tidak ditemukan";
                    continue;
                }
                if (!$jabatanId) {
                    $skipped[] = "Baris {$rowNum}: Jabatan '{$row['jabatan']}' tidak ditemukan";
                    continue;
                }

                // Parse tanggal
                $tanggalMasuk = null;
                if (!empty($row['tanggal_masuk'])) {
                    try {
                        $tanggalMasuk = \Carbon\Carbon::parse($row['tanggal_masuk'])->format('Y-m-d');
                    } catch (\Exception $e) {
                        $tanggalMasuk = now()->format('Y-m-d');
                    }
                }

                // Buat karyawan
                $karyawanData = [
                    'nip' => $row['nip'],
                    'nama_lengkap' => $row['nama_lengkap'],
                    'nik' => $row['nik'] ?? null,
                    'jenis_kelamin' => in_array(strtoupper($row['jenis_kelamin'] ?? ''), ['L', 'P']) ? strtoupper($row['jenis_kelamin']) : 'L',
                    'email' => $row['email'] ?? null,
                    'no_telepon' => $row['no_telepon'] ?? null,
                    'alamat' => $row['alamat'] ?? null,
                    'tempat_lahir' => $row['tempat_lahir'] ?? null,
                    'tanggal_lahir' => !empty($row['tanggal_lahir']) ? \Carbon\Carbon::parse($row['tanggal_lahir'])->format('Y-m-d') : null,
                    'departemen_id' => $departemenId,
                    'jabatan_id' => $jabatanId,
                    'status_karyawan' => in_array(strtolower($row['status_karyawan'] ?? ''), ['tetap', 'kontrak', 'magang', 'probasi']) ? strtolower($row['status_karyawan']) : 'tetap',
                    'status_aktif' => in_array(strtolower($row['status_aktif'] ?? ''), ['aktif', 'nonaktif', 'resign']) ? strtolower($row['status_aktif']) : 'aktif',
                    'tanggal_masuk' => $tanggalMasuk ?? now()->format('Y-m-d'),
                    'gaji_pokok' => floatval($row['gaji_pokok'] ?? 0),
                    'indeks_tunjangan_kehadiran' => floatval($row['indeks_tunjangan_kehadiran'] ?? 100000),
                    'tunjangan_pendidikan' => floatval($row['tunjangan_pendidikan'] ?? 0),
                    'tunjangan_jabatan_struktural' => floatval($row['tunjangan_jabatan_struktural'] ?? 0),
                    'tunjangan_jabatan_fungsional' => floatval($row['tunjangan_jabatan_fungsional'] ?? 0),
                    'tunjangan_transport' => floatval($row['tunjangan_transport'] ?? 0),
                    'tunjangan_makan' => floatval($row['tunjangan_makan'] ?? 0),
                    'indeks_per_jam' => floatval($row['indeks_per_jam'] ?? 0),
                    'tunjangan_lembur' => floatval($row['tunjangan_lembur'] ?? 0),
                    'no_rekening' => $row['no_rekening'] ?? null,
                    'nama_bank' => $row['nama_bank'] ?? null,
                    'npwp' => $row['npwp'] ?? null,
                    'no_bpjs_kesehatan' => $row['no_bpjs_kesehatan'] ?? null,
                    'no_bpjs_tk' => $row['no_bpjs_tk'] ?? null,
                ];

                $userId = null;
                $email = $row['email'] ?? null;
                if (!empty($email) && !User::where('email', $email)->exists()) {
                    $role = Jabatan::isDosenJabatan($row['jabatan'] ?? null) ? 'dosen_tetap' : 'karyawan';
                    $user = User::create([
                        'name' => $row['nama_lengkap'],
                        'email' => $email,
                        'password' => Hash::make('Undira2026'),
                        'role' => $role, // Legacy column
                    ]);
                    // Assign Spatie role based on jabatan
                    if ($role === 'dosen_tetap') {
                        $user->assignRole('dosen_tetap');
                    } else {
                        $user->assignRole('karyawan');
                    }
                    $userId = $user->id;
                    $accountsCreated++;
                }
                $karyawanData['user_id'] = $userId;

                Karyawan::create($karyawanData);

                $imported++;
            }

            $message = "Import selesai: {$imported} data berhasil ditambahkan, {$accountsCreated} akun login dibuat dengan password Undira2026.";
            if (count($skipped) > 0) {
                $message .= " " . count($skipped) . " baris dilewati.";
            }

            // Return JSON response for AJAX import
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'imported' => $imported,
                    'accounts_created' => $accountsCreated,
                    'skipped' => count($skipped),
                    'errors' => $skipped
                ]);
            }

            return redirect()->route('karyawan.index')
                ->with('success', $message)
                ->with('import_errors', $skipped);

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal import: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->route('karyawan.index')
                ->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    /* ─── Download Template Excel ─── */
    public function downloadTemplate()
    {
        $headers = [
            // Data Pribadi
            'nip', 'nama_lengkap', 'nik', 'jenis_kelamin', 'email', 'no_telepon',
            'alamat', 'tempat_lahir', 'tanggal_lahir',
            // Data Kepegawaian
            'departemen', 'jabatan', 'status_karyawan', 'status_aktif', 'tanggal_masuk',
            // Data Penggajian
            'gaji_pokok', 'indeks_tunjangan_kehadiran', 'tunjangan_pendidikan',
            'tunjangan_jabatan_struktural', 'tunjangan_jabatan_fungsional',
            'tunjangan_transport', 'tunjangan_makan', 'indeks_per_jam', 'tunjangan_lembur',
            // Data Administratif
            'no_bpjs_kesehatan', 'no_bpjs_tk', 'npwp', 'no_rekening', 'nama_bank'
        ];

        $exampleData = [
            '2024001', 'Budi Santoso', '3175012345678901', 'L', 'budi@email.com', '081234567890',
            'Jl. Sudirman No. 123, Jakarta', 'Jakarta', '1990-05-15',
            'Akademik', 'Dosen', 'tetap', 'aktif', '2024-01-15',
            '5000000', '100000', '0',
            '0', '0',
            '0', '0', '0', '0',
            '0001234567890', '0009876543210', '09.123.456.7-123.000', '1234567890', 'BCA'
        ];

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        foreach ($headers as $col => $header) {
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1) . '1', $header);
        }

        // Contoh data
        foreach ($exampleData as $col => $value) {
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1) . '2', $value);
        }

        // Style header
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4B5563']],
            'borders' => ['allBorders' => ['borderStyle' => 'thin']],
        ];
        $sheet->getStyle('A1:AF1')->applyFromArray($headerStyle);

        // Auto width
        foreach (range('A', 'AF') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        $filename = 'template-import-karyawan.xlsx';
        $tempFile = tempnam(sys_get_temp_dir(), $filename);
        $writer->save($tempFile);

        return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|string',
        ]);

        // Convert comma-separated string to array
        $ids = explode(',', $request->ids);
        $ids = array_filter($ids, 'is_numeric');

        if (empty($ids)) {
            return redirect()->route('karyawan.index')->with('error', 'Tidak ada karyawan yang dipilih.');
        }

        $count = Karyawan::whereIn('id', $ids)->count();
        Karyawan::whereIn('id', $ids)->delete();

        return redirect()->route('karyawan.index')->with('success', "$count data karyawan berhasil dihapus.");
    }
}
