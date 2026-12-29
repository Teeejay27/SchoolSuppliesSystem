@extends('layouts.app')

@section('title', 'Order History')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Order History</h1>
        <p class="text-gray-600">View all your past orders</p>
    </div>

    @forelse($orders as $order)
    <div class="bg-white rounded-lg shadow mb-6 overflow-hidden">
        <!-- Order Header -->
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-6">
                    <div>
                        <p class="text-sm text-gray-500">Order Number</p>
                        <p class="font-semibold text-gray-900">#{{ $order->id }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Order Date</p>
                        <p class="font-semibold text-gray-900">{{ $order->order_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Amount</p>
                        <p class="font-semibold text-gray-900">₱{{ number_format($order->total_amount, 2) }}</p>
                    </div>
                </div>
                <div>
                    <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                        @if($order->status == 'completed') bg-green-100 text-green-800
                        @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                        @elseif($order->status == 'pending') bg-yellow-100 text-yellow-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="px-6 py-4">
            <div class="space-y-4">
                @foreach($order->orderItems as $item)
                <div class="flex items-center gap-4">
                    <div class="h-16 w-16 flex-shrink-0 overflow-hidden rounded-lg bg-gray-200">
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

                    <div class="flex-1">
                        <h4 class="text-sm font-medium text-gray-900">{{ $item->product->name }}</h4>
                        <p class="text-sm text-gray-500">Qty: {{ $item->quantity }} × ₱{{ number_format($item->price_at_purchase, 2) }}</p>
                    </div>

                    <div class="text-sm font-semibold text-gray-900">
                        ₱{{ number_format($item->subtotal, 2) }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Order Actions -->
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
            <div class="flex justify-end">
                <a href="{{ route('customer.orders.show', $order) }}" class="text-primary-600 hover:text-primary-800 font-medium text-sm">
                    View Details →
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-lg shadow p-12 text-center">
        <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
        </svg>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">No orders yet</h2>
        <p class="text-gray-600 mb-6">Start shopping to see your orders here</p>
        <a href="{{ route('customer.products.index') }}" class="inline-block bg-primary-600 hover:bg-primary-700 text-white py-3 px-8 rounded-lg font-semibold transition-colors">
            Browse Products
        </a>
    </div>
    @endforelse

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
</div>
@endsection