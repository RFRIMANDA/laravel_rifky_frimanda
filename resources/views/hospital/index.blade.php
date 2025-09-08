@extends('layouts.app')

@section('content')
@include('layouts.headers.cards')

<div class="container mt-4">
    <h2>Data Rumah Sakit</h2>

      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="mb-3 d-flex justify-content-between">
        <a href="{{ route('hospital.create') }}" class="btn btn-primary">Tambah Rumah Sakit</a>
        <input type="text" id="search" placeholder="Cari Rumah Sakit..." class="form-control w-50" />
    </div>

    <div class="table-responsive">
    <table class="table table-bordered" id="hospitalTable">
        <thead class="thead-light">
            <tr>
                <th style="position: sticky; top: 0; background-color: #f8f9fa; z-index: 1;">No</th>
                <th style="position: sticky; top: 0; background-color: #f8f9fa; z-index: 1;">Nama Rumah Sakit</th>
                <th style="position: sticky; top: 0; background-color: #f8f9fa; z-index: 1;">Alamat</th>
                <th style="position: sticky; top: 0; background-color: #f8f9fa; z-index: 1;">Email</th>
                <th style="position: sticky; top: 0; background-color: #f8f9fa; z-index: 1;">Telepon</th>
                <th style="position: sticky; top: 0; background-color: #f8f9fa; z-index: 1;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($hospitals as $hospital)
            <tr id="row-{{ $hospital->id }}">
                <td>{{ $loop->iteration }}</td>
                <td>{{ $hospital->nama_rumah_sakit }}</td>
                <td>{{ $hospital->alamat }}</td>
                <td>{{ $hospital->email }}</td>
                <td>{{ $hospital->telepon }}</td>
                <td>
                    <a href="{{ route('hospital.edit', $hospital->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $hospital->id }}">Hapus</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>


    {{ $hospitals->links() }}
</div>
@endsection

@push('js')
<script>
$(document).ready(function(){

    // Setup CSRF token untuk semua AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Hapus data dengan AJAX (event delegation)
    $(document).on('click', '.delete-btn', function(){
        if(!confirm('Yakin ingin menghapus data ini?')) return;

        var id = $(this).data('id');

        $.ajax({
            url: '/hospital/' + id,
            type: 'DELETE',
            success: function(response){
                if(response.success){
                    $('#row-' + id).remove();
                    alert(response.message);
                }
            },
            error: function(xhr){
                alert('Terjadi kesalahan. Data tidak dapat dihapus.');
            }
        });
    });

    // Filter/search AJAX
    $('#search').on('keyup', function(){
        var search = $(this).val();

        $.ajax({
            url: '{{ route("hospital.index") }}',
            type: 'GET',
            data: { search: search },
           success: function(data){
            var rows = '';
            data.forEach(function(h, index){ // tambahkan index
                rows += '<tr id="row-'+h.id+'">'+
                    '<td>' + (index + 1) + '</td>'+ // nomor berurut
                    '<td>'+h.nama_rumah_sakit+'</td>'+
                    '<td>'+h.alamat+'</td>'+
                    '<td>'+h.email+'</td>'+
                    '<td>'+h.telepon+'</td>'+
                    '<td>'+
                    '<a href="/hospital/'+h.id+'/edit" class="btn btn-sm btn-warning">Edit</a> '+
                    '<button class="btn btn-sm btn-danger delete-btn" data-id="'+h.id+'">Hapus</button>'+
                    '</td></tr>';
            });
            $('#hospitalTable tbody').html(rows);
        },

            error: function(xhr){
                alert('Terjadi kesalahan saat mencari data.');
            }
        });
    });

});
</script>
@endpush
