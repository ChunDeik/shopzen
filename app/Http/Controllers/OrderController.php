<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        return Inertia::render('Orders/Index', [
            'orders' => \App\Models\Order::with('items')
                ->where('user_id', Auth::id())
                ->latest()
                ->get()
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        // Prevent changing a finalized order
        if (in_array($order->status, ['Completed', 'Cancelled'])) {
            return redirect()->back()->with('error', 'Finalized orders cannot be changed.');
        }

        $order->update([
            'status' => $request->status
        ]);

        return redirect()->back();
    }

    // Request Refund
    public function requestRefund(Order $order)
    {
        // Can only refund if the item was successfully delivered (Completed)
        if ($order->status !== 'Completed') {
            return redirect()->back()->with('error', 'Only completed orders can be refunded.');
        }

        $order->update(['status' => 'Refund Requested']);
        return redirect()->back()->with('message', 'Refund request sent.');
    }
}
