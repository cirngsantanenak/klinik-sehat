<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index()
    {
        $pasiens = Pasien::with('kartuBerobat')
            ->withCount('pemeriksaans')
            ->latest()
            ->get();

        return view('pasien.index', compact('pasiens'));
    }

    public function create()
    {
        return view('pasien.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:pasien,nik|max:20',
            'nama' => 'required|max:255',
            'tanggal_lahir' => 'required|date',
            'no_hp' => 'required|max:20',
        ]);

        Pasien::create($request->all());

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    public function edit(Pasien $pasien)
    {
        return view('pasien.edit', compact('pasien'));
    }

    public function update(Request $request, Pasien $pasien)
    {
        $request->validate([
            'nik' => 'required|max:20|unique:pasien,nik,' . $pasien->id,
            'nama' => 'required|max:255',
            'tanggal_lahir' => 'required|date',
            'no_hp' => 'required|max:20',
        ]);

        $pasien->update($request->all());

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Pasien $pasien)
    {
        $pasien->delete();

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data pasien berhasil dihapus.');
    }

    public function riwayat(Pasien $pasien)
    {
        $pasien->load([
            'kartuBerobat',
            'dokters'
        ]);

        return view('pasien.riwayat', compact('pasien'));
    }
}