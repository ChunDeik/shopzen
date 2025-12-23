<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Models\Order;
use App\Models\OrderItem;

class CartController extends Controller
{
    // Display the Cart Page
    public function index()
    {
        return Inertia::render('Cart', [
            'cart' => Session::get('cart', [])
        ]);
    }

    // Add Item to Cart (Session)
    public function add(Request $request)
    {
        $product = Product::findOrFail($request->id);
        $cart = Session::get('cart', []);

        if(isset($cart[$product->id])) {
            $cart[$product->id]['quantity']++;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1
            ];
        }

        Session::put('cart', $cart);
        return redirect()->back()->with('message', 'Product added!');
    }

    // Checkout
    public function checkout(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) return redirect()->back();

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        // Create the Order
        $order = \App\Models\Order::create([
            'user_id' => Auth::id(),
            'total_price' => $total,
            'status' => 'Pending',
        ]);

        // Create the Order Items
        foreach ($cart as $id => $details) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_name' => $details['name'],
                'price' => $details['price'],
                'quantity' => $details['quantity'],
            ]);
        }

        session()->forget('cart');
        return redirect()->route('orders.index');
    }

    // Update quantity
    public function update(Request $request)
    {
        $cart = session('cart', []);
        if(isset($cart[$request->id])) {
            $cart[$request->id]['quantity'] = $request->quantity;
            session(['cart' => $cart]);
        }
        return redirect()->back();
    }

    // Remove item
    public function remove(Request $request)
    {
        $cart = session('cart', []);
        if(isset($cart[$request->id])) {
            unset($cart[$request->id]);
            session(['cart' => $cart]);
        }
        return redirect()->back();
    }
}