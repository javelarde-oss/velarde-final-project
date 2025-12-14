<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return match($user->role) {
            'admin' => redirect('/admin/dashboard'),
            'customer' => redirect('/customer/dashboard'),
            'staff' => redirect('/staff/dashboard'),
            'payment_staff' => redirect('/payment/dashboard'),
            default => redirect('/login'),
        };
    }
}
