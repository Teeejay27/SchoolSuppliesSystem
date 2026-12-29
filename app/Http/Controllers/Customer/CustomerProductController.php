<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;

class CustomerProductController extends Controller
{
    public function browseProducts()
    {
        $products = Product::where('stock_quantity', '>', 0)
            ->latest()
            ->paginate(12);

        return view('customer.products.index', compact('products'));
    }

    public function showProductDetail(Product $product)
    {
        return view('customer.products.show', compact('product'));
    }
}
