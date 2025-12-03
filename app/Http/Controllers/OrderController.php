<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['orderItems.product', 'rider'])
            ->latest()
            ->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        return view('orders.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'pickup_location' => 'required',
            'delivery_location' => 'required',
            'items_description' => 'required',
            'recipient_name' => 'required',
            'recipient_phone' => 'required',
        ]);

        Order::create([
            'user_id' => auth()->id(),
            'pickup_location' => $request->pickup_location,
            'delivery_location' => $request->delivery_location,
            'items_description' => $request->items_description,
            'estimated_value' => $request->estimated_value,
            'recipient_name' => $request->recipient_name,
            'recipient_phone' => $request->recipient_phone,
            'special_instructions' => $request->special_instructions,
        ]);

        return redirect()->route('orders.index')->with('success', 'Order placed successfully');
    }

    public function show(Order $order)
    {
        // Allow access for order owner, admin, or assigned rider
        if ($order->user_id !== auth()->id() &&
            !auth()->guard('admin')->check() &&
            !(auth()->check() && auth()->user()->role === 'rider' && $order->rider_id === auth()->id())) {
            abort(403);
        }

        // Load relationships
        $order->load(['orderItems.product', 'rider']);

        return view('orders.show', compact('order'));
    }

    public function cancel(Order $order)
    {
        // Ensure user can only cancel their own orders
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        // Only allow cancellation for orders that haven't been picked up
        if (!in_array($order->status, ['pending', 'assigned'])) {
            return redirect()->back()->with('error', 'This order cannot be cancelled at this stage.');
        }

        $order->update(['status' => 'cancelled']);

        return redirect()->route('orders.index')->with('success', 'Order has been cancelled successfully.');
    }

    public function removeDelivered(Order $order)
    {
        // Ensure user can only remove their own orders
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        // Only allow removal for delivered or cancelled orders
        if (!in_array($order->status, ['delivered', 'cancelled'])) {
            return redirect()->back()->with('error', 'Only delivered or cancelled orders can be removed.');
        }

        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order has been removed from your history.');
    }
}
