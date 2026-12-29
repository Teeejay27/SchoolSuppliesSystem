<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function displayCart()
    {
        $cart = session()->get('cart', []);
        $total = $this->calculateCartTotal($cart);
        
        return view('customer.cart.index', compact('cart', 'total'));
    }

    public function addProductToCart(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        if ($product->stock_quantity < $validated['quantity']) {
            return back()->with('error', 'Insufficient stock available');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $validated['quantity'];
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $validated['quantity'],
                'image' => $product->image
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Product added to cart!');
    }

    public function updateCartItemQuantity(Request $request, $productId)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $product = Product::find($productId);
            
            if ($product->stock_quantity < $validated['quantity']) {
                return back()->with('error', 'Insufficient stock available');
            }

            $cart[$productId]['quantity'] = $validated['quantity'];
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Cart updated!');
    }

    public function removeItemFromCart($productId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Item removed from cart!');
    }

    public function clearEntireCart()
    {
        session()->forget('cart');
        return back()->with('success', 'Cart cleared!');
    }

    private function calculateCartTotal($cart)
    {
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }
}