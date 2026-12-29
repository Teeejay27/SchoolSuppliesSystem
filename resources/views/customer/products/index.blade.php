@extends('layouts.app')

@section('title', 'Browse Products')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Browse Products</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                <!-- Product Image -->
                <div class="h-48 bg-gray-200 flex items-center justify-center">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}"
                             class="h-full w-full object-cover">
                    @else
                        <span class="text-gray-400">No Image</span>
                    @endif
                </div>

                <!-- Product Details -->
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $product->name }}</h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $product->description }}</p>

                    <div class="flex justify-between items-center mb-4">
                        <span class="text-2xl font-bold text-primary-600">₱{{ number_format($product->price, 2) }}</span>
                        <span class="text-sm text-gray-500">Stock: {{ $product->stock_quantity }}</span>
                    </div>

                    <!-- Add to Cart Form -->
                    <form action="{{ route('customer.cart.add', $product) }}" method="POST">
                        @csrf
                        <div class="flex gap-2 mb-3">
                            <input type="number"
                                   name="quantity"
                                   value="1"
                                   min="1"
                                   max="{{ $product->stock_quantity }}"
                                   class="w-20 px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary-500">
                            <button type="submit"
                                    class="flex-1 bg-accent-500 hover:bg-accent-600 text-white py-2 rounded font-medium transition-colors"
                                    @if($product->stock_quantity == 0) disabled @endif>
                                @if($product->stock_quantity == 0)
                                    Out of Stock
                                @else
                                    Add to Cart
                                @endif
                            </button>
                        </div>
                    </form>

                    <a href="{{ route('customer.products.show', $product) }}"
                       class="block text-center text-primary-600 hover:text-primary-700 text-sm font-medium">
                        View Details
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500 text-lg">No products available at the moment.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $products->links() }}
    </div>
</div>
@endsection
