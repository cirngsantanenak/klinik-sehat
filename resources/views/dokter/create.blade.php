@extends('layouts.app')

@section('content')
<h3>Tambah Dokter</h3>

<form action="{{ route('dokter.store') }}"
      method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Kode Dokter</label>
        <input type="text" name="kode_dokter" class="form-control"
               value="{{ old('kode_dokter') }}" required>
    </div>

    <div class="mb-3">
        <label>Nama Dokter</label>
        <input type="text" name="nama_dokter" class="form-control"
               value="{{ old('nama_dokter') }}" required>
    </div>

    <div class="mb-3">
        <label>Spesialisasi</label>
        <select name="spesialisasi" class="form-select" required>
            <option value="">Pilih Spesialisasi</option>
            @foreach (['Poli Umum', 'Gigi', 'Anak'] as $spesialisasi)
                <option value="{{ $spesialisasi }}"
                    {{ old('spesialisasi') == $spesialisasi ? 'selected' : '' }}>
                    {{ $spesialisasi }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Foto Dokter</label>
        <input type="file" name="foto_dokter" class="form-control">
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('dokter.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</form>
@endsection