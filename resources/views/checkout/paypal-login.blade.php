<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in to your PayPal account</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-white">
    <!-- PayPal Header -->
    <header class="bg-[#0070ba] px-4 py-3">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <div class="flex items-center">
                <i class="fab fa-paypal text-white text-2xl mr-2"></i>
                <span class="text-white font-bold text-xl">PayPal</span>
            </div>
            <div class="hidden md:flex items-center space-x-6">
                <a href="#" class="text-white text-sm hover:underline">Personal</a>
                <a href="#" class="text-white text-sm hover:underline">Business</a>
                <a href="#" class="text-white text-sm hover:underline">Developer</a>
                <a href="#" class="text-white text-sm hover:underline">Help</a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="min-h-screen bg-gray-100">
        <div class="max-w-md mx-auto pt-8 px-4">
            <!-- Logo and Title -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-[#0070ba] rounded-full mb-4">
                    <i class="fab fa-paypal text-white text-2xl"></i>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Log in to your PayPal account</h1>
            </div>

            <!-- Login Form -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-300 p-6">
                <form action="{{ route('checkout.paypal.success') }}" method="GET" class="space-y-4">
                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                            Email or mobile number
                        </label>
                        <input id="email" name="email" type="email" autocomplete="email" required
                            class="w-full px-3 py-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-900 placeholder-gray-500"
                            placeholder="Email or mobile number">
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                            Password
                        </label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                            class="w-full px-3 py-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-900 placeholder-gray-500"
                            placeholder="Password">
                    </div>

                    <!-- Login Button -->
                    <button type="submit"
                        class="w-full bg-[#0070ba] hover:bg-[#003087] text-white font-bold py-3 px-4 rounded transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Log In
                    </button>

                    <!-- Links -->
                    <div class="text-center space-y-2">
                        <a href="#" class="text-sm text-[#0070ba] hover:underline">Having trouble logging in?</a>
                        <div class="text-sm text-gray-600">
                            New to PayPal?
                            <a href="#" class="text-[#0070ba] hover:underline ml-1">Sign Up</a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Demo Skip -->
            <div class="text-center mt-4">
                <a href="{{ route('checkout.paypal.success') }}" class="text-xs text-gray-500 hover:text-gray-700">
                    Skip login (Demo only)
                </a>
            </div>

            <!-- Back Link -->
            <div class="text-center mt-6">
                <a href="{{ route('checkout.index') }}" class="text-sm text-gray-600 hover:text-gray-900 flex items-center justify-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Checkout
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-100 border-t border-gray-300 mt-12">
        <div class="max-w-6xl mx-auto px-4 py-6">
            <div class="flex flex-wrap justify-center space-x-6 text-xs text-gray-600">
                <a href="#" class="hover:underline">Privacy</a>
                <a href="#" class="hover:underline">Legal</a>
                <a href="#" class="hover:underline">Policy updates</a>
                <a href="#" class="hover:underline">Contact</a>
                <a href="#" class="hover:underline">Worldwide</a>
            </div>
            <div class="text-center text-xs text-gray-500 mt-4">
                © 1999–2025 PayPal, Inc. All rights reserved.
            </div>
        </div>
    </footer>
</body>
</html>