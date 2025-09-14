<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmation;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }
        
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return view('checkout', compact('cart', 'total'));
    }

    public function placeOrder(Request $request)
{
    $request->validate([
        'shipping_address' => 'required|string|max:255',
        'billing_address' => 'required|string|max:255',
        'payment_method' => 'required|string|in:credit_card,paypal,cod'
    ]);
    
    $cart = session()->get('cart', []);
    
    if (empty($cart)) {
        return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
    }
    
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    
    $order = Order::create([
        'user_id' => Auth::id(),
        'total_amount' => $total,
        'status' => 'pending',
        'shipping_address' => $request->shipping_address,
        'billing_address' => $request->billing_address,
        'payment_method' => $request->payment_method,
        'payment_status' => $request->payment_method === 'cod' ? 'pending' : 'unpaid'
    ]);
    
    foreach ($cart as $productId => $item) {
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $productId,
            'quantity' => $item['quantity'],
            'price' => $item['price']
        ]);
    }
    
    session()->forget('cart');

    // Send email notification with error handling
    try {
        Mail::to(Auth::user()->email)->send(new OrderConfirmation($order));
    } catch (\Exception $e) {
        // Log the error but don't break the order process
        Log::error('Email sending failed: ' . $e->getMessage());
        // You can add a flash message if you want to notify the user
        // session()->flash('warning', 'Order placed successfully but confirmation email could not be sent.');
    }
    
    if ($request->payment_method === 'credit_card') {
        return redirect()->route('payment.process', $order);
    }
    
    return redirect()->route('orders.show', $order)->with('success', 'Order placed successfully!');
}

    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->orderBy('created_at', 'desc')->paginate(10);
        
        return view('orders.index', compact('orders'));
    }

    public function show($id)
    {
        try {
            $order = Order::with(['orderItems.product', 'user'])->findOrFail($id);
            
            // Allow admin to view any order, users to view only their own orders
            if (Auth::user()->is_admin || $order->user_id == Auth::id()) {
                return view('orders.show', compact('order'));
            }
            
            abort(403, 'Access denied. This order does not belong to you.');
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'Order not found.');
        }
    }

    public function processPayment(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('payment.process', compact('order'));
    }
}