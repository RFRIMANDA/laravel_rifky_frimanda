@extends('layouts.app')

@section('content')
    @include('layouts.headers.cards')
<div class="container mt-4">
    <h2>Edit Data Pasien</h2>

    {{-- Notifikasi validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('patient.update', $patient->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Pasien</label>
            <input type="text" name="nama_pasien" class="form-control" value="{{ old('nama_pasien', $patient->nama_pasien) }}" required>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $patient->alamat) }}" required>
        </div>

        <div class="form-group">
            <label>No Telpon</label>
            <input type="text" name="no_telpon" class="form-control" value="{{ old('no_telpon', $patient->no_telpon) }}" required>
        </div>

        <div class="form-group">
            <label>Rumah Sakit</label>
            <select name="hospital_id" class="form-control" required>
                <option value="">-- Pilih Rumah Sakit --</option>
                @foreach($hospitals as $hospital)
                    <option value="{{ $hospital->id }}" {{ (old('hospital_id', $patient->hospital_id) == $hospital->id) ? 'selected' : '' }}>
                        {{ $hospital->nama_rumah_sakit }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success mt-2">Update</button>
        <a href="{{ route('patient.index') }}" class="btn btn-secondary mt-2">Kembali</a>
    </form>
</div>
@endsection