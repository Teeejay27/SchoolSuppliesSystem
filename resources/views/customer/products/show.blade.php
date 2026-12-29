@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <a href="{{ route('customer.products.index') }}" class="text-primary-600 hover:text-primary-800 font-medium">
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
                    <span class="text-gray-400 text-2xl">No Image Available</span>
                </div>
            @endif
        </div>

        <!-- Product Details -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <div class="mb-6">
                @if($product->category)
                    <p class="text-sm text-accent-600 font-semibold uppercase tracking-wide">{{ $product->category }}</p>
                @endif
                <h1 class="text-3xl font-bold text-gray-900 mt-2">{{ $product->name }}</h1>
            </div>

            <div class="mb-6">
                <p class="text-4xl font-bold text-primary-600">₱{{ number_format($product->price, 2) }}</p>
            </div>

            <div class="mb-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-2">Description</h3>
                <p class="text-gray-600">{{ $product->description ?? 'No description available.' }}</p>
            </div>

            <div class="mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900">Availability</h3>
                        @if($product->stock_quantity > 0)
                            <p class="text-green-600 font-medium">In Stock ({{ $product->stock_quantity }} available)</p>
                        @else
                            <p class="text-red-600 font-medium">Out of Stock</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Add to Cart Form -->
            <form action="{{ route('customer.cart.add', $product) }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-900 mb-2">Quantity</label>
                    <div class="flex items-center gap-4">
                        <input type="number" 
                               name="quantity" 
                               value="1" 
                               min="1" 
                               max="{{ $product->stock_quantity }}"
                               class="w-24 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                               @if($product->stock_quantity == 0) disabled @endif>
                        <button type="submit" 
                                class="flex-1 bg-accent-600 hover:bg-accent-700 text-white py-3 px-6 rounded-lg font-semibold transition-colors disabled:bg-gray-400 disabled:cursor-not-allowed"
                                @if($product->stock_quantity == 0) disabled @endif>
                            @if($product->stock_quantity == 0)
                                Out of Stock
                            @else
                                Add to Cart
                            @endif
                        </button>
                    </div>
                </div>
            </form>

            <!-- Product Info -->
            <div class="border-t border-gray-200 pt-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-3">Product Information</h3>
                <dl class="space-y-2">
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Category:</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $product->category ?? 'N/A' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Stock:</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $product->stock_quantity }} units</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Price:</dt>
                        <dd class="text-sm font-medium text-gray-900">₱{{ number_format($product->price, 2) }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection