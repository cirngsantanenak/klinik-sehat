@extends('layouts.app')

@section('content')
<h3>Tambah Kartu Berobat</h3>

<form action="{{ route('kartu-berobat.store') }}"
      method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Pasien</label>
        <select name="pasien_id" class="form-select" required>
            <option value="">Pilih Pasien</option>
            @foreach ($pasiens as $pasien)
                <option value="{{ $pasien->id }}"
                    {{ old('pasien_id') == $pasien->id ? 'selected' : '' }}>
                    {{ $pasien->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Nomor Rekam Medis</label>
        <input type="text" name="no_rm" class="form-control"
               value="{{ old('no_rm') }}" required>
    </div>

    <div class="mb-3">
        <label>Golongan Darah</label>
        <select name="golongan_darah" class="form-select" required>
            <option value="">Pilih Golongan Darah</option>
            @foreach (['A', 'B', 'AB', 'O'] as $golongan)
                <option value="{{ $golongan }}"
                    {{ old('golongan_darah') == $golongan ? 'selected' : '' }}>
                    {{ $golongan }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Foto Pasien</label>
        <input type="file" name="foto_pasien" class="form-control">
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('kartu-berobat.index') }}"
       class="btn btn-secondary">Kembali</a>
</form>
@endsection