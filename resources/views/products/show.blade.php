@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-6">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid" alt="{{ $product->name }}">
            @else
                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 400px;">
                    <div class="text-center text-muted">
                        <i class="fas fa-image fa-5x mb-3"></i>
                        <br>
                        <h5>No Image Available</h5>
                    </div>
                </div>
            @endif
        </div>
        <div class="col-md-6">
            <h1>{{ $product->name }}</h1>
            <p class="text-muted">Category: {{ $product->category->name ?? 'Uncategorized' }}</p>
            <h3 class="text-primary">${{ number_format($product->price, 2) }}</h3>
            <p class="mt-3">{{ $product->description }}</p>
            
            <div class="mt-4">
                <p><strong>Stock:</strong> {{ $product->stock }} available</p>
                
                @if($product->stock > 0)
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg">Add to Cart</button>
                    </form>
                @else
                    <button class="btn btn-secondary btn-lg" disabled>Out of Stock</button>
                @endif
            </div>
            
            <div class="mt-4">
                <a href="{{ route('products.index') }}" class="btn btn-outline-primary">Back to Products</a>
            </div>
        </div>
    </div>
</div>
@endsection
