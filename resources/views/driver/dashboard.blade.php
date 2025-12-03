<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white p-6 rounded-lg shadow-lg">
            <h2 class="font-bold text-2xl leading-tight flex items-center">
                <i class="fas fa-truck mr-3 text-3xl"></i>{{ __('Driver Dashboard') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 overflow-hidden shadow-xl sm:rounded-xl">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-2xl font-bold mb-8 text-gray-800 dark:text-gray-200"><i class="fas fa-route mr-3 text-blue-500"></i>My Deliveries</h3>
                    @if($orders->count() > 0)
                        <div class="space-y-6">
                            @foreach($orders as $order)
                                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 hover:shadow-2xl transition-all duration-300 border border-gray-200 dark:border-gray-700 hover:border-blue-300">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <h4 class="text-lg font-semibold">Order #{{ $order->id }}</h4>
                                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">{{ $order->user->name }}</p>
                                        </div>
                                        <span class="inline-block px-3 py-1 text-sm rounded-full
                                            @if($order->status == 'assigned') bg-blue-100 text-blue-800
                                            @elseif($order->status == 'picked_up') bg-purple-100 text-purple-800
                                            @elseif($order->status == 'in_transit') bg-orange-100 text-orange-800
                                            @elseif($order->status == 'delivered') bg-green-100 text-green-800
                                            @elseif($order->status == 'misplaced') bg-red-100 text-red-800
                                            @elseif($order->status == 'returned') bg-yellow-100 text-yellow-800
                                            @elseif($order->status == 'cancelled') bg-gray-100 text-gray-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <i class="fas fa-map-marker-alt text-red-500 mr-2"></i>
                                            <strong>Pickup:</strong> {{ $order->pickup_location }}
                                        </div>
                                        <div>
                                            <i class="fas fa-map-marker-alt text-blue-500 mr-2"></i>
                                            <strong>Delivery:</strong> {{ $order->delivery_location }}
                                        </div>
                                        <div>
                                            <i class="fas fa-box text-yellow-500 mr-2"></i>
                                            <strong>Items:</strong> {{ $order->items_description }}
                                        </div>
                                        <div>
                                            <i class="fas fa-user text-green-500 mr-2"></i>
                                            <strong>Recipient:</strong> {{ $order->recipient_name }} ({{ $order->recipient_phone }})
                                        </div>
                                    </div>

                                    @if($order->special_instructions)
                                        <div class="mb-4">
                                            <i class="fas fa-sticky-note text-orange-500 mr-2"></i>
                                            <strong>Special Instructions:</strong> {{ $order->special_instructions }}
                                        </div>
                                    @endif

                                    <form action="{{ route('driver.orders.update-status', $order) }}" method="POST" class="mt-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                                        @csrf
                                        <div class="flex items-end space-x-4">
                                            <div class="flex-1">
                                                <label for="status-{{ $order->id }}" class="block text-sm font-medium text-gray-700 mb-2">Update Status</label>
                                                <select name="status" id="status-{{ $order->id }}" class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                                    @if($order->status == 'assigned')
                                                        <option value="picked_up">🚚 Picked Up</option>
                                                    @elseif($order->status == 'picked_up')
                                                        <option value="in_transit">🚛 In Transit</option>
                                                    @elseif($order->status == 'in_transit')
                                                        <option value="delivered">✅ Delivered</option>
                                                    @endif
                                                    <option value="misplaced">❌ Misplaced</option>
                                                    <option value="returned">↩️ Returned</option>
                                                    <option value="cancelled">🚫 Cancelled</option>
                                                </select>
                                            </div>
                                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 flex items-center text-base">
                                                <i class="fas fa-check-circle mr-2"></i>Update Status
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-16">
                            <i class="fas fa-truck text-8xl text-gray-300 mb-6"></i>
                            <p class="text-2xl text-gray-500 mb-2">No assigned deliveries at the moment.</p>
                            <p class="text-gray-400">Check back later for new orders.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>