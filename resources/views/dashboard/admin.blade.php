@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="card shadow">
    <div class="card-body">
        <h3>Dashboard Admin</h3>
        <p>Selamat datang, <b>{{ auth()->user()->name }}</b></p>

        <hr>

        <ul>
            <li><a href="/admin/users">Kelola User</a></li>
            <li><a href="{{ route('admin.products.index') }}">Input Produk</a></li>
        </ul>
    </div>
</div>
@endsection