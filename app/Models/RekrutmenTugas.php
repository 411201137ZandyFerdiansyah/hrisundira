<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekrutmenTugas extends Model
{
    protected $table = 'rekrutmen_tugas';
    protected $fillable = ['rekrutmen_id', 'urutan', 'judul_tugas', 'deskripsi_tugas'];

    public function rekrutmen() { return $this->belongsTo(Rekrutmen::class); }
    public function jawaban() { return $this->hasMany(PelamarJawabanTugas::class, 'tugas_id'); }

    public function jawabanByPelamar($pelamarId)
    {
        return $this->jawaban()->where('pelamar_id', $pelamarId)->first();
    }
}
