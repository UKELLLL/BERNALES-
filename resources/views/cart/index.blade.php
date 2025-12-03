<x-customer-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ __('Shopping Cart') }}</h1>
            <p class="text-gray-600">{{ $carts->count() }} {{ $carts->count() === 1 ? 'item' : 'items' }} in your cart</p>
        </div>

        @if($carts->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2 space-y-4">
                    @foreach($carts as $cart)
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow duration-200">
                            <div class="p-6">
                                <div class="flex items-center space-x-4">
                                    <!-- Product Image -->
                                    <div class="flex-shrink-0 w-20 h-20 bg-gray-100 rounded-lg overflow-hidden">
                                        @if($cart->product->image && file_exists(public_path('storage/' . $cart->product->image)))
                                            <img src="{{ asset('storage/' . $cart->product->image) }}"
                                                 alt="{{ $cart->product->name }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <i class="fas fa-image text-gray-400 text-xl"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Product Details -->
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-lg font-semibold text-gray-900 truncate">{{ $cart->product->name }}</h3>
                                        <p class="text-sm text-gray-600 mt-1">₱{{ number_format($cart->product->price, 2) }} each</p>
                                        <p class="text-sm text-green-600 font-medium mt-1">
                                            @if($cart->product->stock > 0)
                                                {{ $cart->product->stock }} in stock
                                            @else
                                                Out of stock
                                            @endif
                                        </p>
                                    </div>

                                    <!-- Quantity Controls -->
                                    <div class="flex items-center space-x-3">
                                        <div class="flex items-center border border-gray-300 rounded-lg">
                                            <form action="{{ route('cart.update', $cart) }}" method="POST" class="flex items-center">
                                                @csrf @method('PATCH')
                                                <button type="button"
                                                        onclick="updateQuantity(this, -1)"
                                                        class="px-3 py-2 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-l-lg transition-colors duration-200">
                                                    <i class="fas fa-minus text-sm"></i>
                                                </button>
                                                <input type="number"
                                                       name="quantity"
                                                       value="{{ $cart->quantity }}"
                                                       min="1"
                                                       max="{{ $cart->product->stock }}"
                                                       onchange="this.form.submit()"
                                                       class="w-16 px-2 py-2 text-center border-0 focus:ring-0 focus:outline-none text-sm font-medium">
                                                <button type="button"
                                                        onclick="updateQuantity(this, 1)"
                                                        class="px-3 py-2 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-r-lg transition-colors duration-200">
                                                    <i class="fas fa-plus text-sm"></i>
                                                </button>
                                            </form>
                                        </div>

                                        <!-- Item Total -->
                                        <div class="text-right min-w-[80px]">
                                            <p class="text-lg font-bold text-gray-900">₱{{ number_format($cart->product->price * $cart->quantity, 2) }}</p>
                                        </div>

                                        <!-- Remove Button -->
                                        <form action="{{ route('cart.remove', $cart) }}" method="POST" class="flex-shrink-0">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                    class="p-2 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors duration-200">
                                                <i class="fas fa-trash text-sm"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 sticky top-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-6">Order Summary</h2>

                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Subtotal ({{ $carts->count() }} {{ $carts->count() === 1 ? 'item' : 'items' }})</span>
                                <span class="text-gray-900 font-medium">₱{{ number_format($carts->sum(fn($cart) => $cart->product->price * $cart->quantity), 2) }}</span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Shipping</span>
                                <span class="text-green-600 font-medium">Free</span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Tax</span>
                                <span class="text-gray-900 font-medium">$0.00</span>
                            </div>

                            <hr class="border-gray-200">

                            <div class="flex justify-between items-center text-lg">
                                <span class="font-semibold text-gray-900">Total</span>
                                <span class="font-bold text-gray-900">₱{{ number_format($carts->sum(fn($cart) => $cart->product->price * $cart->quantity), 2) }}</span>
                            </div>
                        </div>

                        <div class="mt-8 space-y-3">
                            <a href="{{ route('checkout.index') }}"
                               class="w-full bg-green-600 hover:bg-green-700 text-green-100 font-semibold py-3 px-4 rounded-lg shadow-md transition duration-300 flex items-center justify-center">
                               <i class="fas fa-credit-card mr-2"></i>
                               Proceed to Checkout
                            </a>

                            <a href="{{ route('dashboard') }}"
                               class="w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-3 px-4 rounded-lg border border-blue-500 transition duration-300 flex items-center justify-center">
                               <i class="fas fa-arrow-left mr-2"></i>
                               Continue Shopping
                            </a>
                        </div>

                        <div class="mt-6 text-center">
                            <p class="text-xs text-gray-500">
                                <i class="fas fa-shield-alt mr-1"></i>
                                Secure checkout with SSL encryption
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Empty Cart State -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
                <div class="max-w-md mx-auto">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-shopping-cart text-gray-400 text-3xl"></i>
                    </div>
                    <h2 class="text-2xl font-semibold text-gray-900 mb-2">Your cart is empty</h2>
                    <p class="text-gray-600 mb-8">Looks like you haven't added any items to your cart yet.</p>
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow-md transition duration-300">
                       <i class="fas fa-shopping-bag mr-2"></i>
                       Start Shopping
                    </a>
                </div>
            </div>
        @endif
    </div>

    <script>
        function updateQuantity(button, change) {
            const form = button.closest('form');
            const input = form.querySelector('input[name="quantity"]');
            const currentValue = parseInt(input.value);
            const newValue = currentValue + change;

            if (newValue >= 1 && newValue <= parseInt(input.max)) {
                input.value = newValue;
                form.submit();
            }
        }
    </script>
</x-customer-layout>