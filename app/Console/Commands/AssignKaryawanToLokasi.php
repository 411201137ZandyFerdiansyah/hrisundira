<?php

namespace App\Console\Commands;

use App\Models\Karyawan;
use App\Models\GeofencingAssignment;
use App\Models\LokasiKantor;
use Illuminate\Console\Command;

class AssignKaryawanToLokasi extends Command
{
    protected $signature = 'geofencing:assign-karyawan {--lokasi=1}';
    protected $description = 'Assign karyawan aktif ke lokasi kantor untuk geofencing';

    public function handle()
    {
        $lokasiId = $this->option('lokasi');
        $lokasi = LokasiKantor::find($lokasiId);
        
        if (!$lokasi) {
            $this->error("Lokasi kantor dengan ID {$lokasiId} tidak ditemukan");
            return 1;
        }

        $this->info("Memulai assignment karyawan ke: {$lokasi->nama_lokasi}");
        
        // Get all active karyawan
        $karyawan = Karyawan::where('status_aktif', 'aktif')->get();
        
        $assignedCount = 0;
        $skippedCount = 0;
        
        foreach ($karyawan as $k) {
            // Check if already assigned
            $existingAssignment = GeofencingAssignment::getActiveAssignmentForKaryawan($k->id);
            
            if ($existingAssignment) {
                $this->line("Karyawan {$k->nama_lengkap} sudah di-assign ke {$existingAssignment->lokasiKantor->nama_lokasi}");
                $skippedCount++;
                continue;
            }
            
            // Create new assignment
            GeofencingAssignment::create([
                'karyawan_id' => $k->id,
                'lokasi_kantor_id' => $lokasiId,
                'tanggal_mulai' => now(),
                'status_assignment' => 'active',
                'approved_by' => 1, // Admin user
                'approved_at' => now(),
            ]);
            
            $this->info("✓ Assigned: {$k->nama_lengkap} → {$lokasi->nama_lokasi}");
            $assignedCount++;
        }
        
        $this->info("\n=== Summary ===");
        $this->info("Total assigned: {$assignedCount}");
        $this->info("Total skipped: {$skippedCount}");
        $this->info("Lokasi: {$lokasi->nama_lokasi}");
        $this->info("Radius aktif: " . $lokasi->geofencingZones()->active()->count() . " zones");
        
        // Show active zones
        $zones = $lokasi->geofencingZones()->active()->get();
        $this->info("\n=== Active Zones ===");
        foreach ($zones as $zone) {
            $this->info("- {$zone->nama_zone}: {$zone->radius_meter}m radius");
        }
        
        return 0;
    }
}
