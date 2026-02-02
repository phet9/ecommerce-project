@extends('layouts.adminlte')

@section('title', 'Admin Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Overview of store activity')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card text-center">
                <h3 class="mb-1">{{ $categoryCount }}</h3>
                <p class="text-muted mb-0">Categories</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <h3 class="mb-1">{{ $productCount }}</h3>
                <p class="text-muted mb-0">Products</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <h3 class="mb-1">{{ $orderCount }}</h3>
                <p class="text-muted mb-0">Orders</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Recent Orders</h5>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">View all</a>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Placed</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ number_format($order->total, 2) }}</td>
                            <td>{{ $order->status }}</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No orders yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
