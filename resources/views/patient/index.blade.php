@extends('layouts.app')

@section('content')
@include('layouts.headers.cards')

<div class="container mt-4">
    <h2>Data Pasien</h2>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="mb-3 d-flex justify-content-between">
        <a href="{{ route('patient.create') }}" class="btn btn-primary">Tambah Pasien</a>

        <select id="hospitalFilter" class="form-control w-50">
            <option value="">-- Filter Berdasarkan Rumah Sakit --</option>
            @foreach($hospitals as $hospital)
                <option value="{{ $hospital->id }}">{{ $hospital->nama_rumah_sakit }}</option>
            @endforeach
        </select>
    </div>

    <div class="table-responsive">
    <table class="table table-bordered" id="patientTable">
        <thead class="thead-light">
            <tr>
                <th style="position: sticky; top: 0; background-color: #f8f9fa; z-index: 1;">No</th>
                <th style="position: sticky; top: 0; background-color: #f8f9fa; z-index: 1;">Nama Pasien</th>
                <th style="position: sticky; top: 0; background-color: #f8f9fa; z-index: 1;">Alamat</th>
                <th style="position: sticky; top: 0; background-color: #f8f9fa; z-index: 1;">Telepon</th>
                <th style="position: sticky; top: 0; background-color: #f8f9fa; z-index: 1;">Rumah Sakit</th>
                <th style="position: sticky; top: 0; background-color: #f8f9fa; z-index: 1;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($patients as $patient)
            <tr id="row-{{ $patient->id }}">
                <td>{{ $loop->iteration }}</td>
                <td>{{ $patient->nama_pasien }}</td>
                <td>{{ $patient->alamat }}</td>
                <td>{{ $patient->no_telpon }}</td>
                <td>{{ $patient->rumahSakit->nama_rumah_sakit ?? '-' }}</td>
                <td>
                    <a href="{{ route('patient.edit', $patient->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $patient->id }}">Hapus</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>


    {{ $patients->links() }}
</div>
@endsection

@push('js')
<script>
$(document).ready(function(){

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // Hapus pasien AJAX
    $(document).on('click', '.delete-btn', function(){
        if(!confirm('Yakin ingin menghapus data ini?')) return;

        var id = $(this).data('id');

        $.ajax({
            url: '/patient/' + id,
            type: 'DELETE',
            success: function(response){
                if(response.success){
                    $('#row-' + id).remove();
                    alert(response.message);
                }
            },
            error: function(){
                alert('Terjadi kesalahan saat menghapus pasien.');
            }
        });
    });

    // Filter berdasarkan Rumah Sakit
    $('#hospitalFilter').on('change', function(){
        var hospital_id = $(this).val();

        $.ajax({
            url: '{{ route("patient.index") }}',
            type: 'GET',
            data: { hospital_id: hospital_id },
            success: function(data){
                var rows = '';
                data.forEach(function(p, index){
                    rows += '<tr id="row-'+p.id+'">'+
                        '<td>' + (index + 1) + '</td>'+
                        '<td>'+p.nama_pasien+'</td>'+
                        '<td>'+p.alamat+'</td>'+
                        '<td>'+p.no_telpon+'</td>'+
                        '<td>'+ (p.rumah_sakit ? p.rumah_sakit.nama_rumah_sakit : '-') +'</td>'+
                        '<td>'+
                        '<a href="/patient/'+p.id+'/edit" class="btn btn-sm btn-warning">Edit</a> '+
                        '<button class="btn btn-sm btn-danger delete-btn" data-id="'+p.id+'">Hapus</button>'+
                        '</td></tr>';
                });
                $('#patientTable tbody').html(rows);
            },
            error: function(){
                alert('Terjadi kesalahan saat filter data pasien.');
            }
        });
    });

});
</script>
@endpush
