<?php

namespace App\Http\Controllers;

use App\Models\Cuti;
use App\Models\Izin;
use App\Models\JenisCuti;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CutiIzinController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Query Cuti
        $cutiQuery = Cuti::with(['karyawan.departemen', 'jenisCuti', 'hrd']);

        // Query Izin
        $izinQuery = Izin::with(['karyawan.departemen', 'hrd']);

        if (!$user->isAdminOrHrd()) {
            if ($user->role === 'direktur') {
                $direktoratIds = \App\Models\Direktorat::where('direktur_id', $user->id)->pluck('id')->toArray();
                if (!empty($direktoratIds)) {
                    $cutiQuery->whereHas('karyawan.departemen', function ($q) use ($direktoratIds) {
                        $q->whereIn('direktorat_id', $direktoratIds);
                    });
                    $izinQuery->whereHas('karyawan.departemen', function ($q) use ($direktoratIds) {
                        $q->whereIn('direktorat_id', $direktoratIds);
                    });
                }
            } elseif ($user->isAtasan()) {
                // Atasan melihat pengajuan dari karyawan di departemen atau direktorat yang sama
                $myKaryawan = $user->karyawan;
                if ($myKaryawan && $myKaryawan->departemen) {
                    $departemenId = $myKaryawan->departemen_id;
                    $direktoratId = $myKaryawan->departemen->direktorat_id;
                    $cutiQuery->whereHas('karyawan', function ($q) use ($departemenId, $direktoratId) {
                        $q->where('departemen_id', $departemenId)
                          ->orWhereHas('departemen', function ($d) use ($direktoratId) {
                              $d->where('direktorat_id', $direktoratId);
                          });
                    });
                    $izinQuery->whereHas('karyawan', function ($q) use ($departemenId, $direktoratId) {
                        $q->where('departemen_id', $departemenId)
                          ->orWhereHas('departemen', function ($d) use ($direktoratId) {
                              $d->where('direktorat_id', $direktoratId);
                          });
                    });
                } else {
                    $cutiQuery->where('karyawan_id', 0);
                    $izinQuery->where('karyawan_id', 0);
                }
            } elseif ($user->karyawan) {
                $cutiQuery->where('karyawan_id', $user->karyawan->id);
                $izinQuery->where('karyawan_id', $user->karyawan->id);
            } else {
                $cutiQuery->where('karyawan_id', 0);
                $izinQuery->where('karyawan_id', 0);
            }
        }

        if ($request->status) {
            $cutiQuery->where('status', $request->status);
            $izinQuery->where('status', $request->status);
        }
        if ($request->bulan) {
            $cutiQuery->whereMonth('tanggal_mulai', $request->bulan);
            $izinQuery->whereMonth('tanggal_mulai', $request->bulan);
        }
        if ($request->tahun) {
            $cutiQuery->whereYear('tanggal_mulai', $request->tahun);
            $izinQuery->whereYear('tanggal_mulai', $request->tahun);
        } else {
            $cutiQuery->whereYear('tanggal_mulai', now()->year);
            $izinQuery->whereYear('tanggal_mulai', now()->year);
        }

        $user = Auth::user();
        $myKaryawanId = $user->karyawan?->id;

        // Pisahkan: pengajuan pribadi vs pengajuan karyawan lain untuk diapprove
        $cutiSayaQuery = clone $cutiQuery;
        $cutiLainQuery = clone $cutiQuery;

        if ($myKaryawanId) {
            $cutiSayaQuery->where('karyawan_id', $myKaryawanId);
            $cutiLainQuery->where('karyawan_id', '!=', $myKaryawanId);
        } else {
            $cutiSayaQuery->where('karyawan_id', 0);
            // Jika user tidak punya karyawan, tampilkan semua yang lain untuk direktur/atasan
        }

        $cutiSaya = $cutiSayaQuery->latest()->paginate(10, ['*'], 'cutisaya_page')->withQueryString();
        $cutiLain = $cutiLainQuery->latest()->paginate(10, ['*'], 'cutilain_page')->withQueryString();

        $karyawan_list = Karyawan::where('status_aktif', 'aktif')->orderBy('nama_lengkap')->get();

        // Summary statistics
        $allCutiQuery = clone $cutiQuery;
        $summary = [
            'total' => $allCutiQuery->count(),
            'pending' => (clone $allCutiQuery)->where('status', 'pending')->count(),
            'disetujui' => (clone $allCutiQuery)->where('status', 'disetujui')->count(),
            'ditolak' => (clone $allCutiQuery)->where('status', 'ditolak')->count(),
        ];

        return view('cuti_izin.index', compact('cutiSaya', 'cutiLain', 'karyawan_list', 'summary'));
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
            
            // Normalize headers (trim and case-insensitive)
            $header = array_map(function($h) {
                return trim($h);
            }, $header);
            
            // Check if required columns exist
            $requiredColumns = ['Tipe', 'Nama', 'Tanggal Mulai', 'Tanggal Selesai', 'Alasan'];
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

                $tipe = trim($data['Tipe'] ?? '');
                
                // Skip if Tipe is empty
                if (empty($tipe)) {
                    $errors[] = "Tipe kosong untuk Nama '{$nama}'. Pastikan kolom Tipe terisi.";
                    continue;
                }
                
                // Normalize tipe for comparison (case-insensitive)
                $tipeNormalized = strtolower($tipe);
                
                // Calculate number of days
                $tanggalMulai = \Carbon\Carbon::parse($data['Tanggal Mulai']);
                $tanggalSelesai = \Carbon\Carbon::parse($data['Tanggal Selesai']);
                $jumlahHari = $tanggalMulai->diffInDays($tanggalSelesai) + 1;

                // Process based on type (case-insensitive) - all types use jenis_cuti
                $validTypes = ['cuti tahunan', 'cuti melahirkan', 'cuti bersama', 'cuti tanpa gaji', 'izin sakit', 'izin lainnya', 'perbaikan jam kerja', 'tugas dinas luar'];
                
                if (in_array($tipeNormalized, $validTypes)) {
                    // All types use jenis_cuti table
                    $jenisCuti = JenisCuti::where('nama_cuti', 'like', '%' . $tipe . '%')->first();
                    if (!$jenisCuti) {
                        $errors[] = "Jenis Cuti '{$tipe}' tidak ditemukan untuk Nama {$data['Nama']}";
                        continue;
                    }

                    // Determine prefix based on type
                    $prefix = 'CUT-';
                    if (in_array($tipeNormalized, ['izin sakit', 'izin lainnya'])) {
                        $prefix = 'IZN-';
                    } elseif ($tipeNormalized === 'perbaikan jam kerja') {
                        $prefix = 'PJK-';
                    } elseif ($tipeNormalized === 'tugas dinas luar') {
                        $prefix = 'TDL-';
                    }

                    // Get the last sequence number for this prefix and date
                    $datePrefix = date('Ymd');
                    $lastCuti = Cuti::where('no_cuti', 'like', $prefix . $datePrefix . '%')
                        ->orderBy('no_cuti', 'desc')
                        ->first();
                    
                    if ($lastCuti) {
                        // Extract the last sequence number and increment
                        $lastSequence = (int) substr($lastCuti->no_cuti, -4);
                        $nextSequence = $lastSequence + 1;
                    } else {
                        $nextSequence = 1;
                    }
                    
                    $noCuti = $prefix . $datePrefix . '-' . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);

                    Cuti::create([
                        'no_cuti' => $noCuti,
                        'karyawan_id' => $karyawan->id,
                        'jenis_cuti_id' => $jenisCuti->id,
                        'tanggal_mulai' => $tanggalMulai,
                        'tanggal_selesai' => $tanggalSelesai,
                        'jumlah_hari' => $jumlahHari,
                        'alasan' => $data['Alasan'] ?? '',
                        'status' => 'disetujui',
                        'hrd_id' => auth()->id(),
                        'hrd_approved_at' => now(),
                    ]);

                    $imported++;
                } else {
                    $errors[] = "Tipe '{$tipe}' tidak valid untuk Nama {$data['Nama']}. Tipe yang tersedia: Cuti Tahunan, Izin Sakit, Cuti Melahirkan, Cuti Bersama, Cuti Tanpa Gaji, Izin Lainnya, Perbaikan Jam Kerja, Tugas Dinas Luar";
                }
            }

            DB::commit();

            $message = "Berhasil mengimport {$imported} data cuti & izin.";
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
        $jenisCutiList = JenisCuti::where('is_active', true)->pluck('nama_cuti')->toArray();

        // Set headers
        $headers = ['Tipe', 'Nama', 'Tanggal Mulai', 'Tanggal Selesai', 'Alasan'];
        $sheet->fromArray($headers, null, 'A1');

        // Add example rows for each type
        $examples = [
            [
                'Cuti Tahunan',
                $sampleKaryawan ? $sampleKaryawan->nama_lengkap : 'CONTOH_NAMA',
                now()->format('Y-m-d'),
                now()->addDays(3)->format('Y-m-d'),
                'Cuti untuk keperluan keluarga'
            ],
            [
                'Izin Sakit',
                $sampleKaryawan ? $sampleKaryawan->nama_lengkap : 'CONTOH_NAMA',
                now()->format('Y-m-d'),
                now()->addDays(1)->format('Y-m-d'),
                'Izin untuk keperluan kesehatan'
            ],
            [
                'Cuti Melahirkan',
                $sampleKaryawan ? $sampleKaryawan->nama_lengkap : 'CONTOH_NAMA',
                now()->format('Y-m-d'),
                now()->addDays(90)->format('Y-m-d'),
                'Cuti melahirkan'
            ],
            [
                'Cuti Bersama',
                $sampleKaryawan ? $sampleKaryawan->nama_lengkap : 'CONTOH_NAMA',
                now()->format('Y-m-d'),
                now()->addDays(1)->format('Y-m-d'),
                'Cuti bersama hari raya'
            ],
            [
                'Cuti Tanpa Gaji',
                $sampleKaryawan ? $sampleKaryawan->nama_lengkap : 'CONTOH_NAMA',
                now()->format('Y-m-d'),
                now()->addDays(5)->format('Y-m-d'),
                'Cuti tanpa gaji'
            ],
            [
                'Izin Lainnya',
                $sampleKaryawan ? $sampleKaryawan->nama_lengkap : 'CONTOH_NAMA',
                now()->format('Y-m-d'),
                now()->addDays(1)->format('Y-m-d'),
                'Izin untuk keperluan pribadi'
            ],
            [
                'Perbaikan Jam Kerja',
                $sampleKaryawan ? $sampleKaryawan->nama_lengkap : 'CONTOH_NAMA',
                now()->format('Y-m-d'),
                now()->addDays(1)->format('Y-m-d'),
                'Perbaikan jam kerja karena sistem error'
            ],
            [
                'Tugas Dinas Luar',
                $sampleKaryawan ? $sampleKaryawan->nama_lengkap : 'CONTOH_NAMA',
                now()->format('Y-m-d'),
                now()->addDays(2)->format('Y-m-d'),
                'Tugas dinas luar ke Jakarta'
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

        // Add dropdown for Tipe column
        $validation = $sheet->getCell('A2')->getDataValidation();
        $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
        $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_INFORMATION);
        $validation->setAllowBlank(false);
        $validation->setShowDropDown(true);
        $validation->setFormula1('"' . implode(',', $jenisCutiList) . '"');
        $sheet->setDataValidation('A2:A1000', $validation);

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'template-import-cuti-izin-' . date('YmdHis') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }
}
