@extends('layouts.app')

@section('title', 'Log Delivery')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Log Delivery Completion</h1>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="mb-4">
                <h5>Order #{{ $order->id }}</h5>
                <p><strong>Customer:</strong> {{ $order->customer->user->name }}</p>
                <p><strong>Service:</strong> {{ $order->laundryService->name }}</p>
                <p><strong>Delivery Address:</strong> {{ $order->delivery_address }}</p>
            </div>

            <form method="POST" action="{{ route('staff.orders.store-delivery-completion', $order->id) }}">
                @csrf

                <div class="mb-3">
                    <label for="delivery_notes" class="form-label">Delivery Notes (Optional)</label>
                    <textarea class="form-control @error('delivery_notes') is-invalid @enderror" id="delivery_notes" name="delivery_notes" rows="3"></textarea>
                    @error('delivery_notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="alert alert-info">
                    <p class="mb-0"><strong>Note:</strong> Delivery date and time will be recorded as the current date and time.</p>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">Confirm Delivery</button>
                    <a href="{{ route('staff.orders.show', $order->id) }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
