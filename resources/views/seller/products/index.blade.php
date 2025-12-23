@extends('layouts.app')

@section('title', 'Produk Saya')

@section('content')
<div class="card shadow">
    <div class="card-body">

        <div class="d-flex justify-content-between mb-3">
            <h4>Produk Saya</h4>
            <a href="{{ route('seller.products.create') }}" class="btn btn-primary btn-sm">
                + Tambah Produk
            </a>
        </div>

        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->name }}</td>
                    <td>Rp {{ number_format($product->price) }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <a href="{{ route('seller.products.edit', $product->id) }}"
                            class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('seller.products.destroy', $product->id) }}"
                            method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus produk ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>
@endsection