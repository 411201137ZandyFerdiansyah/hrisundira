<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departemen extends Model
{
    protected $table = 'departemen';
    protected $fillable = ['kode', 'nama_departemen', 'direktorat_id', 'deskripsi', 'manager_id', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function direktorat() { return $this->belongsTo(Direktorat::class); }
    public function jabatan() { return $this->hasMany(Jabatan::class); }
    public function karyawan() { return $this->hasMany(Karyawan::class); }
    public function manager() { return $this->belongsTo(User::class, 'manager_id'); }
}
