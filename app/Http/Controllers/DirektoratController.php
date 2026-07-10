<?php

namespace App\Http\Controllers;

use App\Models\Direktorat;
use App\Models\User;
use Illuminate\Http\Request;

class DirektoratController extends Controller
{
    public function index()
    {
        $direktorat = Direktorat::with(['direktur', 'departemen'])->latest()->get();
        return view('direktorat.index', compact('direktorat'));
    }

    public function create()
    {
        $users = User::where('is_active', true)->orderBy('name')->get();
        return view('direktorat.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:direktorat|max:10',
            'nama_direktorat' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'direktur_id' => 'nullable|exists:users,id',
        ]);

        Direktorat::create($request->all());

        return redirect()->route('master.direktorat')->with('success', 'Direktorat berhasil ditambahkan.');
    }

    public function edit(Direktorat $direktorat)
    {
        $users = User::where('is_active', true)->orderBy('name')->get();
        return view('direktorat.edit', compact('direktorat', 'users'));
    }

    public function update(Request $request, Direktorat $direktorat)
    {
        $request->validate([
            'kode' => 'required|max:10|unique:direktorat,kode,' . $direktorat->id,
            'nama_direktorat' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'direktur_id' => 'nullable|exists:users,id',
        ]);

        $direktorat->update($request->all());

        return redirect()->route('master.direktorat')->with('success', 'Direktorat berhasil diperbarui.');
    }

    public function destroy(Direktorat $direktorat)
    {
        if ($direktorat->departemen()->count() > 0) {
            return back()->with('error', 'Direktorat tidak dapat dihapus karena memiliki departemen.');
        }

        $direktorat->delete();
        return redirect()->route('master.direktorat')->with('success', 'Direktorat berhasil dihapus.');
    }

    public function toggleActive(Direktorat $direktorat)
    {
        $direktorat->update(['is_active' => !$direktorat->is_active]);
        $status = $direktorat->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Direktorat berhasil {$status}.");
    }
}
