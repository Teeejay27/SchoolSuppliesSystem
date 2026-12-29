<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'School Supplies System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        },
                        accent: {
                            500: '#f97316',
                            600: '#ea580c',
                            700: '#c2410c',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    <!-- Navigation -->
    <!-- <nav class="bg-gradient-to-r from-primary-600 to-primary-700 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="text-white text-xl font-bold">
                        School Supplies
                    </a>
                </div>

                <div class="flex items-center space-x-4">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-white hover:text-accent-500">Dashboard</a>
                        @elseif(auth()->user()->isStaff())
                            <a href="{{ route('staff.dashboard') }}" class="text-white hover:text-accent-500">Dashboard</a>
                        @else
                            <a href="{{ route('customer.products.index') }}" class="text-white hover:text-accent-500">Products</a>
                            <a href="{{ route('customer.cart.index') }}" class="text-white hover:text-accent-500">Cart</a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-accent-500 hover:bg-accent-600 text-white px-4 py-2 rounded">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-white hover:text-accent-500">Login</a>
                        <a href="{{ route('register') }}" class="bg-accent-500 hover:bg-accent-600 text-white px-4 py-2 rounded">
                            Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav> -->

    <nav class="bg-gradient-to-r from-primary-600 to-primary-700 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a href="{{ route('home') }}"class="text-white text-xl font-bold flex items-center gap-2">
<svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
<path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
</svg>
School Supplies Management System
</a>
</div>
        <div class="flex items-center space-x-4">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="text-white hover:text-accent-300 font-medium">Dashboard</a>
                    <a href="{{ route('admin.products.index') }}" class="text-white hover:text-accent-300 font-medium">Products</a>
                    <a href="{{ route('admin.users.index') }}" class="text-white hover:text-accent-300 font-medium">Users</a>
                    @if(\Illuminate\Support\Facades\Route::has('admin.feedback.index'))
                        <a href="{{ route('admin.feedback.index') }}" class="text-white hover:text-accent-300 font-medium">View Feedback</a>
                        @endif
                @elseif(auth()->user()->isStaff())
                    <a href="{{ route('staff.dashboard') }}" class="text-white hover:text-accent-300 font-medium">Dashboard</a>
                    <a href="{{ route('staff.orders.index') }}" class="text-white hover:text-accent-300 font-medium">Orders</a>
                    <a href="{{ route('staff.inventory') }}" class="text-white hover:text-accent-300 font-medium">Inventory</a>
                @else
                    <a href="{{ route('customer.products.index') }}" class="text-white hover:text-accent-300 font-medium">Products</a>
                    <a href="{{ route('customer.cart.index') }}" class="text-white hover:text-accent-300 font-medium relative">
                        Cart
                        @if(session('cart') && count(session('cart')) > 0)
                            <span class="absolute -top-2 -right-2 bg-accent-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                                {{ count(session('cart')) }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('customer.orders.history') }}" class="text-white hover:text-accent-300 font-medium">Orders</a>
                @endif

                <a href="{{ route('about') }}" class="text-white hover:text-accent-300 font-medium">About</a>
                <a href="{{ route('feedback.create') }}" class="text-white hover:text-accent-300 font-medium">Feedback</a>

                <!-- <div class="relative group">
                    <button class="text-white hover:text-accent-300 font-medium flex items-center gap-1">
                        {{ auth()->user()->name }}
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                    <div class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg hidden group-hover:block z-10">
                        <div class="py-1">
                            <span class="block px-4 py-2 text-sm text-gray-700 border-b">{{ ucfirst(auth()->user()->role) }}</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div> -->

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-accent-500 hover:bg-accent-600 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                        Logout
                    </button>
                </form>

            @else
                <a href="{{ route('about') }}" class="text-white hover:text-accent-300 font-medium">About</a>
                <a href="{{ route('login') }}" class="text-white hover:text-accent-300 font-medium">Login</a>
                <a href="{{ route('register') }}" class="bg-accent-500 hover:bg-accent-600 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                    Register
                </a>
            @endauth
        </div>
    </div>
</div>
    </nav>

    <!-- Alerts -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-grow py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
<div class="text-center">
<p>© 2025 School Supplies Management System. All rights reserved.</p>
<a href="{{ route('about') }}" class="text-accent-500 hover:text-accent-400">About Us</a> |
<a href="{{ route('feedback.create') }}" class="text-accent-500 hover:text-accent-400">Feedback</a>
</div>
</div>
</footer>
</body>
</html>
