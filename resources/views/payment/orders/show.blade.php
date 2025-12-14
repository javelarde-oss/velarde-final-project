@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Order #{{ $order->id }}</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('payment.orders') }}" class="btn btn-secondary">Back</a>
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
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Payment Information</h5>
                </div>
                <div class="card-body">
                    @if($order->payment)
                        <p><strong>Payment Status:</strong> <span class="badge bg-success">Paid</span></p>
                        <p><strong>Amount:</strong> ₱{{ number_format($order->payment->amount, 2) }}</p>
                        <p><strong>Payment Method:</strong> {{ ucfirst($order->payment->payment_method) }}</p>
                        <p><strong>Payment Date:</strong> {{ $order->payment->created_at->format('M d, Y H:i') }}</p>
                    @else
                        <p><strong>Payment Status:</strong> <span class="badge bg-danger">Unpaid</span></p>
                        <p><strong>Amount Due:</strong> ₱{{ number_format($order->total_price, 2) }}</p>
                        <a href="{{ route('payment.orders.record', $order->id) }}" class="btn btn-primary">Record Payment</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
