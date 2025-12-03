<x-customer-layout>
    <div class="min-h-screen bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ __('Our Products') }}</h1>
                <p class="text-gray-600">Discover amazing products at great prices</p>
            </div>

            <!-- Search and Filters -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
                <form method="GET" class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-gray-400"></i>
                            </div>
                            <input type="text"
                                   name="search"
                                   placeholder="Search products..."
                                   value="{{ request('search') }}"
                                   class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>
                    <div class="sm:w-48">
                        <select name="category" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">All Categories</option>
                            <!-- Categories will be populated dynamically -->
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition duration-300 flex items-center">
                            <i class="fas fa-search mr-2"></i>
                            Search
                        </button>
                        @if(request('search') || request('category'))
                            <a href="{{ route('products.index') }}" class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-lg transition duration-300 flex items-center">
                                <i class="fas fa-times mr-2"></i>
                                Clear
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Products Grid -->
            @if($products->count() > 0)
                <div class="grid grid-cols-1 gap-6 mb-8" style="grid-template-columns: repeat(auto-fit, 300px); justify-content: center;">
                    @foreach($products as $product)
                        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 group" style="width: 300px;">
                            <!-- Product Image -->
                            <div class="relative w-full h-64 bg-gray-100 overflow-hidden">
                                @if($product->image && file_exists(public_path('storage/' . $product->image)))
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <i class="fas fa-image text-gray-400 text-4xl"></i>
                                    </div>
                                @endif

                                <!-- Stock Badge -->
                                <div class="absolute top-3 right-3">
                                    @if($product->stock > 0)
                                        <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full font-medium">
                                            In Stock
                                        </span>
                                    @else
                                        <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full font-medium">
                                            Out of Stock
                                        </span>
                                    @endif
                                </div>

                                <!-- Quick Actions Overlay -->
                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300 flex items-center justify-center opacity-0 group-hover:opacity-100">
                                    <a href="{{ route('products.show', $product) }}"
                                       class="bg-white text-gray-900 px-4 py-2 rounded-lg font-medium hover:bg-gray-50 transition-colors duration-200">
                                        <i class="fas fa-eye mr-2"></i>View Details
                                    </a>
                                </div>
                            </div>

                            <!-- Product Info -->
                            <div class="p-4">
                                <span class="inline-block bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full font-medium mb-2">{{ $product->category ?? 'General' }}</span>
                                <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2">{{ $product->name }}</h3>
                                <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ Str::limit($product->description, 80) }}</p>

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

                                <!-- Action Buttons -->
                                <div class="flex space-x-2">
                                    @auth
                                        @if($product->stock > 0)
                                            <form action="{{ route('cart.add', $product) }}" method="POST" class="flex-1">
                                                @csrf
                                                <button type="submit" class="w-full add-to-cart-btn">
                                                    <i class="fas fa-cart-plus mr-1"></i>Add to Cart
                                                </button>
                                            </form>
                                            <a href="{{ route('checkout.buy-now', $product) }}"
                                               class="flex-1 buy-now-btn">
                                                <i class="fas fa-bolt mr-1"></i>Buy Now
                                            </a>
                                        @else
                                            <button disabled class="flex-1 bg-gray-400 text-white py-2 px-4 rounded-lg cursor-not-allowed flex items-center justify-center">
                                                <i class="fas fa-times mr-1"></i>Out of Stock
                                            </button>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white text-center py-2 px-4 rounded-lg transition duration-300 flex items-center justify-center">
                                            <i class="fas fa-sign-in-alt mr-1"></i>Login
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="flex justify-center">
                    {{ $products->appends(request()->query())->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
                    <div class="max-w-md mx-auto">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-box-open text-gray-400 text-3xl"></i>
                        </div>
                        <h2 class="text-2xl font-semibold text-gray-900 mb-2">No products found</h2>
                        <p class="text-gray-600 mb-8">
                            @if(request('search') || request('category'))
                                Try adjusting your search criteria or browse all products.
                            @else
                                We're currently restocking. Check back soon!
                            @endif
                        </p>
                        @if(request('search') || request('category'))
                            <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-md transition duration-300">
                                <i class="fas fa-arrow-left mr-2"></i>
                                View All Products
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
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

        .buy-now-btn {
            display: inline-flex;
            align-items: center;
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
    </style>
</x-customer-layout>