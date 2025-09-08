@extends('layouts.app')

@section('content')
    @include('layouts.headers.cards')
<div class="container">
    <h2>Tambah Rumah Sakit</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('hospital.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nama_rumah_sakit" class="form-label">Nama Rumah Sakit</label>
            <input type="text" class="form-control" id="nama_rumah_sakit" name="nama_rumah_sakit" value="{{ old('nama_rumah_sakit') }}" required>
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea class="form-control" id="alamat" name="alamat" required>{{ old('alamat') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label for="telepon" class="form-label">Telepon</label>
            <input type="text" class="form-control" id="telepon" name="telepon" value="{{ old('telepon') }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('hospital.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
    
    @include('layouts.footers.auth')
@endsection