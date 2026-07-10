<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['cuti', 'lembur', 'izin'] as $tabel) {
            DB::table($tabel)
                ->where('status', 'pending')
                ->where('current_approval_level', 0)
                ->chunkById(100, function ($rows) use ($tabel) {
                    foreach ($rows as $row) {
                        $karyawan = DB::table('karyawan')->where('id', $row->karyawan_id)->first();
                        $user = $karyawan ? DB::table('users')->where('id', $karyawan->user_id)->first() : null;
                        $level = 1;
                        if ($user && isset($user->role)) {
                            $level = \App\Models\User::ROLE_HIERARCHY[$user->role] ?? 1;
                        }
                        DB::table($tabel)->where('id', $row->id)->update([
                            'current_approval_level' => $level + 1,
                        ]);
                    }
                });
        }
    }

    public function down(): void
    {
        // Tidak perlu rollback
    }
};
