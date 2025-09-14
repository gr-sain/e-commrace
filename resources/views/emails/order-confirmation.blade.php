
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Confirmation</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #f8f9fa; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .footer { background: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; }
        .order-details { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .order-details th, .order-details td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        .order-details th { background-color: #f8f9fa; }
        .total { font-weight: bold; font-size: 18px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Order Confirmation</h1>
            <p>Thank you for your order!</p>
        </div>

        <div class="content">
            <p>Hello {{ $user->name }},</p>
            <p>Your order has been received and is being processed. Here are your order details:</p>

            <h3>Order #{{ $order->id }}</h3>
            <p><strong>Order Date:</strong> {{ $order->created_at->format('F d, Y') }}</p>
            <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>

            <h4>Order Items:</h4>
            <table class="order-details">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderItems as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>${{ number_format($item->price, 2) }}</td>
                        <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="total">Total Amount:</td>
                        <td class="total">${{ number_format($order->total_amount, 2) }}</td>
                    </tr>
                </tfoot>
            </table>

            <h4>Shipping Address:</h4>
            <p>{{ $order->shipping_address }}</p>

            <h4>Billing Address:</h4>
            <p>{{ $order->billing_address }}</p>

            <p>You can view your order details anytime by visiting <a href="{{ route('orders.show', $order) }}">your order page</a>.</p>

            <p>If you have any questions, please contact our support team.</p>

            <p>Thank you for shopping with us!</p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p>This is an automated message, please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>