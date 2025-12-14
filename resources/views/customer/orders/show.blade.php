@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Order #{{ $order->id }}</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('customer.orders') }}" class="btn btn-secondary">Back to Orders</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Order Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Service:</strong> {{ $order->laundryService->name }}</p>
                    <p><strong>Quantity:</strong> {{ $order->quantity }} {{ $order->laundryService->unit }}</p>
                    <p><strong>Total Price:</strong> ₱{{ number_format($order->total_price, 2) }}</p>
                    <p><strong>Status:</strong> <span class="badge bg-{{ match($order->status) { 'pending' => 'warning', 'in_process' => 'info', 'ready_for_delivery' => 'primary', 'completed' => 'success', 'cancelled' => 'danger', default => 'secondary' } }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span></p>
                    <p><strong>Payment Status:</strong> <span class="badge bg-{{ $order->is_paid ? 'success' : 'danger' }}">{{ $order->is_paid ? 'Paid' : 'Unpaid' }}</span></p>
                    <p><strong>Selected Payment Method:</strong> 
                        <span class="badge bg-info">{{ ucfirst($order->payment_method) }}</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Delivery Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Pickup Date:</strong> {{ $order->pickup_date->format('M d, Y H:i') }}</p>
                    <p><strong>Delivery Date:</strong> {{ $order->delivery_date ? $order->delivery_date->format('M d, Y H:i') : 'Not yet delivered' }}</p>
                    <p><strong>Delivery Address:</strong> {{ $order->delivery_address }}</p>
                    <p><strong>Special Instructions:</strong></p>
                    <p class="text-muted">{{ $order->special_instructions ?? 'None' }}</p>
                </div>
            </div>
        </div>
    </div>

    @if($order->canBeUpdated())
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Update Order</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">You can update your order details before it's processed.</p>
                    <a href="{{ route('customer.orders.edit', $order->id) }}" class="btn btn-warning">Edit Order</a>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($order->canBeCancelled())
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Cancel Order</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">You can cancel your order if it hasn't been picked up yet.</p>
                    <form method="POST" action="{{ route('customer.orders.cancel', $order->id) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to cancel this order?')">Cancel Order</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Status History</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @forelse($order->statusHistories as $history)
                        <div class="mb-3">
                            <p class="mb-1">
                                <strong>{{ ucfirst(str_replace('_', ' ', $history->status)) }}</strong> - 
                                <span class="text-muted">{{ $history->created_at->format('M d, Y H:i') }}</span>
                            </p>
                            @if($history->notes)
                            <p class="text-muted small mb-0">{{ $history->notes }}</p>
                            @endif
                        </div>
                        @empty
                        <p class="text-muted">No status history available</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
