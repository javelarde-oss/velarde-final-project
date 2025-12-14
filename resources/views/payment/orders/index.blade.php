@extends('layouts.app')

@section('title', 'Pending Payments')

@section('content')
<div class="container">
    <h1 class="mb-4">Orders Pending Payment</h1>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Completed Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->customer->user->name }}</td>
                        <td>{{ $order->laundryService->name }}</td>
                        <td>₱{{ number_format($order->total_price, 2) }}</td>
                        <td>
                            <span class="badge bg-success">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                        </td>
                        <td>{{ $order->delivery_date ? $order->delivery_date->format('M d, Y') : '-' }}</td>
                        <td>
                            <a href="{{ route('payment.orders.show', $order->id) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('payment.orders.record', $order->id) }}" class="btn btn-sm btn-primary">Record Payment</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">No pending payments</td>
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
