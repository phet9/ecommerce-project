@extends('layouts.storefront')

@section('title', $product->name)

@section('content')
    <div class="sf-card">
        <div class="row">
            <div class="col-md-5 text-center">
                <img src="{{ $product->image ?: '/frontend/images/logo.png' }}" alt="{{ $product->name }}" class="img-fluid mb-3">
            </div>
            <div class="col-md-7">
                <h3>{{ $product->name }}</h3>
                <p class="text-muted">Category: {{ $product->category?->name ?? 'Uncategorized' }}</p>
                <h4 class="mb-3">{{ number_format($product->price, 2) }}</h4>
                <p>{{ $product->description ?: 'No description.' }}</p>
                <p class="text-muted">Stock: {{ $product->stock }}</p>
                <form method="post" action="{{ route('cart.add', $product) }}" class="d-flex align-items-center gap-2">
                    @csrf
                    <input type="number" name="quantity" min="1" value="1" class="form-control" style="max-width: 120px;">
                    <button class="btn btn-primary sf-btn" type="submit">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>
@endsection
