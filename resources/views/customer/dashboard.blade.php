@extends('layouts.app')

@section('title', 'Customer Dashboard')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">My Dashboard</h1>

    <div class="row">
        <div class="col-md-3">
            <div class="dashboard-stat">
                <h3>{{ $pendingOrders }}</h3>
                <p>Pending Orders</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-stat">
                <h3>{{ count($orders) }}</h3>
                <p>Total Orders</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-stat">
                <h3>{{ $completedOrders }}</h3>
                <p>Completed Orders</p>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-light">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="mb-0">Recent Orders</h5>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('customer.orders.create') }}" class="btn btn-primary btn-sm">+ Create New Order</a>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Service</th>
                                <th>Total Price</th>
                                <th>Status</th>
                                <th>Pickup Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->laundryService->name }}</td>
                                <td>₱{{ number_format($order->total_price, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ match($order->status) { 'pending' => 'warning', 'in_process' => 'info', 'ready_for_delivery' => 'primary', 'completed' => 'success', 'cancelled' => 'danger', default => 'secondary' } }}">
                                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                    </span>
                                </td>
                                <td>{{ $order->pickup_date->format('M d, Y') }}</td>
                                <td>
                                    <a href="{{ route('customer.orders.show', $order->id) }}" class="btn btn-sm btn-info">View</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">No orders yet</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
