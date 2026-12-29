@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Shopping Cart</h1>

    @if(!empty($cart) && count($cart) > 0)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Cart Items -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow">
                @foreach($cart as $id => $details)
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-center">
                        <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-lg bg-gray-200">
                            @if($details['image'])
                                <img src="{{ asset('storage/' . $details['image']) }}" 
                                     alt="{{ $details['name'] }}" 
                                     class="h-full w-full object-cover">
                            @else
                                <div class="h-full w-full flex items-center justify-center text-gray-400 text-xs">
                                    No Image
                                </div>
                            @endif
                        </div>

                        <div class="ml-6 flex flex-1 flex-col">
                            <div class="flex justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $details['name'] }}</h3>
                                    <p class="mt-1 text-sm text-gray-500">₱{{ number_format($details['price'], 2) }} each</p>
                                </div>
                                <p class="text-lg font-bold text-gray-900">
                                    ₱{{ number_format($details['price'] * $details['quantity'], 2) }}
                                </p>
                            </div>

                            <div class="flex items-center justify-between mt-4">
                                <form action="{{ route('customer.cart.update', $id) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <label class="text-sm text-gray-600">Qty:</label>
                                    <input type="number" 
                                           name="quantity" 
                                           value="{{ $details['quantity'] }}" 
                                           min="1"
                                           class="w-20 px-3 py-1 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary-500">
                                    <button type="submit" class="text-primary-600 hover:text-primary-800 text-sm font-medium">
                                        Update
                                    </button>
                                </form>

                                <form action="{{ route('customer.cart.remove', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-6">
                <form action="{{ route('customer.cart.clear') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium" onclick="return confirm('Are you sure you want to clear your cart?')">
                        Clear Cart
                    </button>
                </form>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow p-6 sticky top-4">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Order Summary</h2>

                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span>₱{{ number_format($total, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Shipping</span>
                        <span>Free</span>
                    </div>
                    <div class="border-t border-gray-200 pt-3 flex justify-between text-lg font-bold text-gray-900">
                        <span>Total</span>
                        <span>₱{{ number_format($total, 2) }}</span>
                    </div>
                </div>

                <form action="{{ route('customer.orders.checkout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-accent-600 hover:bg-accent-700 text-white py-3 px-6 rounded-lg font-semibold transition-colors">
                        Proceed to Checkout
                    </button>
                </form>

                <a href="{{ route('customer.products.index') }}" class="block text-center text-primary-600 hover:text-primary-800 font-medium mt-4">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
    @else
    <div class="bg-white rounded-lg shadow p-12 text-center">
        <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Your cart is empty</h2>
        <p class="text-gray-600 mb-6">Add some products to your cart to get started</p>
        <a href="{{ route('customer.products.index') }}" class="inline-block bg-primary-600 hover:bg-primary-700 text-white py-3 px-8 rounded-lg font-semibold transition-colors">
            Browse Products
        </a>
    </div>
    @endif
</div>
@endsection