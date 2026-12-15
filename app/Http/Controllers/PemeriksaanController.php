<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Pemeriksaan;
use Illuminate\Http\Request;

class PemeriksaanController extends Controller
{
    public function index()
    {
        $pemeriksaans = Pemeriksaan::with([
            'pasien.kartuBerobat',
            'dokter'
        ])->latest()->get();

        return view(
            'pemeriksaan.index',
            compact('pemeriksaans')
        );
    }

    public function create()
    {
        $pasiens = Pasien::orderBy('nama')->get();
        $dokters = Dokter::orderBy('nama_dokter')->get();

        return view(
            'pemeriksaan.create',
            compact('pasiens', 'dokters')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'pasien_id' => 'required|exists:pasien,id',
            'dokter_id' => 'required|exists:dokter,id',
            'tanggal_periksa' => 'required|date',
            'keluhan' => 'required',
            'diagnosa' => 'required',
        ]);

        Pemeriksaan::create($request->all());

        return redirect()
            ->route('pemeriksaan.index')
            ->with('success', 'Data pemeriksaan berhasil ditambahkan.');
    }

    public function edit(Pemeriksaan $pemeriksaan)
    {
        $pasiens = Pasien::orderBy('nama')->get();
        $dokters = Dokter::orderBy('nama_dokter')->get();

        return view(
            'pemeriksaan.edit',
            compact('pemeriksaan', 'pasiens', 'dokters')
        );
    }

    public function update(Request $request, Pemeriksaan $pemeriksaan)
    {
        $request->validate([
            'pasien_id' => 'required|exists:pasien,id',
            'dokter_id' => 'required|exists:dokter,id',
            'tanggal_periksa' => 'required|date',
            'keluhan' => 'required',
            'diagnosa' => 'required',
        ]);

        $pemeriksaan->update($request->all());

        return redirect()
            ->route('pemeriksaan.index')
            ->with('success', 'Data pemeriksaan berhasil diperbarui.');
    }

    public function destroy(Pemeriksaan $pemeriksaan)
    {
        $pemeriksaan->delete();

        return redirect()
            ->route('pemeriksaan.index')
            ->with('success', 'Data pemeriksaan berhasil dihapus.');
    }
}