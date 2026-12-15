@extends('layouts.app')

@section('content')
<h3>Edit Kartu Berobat</h3>

<form action="{{ route('kartu-berobat.update', $kartuBerobat->id) }}"
      method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Pasien</label>
        <input type="text" class="form-control"
               value="{{ $kartuBerobat->pasien->nama }}" disabled>
    </div>

    <div class="mb-3">
        <label>Nomor Rekam Medis</label>
        <input type="text" name="no_rm" class="form-control"
               value="{{ old('no_rm', $kartuBerobat->no_rm) }}" required>
    </div>

    <div class="mb-3">
        <label>Golongan Darah</label>
        <select name="golongan_darah" class="form-select" required>
            @foreach (['A', 'B', 'AB', 'O'] as $golongan)
                <option value="{{ $golongan }}"
                    {{ old('golongan_darah', $kartuBerobat->golongan_darah) == $golongan ? 'selected' : '' }}>
                    {{ $golongan }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Foto Pasien</label>
        <input type="file" name="foto_pasien" class="form-control">

        @if ($kartuBerobat->foto_pasien)
            <img src="{{ asset('storage/' . $kartuBerobat->foto_pasien) }}"
                 width="80" class="mt-2">
        @endif
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('kartu-berobat.index') }}"
       class="btn btn-secondary">Kembali</a>
</form>
@endsection