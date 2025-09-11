@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Data Rumah Sakit</h3>
    <a href="{{ route('rumah-sakit.create') }}" class="btn btn-success mb-3">Tambah Rumah Sakit</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $rs)
            <tr id="row-{{ $rs->id }}">
                <td>{{ $rs->nama }}</td>
                <td>{{ $rs->alamat }}</td>
                <td>{{ $rs->email }}</td>
                <td>{{ $rs->telepon }}</td>
                <td>
                    <a href="{{ route('rumah-sakit.edit', $rs->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $rs->id }}">Hapus</button>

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
$(document).on('click', '.delete-btn', function(){
    if(!confirm('Yakin ingin dihapus?')) return;

    var id = $(this).data('id');
    var token = $('meta[name="csrf-token"]').attr('content');

    console.log('ID:', id, 'Token:', token);

    $.ajax({
        url: '/rumah-sakit/' + id,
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

</script>
@endsection