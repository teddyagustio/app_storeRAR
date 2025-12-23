@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Produk</h3>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-2">
            <label>Nama Produk</label>
            <input type="text" name="name" class="form-control">
        </div>

        <div class="mb-2">
            <label>Kategori</label>
            <input type="text" name="category" class="form-control">
        </div>

        <div class="mb-2">
            <label>Harga</label>
            <input type="number" name="price" class="form-control">
        </div>

        <div class="mb-2">
            <label>Gambar</label>
            <input type="file" name="image" class="form-control">
        </div>

        <div class="mb-2">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <button class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection