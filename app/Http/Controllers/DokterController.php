<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokterController extends Controller
{
    public function index()
    {
        $dokters = Dokter::withCount('pemeriksaans')
            ->latest()
            ->get();

        return view('dokter.index', compact('dokters'));
    }

    public function create()
    {
        return view('dokter.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_dokter' => 'required|unique:dokter,kode_dokter|max:20',
            'nama_dokter' => 'required|max:255',
            'spesialisasi' => 'required|in:Poli Umum,Gigi,Anak',
            'foto_dokter' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('foto_dokter');

        if ($request->hasFile('foto_dokter')) {
            $data['foto_dokter'] = $request->file('foto_dokter')
                ->store('foto_dokter', 'public');
        }

        Dokter::create($data);

        return redirect()
            ->route('dokter.index')
            ->with('success', 'Data dokter berhasil ditambahkan.');
    }

    public function edit(Dokter $dokter)
    {
        return view('dokter.edit', compact('dokter'));
    }

    public function update(Request $request, Dokter $dokter)
    {
        $request->validate([
            'kode_dokter' => 'required|max:20|unique:dokter,kode_dokter,' . $dokter->id,
            'nama_dokter' => 'required|max:255',
            'spesialisasi' => 'required|in:Poli Umum,Gigi,Anak',
            'foto_dokter' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('foto_dokter');

        if ($request->hasFile('foto_dokter')) {
            if ($dokter->foto_dokter) {
                Storage::disk('public')->delete($dokter->foto_dokter);
            }

            $data['foto_dokter'] = $request->file('foto_dokter')
                ->store('foto_dokter', 'public');
        }

        $dokter->update($data);

        return redirect()
            ->route('dokter.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Dokter $dokter)
    {
        if ($dokter->foto_dokter) {
            Storage::disk('public')->delete($dokter->foto_dokter);
        }

        $dokter->delete();

        return redirect()
            ->route('dokter.index')
            ->with('success', 'Data dokter berhasil dihapus.');
    }
}