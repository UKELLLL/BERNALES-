<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <i class="fas fa-plus-circle mr-2"></i>{{ __('Place New Order') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="pickup_location" class="block text-sm font-medium mb-2">
                                    <i class="fas fa-map-marker-alt text-red-500 mr-2"></i>Pickup Location
                                </label>
                                <input type="text" name="pickup_location" id="pickup_location"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="Enter pickup address" required>
                            </div>

                            <div>
                                <label for="delivery_location" class="block text-sm font-medium mb-2">
                                    <i class="fas fa-map-marker-alt text-blue-500 mr-2"></i>Delivery Location
                                </label>
                                <input type="text" name="delivery_location" id="delivery_location"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="Enter delivery address" required>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label for="items_description" class="block text-sm font-medium mb-2">
                                <i class="fas fa-box text-yellow-500 mr-2"></i>Items Description
                            </label>
                            <textarea name="items_description" id="items_description" rows="4"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                      placeholder="Describe the items to be delivered" required></textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="estimated_value" class="block text-sm font-medium mb-2">
                                    <i class="fas fa-dollar-sign text-green-500 mr-2"></i>Estimated Value (Optional)
                                </label>
                                <input type="number" step="0.01" name="estimated_value" id="estimated_value"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="0.00">
                            </div>

                            <div>
                                <label for="recipient_name" class="block text-sm font-medium mb-2">
                                    <i class="fas fa-user text-purple-500 mr-2"></i>Recipient Name
                                </label>
                                <input type="text" name="recipient_name" id="recipient_name"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="Full name of recipient" required>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label for="recipient_phone" class="block text-sm font-medium mb-2">
                                <i class="fas fa-phone text-indigo-500 mr-2"></i>Recipient Phone
                            </label>
                            <input type="tel" name="recipient_phone" id="recipient_phone"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   placeholder="+1 (555) 123-4567" required>
                        </div>

                        <div class="mb-8">
                            <label for="special_instructions" class="block text-sm font-medium mb-2">
                                <i class="fas fa-sticky-note text-orange-500 mr-2"></i>Special Instructions (Optional)
                            </label>
                            <textarea name="special_instructions" id="special_instructions" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                      placeholder="Any special handling instructions..."></textarea>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition duration-300">
                                <i class="fas fa-paper-plane mr-2"></i>Place Order
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>