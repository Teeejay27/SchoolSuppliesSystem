<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Feedback;

class AdminDashboardController extends Controller
{
    public function showDashboard()
    {
        $stats = [
            'total_products' => Product::count(),
            'low_stock_products' => Product::where('stock_quantity', '<=', Product::raw('low_stock_threshold'))->count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_revenue' => Order::where('status', 'completed')->sum('total_amount'),
            'total_feedback' => Feedback::count(), // ADD THIS
        ];

        $lowStockProducts = Product::where('stock_quantity', '<=', Product::raw('low_stock_threshold'))
            ->orderBy('stock_quantity', 'asc')
            ->take(10)
            ->get();

        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'lowStockProducts', 'recentOrders'));
    }

    // ADD THESE NEW METHODS
    public function showAllFeedback()
    {
        $feedbacks = Feedback::with('user')
            ->latest()
            ->paginate(15);

        return view('admin.feedback.index', compact('feedbacks'));
    }

    public function deleteFeedback(Feedback $feedback)
    {
        $feedback->delete();

        return redirect()->route('admin.feedback.index')
            ->with('success', 'Feedback deleted successfully!');
    }
}