@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="card shadow">
    <div class="card-body">

        <h4>Daftar Produk</h4>
        <hr>

        @foreach ($products as $product)
        <div class="border p-3 mb-2">
            <h5>{{ $product->name }}</h5>
            <p>{{ $product->description }}</p>
            <b>Rp {{ number_format($product->price) }}</b>
            <br>

            <a href="{{ route('products.show', $product->id) }}"
                class="btn btn-primary btn-sm mt-2">
                Lihat Detail
            </a>
        </div>
        @endforeach

        @if ($products->count() == 0)
        <p class="text-muted">Belum ada produk.</p>
        @endif

    </div>
</div>
@endsection