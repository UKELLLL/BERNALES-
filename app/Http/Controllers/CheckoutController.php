<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $carts = Cart::where('user_id', auth()->id())->with('product')->get();
        $user = auth()->user();
        return view('checkout.index', compact('carts', 'user'));
    }

    public function process(Request $request)
    {
        $user = auth()->user();

        // Use saved address if not provided
        $address = $request->address ?: $user->full_address;
        $phone = $request->phone ?: $user->phone;

        $request->validate([
            'address' => 'required',
            'phone' => 'required',
            'payment_method' => 'required|in:cod,paypal',
        ], [
            'address.required' => 'Please provide a delivery address or save one in your profile settings.',
            'phone.required' => 'Please provide a phone number or save one in your profile settings.',
            'payment_method.required' => 'Please select a payment method.',
            'payment_method.in' => 'Invalid payment method selected.',
        ]);

        $carts = Cart::where('user_id', auth()->id())->with('product')->get();
        $total = $carts->sum(fn($cart) => $cart->product->price * $cart->quantity);

        // Handle PayPal payment (mock)
        if ($request->payment_method === 'paypal') {
            // In a real application, this would redirect to PayPal
            // For now, we'll simulate a successful PayPal payment
            session(['paypal_pending_order' => [
                'user_id' => auth()->id(),
                'address' => $address,
                'phone' => $phone,
                'special_instructions' => $request->special_instructions ?? null,
                'total' => $total,
                'cart_ids' => $carts->pluck('id'),
            ]]);

            // Simulate PayPal redirect
                return redirect()->route('checkout.paypal.login');
        }

        // Process COD order
        return $this->createOrder($address, $phone, $carts, $total, $request->special_instructions ?? null);
    }

    private function createOrder($address, $phone, $carts, $total, $specialInstructions = null)
    {
        // Create items description for logistics
        $itemsDescription = $carts->map(function($cart) {
            return $cart->quantity . 'x ' . $cart->product->name;
        })->join(', ');

        $order = Order::create([
            'user_id' => auth()->id(),
            'pickup_location' => 'Store Warehouse', // Default pickup location
            'delivery_location' => $address,
            'items_description' => $itemsDescription,
            'estimated_value' => $total,
            'recipient_name' => auth()->user()->name,
            'recipient_phone' => $phone,
            'special_instructions' => $specialInstructions,
            'status' => 'pending',
        ]);

        foreach ($carts as $cart) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cart->product_id,
                'quantity' => $cart->quantity,
                'price' => $cart->product->price,
            ]);
        }

        Cart::where('user_id', auth()->id())->delete();

        return redirect()->route('orders.show', $order)->with('success', 'Order placed successfully');
    }

    public function paypalLogin()
    {
        return view('checkout.paypal-login');
    }

    public function paypalSuccess()
    {
        $pendingOrder = session('paypal_pending_order');

        if (!$pendingOrder) {
            return redirect()->route('checkout.index')->with('error', 'No pending PayPal order found.');
        }

        // Recreate carts collection from session data
        $carts = Cart::whereIn('id', $pendingOrder['cart_ids'])->with('product')->get();

        // Create the order
        $result = $this->createOrder(
            $pendingOrder['address'],
            $pendingOrder['phone'],
            $carts,
            $pendingOrder['total'],
            $pendingOrder['special_instructions']
        );

        // Clear session
        session()->forget('paypal_pending_order');

        return $result->with('success', 'PayPal payment successful! Order placed successfully.');
    }

    public function buyNow(Request $request, Product $product)
    {
        // Add product to cart if not already there
        $cart = Cart::where('user_id', auth()->id())
                   ->where('product_id', $product->id)
                   ->first();

        if (!$cart) {
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }

        // Redirect to checkout
        return redirect()->route('checkout.index');
    }
}
