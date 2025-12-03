<x-admin-layout>

    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6 mb-4 sm:mb-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4 sm:p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex items-center mb-4">
                            <i class="fas fa-box text-3xl text-purple-500 mr-4"></i>
                            <div>
                                <h3 class="text-lg font-semibold">Total Products</h3>
                                <p class="text-2xl font-bold">{{ \App\Models\Product::count() }}</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.products') }}" class="inline-block bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">Manage Products</a>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4 sm:p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex items-center mb-4">
                            <i class="fas fa-clipboard-list text-3xl text-blue-500 mr-4"></i>
                            <div>
                                <h3 class="text-lg font-semibold">Total Orders</h3>
                                <p class="text-2xl font-bold">{{ $orders->count() }}</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.orders') }}" class="inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Manage Orders</a>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4 sm:p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex items-center mb-4">
                            <i class="fas fa-users text-3xl text-green-500 mr-4"></i>
                            <div>
                                <h3 class="text-lg font-semibold">Total Drivers</h3>
                                <p class="text-2xl font-bold">{{ $drivers->count() }}</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.drivers') }}" class="inline-block bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Manage Drivers</a>
                    </div>
                </div>
            </div>

            <!-- Product Sales Analytics -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 mb-4 sm:mb-6">
                <!-- Total Revenue -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4 sm:p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex items-center mb-4">
                            <i class="fas fa-dollar-sign text-3xl text-green-500 mr-4"></i>
                            <div>
                                <h3 class="text-lg font-semibold">Total Revenue</h3>
                                <p class="text-2xl font-bold">${{ number_format($totalRevenue, 2) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Selling Products -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4 sm:p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-semibold mb-4"><i class="fas fa-trophy mr-2 text-yellow-500"></i>Top Selling Products</h3>
                        <div class="space-y-3">
                            @forelse($topSellingProducts as $item)
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium">{{ $item->product->name ?? 'Unknown Product' }}</p>
                                        <p class="text-sm text-gray-600">{{ $item->total_sold }} units sold</p>
                                    </div>
                                    <span class="text-green-600 font-bold">${{ number_format($item->total_revenue, 2) }}</span>
                                </div>
                            @empty
                                <p class="text-gray-500">No sales data available</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Low Stock Alert & Monthly Sales -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 mb-4 sm:mb-6">
                <!-- Low Stock Products -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4 sm:p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-semibold mb-4"><i class="fas fa-exclamation-triangle mr-2 text-red-500"></i>Low Stock Alert</h3>
                        <div class="space-y-3">
                            @forelse($lowStockProducts as $product)
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium">{{ $product->name }}</p>
                                        <p class="text-sm text-gray-600">{{ $product->category }}</p>
                                    </div>
                                    <span class="text-red-600 font-bold">{{ $product->stock }} left</span>
                                </div>
                            @empty
                                <p class="text-gray-500">All products are well stocked</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Monthly Sales Trend -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4 sm:p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-semibold mb-4"><i class="fas fa-chart-line mr-2 text-blue-500"></i>Monthly Sales (Last 6 Months)</h3>
                        <div class="space-y-3">
                            @forelse($monthlySales as $month)
                                <div class="flex justify-between items-center">
                                    <span class="font-medium">{{ \Carbon\Carbon::createFromFormat('Y-m', $month->month)->format('M Y') }}</span>
                                    <div class="text-right">
                                        <p class="font-bold text-green-600">${{ number_format($month->revenue, 2) }}</p>
                                        <p class="text-sm text-gray-600">{{ $month->items_sold }} items</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500">No sales data available</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 sm:p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-xl font-semibold mb-4"><i class="fas fa-list mr-2"></i>Recent Orders</h3>
                    <div class="space-y-4">
                        @foreach($orders->take(5) as $order)
                            <div class="border-l-4 border-blue-500 pl-4 py-2">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-semibold">Order #{{ $order->id }}</p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $order->user->name }} - {{ $order->pickup_location }} to {{ $order->delivery_location }}</p>
                                        <span class="inline-block px-2 py-1 text-xs rounded-full
                                            @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($order->status == 'assigned') bg-blue-100 text-blue-800
                                            @elseif($order->status == 'picked_up') bg-purple-100 text-purple-800
                                            @elseif($order->status == 'in_transit') bg-orange-100 text-orange-800
                                            @elseif($order->status == 'delivered') bg-green-100 text-green-800
                                            @else bg-red-100 text-red-800 @endif">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>
                                    @if(!$order->rider)
                                        <form action="{{ route('admin.orders.assign-rider', $order) }}" method="POST" class="inline">
                                            @csrf
                                            <select name="rider_id" class="text-sm border rounded px-2 py-1">
                                                @foreach($drivers as $driver)
                                                    <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white text-sm px-3 py-1 rounded ml-2">Assign</button>
                                        </form>
                                    @else
                                        <span class="text-sm text-green-600">Assigned to {{ $order->rider->name }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>