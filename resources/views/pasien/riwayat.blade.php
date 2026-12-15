@extends('layouts.app')

@section('title', 'Riwayat Pasien')

@section('content')

<div class="card shadow-sm mb-4">

    <div class="card-header bg-primary text-white">
        Detail Pasien
    </div>

    <div class="card-body">

        <p><strong>NIK:</strong> {{ $pasien->nik }}</p>

        <p><strong>Nama:</strong> {{ $pasien->nama }}</p>

        <p><strong>Tanggal Lahir:</strong> {{ $pasien->tanggal_lahir }}</p>

        <p><strong>No HP:</strong> {{ $pasien->no_hp }}</p>

        <p>
            <strong>Nomor Rekam Medis:</strong>
            {{ $pasien->kartuBerobat->no_rm ?? 'Belum memiliki kartu' }}
        </p>

    </div>

</div>

<div class="card shadow-sm">

    <div class="card-header bg-white fw-bold">
        Riwayat Pemeriksaan
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered">

                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Dokter</th>
                        <th>Spesialisasi</th>
                        <th>Keluhan</th>
                        <th>Diagnosa</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($pasien->dokters as $dokter)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $dokter->pivot->tanggal_periksa }}</td>

                            <td>{{ $dokter->nama_dokter }}</td>

                            <td>{{ $dokter->spesialisasi }}</td>

                            <td>{{ $dokter->pivot->keluhan }}</td>

                            <td>{{ $dokter->pivot->diagnosa }}</td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada riwayat pemeriksaan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <a href="{{ route('pasien.index') }}"
            class="btn btn-secondary">
            Kembali
        </a>

    </div>

</div>

@endsection