@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <a href="{{ route('customer.orders.history') }}" class="text-primary-600 hover:text-primary-800 font-medium">
            ← Back to Order History
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <!-- Order Header -->
        <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-6 py-8 text-white">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold mb-2">Order #{{ $order->id }}</h1>
                    <p class="text-primary-100">Placed on {{ $order->order_date->format('F d, Y \a\t h:i A') }}</p>
                </div>
                <div class="text-right">
                    <p class="text-primary-100 text-sm mb-1">Order Status</p>
                    <span class="px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-white
                        @if($order->status == 'completed') text-green-800
                        @elseif($order->status == 'processing') text-blue-800
                        @elseif($order->status == 'pending') text-yellow-800
                        @else text-red-800 @endif">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Order Progress -->
        <div class="px-6 py-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div class="flex flex-col items-center flex-1">
                    <div class="w-12 h-12 rounded-full bg-green-500 flex items-center justify-center text-white mb-2">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-gray-900">Order Placed</p>
                    <p class="text-xs text-gray-500">{{ $order->created_at->format('M d, Y') }}</p>
                </div>

                <div class="flex-1 h-1 {{ in_array($order->status, ['processing', 'completed']) ? 'bg-green-500' : 'bg-gray-200' }}"></div>

                <div class="flex flex-col items-center flex-1">
                    <div class="w-12 h-12 rounded-full {{ in_array($order->status, ['processing', 'completed']) ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center text-white mb-2">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm9.707 5.707a1 1 0 00-1.414-1.414L9 12.586l-1.293-1.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-gray-900">Processing</p>
                    <p class="text-xs text-gray-500">{{ $order->status == 'processing' || $order->status == 'completed' ? $order->updated_at->format('M d, Y') : 'Pending' }}</p>
                </div>

                <div class="flex-1 h-1 {{ $order->status == 'completed' ? 'bg-green-500' : 'bg-gray-200' }}"></div>

                <div class="flex flex-col items-center flex-1">
                    <div class="w-12 h-12 rounded-full {{ $order->status == 'completed' ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center text-white mb-2">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                            <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707l-2-2A1 1 0 0015 7h-1z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-gray-900">Completed</p>
                    <p class="text-xs text-gray-500">{{ $order->status == 'completed' ? $order->updated_at->format('M d, Y') : 'Pending' }}</p>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="px-6 py-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Order Items</h2>
            <div class="space-y-4">
                @foreach($order->orderItems as $item)
                <div class="flex items-center border-b border-gray-200 pb-4">
                    <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-lg bg-gray-200">
                        @if($item->product->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}" 
                                 alt="{{ $item->product->name }}" 
                                 class="h-full w-full object-cover">
                        @else
                            <div class="h-full w-full flex items-center justify-center text-gray-400 text-xs">
                                No Image
                            </div>
                        @endif
                    </div>

                    <div class="ml-6 flex flex-1 flex-col">
                        <div>
                            <div class="flex justify-between text-base font-medium text-gray-900">
                                <h3>{{ $item->product->name }}</h3>
                                <p class="ml-4">₱{{ number_format($item->subtotal, 2) }}</p>
                            </div>
                            <p class="mt-1 text-sm text-gray-500">{{ $item->product->category }}</p>
                        </div>
                        <div class="flex flex-1 items-end justify-between text-sm">
                            <p class="text-gray-500">Quantity: {{ $item->quantity }} × ₱{{ number_format($item->price_at_purchase, 2) }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Order Summary -->
        <div class="bg-gray-50 px-6 py-6 border-t border-gray-200">
            <div class="max-w-md ml-auto">
                <div class="space-y-2">
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Subtotal</span>
                        <span>₱{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Shipping</span>
                        <span>Free</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Tax</span>
                        <span>₱0.00</span>
                    </div>
                    <div class="border-t border-gray-200 pt-2 flex justify-between text-lg font-bold text-gray-900">
                        <span>Total</span>
                        <span>₱{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Actions -->
    <div class="mt-6 flex justify-between">
        <a href="{{ route('customer.products.index') }}" class="text-primary-600 hover:text-primary-800 font-medium">
            ← Continue Shopping
        </a>
        
        @if($order->status == 'pending')
        <p class="text-sm text-gray-600">Need help? <a href="{{ route('feedback.create') }}" class="text-primary-600 hover:text-primary-800 font-medium">Contact Support</a></p>
        @endif
    </div>
</div>
@endsection