@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Rumah Sakit</h3>

    <form action="{{ route('rumah-sakit.store') }}" method="POST">
        @csrf
        <input type="text" name="nama" placeholder="Nama Rumah Sakit" class="form-control mb-2" required>
        <input type="text" name="alamat" placeholder="Alamat" class="form-control mb-2" required>
        <input type="email" name="email" placeholder="Email" class="form-control mb-2" required>
        <input type="text" name="telepon" placeholder="Telepon" class="form-control mb-2" required>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('rumah-sakit.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
