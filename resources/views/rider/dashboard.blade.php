<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Delivery Dashboard') }}
            </h2>
            <div class="flex items-center space-x-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                    <i class="fas fa-circle text-green-500 mr-2 animate-pulse"></i>
                    Online
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Section -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-xl shadow-lg mb-8 overflow-hidden">
                <div class="px-8 py-8 text-white">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-4">
                                <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <h1 class="text-2xl font-bold">Welcome back, {{ auth()->user()->name }}!</h1>
                                    <p class="text-blue-100">Delivery Driver Dashboard</p>
                                </div>
                            </div>
                            <p class="text-blue-100 mb-4">Ready to deliver? Check your assigned orders below.</p>
                            <div class="flex items-center space-x-4">
                                <div class="flex items-center bg-white bg-opacity-20 rounded-lg px-3 py-2">
                                    <i class="fas fa-calendar text-blue-200 mr-2"></i>
                                    <span class="text-sm font-medium">{{ now()->format('l, F j, Y') }}</span>
                                </div>
                                <div class="flex items-center bg-white bg-opacity-20 rounded-lg px-3 py-2">
                                    <i class="fas fa-truck text-blue-200 mr-2"></i>
                                    <span class="text-sm font-medium">{{ $orders->count() }} Active Orders</span>
                                </div>
                            </div>
                        </div>
                        <div class="hidden lg:block">
                            <i class="fas fa-shipping-fast text-6xl text-white opacity-20"></i>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-md rounded-lg border border-gray-200 hover:shadow-lg transition-shadow duration-200">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Total Orders</p>
                                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $orders->count() }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-blue-100">
                                <i class="fas fa-clipboard-list text-xl text-blue-600"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-md rounded-lg border border-gray-200 hover:shadow-lg transition-shadow duration-200">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Completed</p>
                                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $orders->where('status', 'delivered')->count() }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-green-100">
                                <i class="fas fa-check-circle text-xl text-green-600"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-md rounded-lg border border-gray-200 hover:shadow-lg transition-shadow duration-200">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">In Progress</p>
                                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $orders->whereIn('status', ['assigned', 'picked_up', 'in_transit'])->count() }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-orange-100">
                                <i class="fas fa-shipping-fast text-xl text-orange-600"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-md rounded-lg border border-gray-200 hover:shadow-lg transition-shadow duration-200">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Earnings</p>
                                <p class="text-3xl font-bold text-gray-900 mt-2">${{ number_format($orders->where('status', 'delivered')->sum('total'), 2) }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-purple-100">
                                <i class="fas fa-dollar-sign text-xl text-purple-600"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-gray-50 rounded-lg shadow-md border border-gray-200 mb-8">
                <div class="px-6 py-4 border-b border-gray-200 bg-white">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-bolt text-yellow-500 mr-2"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <button class="group flex items-center justify-center px-6 py-4 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200 transform hover:scale-105">
                            <i class="fas fa-play-circle mr-3 text-lg group-hover:animate-pulse"></i>
                            <span>Go Online</span>
                        </button>
                        <button class="group flex items-center justify-center px-6 py-4 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200 transform hover:scale-105">
                            <i class="fas fa-map-marked-alt mr-3 text-lg group-hover:animate-bounce"></i>
                            <span>View Map</span>
                        </button>
                        <button class="group flex items-center justify-center px-6 py-4 bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200 transform hover:scale-105">
                            <i class="fas fa-history mr-3 text-lg group-hover:animate-pulse"></i>
                            <span>Delivery History</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- My Deliveries -->
            <div class="bg-gray-50 overflow-hidden shadow-md rounded-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 bg-white">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="p-2 rounded-lg bg-blue-100 mr-3">
                                <i class="fas fa-truck text-blue-600"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">My Deliveries</h3>
                                <p class="text-sm text-gray-600">Manage your assigned orders</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                <i class="fas fa-list mr-1"></i>
                                {{ $orders->count() }} orders
                            </span>
                            <button class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white text-sm font-semibold rounded-lg shadow-md hover:shadow-lg transition-all duration-200 transform hover:scale-105">
                                <i class="fas fa-plus mr-2"></i>
                                New Delivery
                            </button>
                        </div>
                    </div>
                </div>
                <div class="p-6">

                    @if($orders->count() > 0)
                        <div class="space-y-6">
                            @foreach($orders as $order)
                                <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow duration-200">
                                    <!-- Order Header -->
                                    <div class="flex items-start justify-between mb-4">
                                        <div>
                                            <h4 class="text-lg font-semibold text-gray-900">
                                                Order #{{ $order->id }}
                                            </h4>
                                            <p class="text-sm text-gray-600">
                                                {{ $order->created_at->format('M j, Y \a\t g:i A') }}
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                                @if($order->status == 'assigned') bg-blue-100 text-blue-800
                                                @elseif($order->status == 'picked_up') bg-yellow-100 text-yellow-800
                                                @elseif($order->status == 'in_transit') bg-orange-100 text-orange-800
                                                @elseif($order->status == 'delivered') bg-green-100 text-green-800
                                                @else bg-gray-100 text-gray-800 @endif">
                                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                            </span>
                                            <p class="text-lg font-bold text-green-600 mt-2">${{ number_format($order->total, 2) }}</p>
                                        </div>
                                    </div>

                                    <!-- Customer Info -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div class="flex items-center">
                                            <i class="fas fa-user text-gray-500 mr-3"></i>
                                            <div>
                                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $order->user->name }}</p>
                                                <p class="text-xs text-gray-600 dark:text-gray-400">Customer</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center">
                                            <i class="fas fa-phone text-gray-500 mr-3"></i>
                                            <div>
                                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $order->phone }}</p>
                                                <p class="text-xs text-gray-600 dark:text-gray-400">Phone</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Delivery Address -->
                                    <div class="mb-4">
                                        <div class="flex items-start">
                                            <i class="fas fa-map-marker-alt text-red-500 mr-3 mt-1"></i>
                                            <div>
                                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">Delivery Address</p>
                                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $order->address }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Order Items -->
                                    <div class="mb-4">
                                        <h5 class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-2 flex items-center">
                                            <i class="fas fa-box mr-2 text-gray-500"></i>
                                            Order Items
                                        </h5>
                                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                            @foreach($order->orderItems as $item)
                                                <div class="flex justify-between items-center py-1">
                                                    <span class="text-sm text-gray-900 dark:text-gray-100">{{ $item->product->name }}</span>
                                                    <span class="text-sm text-gray-600 dark:text-gray-400">Qty: {{ $item->quantity }} × ${{ number_format($item->price, 2) }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <!-- Status Update Form -->
                                    @if(in_array($order->status, ['assigned', 'picked_up', 'in_transit']))
                                        <div class="border-t border-gray-200 pt-4 mt-4">
                                            <form action="{{ route('driver.orders.update-status', $order) }}" method="POST" class="flex items-end space-x-4">
                                                @csrf
                                                <div class="flex-1">
                                                    <label for="status-{{ $order->id }}" class="block text-sm font-medium text-gray-700 mb-1">
                                                        Update Status
                                                    </label>
                                                    <select name="status" id="status-{{ $order->id }}"
                                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white text-gray-900">
                                                        @if($order->status == 'assigned')
                                                            <option value="picked_up">Picked Up</option>
                                                        @elseif($order->status == 'picked_up')
                                                            <option value="in_transit">In Transit</option>
                                                        @elseif($order->status == 'in_transit')
                                                            <option value="delivered">Delivered</option>
                                                        @endif
                                                    </select>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <button type="submit" class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold py-2.5 px-5 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 transform hover:scale-105 flex items-center">
                                                        <i class="fas fa-save mr-2"></i>
                                                        Update Status
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-12">
                            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-truck text-3xl text-gray-400"></i>
                            </div>
                            <h3 class="text-xl font-medium text-gray-900 mb-2">No deliveries assigned</h3>
                            <p class="text-gray-600">You don't have any orders to deliver at the moment.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>