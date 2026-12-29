<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;

class StaffDashboardController extends Controller
{
    public function showDashboard()
    {
        $stats = [
            'pending_orders' => Order::where('status', 'pending')->count(),
            'processing_orders' => Order::where('status', 'processing')->count(),
            'completed_today' => Order::where('status', 'completed')
                ->whereDate('updated_at', today())
                ->count(),
            'low_stock_count' => Product::where('stock_quantity', '<=', Product::raw('low_stock_threshold'))->count()
        ];

        $recentOrders = Order::with('user')
            ->whereIn('status', ['pending', 'processing'])
            ->latest()
            ->take(10)
            ->get();

        $lowStockProducts = Product::where('stock_quantity', '<=', Product::raw('low_stock_threshold'))
            ->orderBy('stock_quantity', 'asc')
            ->take(10)
            ->get();

        return view('staff.dashboard', compact('stats', 'recentOrders', 'lowStockProducts'));
    }

    public function showInventory()
    {
        $products = Product::orderBy('name')->paginate(20);
        
        return view('staff.inventory.index', compact('products'));
    }
}