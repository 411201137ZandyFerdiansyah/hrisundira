<?php

namespace App\Http\Controllers;

use App\Models\PengaturanAbsensi;
use Illuminate\Http\Request;

class PengaturanAbsensiController extends Controller
{
    public function index()
    {
        $settingsByGroup = PengaturanAbsensi::all()->groupBy('group');
        
        return view('pengaturan-absensi.index', compact('settingsByGroup'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'settings' => 'required|array',
            'settings.*' => 'required|string',
        ]);

        foreach ($request->settings as $key => $value) {
            $setting = PengaturanAbsensi::where('key', $key)->first();
            if ($setting) {
                $setting->value = $value;
                $setting->save();
            }
        }

        return redirect()->route('pengaturan-absensi.index')
            ->with('success', 'Pengaturan absensi berhasil diperbarui.');
    }
}

