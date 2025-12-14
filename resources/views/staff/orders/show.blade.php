@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Order #{{ $order->id }}</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('staff.orders') }}" class="btn btn-secondary">Back to Orders</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Order Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Customer:</strong> {{ $order->customer->user->name }}</p>
                    <p><strong>Email:</strong> {{ $order->customer->user->email }}</p>
                    <p><strong>Phone:</strong> {{ $order->customer->phone }}</p>
                    <p><strong>Service:</strong> {{ $order->laundryService->name }}</p>
                    <p><strong>Quantity:</strong> {{ $order->quantity }} {{ $order->laundryService->unit }}</p>
                    <p><strong>Total Price:</strong> ₱{{ number_format($order->total_price, 2) }}</p>
                    <p><strong>Status:</strong> <span class="badge bg-{{ match($order->status) { 'pending' => 'warning', 'in_process' => 'info', 'ready_for_delivery' => 'primary', 'completed' => 'success', 'cancelled' => 'danger', default => 'secondary' } }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span></p>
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

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Update Order Status</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('staff.orders.update-status', $order->id) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="status" class="form-label">New Status</label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="">-- Select Status --</option>
                                @if($order->status === 'pending')
                                    <option value="in_process">Mark as In Process</option>
                                @elseif($order->status === 'in_process')
                                    <option value="ready_for_delivery">Mark as Ready for Delivery</option>
                                @elseif($order->status === 'ready_for_delivery')
                                    <option value="completed">Mark as Completed</option>
                                @endif
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes (Optional)</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3"></textarea>
                            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </form>
                </div>
            </div>
        </div>

        @if($order->status === 'ready_for_delivery')
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Log Delivery</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Click the button below to log this delivery as completed.</p>
                    <a href="{{ route('staff.orders.delivery-completion', $order->id) }}" class="btn btn-success">Log Delivery Completion</a>
                </div>
            </div>
        </div>
        @endif
    </div>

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
                            <p class="text-muted mb-0">By: {{ $history->user->name }}</p>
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
