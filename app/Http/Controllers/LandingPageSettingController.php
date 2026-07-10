<?php

namespace App\Http\Controllers;

use App\Models\LandingPageSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LandingPageSettingController extends Controller
{
    public function index()
    {
        $settings = LandingPageSetting::getSettings();
        return view('master.landing-settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = LandingPageSetting::getSettings();

        $validated = $request->validate([
            'nama_institusi' => 'required|string|max:255',
            'nama_sistem' => 'required|string|max:255',
            'singkatan_sistem' => 'required|string|max:50',
            'hero_judul' => 'required|string|max:255',
            'hero_subjudul' => 'nullable|string|max:500',
            'hero_tombol_teks' => 'required|string|max:50',
            'alamat' => 'nullable|string|max:500',
            'telepon' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'facebook_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'footer_teks' => 'nullable|string|max:1000',
            'tahun_copyright' => 'nullable|string|max:20',
            'primary_color' => 'required|string|max:20',
            'secondary_color' => 'required|string|max:20',
            'logo' => 'nullable|image|mimes:jpeg,jpg,png,svg|max:2048',
            'favicon' => 'nullable|image|mimes:png,ico|max:1024',
            'hero_gambar' => 'nullable|image|mimes:jpeg,jpg,png|max:5120',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($settings->logo_path) {
                Storage::disk('public')->delete($settings->logo_path);
            }
            $validated['logo_path'] = $request->file('logo')->store('landing/logo', 'public');
        }

        // Handle favicon upload
        if ($request->hasFile('favicon')) {
            if ($settings->favicon_path) {
                Storage::disk('public')->delete($settings->favicon_path);
            }
            $validated['favicon_path'] = $request->file('favicon')->store('landing/favicon', 'public');
        }

        // Handle hero image upload
        if ($request->hasFile('hero_gambar')) {
            if ($settings->hero_gambar_path) {
                Storage::disk('public')->delete($settings->hero_gambar_path);
            }
            $validated['hero_gambar_path'] = $request->file('hero_gambar')->store('landing/hero', 'public');
        }

        // Remove file inputs from validated data
        unset($validated['logo'], $validated['favicon'], $validated['hero_gambar']);

        $settings->update($validated);

        return redirect()->route('landing-settings.index')
            ->with('success', 'Pengaturan landing page berhasil diperbarui!');
    }

    public function destroyLogo()
    {
        $settings = LandingPageSetting::getSettings();
        
        if ($settings->logo_path) {
            Storage::disk('public')->delete($settings->logo_path);
            $settings->update(['logo_path' => null]);
        }

        return redirect()->route('landing-settings.index')
            ->with('success', 'Logo berhasil dihapus!');
    }

    public function destroyFavicon()
    {
        $settings = LandingPageSetting::getSettings();
        
        if ($settings->favicon_path) {
            Storage::disk('public')->delete($settings->favicon_path);
            $settings->update(['favicon_path' => null]);
        }

        return redirect()->route('landing-settings.index')
            ->with('success', 'Favicon berhasil dihapus!');
    }

    public function destroyHeroImage()
    {
        $settings = LandingPageSetting::getSettings();
        
        if ($settings->hero_gambar_path) {
            Storage::disk('public')->delete($settings->hero_gambar_path);
            $settings->update(['hero_gambar_path' => null]);
        }

        return redirect()->route('landing-settings.index')
            ->with('success', 'Gambar hero berhasil dihapus!');
    }
}
