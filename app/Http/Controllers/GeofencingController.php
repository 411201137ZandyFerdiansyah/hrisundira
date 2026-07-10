<?php

namespace App\Http\Controllers;

use App\Models\LokasiKantor;
use App\Models\GeofencingZone;
use App\Models\GeofencingAssignment;
use App\Models\GeofencingAssignmentHistory;
use App\Models\SetupKerjaFleksibel;
use App\Models\Karyawan;
use App\Models\GeofencingLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class GeofencingController extends Controller
{
    // Lokasi Kantor Management
    public function lokasiIndex()
    {
        $lokasiKantor = LokasiKantor::withCount('activeAssignments')->get();
        return view('geofencing.lokasi.index', compact('lokasiKantor'));
    }

    public function lokasiCreate()
    {
        return view('geofencing.lokasi.create');
    }

    public function lokasiStore(Request $request)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:100',
            'alamat_lengkap' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'kota' => 'required|string|max:50',
            'provinsi' => 'required|string|max:50',
            'keterangan' => 'nullable|string',
        ]);

        LokasiKantor::create($request->all());

        return redirect()->route('geofencing.lokasi.index')
            ->with('success', 'Lokasi kantor berhasil ditambahkan');
    }

    public function lokasiEdit(LokasiKantor $lokasi)
    {
        return view('geofencing.lokasi.edit', compact('lokasi'));
    }

    public function lokasiUpdate(Request $request, LokasiKantor $lokasi)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:100',
            'alamat_lengkap' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'kota' => 'required|string|max:50',
            'provinsi' => 'required|string|max:50',
            'keterangan' => 'nullable|string',
        ]);

        $lokasi->update($request->all());

        return redirect()->route('geofencing.lokasi.index')
            ->with('success', 'Lokasi kantor berhasil diperbarui');
    }

    public function lokasiDestroy(LokasiKantor $lokasi)
    {
        // Cek apakah ada karyawan aktif di lokasi ini
        if ($lokasi->activeAssignments()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus lokasi yang memiliki karyawan aktif');
        }

        $lokasi->delete();

        return redirect()->route('geofencing.lokasi.index')
            ->with('success', 'Lokasi kantor berhasil dihapus');
    }

    // Geofencing Zones Management
    public function zoneIndex()
    {
        $zones = GeofencingZone::with('lokasiKantor')->get();
        return view('geofencing.zone.index', compact('zones'));
    }

    public function zoneCreate()
    {
        $lokasiKantor = LokasiKantor::active()->get();
        return view('geofencing.zone.create', compact('lokasiKantor'));
    }

    public function zoneStore(Request $request)
    {
        $request->validate([
            'lokasi_kantor_id' => 'required|exists:lokasi_kantor,id',
            'nama_zone' => 'required|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius_meter' => 'required|integer|min:10|max:1000',
            'tipe_zone' => 'required|in:office,parking,entrance,special',
            'jam_mulai_berlaku' => 'nullable|date_format:H:i',
            'jam_selesai_berlaku' => 'nullable|date_format:H:i|after:jam_mulai_berlaku',
            'keterangan' => 'nullable|string',
        ]);

        GeofencingZone::create($request->all());

        return redirect()->route('geofencing.zone.index')
            ->with('success', 'Geofencing zone berhasil ditambahkan');
    }

    public function zoneEdit(GeofencingZone $zone)
    {
        $lokasiKantor = LokasiKantor::active()->get();
        return view('geofencing.zone.edit', compact('zone', 'lokasiKantor'));
    }

    public function zoneUpdate(Request $request, GeofencingZone $zone)
    {
        $request->validate([
            'lokasi_kantor_id' => 'required|exists:lokasi_kantor,id',
            'nama_zone' => 'required|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius_meter' => 'required|integer|min:10|max:1000',
            'tipe_zone' => 'required|in:office,parking,entrance,special',
            'jam_mulai_berlaku' => 'nullable|date_format:H:i',
            'jam_selesai_berlaku' => 'nullable|date_format:H:i|after:jam_mulai_berlaku',
            'keterangan' => 'nullable|string',
        ]);

        $zone->update($request->all());

        return redirect()->route('geofencing.zone.index')
            ->with('success', 'Geofencing zone berhasil diperbarui');
    }

    public function zoneDestroy(GeofencingZone $zone)
    {
        $zone->delete();

        return redirect()->route('geofencing.zone.index')
            ->with('success', 'Geofencing zone berhasil dihapus');
    }

    // Karyawan Assignment Management
    public function assignmentIndex()
    {
        $assignments = GeofencingAssignment::with(['karyawan', 'lokasiKantor'])
            ->orderBy('tanggal_mulai', 'desc')
            ->get();
        
        return view('geofencing.assignment.index', compact('assignments'));
    }

    public function assignmentCreate()
    {
        $karyawan = Karyawan::where('status_aktif', 'aktif')->get();
        $lokasiKantor = LokasiKantor::active()->get();
        return view('geofencing.assignment.create', compact('karyawan', 'lokasiKantor'));
    }

    public function assignmentStore(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
            'lokasi_kantor_id' => 'required|exists:lokasi_kantor,id',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'nullable|date|after:tanggal_mulai',
            'alasan_perpindahan' => 'nullable|string',
        ]);

        // Deactivate existing assignment if any
        $existingAssignment = GeofencingAssignment::getActiveAssignmentForKaryawan($request->karyawan_id);
        if ($existingAssignment) {
            $existingAssignment->deactivate('New assignment created');
        }

        $assignment = GeofencingAssignment::create([
            'karyawan_id' => $request->karyawan_id,
            'lokasi_kantor_id' => $request->lokasi_kantor_id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'status_assignment' => 'active',
            'alasan_perpindahan' => $request->alasan_perpindahan,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        // Create history
        $assignment->createHistory('assignment', $request->alasan_perpindahan ?? 'Penugasan baru', auth()->id());

        return redirect()->route('geofencing.assignment.index')
            ->with('success', 'Assignment karyawan berhasil ditambahkan');
    }

    public function assignmentEdit(GeofencingAssignment $assignment)
    {
        $karyawan = Karyawan::where('status_aktif', 'aktif')->get();
        $lokasiKantor = LokasiKantor::active()->get();
        return view('geofencing.assignment.edit', compact('assignment', 'karyawan', 'lokasiKantor'));
    }

    public function assignmentUpdate(Request $request, GeofencingAssignment $assignment)
    {
        $request->validate([
            'lokasi_kantor_id' => 'required|exists:lokasi_kantor,id',
            'tanggal_selesai' => 'nullable|date|after:tanggal_mulai',
            'alasan_perpindahan' => 'required|string',
        ]);

        $oldLokasiId = $assignment->lokasi_kantor_id;
        
        $assignment->update([
            'lokasi_kantor_id' => $request->lokasi_kantor_id,
            'tanggal_selesai' => $request->tanggal_selesai,
            'alasan_perpindahan' => $request->alasan_perpindahan,
        ]);

        // Create history if location changed
        if ($oldLokasiId != $request->lokasi_kantor_id) {
            $assignment->createHistory('transfer', $request->alasan_perpindahan, auth()->id(), $oldLokasiId);
        }

        return redirect()->route('geofencing.assignment.index')
            ->with('success', 'Assignment karyawan berhasil diperbarui');
    }

    // Setup Kerja Fleksibel
    public function fleksibelIndex()
    {
        $setups = SetupKerjaFleksibel::with(['karyawan', 'approvedBy'])
            ->orderBy('tanggal_mulai', 'desc')
            ->get();
        
        return view('geofencing.fleksibel.index', compact('setups'));
    }

    public function fleksibelCreate()
    {
        $karyawan = Karyawan::where('status_aktif', 'aktif')->get();
        return view('geofencing.fleksibel.create', compact('karyawan'));
    }

    public function fleksibelStore(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
            'tipe_kerja' => 'required|in:wfo,wfh,wfa,dinas_luar',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'nullable|date|after:tanggal_mulai',
            'lokasi_khusus' => 'required_if:tipe_kerja,dinas_luar|string',
            'latitude_khusus' => 'required_if:tipe_kerja,dinas_luar|numeric|between:-90,90',
            'longitude_khusus' => 'required_if:tipe_kerja,dinas_luar|numeric|between:-180,180',
            'radius_khusus' => 'nullable|integer|min:10|max:1000',
            'geofencing_disabled' => 'boolean',
            'keterangan' => 'nullable|string',
        ]);

        $setup = SetupKerjaFleksibel::create([
            'karyawan_id' => $request->karyawan_id,
            'tipe_kerja' => $request->tipe_kerja,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'lokasi_khusus' => $request->lokasi_khusus,
            'latitude_khusus' => $request->latitude_khusus,
            'longitude_khusus' => $request->longitude_khusus,
            'radius_khusus' => $request->radius_khusus ?: 100,
            'geofencing_disabled' => $request->boolean('geofencing_disabled', false),
            'keterangan' => $request->keterangan,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('geofencing.fleksibel.index')
            ->with('success', 'Setup kerja fleksibel berhasil ditambahkan');
    }

    // Geofencing Logs & Reports
    public function logs(Request $request)
    {
        $query = GeofencingLog::with(['karyawan', 'geofencingZone.lokasiKantor'])
            ->orderBy('waktu_validasi', 'desc');

        // Filters
        if ($request->karyawan_id) {
            $query->where('karyawan_id', $request->karyawan_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->tanggal) {
            $query->whereDate('waktu_validasi', $request->tanggal);
        }

        if ($request->date_range) {
            $dates = explode(' to ', $request->date_range);
            if (count($dates) == 2) {
                $query->whereBetween('waktu_validasi', [
                    Carbon::parse($dates[0])->startOfDay(),
                    Carbon::parse($dates[1])->endOfDay()
                ]);
            }
        }

        $logs = $query->paginate(50);
        $karyawan = Karyawan::where('status_aktif', 'aktif')->get();

        return view('geofencing.logs.index', compact('logs', 'karyawan'));
    }

    public function reports()
    {
        return view('geofencing.reports.index');
    }

    public function karyawanStats($karyawanId)
    {
        $karyawan = Karyawan::findOrFail($karyawanId);
        $stats = \App\Services\GeofencingService::getKaryawanStats($karyawanId);
        $activeLocation = \App\Services\GeofencingService::getKaryawanActiveLocation($karyawanId);
        $zones = \App\Services\GeofencingService::getKaryawanZones($karyawanId);

        return response()->json([
            'karyawan' => $karyawan,
            'stats' => $stats,
            'active_location' => $activeLocation,
            'zones' => $zones,
        ]);
    }

    // API untuk frontend
    public function apiGetNearbyZones(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'radius_km' => 'nullable|numeric|min:0.1|max:50',
        ]);

        $zones = \App\Services\GeofencingService::getNearbyZones(
            $request->lat,
            $request->lng,
            $request->radius_km ?? 5
        );

        return response()->json([
            'zones' => $zones,
            'count' => $zones->count(),
        ]);
    }

    public function apiValidateLocation(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'tipe' => 'required|in:check_in,check_out',
        ]);

        $validation = \App\Services\GeofencingService::validateLocation(
            $request->karyawan_id,
            $request->lat,
            $request->lng,
            $request->tipe
        );

        return response()->json($validation);
    }
}
