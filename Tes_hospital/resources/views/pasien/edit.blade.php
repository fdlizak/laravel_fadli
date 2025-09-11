@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Pasien</h3>
    <a href="{{ route('pasien.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    <form action="{{ route('pasien.update', $pasien->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $pasien->nama) }}" required>
            @error('nama')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <input type="text" name="alamat" id="alamat" class="form-control @error('alamat') is-invalid @enderror" value="{{ old('alamat', $pasien->alamat) }}" required>
            @error('alamat')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label for="no_telpon" class="form-label">No Telpon</label>
            <input type="text" name="no_telpon" id="no_telpon" class="form-control @error('no_telpon') is-invalid @enderror" value="{{ old('no_telpon', $pasien->no_telpon) }}" required>
            @error('no_telpon')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label for="rumah_sakit_id" class="form-label">Rumah Sakit</label>
            <select name="rumah_sakit_id" id="rumah_sakit_id" class="form-control @error('rumah_sakit_id') is-invalid @enderror" required>
                <option value="">-- Pilih Rumah Sakit --</option>
                @foreach($rumahsakit as $rs)
                    <option value="{{ $rs->id }}" {{ (old('rumah_sakit_id', $pasien->rumah_sakit_id) == $rs->id) ? 'selected' : '' }}>{{ $rs->nama }}</option>
                @endforeach
            </select>
            @error('rumah_sakit_id')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
