@extends('layouts.app')

@section('title', 'Data Pasien')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <h3>Data Pasien</h3>

    <a href="{{ route('pasien.create') }}" class="btn btn-primary">
        + Tambah Pasien
    </a>

</div>

<div class="card shadow-sm">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Tanggal Lahir</th>
                        <th>No HP</th>
                        <th>No RM</th>
                        <th>Jumlah Pemeriksaan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($pasiens as $pasien)

                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $pasien->nik }}</td>
                            <td>{{ $pasien->nama }}</td>
                            <td>{{ $pasien->tanggal_lahir }}</td>
                            <td>{{ $pasien->no_hp }}</td>

                            <td>
                                {{ $pasien->kartuBerobat->no_rm ?? '-' }}
                            </td>

                            <td>{{ $pasien->pemeriksaans_count }}</td>

                            <td>
                                <a href="{{ route('pasien.riwayat', $pasien->id) }}"
                                    class="btn btn-info btn-sm">
                                    Riwayat
                                </a>

                                <a href="{{ route('pasien.edit', $pasien->id) }}"
                                    class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('pasien.destroy', $pasien->id) }}"
                                    method="POST" class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Hapus data pasien?')">
                                        Hapus
                                    </button>

                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada data pasien.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection