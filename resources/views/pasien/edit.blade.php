@extends('layouts.app')

@section('title', 'Edit Pasien')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-white fw-bold">
        Edit Data Pasien
    </div>

    <div class="card-body">

        <form action="{{ route('pasien.update', $pasien->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">NIK</label>

                <input type="text" name="nik"
                    class="form-control"
                    value="{{ old('nik', $pasien->nik) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Pasien</label>

                <input type="text" name="nama"
                    class="form-control"
                    value="{{ old('nama', $pasien->nama) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Lahir</label>

                <input type="date" name="tanggal_lahir"
                    class="form-control"
                    value="{{ old('tanggal_lahir', $pasien->tanggal_lahir) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor HP</label>

                <input type="text" name="no_hp"
                    class="form-control"
                    value="{{ old('no_hp', $pasien->no_hp) }}">
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('pasien.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection