@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Data Pasien</h3>
    <a href="{{ route('pasien.create') }}" class="btn btn-success mb-3">Tambah Pasien</a>

    <!-- Filter Rumah Sakit -->
    <div class="mb-3">
        <label for="filter-rs">Filter Rumah Sakit:</label>
        <select id="filter-rs" class="form-control" style="width: 250px;">
            <option value="">-- Semua Rumah Sakit --</option>
            @foreach($rumahsakit as $rs)
                <option value="{{ $rs->id }}" {{ $rumahSakitId == $rs->id ? 'selected' : '' }}>{{ $rs->nama }}</option>
            @endforeach
        </select>
    </div>

    <table class="table table-bordered" id="pasien-table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Alamat</th>
                <th>No Telpon</th>
                <th>Rumah Sakit</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $pasien)
            <tr id="row-{{ $pasien->id }}">
                <td>{{ $pasien->nama }}</td>
                <td>{{ $pasien->alamat }}</td>
                <td>{{ $pasien->no_telpon }}</td>
                <td>{{ $pasien->rumahSakit->nama }}</td>
                <td>
                    <a href="{{ route('pasien.edit', $pasien->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $pasien->id }}">Hapus</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){

    // AJAX Delete
    $(document).on('click', '.delete-btn', function(){
        if(!confirm('Yakin ingin dihapus?')) return;

        var id = $(this).data('id');
        var token = $('meta[name="csrf-token"]').attr('content');

        $.ajax({
            url: '/pasien/' + id,
            type: 'DELETE',
            data: {_token: token},
            success: function(response){
                if(response.success){
                    $('#row-' + id).remove();
                    alert('Data berhasil dihapus!');
                } else {
                    alert('Gagal menghapus!');
                }
            },
            error: function(xhr){
                alert('Terjadi error: ' + xhr.responseText);
            }
        });
    });

    // Filter Rumah Sakit
    $('#filter-rs').change(function(){
        var rsId = $(this).val();
        window.location.href = '{{ route("pasien.index") }}' + (rsId ? '?rumah_sakit_id=' + rsId : '');
    });

});
</script>
@endsection
