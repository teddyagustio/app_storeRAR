@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="card shadow">
    <div class="card-body">

        <h4>Detail Pesanan</h4>

        <table class="table">
            <tr>
                <th>Pembeli</th>
                <td>{{ $order->buyer->name }}</td>
            </tr>
            <tr>
                <th>Produk</th>
                <td>{{ $order->product->name }}</td>
            </tr>
            <tr>
                <th>Jumlah</th>
                <td>{{ $order->quantity }}</td>
            </tr>
            <tr>
                <th>Total</th>
                <td>Rp {{ number_format($order->total_price) }}</td>
            </tr>
        </table>

        <hr>

        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('seller.orders.update', $order->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Status Pesanan</label>
                <select name="status" class="form-control">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="diproses" {{ $order->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="dikirim" {{ $order->status == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                    <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <button class="btn btn-success">Update Status</button>
            <a href="{{ route('seller.orders.index') }}" class="btn btn-secondary">Kembali</a>
        </form>

    </div>
</div>
@endsection