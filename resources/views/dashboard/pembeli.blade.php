@extends('layouts.app')

@section('title', 'Dashboard Pembeli')

@section('content')
<div class="card shadow">
    <div class="card-body">
        <h3>Dashboard Pembeli</h3>
        <p>Hai, <b>{{ auth()->user()->name }}</b></p>

        <hr>

        <ul>
            <li> <a href="{{ route('products.index') }}">Lihat Produk </a></li>
            <li> <a href="{{ route('products.index') }}">Diskusi Produk</a></li>
            <li><a href="{{ route('pembeli.riwayat') }}">Riwayat Pembelian</a></li>
            <li><a href="{{ route('profil.index') }}">Profil Akun</a></li>

        </ul>
    </div>
</div>
@endsection