<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Customer Portal</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gradient-to-br from-blue-50 via-white to-purple-50 min-h-screen">
    <div class="min-h-screen flex flex-col">
        <!-- Customer Navigation -->
        <nav class="bg-white/95 backdrop-blur-lg shadow-lg border-b border-white/30 fixed top-0 left-0 right-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <!-- Logo -->
                        <div class="flex-shrink-0 flex items-center">
                            <a href="{{ route('dashboard') }}" class="text-2xl font-bold text-transparent bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text hover:from-indigo-700 hover:to-purple-700 transition-all duration-300">
                                <i class="fas fa-shopping-bag mr-2 text-indigo-600"></i>
                                ShopHub
                            </a>
                        </div>

                        <!-- Desktop Search -->
                        <form action="{{ route('products.index') }}" method="GET" class="hidden md:flex items-center ml-6">
                            <div class="relative">
                                <input type="text" name="search" placeholder="Search products..."
                                        value="{{ request('search') }}"
                                        class="w-56 pl-4 pr-10 py-2 bg-white/70 backdrop-blur-sm border border-gray-200 rounded-full focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent shadow-sm transition-all duration-300">
                                <button type="submit" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-indigo-600 transition-colors duration-200">
                                    <i class="fas fa-search text-sm"></i>
                                </button>
                            </div>
                        </form>

                        <!-- Navigation Links - Hidden on mobile, only menu button visible -->
                        <div class="hidden md:flex items-center space-x-1 ml-4 md:ml-10 flex-wrap">
                            <a href="{{ route('dashboard') }}" class="relative px-3 py-2 rounded-lg text-sm font-medium transition-all duration-300 {{ request()->routeIs('dashboard') ? 'text-indigo-600 bg-indigo-50' : 'text-gray-700 hover:text-indigo-600 hover:bg-indigo-50' }}">
                                <i class="fas fa-home mr-1"></i>Home
                                @if(request()->routeIs('dashboard'))
                                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-1 h-1 bg-indigo-600 rounded-full"></div>
                                @endif
                            </a>
                            <a href="{{ route('products.index') }}" class="relative px-3 py-2 rounded-lg text-sm font-medium transition-all duration-300 {{ request()->routeIs('products.*') ? 'text-indigo-600 bg-indigo-50' : 'text-gray-700 hover:text-indigo-600 hover:bg-indigo-50' }}">
                                <i class="fas fa-box mr-1"></i>Products
                                @if(request()->routeIs('products.*'))
                                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-1 h-1 bg-indigo-600 rounded-full"></div>
                                @endif
                            </a>
                            <a href="{{ route('cart.index') }}" class="relative px-3 py-2 rounded-lg text-sm font-medium transition-all duration-300 {{ request()->routeIs('cart.*') ? 'text-indigo-600 bg-indigo-50' : 'text-gray-700 hover:text-indigo-600 hover:bg-indigo-50' }}">
                                <i class="fas fa-shopping-cart mr-1"></i>Cart
                                @if(auth()->check() && auth()->user()->cartItems->count() > 0)
                                    <span class="ml-1 bg-gradient-to-r from-red-500 to-pink-500 text-white text-xs rounded-full px-1.5 py-0.5 font-bold shadow-lg animate-pulse">{{ auth()->user()->cartItems->count() }}</span>
                                @endif
                                @if(request()->routeIs('cart.*'))
                                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-1 h-1 bg-indigo-600 rounded-full"></div>
                                @endif
                            </a>
                            <a href="{{ route('orders.index') }}" class="relative px-3 py-2 rounded-lg text-sm font-medium transition-all duration-300 {{ request()->routeIs('orders.*') ? 'text-indigo-600 bg-indigo-50' : 'text-gray-700 hover:text-indigo-600 hover:bg-indigo-50' }}">
                                <i class="fas fa-list mr-1"></i>Orders
                                @if(request()->routeIs('orders.*'))
                                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-1 h-1 bg-indigo-600 rounded-full"></div>
                                @endif
                            </a>
                            <a href="{{ route('about') }}" class="relative px-3 py-2 rounded-lg text-sm font-medium transition-all duration-300 {{ request()->routeIs('about') ? 'text-indigo-600 bg-indigo-50' : 'text-gray-700 hover:text-indigo-600 hover:bg-indigo-50' }}">
                                <i class="fas fa-info-circle mr-1"></i>About
                                @if(request()->routeIs('about'))
                                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-1 h-1 bg-indigo-600 rounded-full"></div>
                                @endif
                            </a>
                            <a href="{{ route('profile.edit') }}" class="relative px-3 py-2 rounded-lg text-sm font-medium transition-all duration-300 {{ request()->routeIs('profile.*') ? 'text-indigo-600 bg-indigo-50' : 'text-gray-700 hover:text-indigo-600 hover:bg-indigo-50' }}">
                                <i class="fas fa-user mr-1"></i>Profile
                                @if(request()->routeIs('profile.*'))
                                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-1 h-1 bg-indigo-600 rounded-full"></div>
                                @endif
                            </a>
                        </div>
                    </div>

                    <!-- User Info & Logout -->
                    <div class="flex items-center space-x-4">
                        <!-- User Info & Logout -->
                        <div class="flex items-center space-x-3">
                            <div class="hidden lg:flex items-center text-sm">
                                <span class="text-gray-700">Welcome, </span>
                                <span class="font-medium text-indigo-600 ml-1">{{ auth()->user()->name }}</span>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-black hover:bg-gray-800 text-white text-sm font-medium rounded-lg transition duration-300 flex items-center">
                                    <i class="fas fa-sign-out-alt mr-2"></i>
                                    Logout
                                </button>
                            </form>
                        </div>

                        <!-- Mobile menu button -->
                        <div class="md:hidden">
                            <button type="button" class="p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all duration-300" id="mobile-menu-button">
                                <i class="fas fa-bars text-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Mobile menu -->
                <div class="hidden md:hidden border-t border-gray-200 bg-white/95 backdrop-blur-sm" id="mobile-menu">
                    <!-- Mobile Search -->
                    <div class="px-4 py-3 border-b border-gray-100">
                        <form action="{{ route('products.index') }}" method="GET" class="relative">
                            <input type="text" name="search" placeholder="Search products..."
                                    value="{{ request('search') }}"
                                    class="w-full pl-4 pr-10 py-2 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-indigo-600 transition-colors duration-200">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>

                    <div class="px-2 pt-2 pb-3 space-y-1">
                        <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-3 rounded-lg text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition-colors duration-200">
                            <i class="fas fa-home mr-3 text-indigo-500"></i>Home
                        </a>
                        <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-3 rounded-lg text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition-colors duration-200">
                            <i class="fas fa-box mr-3 text-indigo-500"></i>Products
                        </a>
                        <a href="{{ route('cart.index') }}" class="flex items-center px-3 py-3 rounded-lg text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition-colors duration-200">
                            <i class="fas fa-shopping-cart mr-3 text-indigo-500"></i>Cart
                            @if(auth()->check() && auth()->user()->cartItems->count() > 0)
                                <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1">{{ auth()->user()->cartItems->count() }}</span>
                            @endif
                        </a>
                        <a href="{{ route('orders.index') }}" class="flex items-center px-3 py-3 rounded-lg text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition-colors duration-200">
                            <i class="fas fa-list mr-3 text-indigo-500"></i>My Orders
                        </a>
                        <a href="{{ route('about') }}" class="flex items-center px-3 py-3 rounded-lg text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition-colors duration-200">
                            <i class="fas fa-info-circle mr-3 text-indigo-500"></i>About Us
                        </a>
                        <a href="{{ route('profile.edit') }}" class="flex items-center px-3 py-3 rounded-lg text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition-colors duration-200">
                            <i class="fas fa-cog mr-3 text-indigo-500"></i>Settings
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="px-3 py-2">
                            @csrf
                            <button type="submit" class="flex items-center w-full text-left text-base font-medium text-red-600 hover:text-red-700 hover:bg-red-50 transition-colors duration-200 rounded-lg px-3 py-2">
                                <i class="fas fa-sign-out-alt mr-3"></i>Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="flex-1 py-8 @if(request()->routeIs(['about', 'profile.*'])) bg-white @else bg-gradient-to-br from-blue-50 via-white to-purple-50 @endif" style="padding-top: 5rem;">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="bg-gradient-to-r from-gray-100 to-gray-200 text-black">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="space-y-4">
                        <h3 class="text-xl font-bold bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">ShopHub</h3>
                        <p class="text-black text-sm leading-relaxed">Your trusted online marketplace for quality products and seamless shopping experience.</p>
                        <div class="flex space-x-4">
                            <a href="#" class="text-black hover:text-indigo-400 transition-colors duration-200"><i class="fab fa-facebook text-lg"></i></a>
                            <a href="#" class="text-black hover:text-indigo-400 transition-colors duration-200"><i class="fab fa-twitter text-lg"></i></a>
                            <a href="#" class="text-black hover:text-indigo-400 transition-colors duration-200"><i class="fab fa-instagram text-lg"></i></a>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold mb-4 text-black">Quick Links</h4>
                        <ul class="space-y-3 text-sm">
                            <li><a href="{{ route('dashboard') }}" class="text-black hover:text-indigo-400 transition-colors duration-200">Home</a></li>
                            <li><a href="{{ route('dashboard') }}" class="text-black hover:text-indigo-400 transition-colors duration-200">Products</a></li>
                            <li><a href="{{ route('about') }}" class="text-black hover:text-indigo-400 transition-colors duration-200">About Us</a></li>
                            <li><a href="{{ route('cart.index') }}" class="text-black hover:text-indigo-400 transition-colors duration-200">Cart</a></li>
                            <li><a href="{{ route('orders.index') }}" class="text-black hover:text-indigo-400 transition-colors duration-200">My Orders</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold mb-4 text-black">Support</h4>
                        <ul class="space-y-3 text-sm">
                            <li><a href="#" class="text-black hover:text-indigo-400 transition-colors duration-200">Help Center</a></li>
                            <li><a href="#" class="text-black hover:text-indigo-400 transition-colors duration-200">Contact Us</a></li>
                            <li><a href="#" class="text-black hover:text-indigo-400 transition-colors duration-200">Shipping Info</a></li>
                            <li><a href="#" class="text-black hover:text-indigo-400 transition-colors duration-200">Returns</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold mb-4 text-black">Newsletter</h4>
                        <p class="text-black text-sm mb-4">Stay updated with our latest products and offers.</p>
                        <form class="flex">
                            <input type="email" placeholder="Enter email" class="flex-1 px-3 py-2 bg-white border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 text-black placeholder-gray-500">
                            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 rounded-r-lg transition-colors duration-200">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <div class="border-t border-gray-300 mt-8 pt-8 text-center">
                    <p class="text-black text-sm">&copy; 2024 ShopHub. All rights reserved. Made with <i class="fas fa-heart text-red-500 mx-1"></i> for amazing shopping experiences.</p>
                </div>
            </div>
        </footer>
    </div>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileMenuButton = document.getElementById('mobile-menu-button');

            // Don't close if clicking on the menu button or inside the menu
            if (!mobileMenuButton.contains(event.target) && !mobileMenu.contains(event.target)) {
                if (mobileMenu) mobileMenu.classList.add('hidden');
            }
        });

        // Add smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>