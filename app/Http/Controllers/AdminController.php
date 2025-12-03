<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $drivers = User::where('role', 'rider')->get();
        $orders = Order::with('user', 'rider')->get();

        // Product Sales Analytics
        $totalRevenue = \App\Models\OrderItem::sum(\DB::raw('price * quantity'));

        $topSellingProducts = \App\Models\OrderItem::select('product_id', \DB::raw('SUM(quantity) as total_sold'), \DB::raw('SUM(price * quantity) as total_revenue'))
            ->with('product')
            ->groupBy('product_id')
            ->orderBy('total_sold', 'desc')
            ->take(5)
            ->get();

        $lowStockProducts = Product::where('stock', '<=', 10)->orderBy('stock', 'asc')->take(5)->get();

        $monthlySales = \App\Models\OrderItem::select(
                \DB::raw('DATE_FORMAT(orders.created_at, "%Y-%m") as month'),
                \DB::raw('SUM(price * quantity) as revenue'),
                \DB::raw('SUM(quantity) as items_sold')
            )
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->get();

        return view('admin.dashboard', compact('drivers', 'orders', 'totalRevenue', 'topSellingProducts', 'lowStockProducts', 'monthlySales'));
    }

    // Orders
    public function orders()
    {
        $orders = Order::with('user', 'rider')->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function assignRider(Request $request, Order $order)
    {
        $request->validate([
            'rider_id' => 'required|exists:users,id',
        ]);

        $order->update([
            'rider_id' => $request->rider_id,
            'status' => 'assigned',
        ]);

        return redirect()->back()->with('success', 'Rider assigned');
    }

    // Drivers
    public function drivers()
    {
        $drivers = User::where('role', 'rider')->get();
        return view('admin.drivers.index', compact('drivers'));
    }

    public function createDriver()
    {
        return view('admin.drivers.create');
    }

    public function storeDriver(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'rider',
        ]);

        return redirect()->route('admin.drivers')->with('success', 'Driver created');
    }

    // Products
    public function products()
    {
        $products = Product::all();
        return view('admin.products.index', compact('products'));
    }

    public function createProduct()
    {
        return view('admin.products.create');
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'sizes' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('sizes');

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        if ($request->sizes) {
            $data['sizes'] = array_map('trim', explode(',', $request->sizes));
        }

        Product::create($data);

        return redirect()->route('admin.products')->with('success', 'Product created successfully');
    }

    public function editProduct(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'Product updated successfully');
    }

    public function deleteProduct(Product $product)
    {
        // Delete image if exists
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Product deleted successfully');
    }
}
