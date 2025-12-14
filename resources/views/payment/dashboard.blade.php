@extends('layouts.app')

@section('title', 'Payment Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Payment Dashboard</h1>
            <p class="text-muted">Process and manage payments for completed orders</p>
        </div>
        <div class="col-md-4 text-end">
            <div class="btn-group">
                <a href="{{ route('payment.orders') }}" class="btn btn-primary btn-sm">Pending Payments</a>
                <a href="{{ route('payment.payments') }}" class="btn btn-info btn-sm">Payment History</a>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-2">Total Payments</p>
                            <h3 class="mb-0">₱{{ number_format($totalPayments, 2) }}</h3>
                        </div>
                        <span class="badge bg-success">All Time</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-2">Pending Payments</p>
                            <h3 class="mb-0">{{ $pendingPayments }}</h3>
                        </div>
                        <span class="badge bg-warning">Action Needed</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-2">Completed Payments</p>
                            <h3 class="mb-0">{{ $completedPayments }}</h3>
                        </div>
                        <span class="badge bg-success">Done</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Cards -->
    <div class="row">
        <div class="col-md-6">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">💳 Record Payments</h5>
                </div>
                <div class="card-body text-center">
                    <p class="card-text mb-3">Process payments for completed orders</p>
                    <div class="alert alert-info small mb-3">
                        <strong>{{ $pendingPayments }}</strong> orders awaiting payment
                    </div>
                    <a href="{{ route('payment.orders') }}" class="btn btn-primary w-100">
                        View Pending Orders →
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-success">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">📊 Payment History</h5>
                </div>
                <div class="card-body text-center">
                    <p class="card-text mb-3">View and manage all payment records</p>
                    <div class="alert alert-info small mb-3">
                        <strong>{{ $completedPayments }}</strong> total payments processed
                    </div>
                    <a href="{{ route('payment.payments') }}" class="btn btn-success w-100">
                        View All Payments →
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Information Box -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="alert alert-info border" role="alert">
                <h5 class="alert-heading">📋 Payment Processing Guide</h5>
                <ul class="mb-0 small">
                    <li><strong>Step 1:</strong> Click "View Pending Orders" to see orders needing payment</li>
                    <li><strong>Step 2:</strong> Click "Record Payment" on the order you want to process</li>
                    <li><strong>Step 3:</strong> Fill in payment details (method, reference, notes)</li>
                    <li><strong>Step 4:</strong> Click "Record Payment" to complete</li>
                    <li><strong>Step 5:</strong> View complete payment history and edit records if needed</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Payment Methods Info -->
    <div class="row mt-3">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Supported Payment Methods</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <strong>💵 Cash</strong>
                            <p class="small text-muted mb-0">Over-the-counter payment. Reference: Receipt #</p>
                        </div>
                        <div class="col-md-3">
                            <strong>💳 Card</strong>
                            <p class="small text-muted mb-0">Credit/Debit card. Reference: Last 4 digits</p>
                        </div>
                        <div class="col-md-3">
                            <strong>📝 Check</strong>
                            <p class="small text-muted mb-0">Cheque payment. Reference: Check number</p>
                        </div>
                        <div class="col-md-3">
                            <strong>🏦 Transfer</strong>
                            <p class="small text-muted mb-0">Bank transfer. Reference: Bank ref code</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card bg-light">
                <div class="card-body">
                    <h6 class="card-title">Quick Stats</h6>
                    <div class="row small">
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Daily Revenue:</strong> ₱{{ number_format($totalPayments, 2) }}</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Avg Payment Amount:</strong> ₱{{ $completedPayments > 0 ? number_format($totalPayments / $completedPayments, 2) : '0.00' }}</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Processing Rate:</strong> {{ $completedPayments }} / {{ ($completedPayments + $pendingPayments) }} orders</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection