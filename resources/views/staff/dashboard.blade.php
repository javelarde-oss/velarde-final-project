@extends('layouts.app')

@section('title', 'Staff Dashboard')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Staff Dashboard</h1>

    <!-- Status Overview Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <h5 class="card-title">Pending Pickup</h5>
                    <h2>{{ $pendingOrders }}</h2>
                    <p class="text-muted mb-0">Awaiting pickup</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">In Process</h5>
                    <h2>{{ $inProcessOrders }}</h2>
                    <p class="text-muted mb-0">Being processed</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Ready for Delivery</h5>
                    <h2>{{ $readyForDeliveryOrders }}</h2>
                    <p class="text-muted mb-0">Ready to ship</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Orders</h5>
                    <h2>{{ $pendingOrders + $inProcessOrders + $readyForDeliveryOrders }}</h2>
                    <p class="text-muted mb-0">In progress</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Order Status Section -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">📋 Update Order Status</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Select an order below to update its status</p>
                    
                    <!-- Pending Orders -->
                    @if($pendingOrders > 0)
                    <div class="mb-4">
                        <h6 class="text-warning">⏳ PENDING PICKUP</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Service</th>
                                        <th>Pickup Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse(\App\Models\Order::where('status', 'pending')->latest()->limit(5)->get() as $order)
                                    <tr>
                                        <td><strong>#{{ $order->id }}</strong></td>
                                        <td>{{ $order->customer->user->name }}</td>
                                        <td>{{ $order->laundryService->name }}</td>
                                        <td>{{ $order->pickup_date->format('M d, Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('staff.orders', $order->id) }}" class="btn btn-sm btn-warning">
                                                Mark In Process
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-3">No pending orders</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif

                    <!-- In Process Orders -->
                    @if($inProcessOrders > 0)
                    <div class="mb-4">
                        <h6 class="text-info">🔄 IN PROCESS</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Service</th>
                                        <th>Status Since</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse(\App\Models\Order::where('status', 'in_process')->latest()->limit(5)->get() as $order)
                                    <tr>
                                        <td><strong>#{{ $order->id }}</strong></td>
                                        <td>{{ $order->customer->user->name }}</td>
                                        <td>{{ $order->laundryService->name }}</td>
                                        <td>{{ $order->updated_at->format('M d, Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('staff.orders', $order->id) }}" class="btn btn-sm btn-primary">
                                                Mark Ready
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-3">No orders in process</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif

                    <!-- Ready for Delivery Orders -->
                    @if($readyForDeliveryOrders > 0)
                    <div class="mb-4">
                        <h6 class="text-primary">📦 READY FOR DELIVERY</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Service</th>
                                        <th>Ready Since</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse(\App\Models\Order::where('status', 'ready_for_delivery')->latest()->limit(5)->get() as $order)
                                    <tr>
                                        <td><strong>#{{ $order->id }}</strong></td>
                                        <td>{{ $order->customer->user->name }}</td>
                                        <td>{{ $order->laundryService->name }}</td>
                                        <td>{{ $order->updated_at->format('M d, Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('staff.orders', $order->id) }}" class="btn btn-sm btn-success">
                                                Log Delivery
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-3">No orders ready for delivery</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">📋 All Orders</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">View and manage all orders with detailed status information.</p>
                    <a href="{{ route('staff.orders') }}" class="btn btn-primary">View All Orders</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">✅ Status Legend</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled small">
                        <li><span class="badge bg-warning text-dark">Pending</span> - Awaiting pickup</li>
                        <li><span class="badge bg-info">In Process</span> - Being cleaned</li>
                        <li><span class="badge bg-primary">Ready</span> - Ready to deliver</li>
                        <li><span class="badge bg-success">Completed</span> - Delivered</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">💡 Instructions</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-0">
                        1. Pick order from pending list<br>
                        2. Mark as "In Process"<br>
                        3. When done, mark "Ready"<br>
                        4. Log delivery completion
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .dashboard-stat {
        padding: 20px;
        background: #f8f9fa;
        border-radius: 5px;
        text-align: center;
    }

    .dashboard-stat h3 {
        font-size: 2.5rem;
        font-weight: bold;
        color: #007bff;
        margin-bottom: 10px;
    }

    .dashboard-stat p {
        margin: 0;
        color: #666;
    }

    .table-hover tbody tr:hover {
        background-color: #f5f5f5 !important;
    }
</style>

@endsection