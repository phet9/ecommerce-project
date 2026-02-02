@extends('layouts.adminlte')

@section('title', 'Order Details')
@section('page_title', 'Order Details')
@section('page_subtitle', 'View order summary and update status')
@section('page_actions')
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Back</a>
@endsection

@section('content')
    <h4 class="mb-3">Order #{{ $order->id }}</h4>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card">
                <h5>Customer</h5>
                <p class="mb-1"><strong>Name:</strong> {{ $order->customer_name }}</p>
                <p class="mb-1"><strong>Email:</strong> {{ $order->customer_email }}</p>
                <p class="mb-1"><strong>Phone:</strong> {{ $order->customer_phone ?? '-' }}</p>
                <p class="mb-0"><strong>Address:</strong> {{ $order->shipping_address }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <h5>Status</h5>
                <p class="mb-2"><strong>Current:</strong> {{ $order->status }}</p>
                <form method="post" action="{{ route('admin.orders.status', $order) }}">
                    @csrf
                    <div class="input-group">
                        <select class="form-select" name="status">
                            @foreach (['pending', 'paid', 'shipped', 'completed', 'cancelled'] as $status)
                                <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-primary" type="submit">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <h5 class="mb-3">Items</h5>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ number_format($item->price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="3" class="text-end"><strong>Total</strong></td>
                        <td><strong>{{ number_format($order->total, 2) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
