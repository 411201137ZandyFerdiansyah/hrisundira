<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StrukturOrganisasi extends Model
{
    protected $fillable = [
        'karyawan_id',
        'parent_id',
        'departemen_id',
        'jabatan_id',
        'level',
        'urutan',
        'is_active',
        'tanggal_mulai',
        'tanggal_selesai',
        'keterangan',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function parent()
    {
        return $this->belongsTo(StrukturOrganisasi::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(StrukturOrganisasi::class, 'parent_id');
    }

    public function departemen()
    {
        return $this->belongsTo(Departemen::class);
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class);
    }

    // Get all subordinates (recursive)
    public function getAllSubordinates()
    {
        return $this->children()->with('getAllSubordinates');
    }

    // Check if this structure is active based on dates
    public function isActiveNow()
    {
        if (!$this->is_active) return false;
        
        $now = now();
        if ($this->tanggal_mulai && $now->lt($this->tanggal_mulai)) return false;
        if ($this->tanggal_selesai && $now->gt($this->tanggal_selesai)) return false;
        
        return true;
    }
}
