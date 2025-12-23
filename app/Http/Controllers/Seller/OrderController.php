<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        // Ambil pesanan hanya untuk produk milik penjual
        $orders = Order::whereHas('product', function ($query) {
            $query->where('user_id', Auth::id());
        })->latest()->get();

        return view('seller.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // Proteksi: penjual hanya boleh lihat pesanan produknya
        if ($order->product->user_id !== Auth::id()) {
            abort(403);
        }

        return view('seller.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        if ($order->product->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,diproses,dikirim,selesai',
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status pesanan diperbarui');
    }
}
