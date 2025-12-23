@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Data Produk</h3>

    <a href="{{ route('admin.products.create') }}" class="btn btn-primary mb-3">
        Tambah Produk
    </a>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>

        @foreach($products as $product)
        <tr>
            <td>
                <img src="{{ asset('storage/'.$product->image) }}" width="80">
            </td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->category }}</td>
            <td>Rp {{ number_format($product->price) }}</td>
            <td>
                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('admin.products.destroy', $product->id) }}"
                    method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Hapus produk?')"
                        class="btn btn-danger btn-sm">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection