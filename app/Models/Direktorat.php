<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Direktorat extends Model
{
    protected $table = 'direktorat';
    protected $fillable = ['kode', 'nama_direktorat', 'deskripsi', 'direktur_id', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function departemen() { return $this->hasMany(Departemen::class); }
    public function direktur() { return $this->belongsTo(User::class, 'direktur_id'); }
}
