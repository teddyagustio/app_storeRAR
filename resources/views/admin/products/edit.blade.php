@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Produk</h3>

    <form action="{{ route('admin.products.update', $product->id) }}"
        method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-2">
            <label>Nama Produk</label>
            <input type="text" name="name" value="{{ $product->name }}" class="form-control">
        </div>

        <div class="mb-2">
            <label>Kategori</label>
            <input type="text" name="category" value="{{ $product->category }}" class="form-control">
        </div>

        <div class="mb-2">
            <label>Harga</label>
            <input type="number" name="price" value="{{ $product->price }}" class="form-control">
        </div>

        <div class="mb-2">
            <label>Gambar</label><br>
            <img src="{{ asset('storage/'.$product->image) }}" width="100">
            <input type="file" name="image" class="form-control mt-2">
        </div>

        <div class="mb-2">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control">{{ $product->description }}</textarea>
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection