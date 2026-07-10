<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeofencingAssignment extends Model
{
    use HasFactory;

    protected $table = 'geofencing_assignments';

    protected $fillable = [
        'karyawan_id',
        'lokasi_kantor_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'status_assignment',
        'alasan_perpindahan',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'approved_at' => 'datetime',
    ];

    // Relations
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function lokasiKantor()
    {
        return $this->belongsTo(LokasiKantor::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function histories()
    {
        return $this->hasMany(GeofencingAssignmentHistory::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status_assignment', 'active')
            ->where('tanggal_mulai', '<=', now())
            ->where(function ($q) {
                $q->whereNull('tanggal_selesai')
                    ->orWhere('tanggal_selesai', '>=', now());
            });
    }

    public function scopeByKaryawan($query, $karyawanId)
    {
        return $query->where('karyawan_id', $karyawanId);
    }

    public function scopeByLokasi($query, $lokasiKantorId)
    {
        return $query->where('lokasi_kantor_id', $lokasiKantorId);
    }

    // Methods
    public function isActive()
    {
        return $this->status_assignment === 'active' &&
               $this->tanggal_mulai <= now() &&
               (!$this->tanggal_selesai || $this->tanggal_selesai >= now());
    }

    public function isExpired()
    {
        return $this->tanggal_selesai && $this->tanggal_selesai < now();
    }

    public function isFuture()
    {
        return $this->tanggal_mulai > now();
    }

    public function getDurationDaysAttribute()
    {
        if (!$this->tanggal_selesai) {
            return null;
        }
        
        return $this->tanggal_mulai->diffInDays($this->tanggal_selesai);
    }

    public function getRemainingDaysAttribute()
    {
        if (!$this->tanggal_selesai) {
            return null;
        }
        
        $remaining = now()->diffInDays($this->tanggal_selesai, false);
        return $remaining > 0 ? $remaining : 0;
    }

    public function createHistory($tipePerubahan, $alasan, $changedBy, $lokasiLama = null)
    {
        return $this->histories()->create([
            'karyawan_id' => $this->karyawan_id,
            'lokasi_kantor_lama' => $lokasiLama,
            'lokasi_kantor_baru' => $this->lokasi_kantor_id,
            'tanggal_efektif' => $this->tanggal_mulai,
            'tipe_perubahan' => $tipePerubahan,
            'alasan_perubahan' => $alasan,
            'changed_by' => $changedBy,
        ]);
    }

    public function deactivate($alasan = null)
    {
        $this->update([
            'status_assignment' => 'ended',
            'tanggal_selesai' => now(),
            'alasan_perpindahan' => $alasan,
        ]);
    }

    public function transferTo($newLokasiKantorId, $tanggalMulai, $alasan, $changedBy)
    {
        // Deactivate current assignment
        $this->deactivate($alasan);
        
        // Create new assignment
        $newAssignment = static::create([
            'karyawan_id' => $this->karyawan_id,
            'lokasi_kantor_id' => $newLokasiKantorId,
            'tanggal_mulai' => $tanggalMulai,
            'status_assignment' => 'active',
            'approved_by' => $changedBy,
            'approved_at' => now(),
        ]);
        
        // Create history
        $newAssignment->createHistory('transfer', $alasan, $changedBy, $this->lokasi_kantor_id);
        
        return $newAssignment;
    }

    public static function getActiveAssignmentForKaryawan($karyawanId, $date = null)
    {
        $date = $date ?: now();
        
        return static::where('karyawan_id', $karyawanId)
            ->where('status_assignment', 'active')
            ->where('tanggal_mulai', '<=', $date)
            ->where(function ($query) use ($date) {
                $query->whereNull('tanggal_selesai')
                    ->orWhere('tanggal_selesai', '>=', $date);
            })
            ->first();
    }
}
