@extends('layout.app')
@section('content')
<div class="d-flex justify-content-between mt-4 mb-3">
    <h1>Daftar Produk</h1>
    <a href="{{ route('produk.create') }}" class="btn btn-primary mb-3">Tambah Produk</a>
</div>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

   <table id="example" class="table table-striped" style="width:100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th width="30%">Deskripsi</th>
            <th>Kategori ID</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($produks as $produk)
            <tr>
                <td>{{ $produk->id }}</td>
                <td>{{ $produk->nama_product }}</td>
                <td>{{ $produk->harga}}</td>
                <td>{{ $produk->deskripsi_product}}</td>
                <td>{{ $produk->kategori_id}}</td>
                <td>
                     <form action="{{ route('produk.destroy', $produk->id) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <a href="{{ route('produk.show',$produk->id) }}" class="btn btn-sm btn-info">info</a>
                        <a href="{{ route('produk.edit',$produk->id) }}" class="btn btn-sm btn-warning">edit</a>
                        <button type="submit" class="btn btn-sm btn-danger delete-btn">hapus</button>
                    </form>

                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3">Tidak ada data produk.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
