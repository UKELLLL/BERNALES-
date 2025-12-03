<x-customer-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">My Orders</h1>
            <p class="text-gray-600">Track and manage your order history</p>
        </div>

        @if($orders->count() > 0)
            <div class="grid grid-cols-1 gap-6">
                @foreach($orders as $order)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow duration-300">
                        <!-- Order Header -->
                        <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h2 class="text-xl font-bold text-white">Order #{{ $order->id }}</h2>
                                    <p class="text-blue-100 text-sm">Placed on {{ $order->created_at->format('M j, Y \a\t g:i A') }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                        @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($order->status == 'assigned') bg-blue-100 text-blue-800
                                        @elseif($order->status == 'picked_up') bg-purple-100 text-purple-800
                                        @elseif($order->status == 'in_transit') bg-orange-100 text-orange-800
                                        @elseif($order->status == 'delivered') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        <i class="fas fa-circle mr-2 text-xs"></i>
                                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Order Content -->
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                <!-- Delivery Info -->
                                <div class="space-y-3">
                                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                        <i class="fas fa-map-marker-alt text-red-500 mr-2"></i>
                                        Delivery Information
                                    </h3>
                                    <div class="space-y-2 text-sm">
                                        <div>
                                            <span class="font-medium text-gray-600">From:</span>
                                            <p class="text-gray-900">{{ $order->pickup_location }}</p>
                                        </div>
                                        <div>
                                            <span class="font-medium text-gray-600">To:</span>
                                            <p class="text-gray-900">{{ $order->delivery_location }}</p>
                                        </div>
                                        <div>
                                            <span class="font-medium text-gray-600">Recipient:</span>
                                            <p class="text-gray-900">{{ $order->recipient_name }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Order Items -->
                                <div class="space-y-3">
                                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                        <i class="fas fa-box text-green-500 mr-2"></i>
                                        Order Items
                                    </h3>
                                    <div class="space-y-2">
                                        @if($order->orderItems && $order->orderItems->count() > 0)
                                            @foreach($order->orderItems->take(2) as $item)
                                                <div class="flex items-center space-x-3">
                                                    <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                        @if($item->product && $item->product->image)
                                                            <img src="{{ asset('storage/' . $item->product->image) }}"
                                                                 alt="{{ $item->product->name }}"
                                                                 class="w-full h-full object-cover rounded-lg">
                                                        @else
                                                            <i class="fas fa-box text-gray-400 text-xs"></i>
                                                        @endif
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $item->product ? $item->product->name : 'Product' }}</p>
                                                        <p class="text-xs text-gray-600">Qty: {{ $item->quantity }} × ₱{{ number_format($item->price, 2) }}</p>
                                                    </div>
                                                </div>
                                            @endforeach
                                            @if($order->orderItems->count() > 2)
                                                <p class="text-sm text-gray-600">+{{ $order->orderItems->count() - 2 }} more items</p>
                                            @endif
                                        @else
                                            <p class="text-sm text-gray-600">{{ $order->items_description }}</p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Order Summary -->
                                <div class="space-y-3">
                                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                        <i class="fas fa-receipt text-blue-500 mr-2"></i>
                                        Order Summary
                                    </h3>
                                    <div class="space-y-2">
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">Total Amount:</span>
                                            <span class="text-lg font-bold text-green-600">₱{{ number_format($order->estimated_value ?? 0, 2) }}</span>
                                        </div>
                                        @if($order->rider)
                                            <div class="flex justify-between">
                                                <span class="text-sm text-gray-600">Assigned Rider:</span>
                                                <span class="text-sm font-medium text-gray-900">{{ $order->rider->name }}</span>
                                            </div>
                                        @endif
                                        <div class="pt-3 space-y-2">
                                            <a href="{{ route('orders.show', $order) }}"
                                               class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition duration-300">
                                                <i class="fas fa-eye mr-2"></i>
                                                View Full Details
                                            </a>
                                            @if(in_array($order->status, ['delivered', 'cancelled']))
                                                <form action="{{ route('orders.remove-delivered', $order) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition duration-300">
                                                        <i class="fas fa-trash mr-2"></i>
                                                        Remove from History
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Order Progress Bar (if not delivered) -->
                        @if($order->status !== 'delivered' && $order->status !== 'cancelled')
                            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-medium text-gray-700">Order Progress</span>
                                    <span class="text-sm text-gray-600">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    @php
                                        $progress = match($order->status) {
                                            'pending' => 20,
                                            'assigned' => 40,
                                            'picked_up' => 60,
                                            'in_transit' => 80,
                                            default => 0
                                        };
                                    @endphp
                                    <div class="bg-indigo-600 h-2 rounded-full transition-all duration-500" style="width: {{ $progress }}%"></div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8 flex justify-center">
                {{ $orders->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
                <div class="max-w-md mx-auto">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-shopping-bag text-gray-400 text-3xl"></i>
                    </div>
                    <h2 class="text-2xl font-semibold text-gray-900 mb-2">No orders yet</h2>
                    <p class="text-gray-600 mb-8">You haven't placed any orders yet. Start shopping to see your orders here!</p>
                    <a href="{{ route('products.index') }}"
                       class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-md transition duration-300">
                        <i class="fas fa-shopping-cart mr-2"></i>
                        Start Shopping
                    </a>
                </div>
            </div>
        @endif
    </div>
</x-customer-layout>