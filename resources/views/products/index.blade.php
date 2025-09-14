@extends('layouts.app')

@section('content')

    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <h3>Category</h3>
                <ul class="list-group">
                    <li class="list-group-item">
                        <a href="{{ route('products.index') }}" class="{{ request()->is('products') ? 'fw-bold' : '' }}">
                            All Products
                        </a>
                    </li>
                    @foreach ($categories as $category)
                        <li class="list-group-item">
                            <a href="{{ route('categories.show', $category) }}" 
                               class="{{ request()->is('categories/' . $category->id) ? 'fw-bold' : '' }}">
                                {{ $category->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="col-md-9">
                <div class="row">
                    @foreach ($products as $product)
                        <div class="col-md-4 mb-4">
                            <div class="card">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                                @else
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <div class="text-center text-muted">
                                            <i class="fas fa-image fa-3x mb-2"></i>
                                            <br>
                                            <small>No Image</small>
                                        </div>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title">{{ $product->name }}</h5>
                                    <p class="card-text">${{ number_format($product->price, 2) }}</p>
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-primary">View Details</a>
                                    <form action="{{ route('cart.add', $product) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success">Add to Cart</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-center">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
    
@endsection