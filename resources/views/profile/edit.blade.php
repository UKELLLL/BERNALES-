<x-customer-layout>

<div class="py-16 bg-gradient-to-br from-gray-50 to-white min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-blue-600 rounded-full mb-6 shadow-xl animate-pulse">
                <i class="fas fa-user text-3xl text-white"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-800 mb-4">✨ My Profile</h1>
            <p class="text-xl text-gray-700 font-medium">Manage your account information and preferences with ease</p>
        </div>

        <!-- Success Messages -->
        @if (session('status') === 'profile-updated')
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-200 rounded-2xl p-6 mb-8 flex items-center shadow-lg">
                <div class="w-12 h-12 bg-gradient-to-r from-green-400 to-emerald-500 rounded-full flex items-center justify-center mr-4 shadow-lg">
                    <i class="fas fa-check text-white text-xl"></i>
                </div>
                <div>
                    <p class="text-green-800 font-bold text-lg">🎉 Profile Updated Successfully!</p>
                    <p class="text-green-600 font-medium">Your personal information has been saved.</p>
                </div>
            </div>
        @endif

        @if (session('status') === 'address-updated')
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-2xl p-6 mb-8 flex items-center shadow-lg">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-400 to-indigo-500 rounded-full flex items-center justify-center mr-4 shadow-lg">
                    <i class="fas fa-map-marker-alt text-white text-xl"></i>
                </div>
                <div>
                    <p class="text-blue-800 font-bold text-lg">📍 Address Updated Successfully!</p>
                    <p class="text-blue-600 font-medium">Your shipping address has been updated.</p>
                </div>
            </div>
        @endif

        <!-- Profile Information Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 mb-8 overflow-hidden">
            <div class="bg-indigo-600 px-8 py-6">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-indigo-700 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-user-edit text-white"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-white">👤 Profile Information</h2>
                </div>
                <p class="text-indigo-100 mt-2 font-medium">Update your personal details and account information</p>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="p-8">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-3">
                        <label for="name" class="block text-base font-bold text-indigo-800 flex items-center">
                            <div class="w-8 h-8 bg-indigo-500 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-user text-white text-sm"></i>
                            </div>
                            👤 Full Name
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name) }}"
                                class="w-full px-4 py-4 border-2 border-indigo-200 rounded-xl focus:ring-4 focus:ring-indigo-300 focus:border-indigo-500 transition-all duration-300 bg-indigo-50 hover:bg-indigo-100 text-indigo-900 font-medium placeholder-indigo-400" placeholder="Enter your full name">
                        @error('name')
                            <p class="mt-2 text-sm text-red-600 flex items-center font-semibold bg-red-50 px-3 py-2 rounded-lg">
                                <i class="fas fa-exclamation-triangle mr-2 text-red-500"></i>⚠️ {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="space-y-3">
                        <label for="email" class="block text-base font-bold text-indigo-800 flex items-center">
                            <div class="w-8 h-8 bg-indigo-500 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-envelope text-white text-sm"></i>
                            </div>
                            📧 Email Address
                        </label>
                        <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email) }}"
                                class="w-full px-4 py-4 border-2 border-indigo-200 rounded-xl focus:ring-4 focus:ring-indigo-300 focus:border-indigo-500 transition-all duration-300 bg-indigo-50 hover:bg-indigo-100 text-indigo-900 font-medium placeholder-indigo-400" placeholder="your.email@example.com">
                        @error('email')
                            <p class="mt-2 text-sm text-red-600 flex items-center font-semibold bg-red-50 px-3 py-2 rounded-lg">
                                <i class="fas fa-exclamation-triangle mr-2 text-red-500"></i>⚠️ {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-center mt-8">
                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-4 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 flex items-center text-lg">
                        <i class="fas fa-save mr-3 text-xl"></i>
                        <span>💾 Save My Profile</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Address Information Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 mb-8 overflow-hidden">
            <div class="bg-green-600 px-8 py-6">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-green-700 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-map-marker-alt text-white"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-white">📍 Address Information</h2>
                </div>
                <p class="text-green-100 mt-2 font-medium">Manage your shipping and billing address details</p>
            </div>

            <form method="POST" action="{{ route('profile.update-address') }}" class="p-8">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-3">
                        <label for="address" class="block text-base font-bold text-green-800 flex items-center">
                            <div class="w-8 h-8 bg-gradient-to-r from-green-400 to-teal-500 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-home text-white text-sm"></i>
                            </div>
                            🏠 Street Address
                        </label>
                        <input type="text" name="address" value="{{ old('address', auth()->user()->address) }}"
                                class="w-full px-4 py-4 border-2 border-green-200 rounded-xl focus:ring-4 focus:ring-green-300 focus:border-green-500 transition-all duration-300 bg-green-50 hover:bg-green-100 text-green-900 font-medium placeholder-green-400" placeholder="123 Main Street">
                        @error('address')
                            <p class="mt-2 text-sm text-red-600 flex items-center font-semibold bg-red-50 px-3 py-2 rounded-lg">
                                <i class="fas fa-exclamation-triangle mr-2 text-red-500"></i>⚠️ {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="space-y-3">
                        <label for="phone" class="block text-base font-bold text-green-800 flex items-center">
                            <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-phone text-white text-sm"></i>
                            </div>
                            📱 Phone Number
                        </label>
                        <input type="tel" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                                class="w-full px-4 py-4 border-2 border-green-200 rounded-xl focus:ring-4 focus:ring-green-300 focus:border-green-500 transition-all duration-300 bg-green-50 hover:bg-green-100 text-green-900 font-medium placeholder-green-400" placeholder="+1 (555) 123-4567">
                        @error('phone')
                            <p class="mt-2 text-sm text-red-600 flex items-center font-semibold bg-red-50 px-3 py-2 rounded-lg">
                                <i class="fas fa-exclamation-triangle mr-2 text-red-500"></i>⚠️ {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="space-y-3">
                        <label for="city" class="block text-base font-bold text-green-800 flex items-center">
                            <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-city text-white text-sm"></i>
                            </div>
                            🏙️ City
                        </label>
                        <input type="text" name="city" value="{{ old('city', auth()->user()->city) }}"
                                class="w-full px-4 py-4 border-2 border-green-200 rounded-xl focus:ring-4 focus:ring-green-300 focus:border-green-500 transition-all duration-300 bg-green-50 hover:bg-green-100 text-green-900 font-medium placeholder-green-400" placeholder="Your City">
                        @error('city')
                            <p class="mt-2 text-sm text-red-600 flex items-center font-semibold bg-red-50 px-3 py-2 rounded-lg">
                                <i class="fas fa-exclamation-triangle mr-2 text-red-500"></i>⚠️ {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="space-y-3">
                        <label for="state" class="block text-base font-bold text-green-800 flex items-center">
                            <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-map text-white text-sm"></i>
                            </div>
                            🗺️ State/Province
                        </label>
                        <input type="text" name="state" value="{{ old('state', auth()->user()->state) }}"
                                 class="w-full px-4 py-4 border-2 border-green-200 rounded-xl focus:ring-4 focus:ring-green-300 focus:border-green-500 transition-all duration-300 bg-green-50 hover:bg-green-100 text-green-900 font-medium placeholder-green-400" placeholder="Your State">
                        @error('state')
                            <p class="mt-2 text-sm text-red-600 flex items-center font-semibold bg-red-50 px-3 py-2 rounded-lg">
                                <i class="fas fa-exclamation-triangle mr-2 text-red-500"></i>⚠️ {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="space-y-3">
                        <label for="postal_code" class="block text-base font-bold text-green-800 flex items-center">
                            <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-mailbox text-white text-sm"></i>
                            </div>
                            📬 Postal Code
                        </label>
                        <input type="text" name="postal_code" value="{{ old('postal_code', auth()->user()->postal_code) }}"
                                 class="w-full px-4 py-4 border-2 border-green-200 rounded-xl focus:ring-4 focus:ring-green-300 focus:border-green-500 transition-all duration-300 bg-green-50 hover:bg-green-100 text-green-900 font-medium placeholder-green-400" placeholder="12345">
                        @error('postal_code')
                            <p class="mt-2 text-sm text-red-600 flex items-center font-semibold bg-red-50 px-3 py-2 rounded-lg">
                                <i class="fas fa-exclamation-triangle mr-2 text-red-500"></i>⚠️ {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="space-y-3">
                        <label for="country" class="block text-base font-bold text-green-800 flex items-center">
                            <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-globe text-white text-sm"></i>
                            </div>
                            🌍 Country
                        </label>
                        <input type="text" name="country" value="{{ old('country', auth()->user()->country) }}"
                                 class="w-full px-4 py-4 border-2 border-green-200 rounded-xl focus:ring-4 focus:ring-green-300 focus:border-green-500 transition-all duration-300 bg-green-50 hover:bg-green-100 text-green-900 font-medium placeholder-green-400" placeholder="Your Country">
                        @error('country')
                            <p class="mt-2 text-sm text-red-600 flex items-center font-semibold bg-red-50 px-3 py-2 rounded-lg">
                                <i class="fas fa-exclamation-triangle mr-2 text-red-500"></i>⚠️ {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-center mt-8">
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 flex items-center text-lg">
                        <i class="fas fa-map-marker-alt mr-3 text-xl"></i>
                        <span>📍 Update My Address</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Password Update Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 mb-8 overflow-hidden">
            <div class="bg-gradient-to-r from-purple-600 to-indigo-600 px-8 py-6">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-shield-alt text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">🔐 Security Settings</h2>
                        <p class="text-purple-100 mt-1 font-medium">Update your password to keep your account secure</p>
                    </div>
                </div>
            </div>
            <div class="p-8">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <!-- Delete Account Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-red-200 overflow-hidden">
            <div class="bg-red-600 px-8 py-6">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-red-700 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-exclamation-triangle text-white"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-white">⚠️ Danger Zone</h2>
                </div>
                <p class="text-red-100 mt-2 font-medium">Irreversible action - proceed with extreme caution</p>
            </div>
            <div class="p-8">
                <div class="bg-red-50 border border-red-200 rounded-xl p-6 mb-6">
                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center mr-3 mt-0.5">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-red-800 mb-2">Delete Account</h3>
                            <p class="text-red-700 mb-4">Once your account is deleted, all of its resources and data will be permanently deleted. This action cannot be undone.</p>
                        </div>
                    </div>
                </div>
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</div>

</x-customer-layout>
