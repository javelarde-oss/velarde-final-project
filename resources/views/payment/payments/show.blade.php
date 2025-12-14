@extends('layouts.app')

@section('title', 'Payment Details')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Payment #{{ $payment->id }}</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('payment.payments') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Order Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Order ID:</strong> #{{ $payment->order->id }}</p>
                    <p><strong>Customer:</strong> {{ $payment->order->customer->user->name }}</p>
                    <p><strong>Email:</strong> {{ $payment->order->customer->user->email }}</p>
                    <p><strong>Service:</strong> {{ $payment->order->laundryService->name }}</p>
                    <p><strong>Customer's Selected Payment Method:</strong> 
                        <span class="badge bg-info">{{ ucfirst($payment->order->payment_method) }}</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Payment Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Amount:</strong> ₱{{ number_format($payment->amount, 2) }}</p>
                    <p><strong>Customer Preferred Method:</strong> 
                        <span class="badge bg-secondary">{{ ucfirst($payment->order->payment_method) }}</span>
                    </p>
                    <p><strong>Actual Payment Method Used:</strong> {{ ucfirst($payment->payment_method) }}</p>
                    <p><strong>Transaction Reference:</strong> {{ $payment->transaction_reference ?? 'N/A' }}</p>
                    <p><strong>Status:</strong> <span class="badge bg-{{ $payment->status === 'completed' ? 'success' : 'warning' }}">{{ ucfirst($payment->status) }}</span></p>
                    <p><strong>Payment Date:</strong> {{ $payment->created_at->format('M d, Y H:i') }}</p>
                    <p><strong>Recorded By:</strong> {{ $payment->recordedByUser->name }}</p>
                    @if($payment->notes)
                    <p><strong>Notes:</strong> {{ $payment->notes }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <a href="{{ route('payment.payments.edit', $payment->id) }}" class="btn btn-warning">Edit Payment</a>
        </div>
    </div>
</div>
@endsection
