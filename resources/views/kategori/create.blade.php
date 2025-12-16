@extends('layout.app')
@section('content')
<h1>Tambah Kategori</h1>
<form action="{{ route('kategori.store') }}" method="POST">
        @csrf <!-- Token CSRF untuk keamanan -->
        <div class="mt-3">
            <label for="nama_kategori">Nama Kategori:</label>
            <input type="text" id="nama_kategori" class="form-control" name="nama_kategori" value="{{ old('nama_kategori') }}" required>
            @error('nama_kategori')
                <div>{{ $message }}</div>
            @enderror
        </div>
        <div class="mt-3">
            <label for="deskripsi form-label">Deskripsi:</label>
            <textarea id="deskripsi" name="deskripsi" class="form-control">{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
                <div>{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-sm btn-primary mt-5">Simpan</button>
    </form>
@endsection
