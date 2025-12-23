@extends('layouts.app')

@section('title', 'Dashboard Penjual')

@section('content')
<div class="card shadow">
    <div class="card-body">
        <h3>Dashboard Penjual</h3>
        <p>Halo, <b>{{ auth()->user()->name }}</b></p>

        <hr>

        <ul>
            <li><a href="/penjual/products">Kelola Produk</a></li>
            <li><a href="/penjual/forum">Lihat Diskusi Produk</a></li>
            <li><a href="/penjual/orders">Cek Pesanan</a></li>
        </ul>
    </div>
</div>
@endsection