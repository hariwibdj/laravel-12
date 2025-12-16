@extends('layout.app')
@section('content')

<div class="d-flex justify-content-between mt-4 mb-3">
    <h1>Daftar Kategori</h1>
    <a href="{{ route('kategori.create') }}" class="btn btn-primary mb-3">Tambah kategori</a>
</div>



@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif


@if($kategoris->count() > 0)
<table id="example" class="table table-striped" style="width:100%">
        <thead>
            <tr>
                <th>No</th>
                <th>ID</th>
                <th>Nama Kategori</th>
                <th>Deskrips</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
         @foreach($kategoris as $kategori)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $kategori->nama_kategori }}</td>
                <td>{{ $kategori->deskripsi }}</td>
                <td>{{ $kategori->nama_kategori }}</td>
                <td>
                    <form action="{{ route('kategori.destroy',$kategori->id) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <a href="{{ route('kategori.show',$kategori->id) }}" class="btn btn-sm btn-info">info</a>
                        <a href="{{ route('kategori.edit',$kategori->id) }}" class="btn btn-sm btn-warning">edit</a>
                        <button type="submit" class="btn btn-sm btn-danger delete-btn">Hapus</button>

                    </form>
                </td>

            </tr>
        @endforeach
            @else
            <tr>
                <td colspan="5">Tidak ada data kategori.</td>
            </tr>
            @endif
        </tbody>
    </table>
@endsection
