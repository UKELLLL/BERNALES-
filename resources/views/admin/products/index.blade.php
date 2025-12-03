<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <i class="fas fa-box mr-2"></i>{{ __('Products Management') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 sm:p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-4 sm:mb-6 gap-4">
                        <h3 class="text-lg font-semibold">All Products ({{ $products->count() }})</h3>
                        <a href="{{ route('admin.products.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg shadow-lg transition duration-300 text-center">
                            <i class="fas fa-plus mr-2"></i>Add New Product
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                        @forelse($products as $product)
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 shadow-md">
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0">
                                        @if($product->image && file_exists(public_path('storage/' . $product->image)))
                                            <img src="{{ asset('storage/' . $product->image) }}"
                                                 alt="{{ $product->name }}"
                                                 class="w-20 h-20 object-cover rounded-lg border border-gray-200"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            <div class="w-20 h-20 bg-gray-300 rounded-lg border border-gray-200 flex items-center justify-center" style="display: none;">
                                                <i class="fas fa-image text-gray-500 text-2xl"></i>
                                            </div>
                                        @else
                                            <div class="w-20 h-20 bg-gray-300 rounded-lg border border-gray-200 flex items-center justify-center">
                                                <i class="fas fa-image text-gray-500 text-2xl"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-lg font-semibold text-gray-900 dark:text-white truncate">{{ $product->name }}</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-300">{{ $product->category }}</p>
                                        <p class="text-lg font-bold text-green-600 dark:text-green-400">${{ number_format($product->price, 2) }}</p>
                                        <p class="text-sm text-gray-600 dark:text-gray-300">Stock: {{ $product->stock }}</p>
                                        <div class="mt-3 flex space-x-2">
                                            <a href="{{ route('admin.products.edit', $product) }}" class="bg-blue-500 hover:bg-blue-700 text-white text-sm px-3 py-1 rounded">
                                                <i class="fas fa-edit mr-1"></i>Edit
                                            </a>
                                            <form action="{{ route('admin.products.delete', $product) }}" method="POST" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white text-sm px-3 py-1 rounded">
                                                    <i class="fas fa-trash mr-1"></i>Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full text-center py-12">
                                <i class="fas fa-box-open text-6xl text-gray-400 mb-4"></i>
                                <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-400 mb-2">No Products Found</h3>
                                <p class="text-gray-500 dark:text-gray-500 mb-6">Get started by adding your first product.</p>
                                <a href="{{ route('admin.products.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    <i class="fas fa-plus mr-2"></i>Add First Product
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>