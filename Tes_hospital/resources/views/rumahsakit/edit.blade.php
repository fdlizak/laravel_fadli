@extends('layouts.app') @section('content')
<div class="container">
    <h3>Edit Rumah Sakit</h3>

    <form action="{{ route('rumah-sakit.update', $rumahsakit->id) }}" method="POST">
        @csrf @method('PUT')

        <input
            type="text"
            name="nama"
            value="{{ old('nama', $rumahsakit->nama) }}"
            required="required">
        <input
            type="text"
            name="alamat"
            value="{{ old('alamat', $rumahsakit->alamat) }}"
            required="required">
        <input
            type="email"
            name="email"
            value="{{ old('email', $rumahsakit->email) }}"
            required="required">
        <input
            type="text"
            name="telepon"
            value="{{ old('telepon', $rumahsakit->telepon) }}"
            required="required">

        <button type="submit">Update</button>
    </form>

</div>
@endsection