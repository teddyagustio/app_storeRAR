<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class OrderHistoryController extends Controller
{
    public function index()
    {
        $orders = Order::where('buyer_id', Auth::id())
            ->latest()
            ->get();

        return view('buyer.orders.index', compact('orders'));
    }
}
