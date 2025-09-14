@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">All Categories</h1>
            <p class="lead">Browse products by category</p>
        </div>
    </div>
    
    <div class="row">
        @forelse($categories as $category)
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">{{ $category->name }}</h5>
                        <p class="card-text text-muted">{{ $category->description }}</p>
                        <p class="card-text">
                            <small class="text-muted">{{ $category->products_count }} products</small>
                        </p>
                        <a href="{{ route('categories.show', $category) }}" class="btn btn-primary">
                            View Products
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    <h4>No Categories Found</h4>
                    <p class="mb-0">There are no categories available at the moment.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
