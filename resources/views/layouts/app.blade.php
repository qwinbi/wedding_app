<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Wedding Portfolio')</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        .font-display { font-family: 'Playfair Display', serif; }
        .font-body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="font-body bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('guest.dashboard') }}" class="flex-shrink-0 flex items-center">
                        <span class="font-display text-2xl text-rose-600">💍 WeddingPortfolio</span>
                    </a>
                </div>

                <div class="hidden sm:ml-6 sm:flex sm:items-center sm:space-x-4">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <!-- Admin Navigation -->
                            <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-rose-600 transition">Dashboard</a>
                            <a href="{{ route('admin.photos.index') }}" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-rose-600 transition">Photos</a>
                            <a href="{{ route('admin.bookings.index') }}" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-rose-600 transition">Bookings</a>
                            <a href="{{ route('admin.clients.index') }}" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-rose-600 transition">Clients</a>
                        @else
                            <!-- Guest Navigation -->
                            <a href="{{ route('guest.dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-rose-600 transition">Home</a>
                            <a href="{{ route('guest.gallery') }}" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-rose-600 transition">Gallery</a>
                            <a href="{{ route('guest.packages') }}" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-rose-600 transition">Packages</a>
                            <a href="{{ route('guest.about') }}" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-rose-600 transition">About</a>
                        @endif

                        <!-- User Menu -->
                        <div class="ml-3 relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-500">
                                <span class="sr-only">Open user menu</span>
                                <div class="h-8 w-8 rounded-full bg-rose-100 flex items-center justify-center">
                                    <span class="text-rose-600 text-sm font-medium">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </span>
                                </div>
                            </button>

                            <div x-show="open" @click.away="open = false" 
                                 class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none">
                                <div class="px-4 py-2 text-xs text-gray-500 border-b">
                                    {{ auth()->user()->name }}
                                    <div class="text-rose-600 text-xs">{{ auth()->user()->role }}</div>
                                </div>
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-rose-600 px-3 py-2">Login</a>
                        <a href="{{ route('register') }}" class="bg-rose-600 text-white px-4 py-2 rounded-md hover:bg-rose-700">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h3 class="font-display text-xl mb-4">WeddingPortfolio</h3>
                    <p class="text-gray-300 text-sm">Menciptakan momen tak terlupakan untuk hari bahagia Anda.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-sm text-gray-300">
                        <li><a href="{{ route('guest.gallery') }}" class="hover:text-rose-400 transition">Gallery</a></li>
                        <li><a href="{{ route('guest.packages') }}" class="hover:text-rose-400 transition">Packages</a></li>
                        <li><a href="{{ route('guest.about') }}" class="hover:text-rose-400 transition">About Us</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Contact</h4>
                    <div class="space-y-2 text-sm text-gray-300">
                        <a href="https://wa.me/6281234567890" class="flex items-center hover:text-rose-400 transition">
                            📱 +62 812-3456-7890
                        </a>
                        <a href="https://instagram.com/weddingportfolio" class="flex items-center hover:text-rose-400 transition">
                            📸 @weddingportfolio
                        </a>
                    </div>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Connect With Us</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-300 hover:text-rose-400 transition">Facebook</a>
                        <a href="#" class="text-gray-300 hover:text-rose-400 transition">Instagram</a>
                        <a href="#" class="text-gray-300 hover:text-rose-400 transition">TikTok</a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-sm text-gray-400">
                <p>&copy; 2024 WeddingPortfolio. All rights reserved. | Syarifatul Azkiya Alganjari - 241011701321</p>
            </div>
        </div>
    </footer>

    <!-- Flash Messages -->
    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" 
         class="fixed top-20 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" 
         class="fixed top-20 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
        {{ session('error') }}
    </div>
    @endif
</body>
</html>