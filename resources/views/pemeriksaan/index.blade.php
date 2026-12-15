@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Data Pemeriksaan</h3>
    <a href="{{ route('pemeriksaan.create') }}" class="btn btn-primary">
        + Tambah Pemeriksaan
    </a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Pasien</th>
            <th>No. RM</th>
            <th>Dokter</th>
            <th>Tanggal Periksa</th>
            <th>Keluhan</th>
            <th>Diagnosa</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($pemeriksaans as $pemeriksaan)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $pemeriksaan->pasien->nama }}</td>
            <td>{{ $pemeriksaan->pasien->kartuBerobat->no_rm ?? '-' }}</td>
            <td>{{ $pemeriksaan->dokter->nama_dokter }}</td>
            <td>{{ $pemeriksaan->tanggal_periksa }}</td>
            <td>{{ $pemeriksaan->keluhan }}</td>
            <td>{{ $pemeriksaan->diagnosa }}</td>
            <td>
                <a href="{{ route('pemeriksaan.edit', $pemeriksaan->id) }}"
                   class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('pemeriksaan.destroy', $pemeriksaan->id) }}"
                      method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Hapus pemeriksaan ini?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="text-center">
                Belum ada data pemeriksaan.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection