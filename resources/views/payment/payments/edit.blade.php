@extends('layouts.app')

@section('title', 'Edit Payment')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Edit Payment #{{ $payment->id }}</h1>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="mb-4">
                <h5>Order #{{ $payment->order->id }}</h5>
                <p><strong>Customer:</strong> {{ $payment->order->customer->user->name }}</p>
                <p><strong>Amount:</strong> ₱{{ number_format($payment->amount, 2) }}</p>
            </div>

            <form method="POST" action="{{ route('payment.payments.update', $payment->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="payment_method" class="form-label">Payment Method</label>
                    <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method" required>
                        <option value="cash" {{ old('payment_method', $payment->payment_method) === 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="card" {{ old('payment_method', $payment->payment_method) === 'card' ? 'selected' : '' }}>Card</option>
                        <option value="check" {{ old('payment_method', $payment->payment_method) === 'check' ? 'selected' : '' }}>Check</option>
                        <option value="transfer" {{ old('payment_method', $payment->payment_method) === 'transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    </select>
                    @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="transaction_reference" class="form-label">Transaction Reference</label>
                    <input type="text" class="form-control @error('transaction_reference') is-invalid @enderror" id="transaction_reference" name="transaction_reference" value="{{ old('transaction_reference', $payment->transaction_reference) }}">
                    @error('transaction_reference')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes', $payment->notes) }}</textarea>
                    @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Payment Status</label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="pending" {{ old('status', $payment->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ old('status', $payment->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <small class="text-muted">Changing to "Completed" will include this payment in total payments and mark the order as paid</small>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Payment</button>
                    <a href="{{ route('payment.payments.show', $payment->id) }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
