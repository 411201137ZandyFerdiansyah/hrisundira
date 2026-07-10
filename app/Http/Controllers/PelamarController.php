<?php

namespace App\Http\Controllers;

use App\Models\Pelamar;
use App\Models\Rekrutmen;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PelamarController extends Controller
{
    /* ─── Public: Show apply form ─── */
    public function apply(Rekrutmen $rekrutmen)
    {
        if ($rekrutmen->status !== 'aktif') {
            return redirect()->route('landing')->with('error', 'Lowongan ini sudah ditutup.');
        }

        $user = Auth::user();
        $sudahMelamar = false;
        if ($user && $user->isPelamar()) {
            $sudahMelamar = Pelamar::where('user_id', $user->id)
                ->where('rekrutmen_id', $rekrutmen->id)->exists();
        }

        return view('pelamar.apply', compact('rekrutmen', 'user', 'sudahMelamar'));
    }

    /* ─── Public: Submit application (register + apply) ─── */
    public function submitApply(Request $request, Rekrutmen $rekrutmen)
    {
        $isLoggedInPelamar = Auth::check() && Auth::user()->isPelamar();

        // Cek lebih awal: jika email sudah terdaftar sebagai pelamar tapi belum login, arahkan login
        if (!$isLoggedInPelamar && $request->filled('email')) {
            $existingPelamarUser = User::where('email', $request->email)->where('role', 'pelamar')->first();
            if ($existingPelamarUser) {
                return back()->withInput()->withErrors([
                    'email' => 'Email ini sudah terdaftar. Silakan login terlebih dahulu untuk mengirim lamaran.',
                ]);
            }
        }

        $request->validate([
            'nama_lengkap'       => 'required|string|max:100',
            'email'              => 'required|email|max:100',
            'no_telepon'         => 'required|string|max:15',
            'pendidikan_terakhir'=> 'required|string',
            'universitas'        => 'required|string|max:100',
            'pengalaman_tahun'   => 'required|integer|min:0',
            'cover_letter'       => 'required|string|min:50',
            'cv_path'            => 'required|file|mimes:pdf,doc,docx|max:5120',
            'ktp_path'           => 'required|file|mimes:pdf,jpg,jpeg,png|max:3072',
            'ijazah_path'        => 'required|file|mimes:pdf,jpg,jpeg,png|max:3072',
            'transkrip_path'     => 'required|file|mimes:pdf,jpg,jpeg,png|max:3072',
            'password'           => $isLoggedInPelamar ? ['nullable'] : ['required', 'confirmed', Password::min(8)],
        ]);

        // Check duplicate application by email for this lowongan
        if (Pelamar::where('email', $request->email)->where('rekrutmen_id', $rekrutmen->id)->exists()) {
            return back()->withInput()->withErrors(['email' => 'Email ini sudah digunakan untuk melamar posisi ini.']);
        }

        // Create or reuse user account
        $user = User::where('email', $request->email)->where('role', 'pelamar')->first();
        if (!$user) {
            if (User::where('email', $request->email)->exists()) {
                return back()->withInput()->withErrors(['email' => 'Email sudah terdaftar dengan akun lain. Gunakan email yang berbeda.']);
            }
            $user = User::create([
                'name'      => $request->nama_lengkap,
                'email'     => $request->email,
                'password'  => Hash::make($request->password),
                'role'      => 'pelamar',
                'is_active' => true,
            ]);
        }

        // Upload documents
        $data = [
            'rekrutmen_id'        => $rekrutmen->id,
            'user_id'             => $user->id,
            'nama_lengkap'        => $request->nama_lengkap,
            'email'               => $request->email,
            'no_telepon'          => $request->no_telepon,
            'pendidikan_terakhir' => $request->pendidikan_terakhir,
            'universitas'         => $request->universitas,
            'pengalaman_tahun'    => $request->pengalaman_tahun,
            'cover_letter'        => $request->cover_letter,
            'status'              => 'applied',
        ];

        foreach (['cv_path', 'ktp_path', 'ijazah_path', 'transkrip_path'] as $file) {
            if ($request->hasFile($file)) {
                $data[$file] = $request->file($file)->store('pelamar/' . str_replace('_path', '', $file), 'public');
            }
        }

        Pelamar::create($data);

        // Auto-login
        Auth::login($user);

        return redirect()->route('pelamar.dashboard')
            ->with('success', 'Lamaran berhasil dikirim! Selamat datang, ' . $user->name . '. Pantau status lamaran Anda di sini.');
    }

    /* ─── Pelamar: Dashboard ─── */
    public function dashboard()
    {
        $user = Auth::user();
        $lamaran = Pelamar::where('user_id', $user->id)
            ->with(['rekrutmen.departemen', 'rekrutmen.jabatan'])
            ->latest()
            ->get();

        $stats = [
            'total'     => $lamaran->count(),
            'applied'   => $lamaran->where('status', 'applied')->count(),
            'proses'    => $lamaran->whereIn('status', ['screening', 'test_invitation', 'test', 'interview', 'offering'])->count(),
            'hired'     => $lamaran->where('status', 'hired')->count(),
            'rejected'  => $lamaran->where('status', 'rejected')->count(),
        ];

        return view('pelamar.dashboard', compact('lamaran', 'stats', 'user'));
    }

    /* ─── Pelamar: Detail lamaran ─── */
    public function detail(Pelamar $pelamar)
    {
        if ($pelamar->user_id !== Auth::id()) {
            abort(403);
        }
        $pelamar->load(['rekrutmen.departemen', 'rekrutmen.jabatan']);
        return view('pelamar.detail', compact('pelamar'));
    }

    /* ─── Show pelamar login form ─── */
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->isPelamar()) {
            return redirect()->route('pelamar.dashboard');
        }
        return view('pelamar.login');
    }

    /* ─── Process pelamar login ─── */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->where('role', 'pelamar')->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
        }

        if (!$user->is_active) {
            return back()->withErrors(['email' => 'Akun Anda tidak aktif.']);
        }

        Auth::login($user, $request->remember);
        return redirect()->route('pelamar.dashboard');
    }

    /* ─── Pelamar: Konfirmasi kehadiran wawancara ─── */
    public function konfirmasiWawancara(Request $request, Pelamar $pelamar)
    {
        if ($pelamar->user_id !== Auth::id()) abort(403);
        if ($pelamar->status !== 'interview') {
            return back()->with('error', 'Konfirmasi hanya dapat dilakukan pada tahap Wawancara.');
        }
        $request->validate(['konfirmasi' => 'required|in:accepted,declined']);
        $pelamar->update(['interview_confirmation' => $request->konfirmasi]);
        $msg = $request->konfirmasi === 'accepted'
            ? 'Konfirmasi kehadiran wawancara telah diterima.'
            : 'Konfirmasi telah disimpan. Tim HRD akan menghubungi Anda.';
        return back()->with('success', $msg);
    }

    /* ─── Pelamar: Upload offering letter yang sudah ditandatangani ─── */
    public function uploadOffering(Request $request, Pelamar $pelamar)
    {
        if ($pelamar->user_id !== Auth::id()) abort(403);
        if ($pelamar->status !== 'offering') {
            return back()->with('error', 'Upload hanya dapat dilakukan pada tahap Offering Letter.');
        }
        $request->validate([
            'file_offering_letter' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);
        if ($pelamar->file_offering_letter) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($pelamar->file_offering_letter);
        }
        $pelamar->update([
            'file_offering_letter' => $request->file('file_offering_letter')->store('rekrutmen/offering', 'public'),
            'offering_status'      => 'signed',
        ]);
        return back()->with('success', 'Offering letter berhasil diupload. Tim HRD akan memverifikasi.');
    }

    /* ─── Pelamar: Konfirmasi kehadiran test ─── */
    public function konfirmasiTest(Request $request, Pelamar $pelamar)
    {
        if ($pelamar->user_id !== Auth::id()) {
            abort(403);
        }

        if ($pelamar->status !== 'test_invitation') {
            return back()->with('error', 'Konfirmasi hanya dapat dilakukan pada tahap Undangan Test.');
        }

        $request->validate([
            'konfirmasi' => 'required|in:accepted,declined',
        ]);

        $pelamar->update(['test_confirmation' => $request->konfirmasi]);

        $msg = $request->konfirmasi === 'accepted'
            ? 'Terima kasih! Konfirmasi kehadiran test Anda telah diterima.'
            : 'Konfirmasi telah disimpan. Tim HRD akan menghubungi Anda.';

        return back()->with('success', $msg);
    }

    /* ─── Pelamar: Kirim jawaban soal undangan test ─── */
    public function kirimJawabanSoal(Request $request, Pelamar $pelamar)
    {
        if ($pelamar->user_id !== Auth::id()) abort(403);
        if ($pelamar->status !== 'test_invitation') {
            return back()->with('error', 'Hanya dapat dilakukan pada tahap Undangan Test.');
        }
        $request->validate([
            'jawaban'     => 'nullable|array',
            'jawaban.*'   => 'nullable|string|max:2000',
            'file_soal'   => 'nullable|array',
            'file_soal.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,zip|max:10240',
        ]);

        $links = json_decode($pelamar->link_gsuite_test, true) ?? [];
        $existing = is_array(json_decode($pelamar->jawaban_soal ?? '', true))
            ? json_decode($pelamar->jawaban_soal, true) : [];

        foreach ($links as $i => $lnk) {
            $entry = $existing[$i] ?? [];
            if ($request->filled("jawaban.$i")) {
                $entry['jawaban'] = $request->input("jawaban.$i");
            }
            if ($request->hasFile("file_soal.$i")) {
                if (!empty($entry['file'])) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($entry['file']);
                }
                $entry['file'] = $request->file("file_soal.$i")->store('rekrutmen/jawaban', 'public');
            }
            $existing[$i] = $entry;
        }

        $pelamar->update([
            'jawaban_soal'      => json_encode($existing),
            'test_confirmation' => 'accepted',
        ]);
        return back()->with('success', 'Jawaban berhasil dikirim. Tim HRD akan segera meninjau.');
    }

    /* ─── Pelamar logout ─── */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('landing');
    }
}
