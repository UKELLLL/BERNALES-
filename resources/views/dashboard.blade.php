<x-customer-layout>
    <style>
        .dashboard-wrapper {
            min-height: 100vh;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            position: relative;
        }

        .dashboard-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image:
                radial-gradient(circle at 25% 25%, rgba(120, 119, 198, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(255, 119, 198, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .hero-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 0;
            margin-bottom: 3rem;
        }

        .welcome-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 500;
            background-color: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06);
            border: 1px solid #e5e7eb;
            transition: all 0.2s ease-in-out;
        }

        .stat-card:hover {
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1), 0 4px 6px rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
        }

        .stat-icon-wrapper {
            width: 3rem;
            height: 3rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
        }

        .products-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.875rem;
            font-weight: 700;
            color: #111827;
        }

        .section-subtitle {
            margin-top: 0.5rem;
            color: #6b7280;
        }

        .view-all-btn {
            display: inline-flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            color: white;
            background-color: #4f46e5;
            text-decoration: none;
            transition: all 0.2s ease-in-out;
        }

        .view-all-btn:hover {
            background-color: #4338ca;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(79, 70, 229, 0.2);
        }

        .products-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, 300px);
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .product-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease-in-out;
        }

        .product-card:hover {
            box-shadow: 0 20px 25px rgba(0, 0, 0, 0.1), 0 10px 10px rgba(0, 0, 0, 0.04);
            transform: translateY(-4px);
        }

        .product-image-container {
            width: 100%;
            height: 256px;
            background-color: #f3f4f6;
            overflow: hidden;
            border-radius: 8px 8px 0 0;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease-in-out;
        }

        .product-card:hover .product-image {
            transform: scale(1.05);
        }

        .stock-indicator {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            padding: 0.375rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .stock-available {
            background-color: #dcfce7;
            color: #166534;
        }

        .stock-unavailable {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .product-details {
            padding: 1rem;
        }

        .product-category {
            display: inline-block;
            background-color: #f3f4f6;
            color: #374151;
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            margin-bottom: 0.75rem;
        }

        .product-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 0.5rem;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-description {
            color: #6b7280;
            font-size: 0.875rem;
            line-height: 1.4;
            margin-bottom: 1.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .price-section {
            flex: 1;
        }

        .product-price {
            font-size: 1.5rem;
            font-weight: 800;
            color: #059669;
            margin-bottom: 0.5rem;
        }

        .product-stock-count {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .add-to-cart-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            color: white;
            background-color: #4f46e5;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            text-decoration: none;
        }

        .add-to-cart-btn:hover {
            background-color: #4338ca;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(79, 70, 229, 0.2);
        }

        .add-to-cart-btn:disabled {
            background-color: #9ca3af;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .unavailable-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            color: #374151;
            background-color: #f3f4f6;
            cursor: not-allowed;
        }

        .buy-now-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            color: white;
            background-color: #059669;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            text-decoration: none;
        }

        .buy-now-btn:hover {
            background-color: #047857;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(5, 150, 105, 0.2);
        }

        .orders-container {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06);
            border: 1px solid #e5e7eb;
        }

        .orders-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e5e7eb;
            background-color: #f9fafb;
        }

        .order-row {
            padding: 1.5rem;
            border-bottom: 1px solid #f3f4f6;
            transition: background-color 0.2s ease-in-out;
        }

        .order-row:hover {
            background-color: #f9fafb;
        }

        .order-row:last-child {
            border-bottom: none;
        }

        .order-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 8px;
            background-color: #eef2ff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #4f46e5;
            margin-right: 1rem;
            flex-shrink: 0;
        }

        .order-info h4 {
            font-size: 0.875rem;
            font-weight: 500;
            color: #111827;
            margin-bottom: 0.25rem;
        }

        .order-info p {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .order-status {
            padding: 0.375rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-processing {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .status-shipped {
            background-color: #e9d5ff;
            color: #6b21a8;
        }

        .status-delivered {
            background-color: #d1fae5;
            color: #065f46;
        }

        .order-price {
            font-size: 0.875rem;
            font-weight: 600;
            color: #111827;
            margin-bottom: 0.25rem;
        }

        .view-details-link {
            font-size: 0.875rem;
            color: #4f46e5;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease-in-out;
        }

        .view-details-link:hover {
            color: #4338ca;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
        }

        .empty-state-icon {
            width: 4rem;
            height: 4rem;
            background-color: #f3f4f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }

        .empty-state-icon i {
            font-size: 1.5rem;
            color: #9ca3af;
        }

        .empty-state h3 {
            font-size: 1.125rem;
            font-weight: 500;
            color: #111827;
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: #6b7280;
        }

        @media (max-width: 768px) {
            .products-container {
                grid-template-columns: 1fr;
            }

            .stats-container {
                grid-template-columns: 1fr;
            }

            .hero-banner {
                padding: 2rem 0;
            }

            .products-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
        }
    </style>

    <div class="dashboard-wrapper">
        <!-- Hero Section -->
        <div class="hero-banner">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="mb-6">
                    <span class="welcome-badge">
                        <i class="fas fa-star mr-2" style="color: black;"></i>
                        Welcome back, {{ auth()->user()->name }}
                    </span>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    Your Shopping Dashboard
                </h1>
                <p class="text-xl text-indigo-100 max-w-2xl mx-auto">
                    Discover amazing products and manage your orders with ease
                </p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
            <!-- Stats Cards -->
            <div class="stats-container">
                <div class="stat-card">
                    <div class="flex items-center">
                        <div class="stat-icon-wrapper bg-indigo-100 text-indigo-600">
                            <i class="fas fa-shopping-cart text-lg"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Cart Items</p>
                            <p class="text-2xl font-bold text-gray-900">{{ auth()->user()->cartItems->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="flex items-center">
                        <div class="stat-icon-wrapper bg-green-100 text-green-600">
                            <i class="fas fa-shopping-bag text-lg"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Orders</p>
                            <p class="text-2xl font-bold text-gray-900">{{ auth()->user()->orders->count() }}</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Featured Products -->
            <div>
                <div class="products-header">
                    <div>
                        <h2 class="section-title">Featured Products</h2>
                        <p class="section-subtitle">Handpicked items just for you</p>
                    </div>
                </div>

                <div class="products-container">
                    @forelse(\App\Models\Product::latest()->take(8)->get() as $product)
                        <div class="product-card">
                            <a href="{{ route('products.show', $product) }}" class="block product-image-container">
                                @if($product->image && file_exists(public_path('storage/' . $product->image)))
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="product-image">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gray-100">
                                        <i class="fas fa-image text-gray-400 text-4xl"></i>
                                    </div>
                                @endif
                            </a>

                            <div class="product-details">
                                <span class="product-category">{{ $product->category }}</span>
                                <h3 class="product-name">{{ $product->name }}</h3>
                                <p class="product-description">{{ $product->description }}</p>

                                <div class="flex justify-between items-center mb-3">
                                    <span class="text-2xl font-bold text-green-600">₱{{ number_format($product->price, 2) }}</span>
                                    <span class="text-sm text-gray-500">
                                        @if($product->stock > 0)
                                            <span class="text-green-600">{{ $product->stock }} in stock</span>
                                        @else
                                            <span class="text-red-600">Out of stock</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="flex space-x-2">
                                    @if($product->stock > 0)
                                        <form action="{{ route('cart.add', $product) }}" method="POST" class="flex-1">
                                            @csrf
                                            <button type="submit" class="w-full add-to-cart-btn">
                                                <i class="fas fa-cart-plus mr-1"></i>Add to Cart
                                            </button>
                                        </form>
                                        <a href="{{ route('checkout.buy-now', $product) }}"
                                           class="flex-1 buy-now-btn text-center">
                                            <i class="fas fa-bolt mr-1"></i>Buy Now
                                        </a>
                                    @else
                                        <button disabled class="flex-1 bg-gray-400 text-white py-2 px-4 rounded-lg cursor-not-allowed">
                                            <i class="fas fa-times mr-1"></i>Out of Stock
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-box-open"></i>
                            </div>
                            <h3>No products available</h3>
                            <p>Check back later for new products.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Recent Orders -->
            @if(auth()->user()->orders->count() > 0)
                <div class="orders-container">
                    <div class="orders-header">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Recent Orders</h3>
                                <p class="text-sm text-gray-600">Your latest purchases</p>
                            </div>
                            <a href="{{ route('orders.index') }}" class="view-details-link">
                                View all orders →
                            </a>
                        </div>
                    </div>

                    <div>
                        @foreach(auth()->user()->orders->take(3) as $order)
                            <div class="order-row">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="order-icon">
                                            <i class="fas fa-shopping-bag"></i>
                                        </div>
                                        <div class="order-info">
                                            <h4>Order #{{ $order->id }}</h4>
                                            <p>{{ $order->created_at->format('M j, Y \a\t g:i A') }}</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center space-x-4">
                                        <span class="order-status
                                            @if($order->status == 'pending') status-pending
                                            @elseif($order->status == 'processing') status-processing
                                            @elseif($order->status == 'shipped') status-shipped
                                            @elseif($order->status == 'delivered') status-delivered
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($order->status) }}
                                        </span>

                                        <div class="text-right">
                                            <p class="order-price">₱{{ number_format($order->total, 2) }}</p>
                                            <a href="{{ route('orders.show', $order) }}" class="view-details-link">
                                                View details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-customer-layout>
