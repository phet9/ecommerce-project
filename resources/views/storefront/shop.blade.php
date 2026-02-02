@extends('layouts.storefront')

@section('title', 'Shop')

@section('content')
    <div class="row">
        <div class="col-lg-3">
            <div class="sf-card">
                <h5>Categories</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="{{ route('shop.index') }}" class="{{ !$activeCategory ? 'fw-bold' : '' }}">All</a>
                    </li>
                    @foreach ($categories as $category)
                        <li class="mb-2">
                            <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="{{ $activeCategory === $category->slug ? 'fw-bold' : '' }}">
                                {{ $category->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="col-lg-9">
            <div class="row">
                @forelse ($products as $product)
                    <div class="col-md-4">
                        <div class="sf-card">
                            <div class="mb-2 text-center">
                                <img src="{{ $product->image ?: '/frontend/images/logo.png' }}" alt="{{ $product->name }}" class="img-fluid">
                            </div>
                            <h6>{{ $product->name }}</h6>
                            <p class="text-muted mb-1">{{ number_format($product->price, 2) }}</p>
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('shop.show', $product) }}" class="btn btn-sm btn-outline-primary sf-btn">View</a>
                                <form method="post" action="{{ route('cart.add', $product) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-primary sf-btn" type="submit">Add</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="sf-card text-center text-muted">No products found.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
