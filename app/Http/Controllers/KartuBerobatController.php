<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\KartuBerobat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KartuBerobatController extends Controller
{
    public function index()
    {
        $kartuBerobats = KartuBerobat::with('pasien')
            ->latest()
            ->get();

        return view('kartu_berobat.index', compact('kartuBerobats'));
    }

    public function create()
    {
        $pasiens = Pasien::doesntHave('kartuBerobat')
            ->orderBy('nama')
            ->get();

        return view('kartu_berobat.create', compact('pasiens'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pasien_id' => 'required|exists:pasien,id|unique:kartu_berobat,pasien_id',
            'no_rm' => 'required|unique:kartu_berobat,no_rm|max:30',
            'golongan_darah' => 'required|in:A,B,AB,O',
            'foto_pasien' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('foto_pasien');

        if ($request->hasFile('foto_pasien')) {
            $data['foto_pasien'] = $request->file('foto_pasien')
                ->store('foto_pasien', 'public');
        }

        KartuBerobat::create($data);

        return redirect()
            ->route('kartu-berobat.index')
            ->with('success', 'Kartu berobat berhasil ditambahkan.');
    }

    public function edit(KartuBerobat $kartuBerobat)
    {
        return view('kartu_berobat.edit', compact('kartuBerobat'));
    }

    public function update(Request $request, KartuBerobat $kartuBerobat)
    {
        $request->validate([
            'no_rm' => 'required|max:30|unique:kartu_berobat,no_rm,' . $kartuBerobat->id,
            'golongan_darah' => 'required|in:A,B,AB,O',
            'foto_pasien' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('foto_pasien');

        if ($request->hasFile('foto_pasien')) {
            if ($kartuBerobat->foto_pasien) {
                Storage::disk('public')->delete($kartuBerobat->foto_pasien);
            }

            $data['foto_pasien'] = $request->file('foto_pasien')
                ->store('foto_pasien', 'public');
        }

        $kartuBerobat->update($data);

        return redirect()
            ->route('kartu-berobat.index')
            ->with('success', 'Kartu berobat berhasil diperbarui.');
    }

    public function destroy(KartuBerobat $kartuBerobat)
    {
        if ($kartuBerobat->foto_pasien) {
            Storage::disk('public')->delete($kartuBerobat->foto_pasien);
        }

        $kartuBerobat->delete();

        return redirect()
            ->route('kartu-berobat.index')
            ->with('success', 'Kartu berobat berhasil dihapus.');
    }
}