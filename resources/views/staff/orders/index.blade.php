@extends('layouts.app')

@section('title', 'Orders')

@section('content')
<div class="container">
    <h1 class="mb-4">Orders to Process</h1>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Quantity</th>
                        <th>Status</th>
                        <th>Pickup Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->customer->user->name }}</td>
                        <td>{{ $order->laundryService->name }}</td>
                        <td>{{ $order->quantity }} {{ $order->laundryService->unit }}</td>
                        <td>
                            <span class="badge bg-{{ match($order->status) { 'pending' => 'warning', 'in_process' => 'info', 'ready_for_delivery' => 'primary', 'completed' => 'success', 'cancelled' => 'danger', default => 'secondary' } }}">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                        <td>{{ $order->pickup_date->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('staff.orders.show', $order->id) }}" class="btn btn-sm btn-info">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">No orders to process</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $orders->links() }}
    </div>
</div>
@endsection
