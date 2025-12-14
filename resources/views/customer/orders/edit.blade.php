@extends('layouts.app')

@section('title', 'Edit Order')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Edit Order #{{ $order->id }}</h1>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('customer.orders.update', $order->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Service</label>
                    <input type="text" class="form-control" value="{{ $order->laundryService->name }}" disabled>
                </div>

                <div class="mb-3">
                    <label for="quantity" class="form-label">Quantity ({{ $order->laundryService->unit }})</label>
                    <input type="number" step="0.1" class="form-control @error('quantity') is-invalid @enderror" id="quantity" name="quantity" value="{{ old('quantity', $order->quantity) }}" required onchange="updatePrice()" oninput="updatePrice()">
                    @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Total Price</label>
                    <input type="text" class="form-control" id="total-price" disabled>
                </div>

                <div class="mb-3">
                    <label for="delivery_address" class="form-label">Delivery Address</label>
                    <textarea class="form-control @error('delivery_address') is-invalid @enderror" id="delivery_address" name="delivery_address" rows="3" required>{{ old('delivery_address', $order->delivery_address) }}</textarea>
                    @error('delivery_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="special_instructions" class="form-label">Special Instructions (Optional)</label>
                    <textarea class="form-control @error('special_instructions') is-invalid @enderror" id="special_instructions" name="special_instructions" rows="3">{{ old('special_instructions', $order->special_instructions) }}</textarea>
                    @error('special_instructions')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Order</button>
                    <a href="{{ route('customer.orders.show', $order->id) }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function updatePrice() {
    const quantity = parseFloat(document.getElementById('quantity').value) || 0;
    const pricePerUnit = {{ $order->laundryService->price_per_unit }};
    const totalPrice = quantity * pricePerUnit;
    document.getElementById('total-price').value = '₱' + totalPrice.toFixed(2);
}

// Initialize price on page load
window.addEventListener('load', updatePrice);
</script>
@endsection
