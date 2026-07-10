<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_page_settings', function (Blueprint $table) {
            $table->id();
            // Logo
            $table->string('logo_path')->nullable();
            $table->string('favicon_path')->nullable();
            
            // Informasi Dasar
            $table->string('nama_institusi')->default('Universitas Dian Nusantara');
            $table->string('nama_sistem')->default('HRIS');
            $table->string('singkatan_sistem')->default('HRIS');
            
            // Hero Section
            $table->string('hero_judul')->default('Sistem Informasi Kepegawaian Terpadu');
            $table->text('hero_subjudul')->nullable();
            $table->string('hero_gambar_path')->nullable();
            $table->string('hero_tombol_teks')->default('Masuk Sistem');
            
            // Informasi Kontak
            $table->string('alamat')->nullable();
            $table->string('telepon')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            
            // Sosial Media
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('linkedin_url')->nullable();
            
            // Footer
            $table->text('footer_teks')->nullable();
            $table->string('tahun_copyright')->nullable();
            
            // Warna Tema
            $table->string('primary_color')->default('#1e3a8a');
            $table->string('secondary_color')->default('#dc2626');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_page_settings');
    }
};
