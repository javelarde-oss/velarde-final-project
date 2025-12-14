@extends('layouts.app')

@section('title', 'Record Payment')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Record Payment</h1>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="mb-4 p-3 bg-light rounded">
                <h5>Order #{{ $order->id }}</h5>
                <p><strong>Customer:</strong> {{ $order->customer->user->name }}</p>
                <p><strong>Service:</strong> {{ $order->laundryService->name }}</p>
                <p><strong>Amount Due:</strong> ₱{{ number_format($order->total_price, 2) }}</p>
                <p><strong>Customer's Selected Payment Method:</strong> 
                    <span class="badge bg-info">{{ ucfirst($order->payment_method) }}</span>
                </p>
            </div>

            <form method="POST" action="{{ route('payment.orders.store', $order->id) }}">
                @csrf

                <div class="mb-3">
                    <label for="amount" class="form-label">Payment Amount</label>
                    <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount', $order->total_price) }}" required>
                    @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <small class="text-muted">Amount must match order total: ₱{{ number_format($order->total_price, 2) }}</small>
                </div>

                <div class="mb-3">
                    <label for="payment_method" class="form-label">Payment Method</label>
                    <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method" required>
                        <option value="">-- Select Method --</option>
                        <option value="cash" {{ old('payment_method', $order->payment_method) === 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="card" {{ old('payment_method', $order->payment_method) === 'card' ? 'selected' : '' }}>Credit/Debit Card</option>
                        <option value="check" {{ old('payment_method', $order->payment_method) === 'check' ? 'selected' : '' }}>Check</option>
                        <option value="transfer" {{ old('payment_method', $order->payment_method) === 'transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    </select>
                    @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <small class="text-muted">Pre-filled from customer's order selection</small>
                </div>

                <div class="mb-3">
                    <label for="transaction_reference" class="form-label">Transaction Reference (Optional)</label>
                    <input type="text" class="form-control @error('transaction_reference') is-invalid @enderror" id="transaction_reference" name="transaction_reference" value="{{ old('transaction_reference') }}" placeholder="Check #, Card Last 4 digits, etc.">
                    @error('transaction_reference')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">Notes (Optional)</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                    @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Payment Status</label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="">-- Select Status --</option>
                        <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ old('status', 'completed') === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <small class="text-muted">Select "Completed" to mark this payment as done and include in total payments</small>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Record Payment</button>
                    <a href="{{ route('payment.orders.show', $order->id) }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
