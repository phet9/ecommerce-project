@extends('layouts.storefront')

@section('title', 'Cart')

@section('content')
    <h2 class="mb-3">Your Cart</h2>

    @if (count($cart['items']) === 0)
        <div class="sf-card text-center text-muted">Cart is empty.</div>
    @else
        <div class="sf-card">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cart['items'] as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $item['image'] ?: '/frontend/images/logo.png' }}" alt="{{ $item['name'] }}" style="width: 60px;" class="me-2">
                                        {{ $item['name'] }}
                                    </div>
                                </td>
                                <td>{{ number_format($item['price'], 2) }}</td>
                                <td style="max-width: 120px;">
                                    <input type="number" name="quantities[{{ $item['product_id'] }}]" value="{{ $item['quantity'] }}" min="0" class="form-control" form="cart-update">
                                </td>
                                <td>{{ number_format($item['subtotal'], 2) }}</td>
                                <td class="text-end">
                                    <form method="post" action="{{ route('cart.remove', $item['product_id']) }}">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <strong>Total: {{ number_format($cart['total'], 2) }}</strong>
                <div class="d-flex gap-2">
                    <form id="cart-update" method="post" action="{{ route('cart.update') }}">
                        @csrf
                        <button class="btn btn-outline-primary" type="submit">Update Cart</button>
                    </form>
                    <a href="{{ route('checkout.index') }}" class="btn btn-primary">Checkout</a>
                </div>
            </div>
        </div>
        <form method="post" action="{{ route('cart.clear') }}" class="mt-3">
            @csrf
            <button class="btn btn-outline-danger" type="submit">Clear Cart</button>
        </form>
    @endif
@endsection
