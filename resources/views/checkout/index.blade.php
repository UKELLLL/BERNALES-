<x-customer-layout>
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="bg-blue-600 text-white px-6 py-4">
                <h1 class="text-2xl font-bold">
                    <i class="fas fa-shopping-cart mr-2"></i>Checkout
                </h1>
            </div>

            <div class="p-6">
                <!-- Order Summary -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">
                        <i class="fas fa-list mr-2"></i>Order Summary
                    </h2>
                    <div class="bg-gray-50 rounded-lg p-4">
                        @foreach($carts as $cart)
                            <div class="flex items-center justify-between py-2 border-b border-gray-200 last:border-b-0">
                                <div class="flex items-center">
                                    @if($cart->product->image && file_exists(public_path('storage/' . $cart->product->image)))
                                        <img src="{{ asset('storage/' . $cart->product->image) }}"
                                             alt="{{ $cart->product->name }}"
                                             class="w-12 h-12 object-cover rounded-lg mr-3">
                                    @else
                                        <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-image text-gray-400"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <h4 class="font-medium text-gray-900">{{ $cart->product->name }}</h4>
                                        <p class="text-sm text-gray-600">₱{{ number_format($cart->product->price, 2) }} each</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold">x{{ $cart->quantity }}</p>
                                    <p class="text-green-600 font-bold">₱{{ number_format($cart->product->price * $cart->quantity, 2) }}</p>
                                </div>
                            </div>
                        @endforeach
                        <div class="border-t border-gray-300 mt-4 pt-4">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-semibold">Total:</span>
                                <span class="text-2xl font-bold text-green-600">₱{{ number_format($carts->sum(fn($cart) => $cart->product->price * $cart->quantity), 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Delivery Information -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">
                        <i class="fas fa-truck mr-2"></i>Delivery Information
                    </h2>

                    @if($user->full_address)
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                            <div class="flex items-start">
                                <i class="fas fa-check-circle text-green-600 mt-1 mr-3"></i>
                                <div>
                                    <h4 class="font-medium text-green-800">Using Saved Address</h4>
                                    <p class="text-green-700 text-sm">{{ $user->full_address }}</p>
                                    @if($user->phone)
                                        <p class="text-green-700 text-sm"><i class="fas fa-phone mr-1"></i>{{ $user->phone }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                            <div class="flex items-start">
                                <i class="fas fa-exclamation-triangle text-yellow-600 mt-1 mr-3"></i>
                                <div>
                                    <h4 class="font-medium text-yellow-800">No Saved Address</h4>
                                    <p class="text-yellow-700 text-sm">Please save your address in <a href="{{ route('profile.edit') }}" class="underline hover:no-underline">profile settings</a> for faster checkout.</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('checkout.process') }}" method="POST" class="space-y-4">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-map-marker-alt mr-1"></i>Delivery Address
                                </label>
                                <textarea name="address" rows="3"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                          placeholder="Enter your delivery address">{{ old('address', $user->full_address) }}</textarea>
                                @error('address')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-phone mr-1"></i>Phone Number
                                </label>
                                <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="Enter your phone number">
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Payment Section (Mock) -->
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h3 class="font-medium text-gray-900 mb-4">
                                <i class="fas fa-credit-card mr-2"></i>Payment Method
                            </h3>
                            <div class="space-y-3">
                                <!-- Cash on Delivery -->
                                <div class="bg-white border border-gray-200 rounded-lg p-4">
                                    <label class="flex items-center cursor-pointer">
                                        <i class="fas fa-money-bill-wave text-green-600 text-2xl mr-3"></i>
                                        <div class="flex-1">
                                            <p class="font-medium text-gray-900">Cash on Delivery</p>
                                            <p class="text-sm text-gray-600">Pay when your order is delivered</p>
                                        </div>
                                        <div class="ml-auto">
                                            <input type="radio" name="payment_method" value="cod" checked class="text-blue-600 focus:ring-blue-500">
                                        </div>
                                    </label>
                                </div>

                                <!-- PayPal -->
                                <div class="bg-white border border-gray-200 rounded-lg p-4">
                                    <label class="flex items-center cursor-pointer">
                                        <i class="fab fa-paypal text-blue-600 text-2xl mr-3"></i>
                                        <div class="flex-1">
                                            <p class="font-medium text-gray-900">PayPal</p>
                                            <p class="text-sm text-gray-600">Pay securely with your PayPal account</p>
                                        </div>
                                        <div class="ml-auto">
                                            <input type="radio" name="payment_method" value="paypal" class="text-blue-600 focus:ring-blue-500">
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-between items-center pt-6">
                            <a href="{{ route('cart.index') }}" class="text-gray-600 hover:text-gray-800">
                                <i class="fas fa-arrow-left mr-2"></i>Back to Cart
                            </a>
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-green-100 font-bold py-3 px-8 rounded-lg shadow-lg transition duration-300">
                                <i class="fas fa-check mr-2"></i>Place Order
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-customer-layout>