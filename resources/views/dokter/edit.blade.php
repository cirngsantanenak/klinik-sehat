@extends('layouts.app')

@section('content')
<h3>Edit Dokter</h3>

<form action="{{ route('dokter.update', $dokter->id) }}"
      method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Kode Dokter</label>
        <input type="text" name="kode_dokter" class="form-control"
               value="{{ old('kode_dokter', $dokter->kode_dokter) }}"
               required>
    </div>

    <div class="mb-3">
        <label>Nama Dokter</label>
        <input type="text" name="nama_dokter" class="form-control"
               value="{{ old('nama_dokter', $dokter->nama_dokter) }}"
               required>
    </div>

    <div class="mb-3">
        <label>Spesialisasi</label>
        <select name="spesialisasi" class="form-select" required>
            @foreach (['Poli Umum', 'Gigi', 'Anak'] as $spesialisasi)
                <option value="{{ $spesialisasi }}"
                    {{ old('spesialisasi', $dokter->spesialisasi) == $spesialisasi ? 'selected' : '' }}>
                    {{ $spesialisasi }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Foto Dokter</label>
        <input type="file" name="foto_dokter" class="form-control">

        @if ($dokter->foto_dokter)
            <img src="{{ asset('storage/' . $dokter->foto_dokter) }}"
                 width="80" class="mt-2">
        @endif
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('dokter.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</form>
@endsection