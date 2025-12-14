@extends('layouts.app')

@section('title', 'Create Order')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Create New Order</h1>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('customer.orders.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="laundry_service_id" class="form-label">Select Service</label>
                    <select class="form-select @error('laundry_service_id') is-invalid @enderror" id="laundry_service_id" name="laundry_service_id" required onchange="updatePrice()">
                        <option value="">-- Select Service --</option>
                        @foreach($services as $service)
                        <option value="{{ $service->id }}" data-price="{{ $service->price_per_unit }}" data-unit="{{ $service->unit }}" {{ old('laundry_service_id') == $service->id ? 'selected' : '' }}>
                            {{ $service->name }} - ₱{{ number_format($service->price_per_unit, 2) }}/{{ $service->unit }}
                        </option>
                        @endforeach
                    </select>
                    @error('laundry_service_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="quantity" class="form-label">Quantity (<span id="unit-label">unit</span>)</label>
                    <input type="number" step="0.1" class="form-control @error('quantity') is-invalid @enderror" id="quantity" name="quantity" value="{{ old('quantity') }}" required onchange="updatePrice()" oninput="updatePrice()">
                    @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Total Price</label>
                    <input type="text" class="form-control" id="total-price" disabled>
                </div>

                <div class="mb-3">
                    <label for="pickup_date" class="form-label">Pickup Date & Time</label>
                    <input type="datetime-local" class="form-control @error('pickup_date') is-invalid @enderror" id="pickup_date" name="pickup_date" value="{{ old('pickup_date') }}" required>
                    @error('pickup_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="delivery_address" class="form-label">Delivery Address</label>
                    <textarea class="form-control @error('delivery_address') is-invalid @enderror" id="delivery_address" name="delivery_address" rows="3" required>{{ old('delivery_address') }}</textarea>
                    @error('delivery_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="special_instructions" class="form-label">Special Instructions (Optional)</label>
                    <textarea class="form-control @error('special_instructions') is-invalid @enderror" id="special_instructions" name="special_instructions" rows="3">{{ old('special_instructions') }}</textarea>
                    @error('special_instructions')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="payment_method" class="form-label">Payment Method</label>
                    <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method" required>
                        <option value="">-- Select Payment Method --</option>
                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>Credit/Debit Card</option>
                        <option value="check" {{ old('payment_method') == 'check' ? 'selected' : '' }}>Check</option>
                        <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    </select>
                    @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Create Order</button>
                    <a href="{{ route('customer.orders') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function updatePrice() {
    const select = document.getElementById('laundry_service_id');
    const quantity = parseFloat(document.getElementById('quantity').value) || 0;
    const pricePerUnit = parseFloat(select.options[select.selectedIndex].dataset.price) || 0;
    const unit = select.options[select.selectedIndex].dataset.unit || 'unit';

    document.getElementById('unit-label').textContent = unit;
    const totalPrice = quantity * pricePerUnit;
    document.getElementById('total-price').value = '₱' + totalPrice.toFixed(2);
}
</script>
@endsection
