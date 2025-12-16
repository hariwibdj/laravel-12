@extends('layout.app')
@section('content')
<form action="{{ route('produk.store') }}" method="POST">
    @csrf <h2>Form Input Produk Baru</h2>

    <div>
        <label for="nama_product">Nama Produk:</label>
        <input type="text" id="nama_product" name="nama_product" value="{{ old('nama_product') }}" required>

        @error('nama_product')
            <p style="color: red">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="harga">Harga (Rp):</label>
        <input type="number" id="harga" name="harga" value="{{ old('harga') }}" required>

        @error('harga')
            <p style="color: red">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="deskripsi_product">Deskripsi Produk:</label>
        <textarea id="deskripsi_product" name="deskripsi_product" rows="5" required>{{ old('deskripsi_product') }}</textarea>

        @error('deskripsi_product')
            <p style="color: red">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="kategori_id">Kategori:</label>
        <select id="kategori_id" name="kategori_id" required>
            <option value="">Pilih Kategori</option>
            <option value="1">Elektronik</option>
             <option value="2">Pakaian</option>
        </select>

        @error('kategori_id')
            <p style="color: red">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit">Simpan Produk</button>
</form>
@endsection
