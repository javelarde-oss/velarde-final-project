@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Admin Dashboard</h1>

    <div class="row">
        <div class="col-md-3">
            <div class="dashboard-stat">
                <h3>{{ $totalUsers }}</h3>
                <p>Total Users</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-stat">
                <h3>{{ $totalOrders }}</h3>
                <p>Total Orders</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-stat">
                <h3>{{ $pendingOrders }}</h3>
                <p>Pending Orders</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-stat">
                <h3>₱{{ number_format($totalRevenue, 2) }}</h3>
                <p>Total Revenue</p>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">User Management</h5>
                    <p class="card-text">Manage customers, staff, and payment personnel</p>
                    <a href="{{ route('admin.users') }}" class="btn btn-primary">Manage Users</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Service Management</h5>
                    <p class="card-text">Create and manage laundry services and pricing</p>
                    <a href="{{ route('admin.services') }}" class="btn btn-primary">Manage Services</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Order Management</h5>
                    <p class="card-text">View and manage all orders in the system</p>
                    <a href="{{ route('admin.orders') }}" class="btn btn-primary">View Orders</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
