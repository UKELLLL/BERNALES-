<x-customer-layout>
    <style>
        .product-hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
        }

        .product-image-container {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            transition: transform 0.3s ease;
        }

        .product-image-container:hover {
            transform: scale(1.02);
        }

        .size-option {
            transition: all 0.2s ease;
            border: 2px solid #e5e7eb;
            font-weight: 600;
        }

        .size-option:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .size-option.selected {
            border-color: #3b82f6 !important;
            background: #3b82f6 !important;
            color: white !important;
            box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3) !important;
        }


        .quantity-btn {
            transition: all 0.2s ease;
        }

        .quantity-btn:hover {
            background: #f3f4f6;
        }

        .action-btn {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .action-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .action-btn:hover::before {
            left: 100%;
        }

        .action-btn:disabled {
            background: linear-gradient(to right, #9ca3af, #9ca3af) !important;
            cursor: not-allowed;
            opacity: 0.6;
        }

        .feature-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .feature-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
    </style>

    <!-- Hero Section -->
    <div class="product-hero">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $product->name }}</h1>
            <p class="text-xl text-purple-100">{{ $product->category }}</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Product Images -->
            <div class="space-y-6">
                <div class="product-image-container">
                    @if($product->image && file_exists(public_path('storage/' . $product->image)))
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}"
                             class="w-full h-96 object-cover">
                    @else
                        <div class="w-full h-96 flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                            <i class="fas fa-image text-gray-400 text-6xl"></i>
                        </div>
                    @endif
                </div>

                <!-- Product Features -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="feature-card text-center">
                        <i class="fas fa-shipping-fast text-2xl text-blue-600 mb-2"></i>
                        <h4 class="font-semibold text-gray-900">Fast Delivery</h4>
                        <p class="text-sm text-gray-600">2-3 business days</p>
                    </div>
                    <div class="feature-card text-center">
                        <i class="fas fa-shield-alt text-2xl text-green-600 mb-2"></i>
                        <h4 class="font-semibold text-gray-900">Secure Payment</h4>
                        <p class="text-sm text-gray-600">SSL encrypted</p>
                    </div>
                    <div class="feature-card text-center">
                        <i class="fas fa-undo text-2xl text-purple-600 mb-2"></i>
                        <h4 class="font-semibold text-gray-900">Easy Returns</h4>
                        <p class="text-sm text-gray-600">30-day policy</p>
                    </div>
                </div>
            </div>

            <!-- Product Details -->
            <div class="space-y-8">
                <!-- Price and Stock -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-5xl font-bold text-green-600">₱{{ number_format($product->price, 2) }}</span>
                        <div class="text-right">
                            @if($product->stock > 0)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    {{ $product->stock }} in stock
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times-circle mr-1"></i>
                                    Out of stock
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-blue-600"></i>
                        Product Details
                    </h3>
                    <p class="text-gray-700 leading-relaxed">{{ $product->description }}</p>
                </div>

                <!-- Size Selection -->
                @if($product->sizes && count($product->sizes) > 0)
                    <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
                        <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-ruler mr-2 text-purple-600"></i>
                            Select Size
                        </h3>
                        <div class="grid grid-cols-4 gap-3">
                            @foreach($product->sizes as $size)
                                <button type="button"
                                        class="size-option px-4 py-3 rounded-lg font-semibold bg-gray-200 text-gray-800 hover:bg-gray-300"
                                        data-size="{{ $size }}">
                                    {{ $size }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Quantity Selector -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-hashtag mr-2 text-orange-600"></i>
                        Quantity
                    </h3>
                    <div class="flex items-center justify-center space-x-4">
                        <button type="button"
                                onclick="updateQuantity(-1)"
                                class="quantity-btn px-4 py-2 rounded-lg border-2 border-gray-300 hover:border-blue-500 text-gray-600 font-bold text-lg">
                            -
                        </button>
                        <input type="number"
                               id="quantity"
                               value="1"
                               min="1"
                               max="{{ $product->stock }}"
                               class="w-16 text-center text-xl font-bold border-2 border-gray-300 rounded-lg px-3 py-2 focus:border-blue-500 focus:outline-none">
                        <button type="button"
                                onclick="updateQuantity(1)"
                                class="quantity-btn px-4 py-2 rounded-lg border-2 border-gray-300 hover:border-blue-500 text-gray-600 font-bold text-lg">
                            +
                        </button>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-4">
                    @if($product->stock > 0)
                        <form action="{{ route('cart.add', $product) }}" method="POST" class="space-y-3">
                            @csrf
                            <input type="hidden" name="quantity" id="cart-quantity" value="1">
                            <input type="hidden" name="size" id="selected-size" value="">
                            <button type="submit"
                                    id="add-to-cart-btn"
                                    class="action-btn w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold py-4 px-6 rounded-xl shadow-lg flex items-center justify-center text-lg"
                                    @if($product->sizes && count($product->sizes) > 0) disabled @endif>
                                <i class="fas fa-cart-plus mr-3"></i>Add to Cart
                            </button>
                        </form>

                        <a href="{{ route('checkout.buy-now', $product) }}"
                           class="action-btn w-full bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-bold py-4 px-6 rounded-xl shadow-lg flex items-center justify-center text-lg inline-block">
                            <i class="fas fa-bolt mr-3"></i>Buy Now - ₱{{ number_format($product->price, 2) }}
                        </a>
                    @else
                        <button disabled
                                class="w-full bg-gray-400 text-white font-bold py-4 px-6 rounded-xl cursor-not-allowed flex items-center justify-center text-lg">
                            <i class="fas fa-times mr-3"></i>Out of Stock
                        </button>
                    @endif
                </div>

                <!-- Back Button -->
                <div class="text-center pt-6">
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center px-8 py-3 bg-gray-600 hover:bg-gray-700 text-white font-semibold rounded-lg shadow-md transition duration-300">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        let selectedSize = '';

        // Size selection
        document.querySelectorAll('.size-option').forEach(button => {
            button.addEventListener('click', function() {
                // Remove selected class from all buttons
                document.querySelectorAll('.size-option').forEach(btn => {
                    btn.classList.remove('selected');
                });
                // Add selected class to clicked button
                this.classList.add('selected');
                selectedSize = this.dataset.size;
                document.getElementById('selected-size').value = selectedSize;
                // Enable add to cart button
                const addToCartBtn = document.getElementById('add-to-cart-btn');
                if (addToCartBtn) {
                    addToCartBtn.disabled = false;
                }
            });
        });

        // Quantity update
        function updateQuantity(change) {
            const input = document.getElementById('quantity');
            const cartInput = document.getElementById('cart-quantity');
            const currentValue = parseInt(input.value);
            const newValue = currentValue + change;

            if (newValue >= 1 && newValue <= parseInt(input.max)) {
                input.value = newValue;
                cartInput.value = newValue;
            }
        }
    </script>
</x-customer-layout>