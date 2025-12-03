<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request, Product $product)
    {
        $quantity = $request->quantity ?? 1;
        $size = $request->size ?? null;

        // Check if cart item with same product and size exists
        $cart = Cart::where('user_id', auth()->id())
                   ->where('product_id', $product->id)
                   ->where('size', $size)
                   ->first();

        if ($cart) {
            $cart->update(['quantity' => $cart->quantity + $quantity]);
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'quantity' => $quantity,
                'size' => $size,
            ]);
        }
        return redirect()->back()->with('success', 'Added to cart');
    }

    public function index()
    {
        $carts = Cart::where('user_id', auth()->id())->with('product')->get();
        return view('cart.index', compact('carts'));
    }

    public function update(Request $request, Cart $cart)
    {
        $cart->update(['quantity' => $request->quantity]);
        return redirect()->back();
    }

    public function remove(Cart $cart)
    {
        $cart->delete();
        return redirect()->back();
    }
}
