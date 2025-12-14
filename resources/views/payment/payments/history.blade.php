@extends('layouts.app')

@section('title', 'Payment History')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Payment History</h1>
        </div>
    </div>

    <!-- Payment Summary -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-title">Total Completed Payments</h6>
                    <h3>₱{{ number_format(\App\Models\Payment::where('status', 'completed')->sum('amount'), 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6 class="card-title">Pending Payments</h6>
                    <h3>{{ \App\Models\Payment::where('status', 'pending')->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <h6 class="card-title">Total Pending Amount</h6>
                    <h3>₱{{ number_format(\App\Models\Payment::where('status', 'pending')->sum('amount'), 2) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Customer Method</th>
                        <th>Actual Method</th>
                        <th>Status</th>
                        <th>Payment Date</th>
                        <th>Recorded By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                    <tr>
                        <td><strong>#{{ $payment->order_id }}</strong></td>
                        <td>{{ $payment->order->customer->user->name }}</td>
                        <td>₱{{ number_format($payment->amount, 2) }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ ucfirst($payment->order->payment_method) }}</span>
                        </td>
                        <td>{{ ucfirst($payment->payment_method) }}</td>
                        <td>
                            @if($payment->status === 'completed')
                                <span class="badge bg-success">Completed</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span>
                            @endif
                        </td>
                        <td>{{ $payment->created_at->format('M d, Y H:i') }}</td>
                        <td>{{ $payment->recordedByUser->name }}</td>
                        <td>
                            <a href="{{ route('payment.payments.show', $payment->id) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('payment.payments.edit', $payment->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4">No payments recorded</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $payments->links() }}
    </div>
</div>
@endsection
