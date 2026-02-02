@extends('layouts.storefront')

@section('title', 'Order Complete')

@section('content')
    <div class="sf-card text-center">
        <h2>Thank you!</h2>
        <p>Your order #{{ $order->id }} has been placed.</p>
        <p>Total: <strong>{{ number_format($order->total, 2) }}</strong></p>
        <a href="{{ route('shop.index') }}" class="btn btn-primary sf-btn">Back to Shop</a>
    </div>
@endsection
