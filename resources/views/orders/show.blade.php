<x-customer-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Order Details</h1>
            <p class="text-gray-600">Order #{{ $order->id }} • Placed on {{ $order->created_at->format('M j, Y \a\t g:i A') }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Order Tracking -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-route text-blue-600 mr-2"></i>
                        Order Tracking
                    </h2>

                    <div class="space-y-4">
                        @php
                            $statuses = ['pending' => ['label' => 'Order Placed', 'icon' => 'fas fa-shopping-cart', 'color' => 'gray'],
                                        'assigned' => ['label' => 'Assigned to Rider', 'icon' => 'fas fa-user-check', 'color' => 'blue'],
                                        'picked_up' => ['label' => 'Picked Up', 'icon' => 'fas fa-box-open', 'color' => 'yellow'],
                                        'in_transit' => ['label' => 'In Transit', 'icon' => 'fas fa-truck', 'color' => 'orange'],
                                        'delivered' => ['label' => 'Delivered', 'icon' => 'fas fa-check-circle', 'color' => 'green']];

                            $currentStatusIndex = array_search($order->status, array_keys($statuses));
                        @endphp

                        @foreach($statuses as $statusKey => $statusInfo)
                            @php
                                $isCompleted = array_search($statusKey, array_keys($statuses)) <= $currentStatusIndex;
                                $isCurrent = $statusKey === $order->status;
                            @endphp
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $isCompleted ? 'bg-' . $statusInfo['color'] . '-100 text-' . $statusInfo['color'] . '-600' : 'bg-gray-100 text-gray-400' }}">
                                        <i class="{{ $statusInfo['icon'] }}"></i>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-sm font-medium {{ $isCompleted ? 'text-gray-900' : 'text-gray-500' }}">
                                            {{ $statusInfo['label'] }}
                                        </h3>
                                        @if($isCurrent)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                Current
                                            </span>
                                        @elseif($isCompleted)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Completed
                                            </span>
                                        @endif
                                    </div>
                                    @if($isCurrent && $order->updated_at != $order->created_at)
                                        <p class="text-xs text-gray-500 mt-1">
                                            Updated {{ $order->updated_at->diffForHumans() }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                            @if($statusKey !== 'delivered')
                                <div class="ml-5 w-px h-8 {{ array_search($statusKey, array_keys($statuses)) < $currentStatusIndex ? 'bg-green-500' : 'bg-gray-200' }}"></div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Order Items -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-box text-green-600 mr-2"></i>
                        Order Items
                    </h2>

                    <div class="space-y-4">
                        @if($order->orderItems && $order->orderItems->count() > 0)
                            @foreach($order->orderItems as $item)
                                <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                                    <div class="flex-shrink-0 w-20 h-20 bg-gray-200 rounded-lg overflow-hidden shadow-sm">
                                        @if($item->product && $item->product->image && file_exists(public_path('storage/' . $item->product->image)))
                                            <img src="{{ asset('storage/' . $item->product->image) }}"
                                                 alt="{{ $item->product->name }}"
                                                 class="w-full h-full object-cover hover:scale-105 transition-transform duration-200">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <i class="fas fa-image text-gray-400 text-2xl"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-sm font-medium text-gray-900">{{ $item->product ? $item->product->name : 'Product' }}</h3>
                                        <p class="text-sm text-gray-600">Quantity: {{ $item->quantity }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900">₱{{ number_format($item->price * $item->quantity, 2) }}</p>
                                        <p class="text-xs text-gray-600">₱{{ number_format($item->price, 2) }} each</p>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-8">
                                <i class="fas fa-box-open text-4xl text-gray-300 mb-4"></i>
                                <p class="text-gray-600">{{ $order->items_description }}</p>
                            </div>
                        @endif
                    </div>

                    <div class="border-t border-gray-200 mt-6 pt-6">
                        <div class="flex justify-between items-center text-lg font-semibold">
                            <span>Total Amount:</span>
                            <span class="text-green-600">₱{{ number_format($order->estimated_value ?? 0, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-8">
                <!-- Delivery Information -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-map-marker-alt text-red-600 mr-2"></i>
                        Delivery Information
                    </h2>

                    <div class="space-y-4">
                        <div>
                            <h3 class="text-sm font-medium text-gray-900 mb-1">Pickup Location</h3>
                            <p class="text-sm text-gray-600">{{ $order->pickup_location }}</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-900 mb-1">Delivery Address</h3>
                            <p class="text-sm text-gray-600">{{ $order->delivery_location }}</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-900 mb-1">Recipient</h3>
                            <p class="text-sm text-gray-600">{{ $order->recipient_name }}</p>
                            <p class="text-sm text-gray-600">{{ $order->recipient_phone }}</p>
                        </div>

                        @if($order->special_instructions)
                            <div>
                                <h3 class="text-sm font-medium text-gray-900 mb-1">Special Instructions</h3>
                                <p class="text-sm text-gray-600">{{ $order->special_instructions }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Order Status Update (Only for Riders and Admins) -->
                @if(auth()->guard('admin')->check() || (auth()->check() && auth()->user()->role === 'rider'))
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-edit text-purple-600 mr-2"></i>
                            Update Order Status
                        </h2>

                        <form action="{{ route('driver.orders.update-status', $order) }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Order Status</label>
                                <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Order Placed</option>
                                    <option value="assigned" {{ $order->status == 'assigned' ? 'selected' : '' }}>Assigned to Rider</option>
                                    <option value="picked_up" {{ $order->status == 'picked_up' ? 'selected' : '' }}>Picked Up</option>
                                    <option value="in_transit" {{ $order->status == 'in_transit' ? 'selected' : '' }}>In Transit</option>
                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>

                            <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-300">
                                <i class="fas fa-save mr-2"></i>Update Status
                            </button>
                        </form>
                    </div>
                @endif

                <!-- Order Summary -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                        Order Summary
                    </h2>

                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Order ID:</span>
                            <span class="text-sm font-medium">#{{ $order->id }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Order Date:</span>
                            <span class="text-sm font-medium">{{ $order->created_at->format('M j, Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Status:</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($order->status == 'pending') bg-gray-100 text-gray-800
                                @elseif($order->status == 'assigned') bg-blue-100 text-blue-800
                                @elseif($order->status == 'picked_up') bg-yellow-100 text-yellow-800
                                @elseif($order->status == 'in_transit') bg-orange-100 text-orange-800
                                @elseif($order->status == 'delivered') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </div>
                        @if($order->rider)
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Assigned Rider:</span>
                                <span class="text-sm font-medium">{{ $order->rider->name }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Cancel Order Button (Only for customers and cancellable orders) -->
                    @if(auth()->check() && !auth()->guard('admin')->check() && auth()->user()->role !== 'rider' && in_array($order->status, ['pending', 'assigned']))
                        <div class="border-t border-gray-200 mt-6 pt-6">
                            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                <h3 class="text-sm font-medium text-red-800 mb-2">Cancel Order</h3>
                                <p class="text-xs text-red-600 mb-4">You can cancel this order if it hasn't been picked up yet.</p>
                                <form action="{{ route('orders.cancel', $order) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition duration-300">
                                        <i class="fas fa-times mr-2"></i>Cancel Order
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-customer-layout>