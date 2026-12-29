<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class StaffOrderController extends Controller
{
    public function showAllOrders()
    {
        $orders = Order::with('user')
            ->latest()
            ->paginate(15);

        return view('staff.orders.index', compact('orders'));
    }

    public function showOrderDetails(Order $order)
    {
        $order->load('orderItems.product', 'user');

        return view('staff.orders.show', compact('order'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        $order->update([
            'status' => $validated['status']
        ]);

        return back()->with('success', 'Order status updated successfully!');
    }
}