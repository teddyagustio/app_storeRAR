@extends('layouts.app')

@section('title', 'Riwayat Pembelian')

@section('content')
<div class="card shadow">
    <div class="card-body">
        <h4>Riwayat Pembelian</h4>

        @if ($orders->isEmpty())
        <p class="text-muted">Belum ada pembelian.</p>
        @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $order->created_at->format('d-m-Y') }}</td>
                    <td>Rp {{ number_format($order->total_price) }}</td>
                    <td>{{ ucfirst($order->status) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection