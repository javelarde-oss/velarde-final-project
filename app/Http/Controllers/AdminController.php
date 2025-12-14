<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LaundryService;
use App\Models\Order;
use App\Models\Staff;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('is_paid', true)->sum('total_price');
        $pendingOrders = Order::where('status', 'pending')->count();

        return view('admin.dashboard', compact('totalUsers', 'totalOrders', 'totalRevenue', 'pendingOrders'));
    }

    // Users Management
    public function users()
    {
        $users = User::paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:customer,staff,payment_staff,admin',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        $user = User::create($validated);

        if ($validated['role'] === 'staff') {
            Staff::create([
                'user_id' => $user->id,
                'position' => 'Staff',
                'is_active' => true,
            ]);
        }

        return redirect('/admin/users')->with('success', 'User created successfully');
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:customer,staff,payment_staff,admin',
        ]);

        $user->update($validated);

        if ($validated['role'] === 'staff' && !$user->staff) {
            Staff::create([
                'user_id' => $user->id,
                'position' => 'Staff',
                'is_active' => true,
            ]);
        }

        return redirect('/admin/users')->with('success', 'User updated successfully');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect('/admin/users')->with('success', 'User deleted successfully');
    }

    // Laundry Services Management
    public function services()
    {
        $services = LaundryService::paginate(10);
        return view('admin.services.index', compact('services'));
    }

    public function createService()
    {
        return view('admin.services.create');
    }

    public function storeService(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_per_unit' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
        ]);

        LaundryService::create($validated);

        return redirect('/admin/services')->with('success', 'Service created successfully');
    }

    public function editService($id)
    {
        $service = LaundryService::findOrFail($id);
        return view('admin.services.edit', compact('service'));
    }

    public function updateService(Request $request, $id)
    {
        $service = LaundryService::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_per_unit' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'is_active' => 'boolean',
        ]);

        $service->update($validated);

        return redirect('/admin/services')->with('success', 'Service updated successfully');
    }

    public function deleteService($id)
    {
        $service = LaundryService::findOrFail($id);
        $service->delete();

        return redirect('/admin/services')->with('success', 'Service deleted successfully');
    }

    // Orders Management
    public function orders()
    {
        $orders = Order::with('customer.user', 'laundryService')->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function viewOrder($id)
    {
        $order = Order::with('customer.user', 'laundryService', 'statusHistories.user', 'payment')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function deleteOrder($id)
    {
        $order = Order::findOrFail($id);
        
        if ($order->status !== 'pending' && $order->status !== 'cancelled') {
            return redirect('/admin/orders')->with('error', 'Can only delete pending or cancelled orders');
        }

        $order->delete();

        return redirect('/admin/orders')->with('success', 'Order deleted successfully');
    }
}
