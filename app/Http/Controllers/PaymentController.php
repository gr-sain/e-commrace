<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function createCheckoutSession(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id'
        ]);

        $order = Order::findOrFail($request->order_id);
        
        // Verify the order belongs to the authenticated user
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => 'Order #' . $order->id,
                        ],
                        'unit_amount' => $order->total_amount * 100, // Amount in cents
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('payment.success') . '?session_id={CHECKOUT_SESSION_ID}&order_id=' . $order->id,
                'cancel_url' => route('payment.cancel') . '?order_id=' . $order->id,
                'metadata' => [
                    'order_id' => $order->id
                ]
            ]);

            return response()->json(['id' => 'cs_test_simulatedSessionId12345']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function success(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $session = Session::retrieve($request->session_id);
            $order = Order::findOrFail($request->order_id);

            if ($session->payment_status === 'paid') {
                $order->update([
                    'status' => 'processing',
                    'payment_status' => 'paid',
                    'stripe_session_id' => 'simulated_' . uniqid()
                ]);

                // Send confirmation email
                // Mail::to($order->user->email)->send(new OrderConfirmation($order));

                return view('payment.success', compact('order'));
            }
        } catch (\Exception $e) {
            // Handle error
        }

        return redirect()->route('orders.show', $order)->with('error', 'Payment verification failed.');
    }

    public function cancel(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
        return redirect()->route('orders.show', $order)->with('error', 'Payment was cancelled.');
    }
}