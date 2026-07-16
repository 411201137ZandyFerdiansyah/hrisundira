<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Cuti;
use App\Models\JadwalKaryawan;
use App\Models\JadwalShiftBulanan;
use App\Models\Karyawan;
use App\Models\ShiftKerja;
use App\Models\AturanJamKerja;
use App\Models\KalenderAkademik;
use App\Exports\TimesheetExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $query = Absensi::with(['karyawan.departemen', 'shift']);

        // Handle date range filter
        if ($request->tanggal_mulai && $request->tanggal_selesai) {
            $query->whereBetween('tanggal', [$request->tanggal_mulai, $request->tanggal_selesai]);
        } elseif ($request->tanggal) {
            $query->whereDate('tanggal', $request->tanggal);
        } else {
            $query->whereDate('tanggal', Carbon::today());
        }
        
        if ($request->karyawan_id) $query->where('karyawan_id', $request->karyawan_id);
        if ($request->status) $query->where('status', $request->status);

        $absensi = $query->latest('tanggal')->paginate(20)->withQueryString();
        
        // Filter karyawan to exclude dosen tetap and structural roles
        // Only show: Kepala Sub Bagian, Staff, and Karyawan
        $structuralRoles = ['dosen_tetap', 'kepala_bagian', 'kepala_biro', 'direktur', 
                           'ketua_prodi', 'sekretaris_prodi', 'kepala_lab', 'kepala_pusat',
                           'dekan', 'wakil_rektor', 'sekretaris_rektor', 'rektor'];
        
        $karyawan_list = Karyawan::where('status_aktif', 'aktif')
            ->whereHas('user', function($query) use ($structuralRoles) {
                $query->whereNotIn('role', $structuralRoles);
            })
            ->orderBy('nama_lengkap')
            ->get();
        
        // Calculate stats based on filter
        $statsDate = $request->tanggal_mulai && $request->tanggal_selesai 
            ? $request->tanggal_selesai 
            : ($request->tanggal ?? Carbon::today());
        
        $stats = [
            'hadir' => Absensi::whereDate('tanggal', $statsDate)->whereIn('status', ['hadir', 'terlambat'])->count(),
            'alpha' => Absensi::whereDate('tanggal', $statsDate)->where('status', 'alpha')->count(),
            'cuti' => Absensi::whereDate('tanggal', $statsDate)->where('status', 'cuti')->count(),
            'izin' => Absensi::whereDate('tanggal', $statsDate)->whereIn('status', ['izin', 'sakit'])->count(),
        ];

        return view('absensi.index', compact('absensi', 'karyawan_list', 'stats'));
    }

    public function karyawanDashboard()
    {
        $user = Auth::user();
        if (!$user->karyawan) return redirect()->route('dashboard')->with('error', 'Data karyawan tidak ditemukan.');

        $karyawan = $user->karyawan;
        $today = Carbon::today();
        $todayAbsensi = Absensi::where('karyawan_id', $karyawan->id)->whereDate('tanggal', $today)->first();
        $monthAbsensi = Absensi::where('karyawan_id', $karyawan->id)
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->latest('tanggal')
            ->get();

        // Use new shift determination logic
        $shiftHariIni = $this->getShiftForEmployee($karyawan, $today);
        
        // Check if it's a special day (5 hours)
        $jadwalBulanan = JadwalShiftBulanan::where('karyawan_id', $karyawan->id)
            ->where('tanggal', $today)
            ->first();
        $isKhusus = $jadwalBulanan ? $jadwalBulanan->is_khusus : false;
        
        // Check if it's a holiday (Libur or Cuti Bersama shift)
        // Note: Holidays are now managed through Kalender Akademik/Tahunan, not through shift codes
        $isLiburHariIni = false;
        
        $earliestCheckin = null;

        if ($shiftHariIni && !$isLiburHariIni) {
            $jamMasukShift = ($isKhusus && $shiftHariIni->jam_masuk_khusus) 
                ? $shiftHariIni->jam_masuk_khusus 
                : $shiftHariIni->jam_masuk_normal;
            
            // Handle old column name for backward compatibility
            if (!$jamMasukShift && isset($shiftHariIni->jam_masuk)) {
                $jamMasukShift = $shiftHariIni->jam_masuk;
            }

            if ($jamMasukShift) {
                $earliestCheckin = Carbon::parse($today->format('Y-m-d') . ' ' . $jamMasukShift)
                    ->subHours(2)
                    ->format('H:i');
            }
        }

        // Cek apakah karyawan sedang cuti hari ini (pending atau disetujui)
        $cutiHariIni = Cuti::with('jenisCuti')
            ->where('karyawan_id', $karyawan->id)
            ->whereDate('tanggal_mulai', '<=', $today)
            ->whereDate('tanggal_selesai', '>=', $today)
            ->whereNotIn('status', ['ditolak', 'dibatalkan'])
            ->first();

        return view('absensi.karyawan', compact(
            'karyawan', 'todayAbsensi', 'monthAbsensi',
            'shiftHariIni', 'isLiburHariIni', 'earliestCheckin',
            'cutiHariIni'
        ));
    }

    public function create()
    {
        // Filter karyawan to exclude dosen tetap and structural roles
        // Only show: Kepala Sub Bagian, Staff, and Karyawan
        $structuralRoles = ['dosen_tetap', 'kepala_bagian', 'kepala_biro', 'direktur', 
                           'ketua_prodi', 'sekretaris_prodi', 'kepala_lab', 'kepala_pusat',
                           'dekan', 'wakil_rektor', 'sekretaris_rektor', 'rektor'];
        
        $karyawan = Karyawan::where('status_aktif', 'aktif')
            ->whereHas('user', function($query) use ($structuralRoles) {
                $query->whereNotIn('role', $structuralRoles);
            })
            ->orderBy('nama_lengkap')
            ->get();
        $shift = ShiftKerja::where('is_active', true)->get();
        return view('absensi.create', compact('karyawan', 'shift'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
            'tanggal' => 'required|date',
            'status' => 'required',
        ]);

        $existing = Absensi::where('karyawan_id', $request->karyawan_id)
            ->whereDate('tanggal', $request->tanggal)->first();

        if ($existing) {
            return back()->withErrors(['karyawan_id' => 'Absensi untuk karyawan ini pada tanggal tersebut sudah ada.'])->withInput();
        }

        $data = $request->only([
            'karyawan_id', 'shift_id', 'tanggal', 'jam_masuk', 'jam_keluar', 'status', 'keterangan',
        ]);
        
        // Add timestamp and device info
        $data['clock_in_at'] = !empty($request->jam_masuk) ? 
            Carbon::parse($request->tanggal . ' ' . $request->jam_masuk) : null;
        $data['clock_out_at'] = !empty($request->jam_keluar) ? 
            Carbon::parse($request->tanggal . ' ' . $request->jam_keluar) : null;
        $data['ip_address'] = $request->ip();
        $data['device_info'] = $request->userAgent();
        
        $data['menit_terlambat'] = 0;
        $data['jam_kerja']       = 0;
        $data['potongan_penuh']  = false;

        if (!empty($data['jam_masuk']) && !empty($data['jam_keluar'])) {
            $masuk  = Carbon::parse($request->tanggal . ' ' . $request->jam_masuk);
            $keluar = Carbon::parse($request->tanggal . ' ' . $request->jam_keluar);
            $data['jam_kerja'] = max(0, round($masuk->floatDiffInHours($keluar), 2));
        }

        if ($request->shift_id && $request->jam_masuk) {
            $shift = ShiftKerja::find($request->shift_id);
            if ($shift) {
                $jamMasukCarbon = Carbon::parse($request->tanggal . ' ' . $request->jam_masuk);
                $statusCalc = $this->hitungStatusMasuk($jamMasukCarbon, $shift, $request->tanggal);
                $data['status']          = $statusCalc['status'];
                $data['menit_terlambat'] = $statusCalc['menit_terlambat'];
                $data['potongan_penuh']  = $statusCalc['potongan_penuh'];
            }
        }

        Absensi::create($data);

        return redirect()->route('absensi.index')->with('success', 'Data absensi berhasil disimpan.');
    }

    public function checkIn(Request $request)
    {
        $user = Auth::user();
        if (!$user->karyawan) return back()->with('error', 'Data karyawan tidak ditemukan.');

        $karyawan = $user->karyawan;
        $today = Carbon::today();

        $existing = Absensi::where('karyawan_id', $karyawan->id)->whereDate('tanggal', $today)->first();
        if ($existing) return back()->with('error', 'Anda sudah melakukan check-in hari ini.');

        // Cek jadwal hari ini dari tabel jadwal_karyawan (legacy)
        $jadwalHariIni = JadwalKaryawan::with('shift')
            ->where('karyawan_id', $karyawan->id)
            ->whereDate('tanggal', $today)
            ->first();

        if ($jadwalHariIni && $jadwalHariIni->status === 'libur') {
            return back()->with('error', 'Hari ini adalah hari libur sesuai jadwal. Check-in tidak diperbolehkan.');
        }

        // Cek cuti aktif hari ini
        $cutiAktif = Cuti::where('karyawan_id', $karyawan->id)
            ->whereDate('tanggal_mulai', '<=', $today)
            ->whereDate('tanggal_selesai', '>=', $today)
            ->whereNotIn('status', ['ditolak', 'dibatalkan'])
            ->first();

        if ($cutiAktif) {
            return back()->with('error_cuti',
                'Anda telah mengajukan cuti. Hubungi admin untuk melakukan perubahan jadwal.'
            );
        }

        // Use new shift determination logic
        $shift = $this->getShiftForEmployee($karyawan, $today);
        
        // Check if it's a special day (5 hours)
        $jadwalBulanan = JadwalShiftBulanan::where('karyawan_id', $karyawan->id)
            ->where('tanggal', $today)
            ->first();
        $isKhusus = $jadwalBulanan ? $jadwalBulanan->is_khusus : false;
        
        $shiftId = $shift ? $shift->id : null;

        // Cek batas waktu paling awal check-in (2 jam sebelum shift)
        if ($shift) {
            $jamMasukShift = ($isKhusus && $shift->jam_masuk_khusus) 
                ? $shift->jam_masuk_khusus 
                : $shift->jam_masuk_normal;
            
            // Handle old column name for backward compatibility
            if (!$jamMasukShift && isset($shift->jam_masuk)) {
                $jamMasukShift = $shift->jam_masuk;
            }

            if ($jamMasukShift) {
                $earliestCheckin = Carbon::parse($today->format('Y-m-d') . ' ' . $jamMasukShift)->subHours(2);
                if (Carbon::now()->lt($earliestCheckin)) {
                    $jamBisa  = $earliestCheckin->format('H:i');
                    $jamShift = substr($jamMasukShift, 0, 5);
                    return back()->with('error_early',
                        "Belum bisa check-in. Shift <strong>{$shift->nama_shift}</strong> dimulai pukul <strong>{$jamShift}</strong>. " .
                        "Check-in diperbolehkan mulai pukul <strong>{$jamBisa}</strong>."
                    );
                }
            }
        }

        // Validasi Geofencing sebelum check-in
        if ($request->lat && $request->lng) {
            $geofencingValidation = \App\Services\GeofencingService::canCheckIn(
                $karyawan->id, 
                floatval($request->lat), 
                floatval($request->lng)
            );
            
            if (!$geofencingValidation['can_checkin']) {
                $validation = $geofencingValidation['validation'];
                return back()->with('error_geofencing', $validation['message']);
            }
        }

        $sekarang   = Carbon::now();
        $jamMasukNow = $sekarang->format('H:i:s');
        $statusCalc  = $this->hitungStatusMasuk($sekarang, $shift, $today->format('Y-m-d'), $isKhusus);

        $fotoMasuk = null;
        if ($request->hasFile('foto_masuk')) {
            $fotoMasuk = $request->file('foto_masuk')->store('absensi/masuk', 'public');
            
            // Add watermark to photo
            if ($fotoMasuk) {
                $watermarkData = [
                    'nama_karyawan' => $karyawan->nama_lengkap,
                    'nip' => $karyawan->nip,
                    'tipe' => 'Check-In',
                    'lat' => $request->lat,
                    'lng' => $request->lng,
                    'ip_address' => $request->ip(),
                    'device_info' => $request->userAgent(),
                ];
                
                // Get address from coordinates
                if ($request->lat && $request->lng) {
                    $alamat = \App\Services\SimpleWatermarkService::getAddressFromCoordinates(
                        floatval($request->lat), 
                        floatval($request->lng)
                    );
                    if ($alamat) {
                        $watermarkData['alamat'] = $alamat;
                    }
                }
                
                $fotoMasuk = \App\Services\SimpleWatermarkService::addWatermark($fotoMasuk, $watermarkData);
            }
        } elseif ($request->foto_base64) {
            $fotoMasuk = $this->saveBase64Image($request->foto_base64, 'absensi/masuk');
            
            // Add watermark to base64 photo
            if ($fotoMasuk) {
                $watermarkData = [
                    'nama_karyawan' => $karyawan->nama_lengkap,
                    'nip' => $karyawan->nip,
                    'tipe' => 'Check-In',
                    'lat' => $request->lat,
                    'lng' => $request->lng,
                    'ip_address' => $request->ip(),
                    'device_info' => $request->userAgent(),
                ];
                
                // Get address from coordinates
                if ($request->lat && $request->lng) {
                    $alamat = \App\Services\SimpleWatermarkService::getAddressFromCoordinates(
                        floatval($request->lat), 
                        floatval($request->lng)
                    );
                    if ($alamat) {
                        $watermarkData['alamat'] = $alamat;
                    }
                }
                
                $fotoMasuk = \App\Services\SimpleWatermarkService::addWatermark($fotoMasuk, $watermarkData);
            }
        }

        $absensi = Absensi::create([
            'karyawan_id'     => $karyawan->id,
            'shift_id'        => $shiftId,
            'tanggal'         => $today,
            'jam_masuk'       => $jamMasukNow,
            'clock_in_at'     => $sekarang,
            'status'          => $statusCalc['status'],
            'menit_terlambat' => $statusCalc['menit_terlambat'],
            'potongan_penuh'  => $statusCalc['potongan_penuh'],
            'lokasi_lat_masuk' => $request->lat,
            'lokasi_lng_masuk' => $request->lng,
            'foto_masuk'      => $fotoMasuk,
            'ip_address'      => $request->ip(),
            'device_info'     => $request->userAgent(),
        ]);

        // Log geofencing validation dan simpan lokasi kampus
        if ($request->lat && $request->lng) {
            $validation = \App\Services\GeofencingService::validateLocation(
                $karyawan->id,
                floatval($request->lat),
                floatval($request->lng),
                'check_in',
                $absensi->id
            );
            
            // Update absensi dengan lokasi kampus dan zone info
            if ($validation['zone']) {
                $absensi->update([
                    'lokasi_kampus_absen' => $validation['zone']->lokasiKantor->nama_lokasi,
                    'geofencing_zone_id' => $validation['zone']->id,
                    'distance_to_zone' => $validation['distance'],
                ]);
            }
        }

        $msgSuffix = $statusCalc['potongan_penuh']
            ? ' <strong>Perhatian:</strong> Keterlambatan melebihi batas — tunjangan kehadiran hari ini dipotong 100%.'
            : ($statusCalc['status'] === 'terlambat' ? ' (Terlambat ' . $statusCalc['menit_terlambat'] . ' menit)' : '');

        return back()->with('success', 'Check-in berhasil pukul ' . substr($jamMasukNow, 0, 5) . $msgSuffix);
    }

    /**
     * Get shift for employee on specific date considering all rules
     * Priority: Jadwal Shift Bulanan > Aturan Jam Kerja > Default Shift
     * For Dosen Tetap and Structural roles: automatically use Shift Reguler
     */
    private function getShiftForEmployee(Karyawan $karyawan, Carbon $tanggal): ?ShiftKerja
    {
        // Check if employee is dosen tetap or structural role
        $structuralRoles = ['dosen_tetap', 'kepala_bagian', 'kepala_biro', 'direktur', 
                           'ketua_prodi', 'sekretaris_prodi', 'kepala_lab', 'kepala_pusat',
                           'dekan', 'wakil_rektor', 'sekretaris_rektor', 'rektor'];
        
        if ($karyawan->user && in_array($karyawan->user->role, $structuralRoles)) {
            // Automatically use Shift Reguler for dosen and structural roles
            return ShiftKerja::where('nama_shift', 'like', '%reguler%')
                ->orWhere('kode_shift', 'REG')
                ->orWhere('kode_shift', 'R')
                ->first();
        }

        // 1. Check Jadwal Shift Bulanan first
        $jadwalBulanan = JadwalShiftBulanan::where('karyawan_id', $karyawan->id)
            ->where('tanggal', $tanggal)
            ->with('shiftKerja')
            ->first();

        if ($jadwalBulanan && $jadwalBulanan->shiftKerja) {
            return $jadwalBulanan->shiftKerja;
        }

        // 2. Check if employee uses shift system
        if ($karyawan->jabatan && $karyawan->jabatan->gunakan_shift) {
            // For shift-based employees, return null if no schedule found
            return null;
        }

        // 3. Check Aturan Jam Kerja for non-shift employees
        $hariKerja = strtolower($tanggal->format('l')); // monday, tuesday, etc.
        $hariIndo = [
            'monday' => 'senin',
            'tuesday' => 'selasa',
            'wednesday' => 'rabu',
            'thursday' => 'kamis',
            'friday' => 'jumat',
            'saturday' => 'sabtu',
            'sunday' => 'minggu',
        ];
        $hariIndo = $hariIndo[$hariKerja] ?? $hariKerja;

        // Get academic calendar status
        $kalenderAkademik = KalenderAkademik::where('tanggal_mulai', '<=', $tanggal)
            ->where('tanggal_selesai', '>=', $tanggal)
            ->where('is_active', true)
            ->first();

        $statusAkademik = $kalenderAkademik ? $kalenderAkademik->status : 'aktif';

        // Check work rules
        $aturan = AturanJamKerja::where('departemen_id', $karyawan->departemen_id)
            ->where('hari_kerja', $hariIndo)
            ->where('status_akademik', $statusAkademik)
            ->where('is_active', true)
            ->first();

        if ($aturan && $aturan->jam_masuk) {
            // Create a temporary shift object from the rule
            $tempShift = new ShiftKerja([
                'jam_masuk_normal' => $aturan->jam_masuk,
                'jam_pulang_normal' => $aturan->jam_pulang,
                'toleransi_terlambat' => 15,
                'batas_terlambat' => 120,
                'is_fleksibel' => false,
            ]);
            return $tempShift;
        }

        // 4. Fallback to default shift
        return $karyawan->shift;
    }

    /**
     * Hitung status dan potongan berdasarkan jam masuk vs shift
     * Returns: ['status', 'menit_terlambat', 'potongan_penuh']
     *
     * Aturan:
     * - masuk <= jam_shift + toleransi          → hadir,     menit=0,  potongan_penuh=false
     * - masuk > toleransi & <= batas_terlambat  → terlambat, menit>0,  potongan_penuh=false
     * - masuk > batas_terlambat (default 120m)  → terlambat, menit>0,  potongan_penuh=true (potong 100% indeks)
     */
    private function hitungStatusMasuk(Carbon $jamMasuk, ?ShiftKerja $shift, string $tanggal, bool $isKhusus = false): array
    {
        // Shift fleksibel: tidak ada jam tetap, selalu hadir normal, tidak ada potongan
        if ($shift && $shift->is_fleksibel) {
            return ['status' => 'hadir', 'menit_terlambat' => 0, 'potongan_penuh' => false];
        }

        if (!$shift) {
            // Fallback tanpa shift: toleransi 15 menit dari 08:00, batas 120 menit (10:00)
            $jamShift       = Carbon::parse($tanggal . ' 08:00:00');
            $toleransi      = 15;
            $batasTerlambat = 120;
        } else {
            // Use jam_masuk_khusus if isKhusus is true and it's set, otherwise use jam_masuk_normal
            $jamMasukShift = ($isKhusus && $shift->jam_masuk_khusus) 
                ? $shift->jam_masuk_khusus 
                : $shift->jam_masuk_normal;
            
            // Handle old column name for backward compatibility
            if (!$jamMasukShift && isset($shift->jam_masuk)) {
                $jamMasukShift = $shift->jam_masuk;
            }

            if (!$jamMasukShift) {
                return ['status' => 'hadir', 'menit_terlambat' => 0, 'potongan_penuh' => false];
            }

            $jamShift       = Carbon::parse($tanggal . ' ' . $jamMasukShift);
            $toleransi      = $shift->toleransi_terlambat ?? 15;
            $batasTerlambat = $shift->batas_terlambat ?? 120;
        }

        $batasToleransi = $jamShift->copy()->addMinutes($toleransi);
        $batasPenuh     = $jamShift->copy()->addMinutes($batasTerlambat);

        if ($jamMasuk->lt($batasToleransi)) {
            // Sebelum batas toleransi (< jam_shift + toleransi) → hadir normal
            // Contoh: shift 08:00, toleransi 15 mnt → masuk s.d. 08:14:59 = hadir; 08:15:00 = terlambat
            return ['status' => 'hadir', 'menit_terlambat' => 0, 'potongan_penuh' => false];
        }

        $menitTerlambat = $jamShift->diffInMinutes($jamMasuk);

        if ($jamMasuk->gt($batasPenuh)) {
            // Melewati batas maksimal → terlambat + potong 100%
            return ['status' => 'terlambat', 'menit_terlambat' => $menitTerlambat, 'potongan_penuh' => true];
        }

        // Antara toleransi dan batas → terlambat biasa
        return ['status' => 'terlambat', 'menit_terlambat' => $menitTerlambat, 'potongan_penuh' => false];
    }

    private function saveBase64Image($base64, $path)
    {
        if (preg_match('/^data:image\/(\w+);base64,/', $base64, $type)) {
            $base64 = substr($base64, strpos($base64, ',') + 1);
            $type = strtolower($type[1]);
            $filename = uniqid() . '.' . $type;
            Storage::disk('public')->put($path . '/' . $filename, base64_decode($base64));
            return $path . '/' . $filename;
        }
        return null;
    }

    public function checkOut(Request $request)
    {
        $user = Auth::user();
        if (!$user->karyawan) return back()->with('error', 'Data karyawan tidak ditemukan.');

        $absensi = Absensi::where('karyawan_id', $user->karyawan->id)
            ->whereDate('tanggal', Carbon::today())->first();

        if (!$absensi) return back()->with('error', 'Anda belum melakukan check-in.');
        if ($absensi->jam_keluar) return back()->with('error', 'Anda sudah melakukan check-out.');

        // Check if user can check out based on new attendance rules
        if (!$absensi->canCheckOut()) {
            return back()->with('error', $absensi->getCheckOutRestrictionMessage());
        }

        // Validasi Geofencing sebelum check-out
        if ($request->lat && $request->lng) {
            $geofencingValidation = \App\Services\GeofencingService::canCheckOut(
                $user->karyawan->id, 
                floatval($request->lat), 
                floatval($request->lng)
            );
            
            if (!$geofencingValidation['can_checkout']) {
                $validation = $geofencingValidation['validation'];
                return back()->with('error_geofencing', $validation['message']);
            }
        }

        $sekarang = Carbon::now();
        $jamKeluar = $sekarang->format('H:i:s');
        $jamMasuk = Carbon::parse($absensi->tanggal->format('Y-m-d') . ' ' . $absensi->jam_masuk);
        $jamKeluarTime = Carbon::parse($absensi->tanggal->format('Y-m-d') . ' ' . $jamKeluar);
        $jamKerja = max(0, $jamMasuk->diffInHours($jamKeluarTime));

        $fotoKeluar = null;
        if ($request->hasFile('foto_keluar')) {
            $fotoKeluar = $request->file('foto_keluar')->store('absensi/keluar', 'public');
            
            // Add watermark to photo
            if ($fotoKeluar) {
                $watermarkData = [
                    'nama_karyawan' => $user->karyawan->nama_lengkap,
                    'nip' => $user->karyawan->nip,
                    'tipe' => 'Check-Out',
                    'lat' => $request->lat,
                    'lng' => $request->lng,
                    'ip_address' => $request->ip(),
                    'device_info' => $request->userAgent(),
                ];
                
                // Get address from coordinates
                if ($request->lat && $request->lng) {
                    $alamat = \App\Services\SimpleWatermarkService::getAddressFromCoordinates(
                        floatval($request->lat), 
                        floatval($request->lng)
                    );
                    if ($alamat) {
                        $watermarkData['alamat'] = $alamat;
                    }
                }
                
                $fotoKeluar = \App\Services\SimpleWatermarkService::addWatermark($fotoKeluar, $watermarkData);
            }
        } elseif ($request->foto_base64) {
            $fotoKeluar = $this->saveBase64Image($request->foto_base64, 'absensi/keluar');
            
            // Add watermark to base64 photo
            if ($fotoKeluar) {
                $watermarkData = [
                    'nama_karyawan' => $user->karyawan->nama_lengkap,
                    'nip' => $user->karyawan->nip,
                    'tipe' => 'Check-Out',
                    'lat' => $request->lat,
                    'lng' => $request->lng,
                    'ip_address' => $request->ip(),
                    'device_info' => $request->userAgent(),
                ];
                
                // Get address from coordinates
                if ($request->lat && $request->lng) {
                    $alamat = \App\Services\SimpleWatermarkService::getAddressFromCoordinates(
                        floatval($request->lat), 
                        floatval($request->lng)
                    );
                    if ($alamat) {
                        $watermarkData['alamat'] = $alamat;
                    }
                }
                
                $fotoKeluar = \App\Services\SimpleWatermarkService::addWatermark($fotoKeluar, $watermarkData);
            }
        }

        $absensi->update([
            'jam_keluar' => $jamKeluar,
            'clock_out_at' => $sekarang,
            'jam_kerja' => $jamKerja,
            'lokasi_lat_keluar' => $request->lat,
            'lokasi_lng_keluar' => $request->lng,
            'foto_keluar' => $fotoKeluar,
        ]);

        // Log geofencing validation dan simpan lokasi kampus
        if ($request->lat && $request->lng) {
            $validation = \App\Services\GeofencingService::validateLocation(
                $user->karyawan->id,
                floatval($request->lat),
                floatval($request->lng),
                'check_out',
                $absensi->id
            );
            
            // Update absensi dengan lokasi kampus dan zone info (jika berbeda)
            if ($validation['zone']) {
                $absensi->update([
                    'lokasi_kampus_absen' => $validation['zone']->lokasiKantor->nama_lokasi,
                    'geofencing_zone_id' => $validation['zone']->id,
                    'distance_to_zone' => $validation['distance'],
                ]);
            }
        }

        return back()->with('success', 'Check-out berhasil pukul ' . $jamKeluar . '. Total kerja: ' . $jamKerja . ' jam.');
    }

    public function rekap(Request $request)
    {
        $tanggalMulai = $request->tanggal_mulai ? 
            \Carbon\Carbon::parse($request->tanggal_mulai) : 
            now()->startOfMonth();
        $tanggalSelesai = $request->tanggal_selesai ? 
            \Carbon\Carbon::parse($request->tanggal_selesai) : 
            now()->endOfMonth();
        
        // Jika user adalah karyawan/staff/dosen/atasan, hanya tampilkan data sendiri
        if (auth()->user()->isKaryawanOrStaffOrAtasan()) {
            $karyawan = collect([auth()->user()->karyawan])->map(function($karyawan) use ($tanggalMulai, $tanggalSelesai) {
                $karyawan->load(['absensi' => function($q) use ($tanggalMulai, $tanggalSelesai) {
                    $q->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai]);
                }, 'departemen']);
                return $karyawan;
            });
        } else {
            // Admin/HR tetap melihat semua karyawan
            $karyawan = Karyawan::where('status_aktif', 'aktif')->with(['absensi' => function($q) use ($tanggalMulai, $tanggalSelesai) {
                $q->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai]);
            }, 'departemen'])->orderBy('nama_lengkap')->get();
        }

        return view('absensi.rekap', compact('karyawan', 'tanggalMulai', 'tanggalSelesai'));
    }

    public function destroy(Absensi $absensi)
    {
        $absensi->delete();
        return back()->with('success', 'Data absensi berhasil dihapus.');
    }

    public function downloadTimesheet(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $export = new TimesheetExport($request->tanggal_mulai, $request->tanggal_selesai);
        return $export->download();
    }

    /**
     * Download template CSV untuk import absensi massal
     */
    public function downloadTemplate(Request $request)
    {
        $karyawanList = Karyawan::where('status_aktif', 'aktif')
            ->orderBy('nama_lengkap')
            ->get(['id', 'nip', 'nama_lengkap']);

        $tanggal = $request->tanggal ?? now()->format('Y-m-d');

        // Header kolom
        $headers = ['nip', 'nama_karyawan', 'tanggal', 'jam_masuk', 'jam_keluar', 'status', 'keterangan'];

        // Keterangan status yang valid (sebagai panduan di baris pertama data)
        $statusOptions = 'hadir / terlambat / alpha / izin / sakit / libur / cuti';

        $rows = [];
        $rows[] = $headers;
        // Baris petunjuk (tidak akan diimport, diawali #)
        $rows[] = ['# PETUNJUK:', 'Isi sesuai kolom. Status:', $statusOptions, 'Format jam: HH:MM (contoh: 08:00)', '', '', 'Baris diawali # diabaikan'];

        foreach ($karyawanList as $k) {
            $rows[] = [
                $k->nip,
                $k->nama_lengkap,
                $tanggal,
                '',  // jam_masuk - diisi manual
                '',  // jam_keluar - diisi manual
                'hadir',
                '',  // keterangan
            ];
        }

        // Build CSV output
        $filename = 'template_absensi_' . $tanggal . '.csv';
        $output = fopen('php://temp', 'r+');
        // BOM untuk Excel agar UTF-8 terbaca benar
        fputs($output, "\xEF\xBB\xBF");
        foreach ($rows as $row) {
            fputcsv($output, $row);
        }
        rewind($output);
        $csvContent = stream_get_contents($output);
        fclose($output);

        return response($csvContent, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Import absensi massal dari file CSV
     */
    public function importCsv(Request $request)
    {
        $request->validate([
            'file_csv' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $file   = $request->file('file_csv');
        $handle = fopen($file->getRealPath(), 'r');

        // Baca header
        $header = fgetcsv($handle);
        if (!$header) {
            return back()->with('error', 'File CSV kosong atau tidak valid.');
        }

        // Normalisasi header (trim, lowercase)
        $header = array_map(fn($h) => strtolower(trim($h)), $header);

        // Validasi kolom wajib
        $required = ['nip', 'tanggal', 'status'];
        foreach ($required as $col) {
            if (!in_array($col, $header)) {
                return back()->with('error', "Kolom wajib '{$col}' tidak ditemukan di file CSV. Pastikan menggunakan template yang benar.");
            }
        }

        // Index kolom
        $idx = array_flip($header);

        // Cache NIP → karyawan_id
        $karyawanMap = Karyawan::where('status_aktif', 'aktif')
            ->pluck('id', 'nip')
            ->toArray();

        $statusValid = ['hadir', 'terlambat', 'alpha', 'izin', 'sakit', 'libur', 'cuti'];

        $imported = 0;
        $skipped  = 0;
        $errors   = [];
        $row      = 1;

        while (($data = fgetcsv($handle)) !== false) {
            $row++;

            // Skip baris kosong atau baris komentar (diawali #)
            if (empty($data) || empty($data[0]) || str_starts_with(trim($data[0]), '#')) {
                continue;
            }

            $nip      = trim($data[$idx['nip']] ?? '');
            $tanggal  = trim($data[$idx['tanggal']] ?? '');
            $status   = strtolower(trim($data[$idx['status']] ?? ''));
            $jamMasuk = isset($idx['jam_masuk'])  ? trim($data[$idx['jam_masuk']] ?? '')  : null;
            $jamKeluar= isset($idx['jam_keluar']) ? trim($data[$idx['jam_keluar']] ?? '') : null;
            $keterangan = isset($idx['keterangan']) ? trim($data[$idx['keterangan']] ?? '') : null;

            // Validasi NIP
            if (!isset($karyawanMap[$nip])) {
                $errors[] = "Baris {$row}: NIP '{$nip}' tidak ditemukan.";
                $skipped++;
                continue;
            }

            // Validasi tanggal
            try {
                $tgl = Carbon::parse($tanggal)->format('Y-m-d');
            } catch (\Exception $e) {
                $errors[] = "Baris {$row}: Tanggal '{$tanggal}' tidak valid.";
                $skipped++;
                continue;
            }

            // Validasi status
            if (!in_array($status, $statusValid)) {
                $errors[] = "Baris {$row}: Status '{$status}' tidak valid. Gunakan: " . implode(', ', $statusValid);
                $skipped++;
                continue;
            }

            $karyawanId = $karyawanMap[$nip];

            // Hitung menit terlambat jika terlambat dan ada jam_masuk
            $menitTerlambat = 0;
            if ($status === 'terlambat' && $jamMasuk) {
                // Default batas masuk 08:00
                $batasStr = '08:00';
                try {
                    $batas = Carbon::createFromFormat('H:i', $batasStr);
                    $masuk = Carbon::createFromFormat('H:i', substr($jamMasuk, 0, 5));
                    if ($masuk->gt($batas)) {
                        $menitTerlambat = $batas->diffInMinutes($masuk);
                    }
                } catch (\Exception $e) {}
            }

            // Hitung jam kerja jika ada jam masuk & keluar
            $jamKerja = 0;
            if ($jamMasuk && $jamKeluar) {
                try {
                    $masuk  = Carbon::createFromFormat('H:i', substr($jamMasuk, 0, 5));
                    $keluar = Carbon::createFromFormat('H:i', substr($jamKeluar, 0, 5));
                    if ($keluar->gt($masuk)) {
                        $jamKerja = round($masuk->floatDiffInHours($keluar), 2);
                    }
                } catch (\Exception $e) {}
            }

            // Upsert: update jika sudah ada, insert jika belum
            Absensi::updateOrCreate(
                ['karyawan_id' => $karyawanId, 'tanggal' => $tgl],
                [
                    'status'          => $status,
                    'jam_masuk'       => $jamMasuk ?: null,
                    'jam_keluar'      => $jamKeluar ?: null,
                    'menit_terlambat' => $menitTerlambat,
                    'jam_kerja'       => $jamKerja,
                    'keterangan'      => $keterangan ?: null,
                ]
            );
            $imported++;
        }

        fclose($handle);

        $msg = "Import selesai: {$imported} baris berhasil diimport.";
        if ($skipped > 0) {
            $msg .= " {$skipped} baris dilewati.";
        }

        $sessionKey = $errors ? 'warning' : 'success';
        if ($errors) {
            session()->flash('import_errors', array_slice($errors, 0, 20));
        }

        // Return JSON response for AJAX import
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'imported' => $imported,
                'skipped' => $skipped,
                'errors' => array_slice($errors, 0, 20)
            ]);
        }

        return back()->with($sessionKey, $msg);
    }
}
