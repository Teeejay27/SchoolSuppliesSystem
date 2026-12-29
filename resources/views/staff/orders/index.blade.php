@extends('layouts.app')

@section('title', 'Manage Orders')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Order Management</h1>
        <p class="text-gray-600">View and process customer orders</p>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
    </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">
    @forelse($orders as $order)
    <tr>
    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#{{ $order->id }}</td>
    <td class="px-6 py-4 whitespace-nowrap">
        <div class="text-sm font-medium text-gray-900">{{ $order->user->name }}</div>
        <div class="text-sm text-gray-500">{{ $order->user->email }}</div>
    </td>
    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
    ₱{{ number_format($order->total_amount, 2) }}
    </td>
    <td class="px-6 py-4 whitespace-nowrap">
    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            @if($order->status == 'completed') bg-green-100 text-green-800
                            @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                            @elseif($order->status == 'pending') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800 @endif">
    {{ ucfirst($order->status) }}
    </span>
    </td>
    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
    {{ $order->order_date->format('M d, Y h:i A') }}
    </td>
    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
    <a href="{{ route('staff.orders.show', $order) }}" class="text-primary-600 hover:text-primary-900">
    View Details
    </a>
    </td>
    </tr>
    @empty
    <tr>
    <td colspan="6" class="px-6 py-4 text-center text-gray-500">No orders found</td>
    </tr>
    @endforelse
    </tbody>
    </table>
    </div>

    <div class="mt-6">
    {{ $orders->links() }}
</div>
</div>
@endsection