<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function dashboard()
    {
        $orders = Order::where('rider_id', auth()->id())
            ->whereIn('status', ['assigned', 'picked_up', 'in_transit', 'misplaced', 'returned'])
            ->with('user')
            ->get();
        return view('driver.dashboard', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:picked_up,in_transit,delivered,misplaced,returned,cancelled',
        ]);

        $order->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Order status updated');
    }
}