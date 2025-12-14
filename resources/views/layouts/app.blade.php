<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laundry Tracker') - Laundry Pick-up and Delivery Tracker</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
        }

        body {
            background-color: #ecf0f1;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
        }

        .sidebar {
            background-color: var(--primary-color);
            min-height: 100vh;
            padding: 0;
            position: fixed;
            width: 250px;
            left: 0;
            top: 56px;
        }

        .sidebar a {
            color: #ecf0f1;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            border-left: 4px solid transparent;
            transition: all 0.3s;
        }

        .sidebar a:hover {
            background-color: rgba(52, 152, 219, 0.3);
            border-left-color: var(--secondary-color);
        }

        .sidebar a.active {
            background-color: var(--secondary-color);
            border-left-color: #fff;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
            margin-top: 56px;
        }

        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
        }

        .btn-primary {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }

        .badge {
            padding: 8px 12px;
            font-size: 0.875rem;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(52, 152, 219, 0.1);
        }

        .dashboard-stat {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
        }

        .dashboard-stat h3 {
            font-size: 2rem;
            color: var(--secondary-color);
            margin: 0;
        }

        .dashboard-stat p {
            color: #7f8c8d;
            margin: 5px 0 0 0;
        }

        .form-label {
            font-weight: 600;
            color: var(--primary-color);
        }

        .alert {
            border: none;
            border-radius: 8px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                top: 0;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                margin-top: 0;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">
                <i class="bi bi-basket"></i> Laundry Tracker
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">{{ auth()->user()->name }}</a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link" style="cursor: pointer;">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @if(auth()->check())
    <div class="sidebar">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="@if(request()->routeIs('admin.dashboard')) active @endif">Dashboard</a>
            <a href="{{ route('admin.users') }}" class="@if(request()->routeIs('admin.users*')) active @endif">Users</a>
            <a href="{{ route('admin.services') }}" class="@if(request()->routeIs('admin.services*')) active @endif">Services</a>
            <a href="{{ route('admin.orders') }}" class="@if(request()->routeIs('admin.orders*')) active @endif">Orders</a>
        @elseif(auth()->user()->isCustomer())
            <a href="{{ route('customer.dashboard') }}" class="@if(request()->routeIs('customer.dashboard')) active @endif">Dashboard</a>
            <a href="{{ route('customer.orders') }}" class="@if(request()->routeIs('customer.orders*')) active @endif">My Orders</a>
            <a href="{{ route('customer.orders.create') }}" class="@if(request()->routeIs('customer.orders.create')) active @endif">New Order</a>
        @elseif(auth()->user()->isStaff())
            <a href="{{ route('staff.dashboard') }}" class="@if(request()->routeIs('staff.dashboard')) active @endif">Dashboard</a>
            <a href="{{ route('staff.orders') }}" class="@if(request()->routeIs('staff.orders*')) active @endif">Orders</a>
        @elseif(auth()->user()->isPaymentStaff())
            <a href="{{ route('payment.dashboard') }}" class="@if(request()->routeIs('payment.dashboard')) active @endif">Dashboard</a>
            <a href="{{ route('payment.orders') }}" class="@if(request()->routeIs('payment.orders*')) active @endif">Pending Payments</a>
            <a href="{{ route('payment.payments') }}" class="@if(request()->routeIs('payment.payments*')) active @endif">Payment History</a>
        @endif
    </div>
    @endif

    <div class="main-content">
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
