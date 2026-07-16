<?php

namespace App\Http\Controllers;

use App\Models\Reimbursement;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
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
            
            // Normalize headers (trim)
            $header = array_map(function($h) {
                return trim($h);
            }, $header);
            
            // Check if required columns exist
            $requiredColumns = ['Nama', 'Kategori', 'Tanggal Pengeluaran', 'Jumlah', 'Keterangan'];
            $missingColumns = [];
            foreach ($requiredColumns as $col) {
                if (!in_array($col, $header)) {
                    $missingColumns[] = $col;
                }
            }
            
            if (!empty($missingColumns)) {
                return back()->with('error', 'Kolom tidak ditemukan di file Excel: ' . implode(', ', $missingColumns) . '. Header yang ditemukan: ' . implode(', ', $header));
            }
            
            $imported = 0;
            $errors = [];

            DB::beginTransaction();

            foreach ($rows as $row) {
                if (empty(array_filter($row))) continue;

                $data = array_combine($header, $row);

                // Find karyawan by nama (case-insensitive and trim)
                $nama = trim($data['Nama'] ?? '');
                $karyawan = Karyawan::where('nama_lengkap', 'like', '%' . $nama . '%')->first();
                if (!$karyawan) {
                    $errors[] = "Nama '{$nama}' tidak ditemukan";
                    continue;
                }

                // Validate kategori
                $kategori = trim($data['Kategori'] ?? '');
                $validKategori = ['transportasi', 'makan', 'akomodasi', 'kesehatan', 'perjalanan_dinas', 'lainnya'];
                if (!in_array(strtolower($kategori), $validKategori)) {
                    $errors[] = "Kategori '{$kategori}' tidak valid untuk Nama '{$nama}'. Kategori yang tersedia: " . implode(', ', $validKategori);
                    continue;
                }

                // Generate no_reimbursement
                $noReimb = 'RMB-' . date('Ymd') . '-' . str_pad($imported + 1, 3, '0', STR_PAD_LEFT);

                // Create reimbursement record
                Reimbursement::create([
                    'no_reimbursement' => $noReimb,
                    'karyawan_id' => $karyawan->id,
                    'kategori' => strtolower($kategori),
                    'tanggal_pengeluaran' => Carbon::parse($data['Tanggal Pengeluaran']),
                    'jumlah' => (float) str_replace(['.', ','], '', $data['Jumlah']),
                    'keterangan' => $data['Keterangan'] ?? '',
                    'status' => 'disetujui', // Auto approve for imported data
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                ]);

                $imported++;
            }

            DB::commit();

            $message = "Berhasil mengimport {$imported} data reimbursement.";
            if (count($errors) > 0) {
                $message .= ' ' . count($errors) . ' baris dilewati.';
            }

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

            return back()->with('success', $message)->with('import_errors', $errors);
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

    public function downloadTemplate()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Get sample data
        $sampleKaryawan = Karyawan::where('status_aktif', 'aktif')->first();

        // Set headers
        $headers = ['Nama', 'Kategori', 'Tanggal Pengeluaran', 'Jumlah', 'Keterangan'];
        $sheet->fromArray($headers, null, 'A1');

        // Add example rows
        $examples = [
            [
                $sampleKaryawan ? $sampleKaryawan->nama_lengkap : 'CONTOH_NAMA',
                'transportasi',
                now()->format('Y-m-d'),
                50000,
                'Transportasi ke kantor'
            ],
            [
                $sampleKaryawan ? $sampleKaryawan->nama_lengkap : 'CONTOH_NAMA',
                'makan',
                now()->format('Y-m-d'),
                35000,
                'Makan siang meeting'
            ],
            [
                $sampleKaryawan ? $sampleKaryawan->nama_lengkap : 'CONTOH_NAMA',
                'kesehatan',
                now()->format('Y-m-d'),
                150000,
                'Obat-obatan'
            ],
        ];

        $sheet->fromArray($examples, null, 'A2');

        // Style headers
        $sheet->getStyle('A1:E1')->getFont()->setBold(true);
        $sheet->getStyle('A1:E1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFE0E0E0');

        // Auto size columns
        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Add dropdown for Kategori column
        $validation = $sheet->getCell('B2')->getDataValidation();
        $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
        $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_INFORMATION);
        $validation->setAllowBlank(false);
        $validation->setShowDropDown(true);
        $validation->setFormula1('"transportasi,makan,akomodasi,kesehatan,perjalanan_dinas,lainnya"');
        $sheet->setDataValidation('B2:B1000', $validation);

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'template-import-reimbursement-' . date('YmdHis') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }
}
