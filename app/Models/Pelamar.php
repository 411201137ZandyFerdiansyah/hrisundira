<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelamar extends Model
{
    protected $table = 'pelamar';
    protected $fillable = [
        'rekrutmen_id', 'user_id', 'nama_lengkap', 'email', 'no_telepon',
        'pendidikan_terakhir', 'universitas', 'pengalaman_tahun',
        'cv_path', 'ktp_path', 'ijazah_path', 'transkrip_path',
        'cover_letter', 'status', 'tanggal_interview', 'tanggal_test', 'catatan',
        'test_confirmation', 'pesan_undangan_test', 'jawaban_soal', 'interview_confirmation',
        'link_gsuite_test', 'link_meet', 'file_english_test', 'file_kepribadian_test', 'link_hasil_lainnya',
        'file_offering_letter', 'offering_status', 'link_offering', 'file_sk_pengangkatan',
    ];

    protected $casts = [
        'tanggal_interview' => 'date',
        'tanggal_test'      => 'date',
    ];

    public function rekrutmen() { return $this->belongsTo(Rekrutmen::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function getTestConfirmationBadgeAttribute(): string
    {
        return match($this->test_confirmation) {
            'accepted' => '<span class="badge bg-success"><i class="fa-solid fa-check me-1"></i>Bersedia</span>',
            'declined' => '<span class="badge bg-danger"><i class="fa-solid fa-xmark me-1"></i>Tidak Bersedia</span>',
            default    => '<span class="badge bg-secondary"><i class="fa-solid fa-clock me-1"></i>Menunggu Konfirmasi</span>',
        };
    }

    public function getInterviewConfirmationBadgeAttribute(): string
    {
        return match($this->interview_confirmation) {
            'accepted' => '<span class="badge bg-success"><i class="fa-solid fa-check me-1"></i>Bersedia Wawancara</span>',
            'declined' => '<span class="badge bg-danger"><i class="fa-solid fa-xmark me-1"></i>Tidak Bersedia</span>',
            default    => '<span class="badge bg-secondary"><i class="fa-solid fa-clock me-1"></i>Menunggu Konfirmasi</span>',
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'applied'          => '<span class="badge bg-secondary">Applied</span>',
            'screening'        => '<span class="badge bg-info">Screening</span>',
            'test_invitation'  => '<span class="badge" style="background:#7c3aed;">Undangan Test</span>',
            'interview'        => '<span class="badge bg-primary">Wawancara</span>',
            'offering'         => '<span class="badge" style="background:#ea580c;">Offering Letter</span>',
            'approved'         => '<span class="badge" style="background:#0891b2;">Disetujui</span>',
            'sk_pengangkatan'  => '<span class="badge" style="background:#0d9488;">SK Pengangkatan</span>',
            'hired'            => '<span class="badge bg-success">Diterima</span>',
            'rejected'         => '<span class="badge bg-danger">Tidak Lolos</span>',
            default            => '<span class="badge bg-secondary">-</span>',
        };
    }
}
