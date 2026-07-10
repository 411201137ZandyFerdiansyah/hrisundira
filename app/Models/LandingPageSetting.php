<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingPageSetting extends Model
{
    protected $table = 'landing_page_settings';
    
    protected $fillable = [
        'logo_path',
        'favicon_path',
        'nama_institusi',
        'nama_sistem',
        'singkatan_sistem',
        'hero_judul',
        'hero_subjudul',
        'hero_gambar_path',
        'hero_tombol_teks',
        'alamat',
        'telepon',
        'email',
        'website',
        'facebook_url',
        'instagram_url',
        'youtube_url',
        'linkedin_url',
        'footer_teks',
        'tahun_copyright',
        'primary_color',
        'secondary_color',
    ];

    // Get single record (singleton pattern)
    public static function getSettings(): self
    {
        return self::firstOrCreate([], [
            'nama_institusi' => 'Universitas Dian Nusantara',
            'nama_sistem' => 'HRIS',
            'singkatan_sistem' => 'HRIS',
            'hero_judul' => 'Sistem Informasi Kepegawaian Terpadu',
            'hero_subjudul' => 'Kelola data kepegawaian dengan lebih efisien dan terintegrasi',
            'hero_tombol_teks' => 'Masuk Sistem',
            'primary_color' => '#1e3a8a',
            'secondary_color' => '#dc2626',
        ]);
    }

    // Get logo URL
    public function getLogoUrlAttribute(): string
    {
        return $this->logo_path ? asset('storage/' . $this->logo_path) : asset('images/logo-default.png');
    }

    // Get favicon URL
    public function getFaviconUrlAttribute(): string
    {
        return $this->favicon_path ? asset('storage/' . $this->favicon_path) : asset('images/favicon-default.png');
    }

    // Get hero image URL
    public function getHeroGambarUrlAttribute(): ?string
    {
        return $this->hero_gambar_path ? asset('storage/' . $this->hero_gambar_path) : null;
    }
}
