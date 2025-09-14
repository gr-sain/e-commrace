@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">Payment Successful</div>

                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="fas fa-check-circle fa-5x text-success"></i>
                    </div>
                    
                    <h3>Thank You for Your Purchase!</h3>
                    <p class="lead">Your payment was successful and your order is being processed.</p>
                    
                    <div class="alert alert-info">
                        <strong>Order ID:</strong> #{{ $order->id }}<br>
                        <strong>Amount Paid:</strong> ${{ number_format($order->total_amount, 2) }}<br>
                        <strong>Payment Status:</strong> Paid
                    </div>

                    <p>A confirmation email has been sent to your email address.</p>

                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-primary">
                            View Order Details
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection