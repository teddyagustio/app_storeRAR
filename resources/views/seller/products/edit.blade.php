@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="card shadow">
    <div class="card-body">
        <h4>Edit Produk</h4>

        <form method="POST" action="{{ route('seller.products.update', $product->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="name" value="{{ $product->name }}"
                    class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control" rows="4" required>{{ $product->description }}</textarea>
            </div>

            <div class="mb-3">
                <label>Harga</label>
                <input type="number" name="price" value="{{ $product->price }}"
                    class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stock" value="{{ $product->stock }}"
                    class="form-control" required>
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('seller.products.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection