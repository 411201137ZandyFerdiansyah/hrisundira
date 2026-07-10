<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelamarJawabanTugas extends Model
{
    protected $table = 'pelamar_jawaban_tugas';
    protected $fillable = ['pelamar_id', 'tugas_id', 'jawaban', 'file_jawaban'];

    public function pelamar() { return $this->belongsTo(Pelamar::class); }
    public function tugas() { return $this->belongsTo(RekrutmenTugas::class, 'tugas_id'); }
}
