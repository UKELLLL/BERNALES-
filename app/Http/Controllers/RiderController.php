<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class RiderController extends Controller
{
    public function dashboard()
    {
        $orders = Order::where('rider_id', auth()->id())
            ->whereIn('status', ['pending', 'processing', 'shipped'])
            ->with('user', 'orderItems.product')
            ->get();
        return view('rider.dashboard', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:processing,shipped,delivered',
        ]);

        $order->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Order status updated');
    }
}
