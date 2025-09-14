@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Shopping Cart</h1>
    
    @if(count($cart) > 0)
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        @foreach($cart as $id => $item)
                            <div class="row mb-4 border-bottom pb-3">
                                <div class="col-md-2">
                                    <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="img-fluid">
                                </div>
                                <div class="col-md-6">
                                    <h5>{{ $item['name'] }}</h5>
                                    <p class="text-muted">${{ number_format($item['price'], 2) }}</p>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <span class="input-group-text">Qty</span>
                                        <input type="number" class="form-control" value="{{ $item['quantity'] }}" min="1" disabled>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <p class="fw-bold">${{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Order Summary</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span>$10.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                            <span>Tax</span>
                            <span>${{ number_format($total * 0.1, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 fw-bold">
                            <span>Total</span>
                            <span>${{ number_format($total + 10 + ($total * 0.1), 2) }}</span>
                        </div>
                        <a href="{{ route('checkout') }}" class="btn btn-primary w-100">Proceed to Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            Your cart is empty. <a href="{{ route('products.index') }}">Continue shopping</a>.
        </div>
    @endif
</div>
@endsection