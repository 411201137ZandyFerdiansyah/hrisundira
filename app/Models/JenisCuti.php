<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisCuti extends Model
{
    protected $table = 'jenis_cuti';
    protected $fillable = ['nama_cuti', 'max_hari_pertahun', 'perlu_dokumen', 'potong_gaji', 'dihitung_hadir', 'keterangan', 'is_active'];

    protected $casts = ['perlu_dokumen' => 'boolean', 'potong_gaji' => 'boolean', 'dihitung_hadir' => 'boolean', 'is_active' => 'boolean'];

    public function cuti() { return $this->hasMany(Cuti::class); }
}
