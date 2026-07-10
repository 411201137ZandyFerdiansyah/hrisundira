<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pelamar', function (Blueprint $table) {
            // Konfirmasi kehadiran test oleh pelamar
            $table->enum('test_confirmation', ['pending', 'accepted', 'declined'])
                  ->default('pending')
                  ->after('tanggal_test');

            // Hasil test — diisi oleh HR/Admin saat status = test
            $table->string('link_gsuite_test')->nullable()->after('test_confirmation');
            $table->string('file_english_test')->nullable()->after('link_gsuite_test');
            $table->string('file_kepribadian_test')->nullable()->after('file_english_test');
            $table->string('link_hasil_lainnya')->nullable()->after('file_kepribadian_test');
        });
    }

    public function down(): void
    {
        Schema::table('pelamar', function (Blueprint $table) {
            $table->dropColumn([
                'test_confirmation',
                'link_gsuite_test',
                'file_english_test',
                'file_kepribadian_test',
                'link_hasil_lainnya',
            ]);
        });
    }
};
