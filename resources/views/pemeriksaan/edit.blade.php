@extends('layouts.app')

@section('content')
<h3>Edit Pemeriksaan</h3>

<form action="{{ route('pemeriksaan.update', $pemeriksaan->id) }}"
      method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Pasien</label>
        <select name="pasien_id" class="form-select" required>
            @foreach ($pasiens as $pasien)
                <option value="{{ $pasien->id }}"
                    {{ old('pasien_id', $pemeriksaan->pasien_id) == $pasien->id ? 'selected' : '' }}>
                    {{ $pasien->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Dokter</label>
        <select name="dokter_id" class="form-select" required>
            @foreach ($dokters as $dokter)
                <option value="{{ $dokter->id }}"
                    {{ old('dokter_id', $pemeriksaan->dokter_id) == $dokter->id ? 'selected' : '' }}>
                    {{ $dokter->nama_dokter }} - {{ $dokter->spesialisasi }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Tanggal Pemeriksaan</label>
        <input type="date" name="tanggal_periksa"
               class="form-control"
               value="{{ old('tanggal_periksa', $pemeriksaan->tanggal_periksa) }}"
               required>
    </div>

    <div class="mb-3">
        <label>Keluhan</label>
        <textarea name="keluhan" class="form-control"
                  rows="3" required>{{ old('keluhan', $pemeriksaan->keluhan) }}</textarea>
    </div>

    <div class="mb-3">
        <label>Diagnosa</label>
        <textarea name="diagnosa" class="form-control"
                  rows="3" required>{{ old('diagnosa', $pemeriksaan->diagnosa) }}</textarea>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('pemeriksaan.index') }}"
       class="btn btn-secondary">Kembali</a>
</form>
@endsection