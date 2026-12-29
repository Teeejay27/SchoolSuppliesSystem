@extends('layouts.app')

@section('title', 'Product Details')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <a href="{{ route('admin.products.index') }}" class="text-primary-600 hover:text-primary-800 font-medium">
            ← Back to Products
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Product Image -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" 
                     alt="{{ $product->name }}" 
                     class="w-full h-96 object-cover">
            @else
                <div class="w-full h-96 bg-gray-200 flex items-center justify-center">
                    <div class="text-center">
                        <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-gray-400 text-lg">No Image Available</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Product Details -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <div class="mb-6">
                @if($product->category)
                    <span class="px-3 py-1 bg-primary-100 text-primary-800 text-sm font-semibold rounded-full">
                        {{ $product->category }}
                    </span>
                @endif
                <h1 class="text-3xl font-bold text-gray-900 mt-4">{{ $product->name }}</h1>
            </div>

            <div class="mb-6">
                <p class="text-4xl font-bold text-primary-600">₱{{ number_format($product->price, 2) }}</p>
            </div>

            <div class="mb-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-2">Description</h3>
                <p class="text-gray-600">{{ $product->description ?? 'No description available.' }}</p>
            </div>

            <!-- Stock Information -->
            <div class="border-t border-gray-200 pt-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Stock Information</h3>
                <dl class="space-y-3">
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-600">Current Stock:</dt>
                        <dd class="text-sm font-semibold">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                @if($product->isLowStock()) bg-red-100 text-red-800
                                @elseif($product->stock_quantity == 0) bg-gray-100 text-gray-800
                                @else bg-green-100 text-green-800 @endif">
                                {{ $product->stock_quantity }} units
                            </span>
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-600">Low Stock Threshold:</dt>
                        <dd class="text-sm font-semibold text-gray-900">{{ $product->low_stock_threshold }} units</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-600">Status:</dt>
                        <dd class="text-sm font-semibold">
                            @if($product->stock_quantity == 0)
                                <span class="text-red-600">Out of Stock</span>
                            @elseif($product->isLowStock())
                                <span class="text-yellow-600">Low Stock Alert</span>
                            @else
                                <span class="text-green-600">In Stock</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Product Metadata -->
            <div class="border-t border-gray-200 pt-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Product Details</h3>
                <dl class="space-y-2">
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-600">Product ID:</dt>
                        <dd class="text-sm font-medium text-gray-900">#{{ $product->id }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-600">Created:</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $product->created_at->format('M d, Y') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-600">Last Updated:</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $product->updated_at->format('M d, Y') }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Actions -->
            <div class="flex gap-4">
                <a href="{{ route('admin.products.edit', $product) }}" 
                   class="flex-1 bg-primary-600 hover:bg-primary-700 text-white py-3 px-6 rounded-lg font-semibold text-center transition-colors">
                    Edit Product
                </a>
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="flex-1" onsubmit="return confirm('Are you sure you want to delete this product?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-3 px-6 rounded-lg font-semibold transition-colors">
                        Delete Product
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Order History for this Product -->
    <div class="mt-8 bg-white rounded-lg shadow-lg p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Recent Orders Containing This Product</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($product->orderItems()->with('order.user')->latest()->take(10)->get() as $orderItem)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#{{ $orderItem->order->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $orderItem->order->user->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $orderItem->quantity }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱{{ number_format($orderItem->price_at_purchase, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $orderItem->created_at->format('M d, Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No orders yet for this product</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection