@extends('layouts.storefront')

@section('title', 'Checkout')

@section('content')
    <h2 class="mb-3">Checkout</h2>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="sf-card">
                <form method="post" action="{{ route('checkout.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input class="form-control" name="customer_name" value="{{ old('customer_name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input class="form-control" type="email" name="customer_email" value="{{ old('customer_email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input class="form-control" name="customer_phone" value="{{ old('customer_phone') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Shipping Address</label>
                        <textarea class="form-control" name="shipping_address" rows="3" required>{{ old('shipping_address') }}</textarea>
                    </div>
                    <button class="btn btn-primary sf-btn" type="submit">Place Order</button>
                </form>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="sf-card">
                <h5>Order Summary</h5>
                <ul class="list-unstyled">
                    @foreach ($cart['items'] as $item)
                        <li class="d-flex justify-content-between mb-2">
                            <span>{{ $item['name'] }} × {{ $item['quantity'] }}</span>
                            <span>{{ number_format($item['subtotal'], 2) }}</span>
                        </li>
                    @endforeach
                </ul>
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Total</strong>
                    <strong>{{ number_format($cart['total'], 2) }}</strong>
                </div>
            </div>
        </div>
    </div>
@endsection
