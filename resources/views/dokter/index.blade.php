@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Data Dokter</h3>
    <a href="{{ route('dokter.create') }}" class="btn btn-primary">
        + Tambah Dokter
    </a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Dokter</th>
            <th>Nama Dokter</th>
            <th>Spesialisasi</th>
            <th>Foto</th>
            <th>Jumlah Pemeriksaan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($dokters as $dokter)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $dokter->kode_dokter }}</td>
            <td>{{ $dokter->nama_dokter }}</td>
            <td>{{ $dokter->spesialisasi }}</td>
            <td>
                @if ($dokter->foto_dokter)
                    <img src="{{ asset('storage/' . $dokter->foto_dokter) }}"
                         width="60">
                @else
                    -
                @endif
            </td>
            <td>{{ $dokter->pemeriksaans_count }}</td>
            <td>
                <a href="{{ route('dokter.edit', $dokter->id) }}"
                   class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('dokter.destroy', $dokter->id) }}"
                      method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Hapus dokter ini?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">Belum ada data dokter.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection