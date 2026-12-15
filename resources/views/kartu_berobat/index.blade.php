@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Data Kartu Berobat</h3>
    <a href="{{ route('kartu-berobat.create') }}" class="btn btn-primary">
        + Tambah Kartu
    </a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>No. RM</th>
            <th>Nama Pasien</th>
            <th>Golongan Darah</th>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($kartuBerobats as $kartu)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $kartu->no_rm }}</td>
            <td>{{ $kartu->pasien->nama }}</td>
            <td>{{ $kartu->golongan_darah }}</td>
            <td>
                @if ($kartu->foto_pasien)
                    <img src="{{ asset('storage/' . $kartu->foto_pasien) }}"
                         width="60">
                @else
                    -
                @endif
            </td>
            <td>
                <a href="{{ route('kartu-berobat.edit', $kartu->id) }}"
                   class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('kartu-berobat.destroy', $kartu->id) }}"
                      method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Hapus kartu ini?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Belum ada data kartu.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection