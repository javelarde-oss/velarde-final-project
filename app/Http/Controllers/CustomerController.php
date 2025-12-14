<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\LaundryService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $customer = auth()->user()->customer;
        $orders = $customer->orders()->latest()->get();
        $pendingOrders = $customer->orders()->where('status', 'pending')->count();
        $completedOrders = $customer->orders()->where('status', 'completed')->count();

        return view('customer.dashboard', compact('orders', 'pendingOrders', 'completedOrders'));
    }

    // View Orders
    public function orders()
    {
        $customer = auth()->user()->customer;
        $orders = $customer->orders()->with('laundryService')->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    // View Single Order
    public function viewOrder($id)
    {
        $order = Order::findOrFail($id);
        
        if ($order->customer_id !== auth()->user()->customer->id) {
            return redirect('/customer/orders')->with('error', 'Unauthorized');
        }

        $order->load('laundryService', 'statusHistories.user', 'payment');
        return view('customer.orders.show', compact('order'));
    }

    // Create Order
    public function createOrder()
    {
        $services = LaundryService::where('is_active', true)->get();
        return view('customer.orders.create', compact('services'));
    }

    public function storeOrder(Request $request)
    {
        $customer = auth()->user()->customer;

        $validated = $request->validate([
            'laundry_service_id' => 'required|exists:laundry_services,id',
            'quantity' => 'required|numeric|min:0.1',
            'pickup_date' => 'required|date|after_or_equal:today',
            'delivery_address' => 'required|string|max:255',
            'special_instructions' => 'nullable|string',
            'payment_method' => 'required|in:cash,card,check,transfer',
        ]);

        $service = LaundryService::findOrFail($validated['laundry_service_id']);
        $total_price = $service->price_per_unit * $validated['quantity'];

        $order = $customer->orders()->create([
            'laundry_service_id' => $validated['laundry_service_id'],
            'quantity' => $validated['quantity'],
            'total_price' => $total_price,
            'pickup_date' => $validated['pickup_date'],
            'delivery_address' => $validated['delivery_address'],
            'special_instructions' => $validated['special_instructions'],
            'payment_method' => $validated['payment_method'],
            'status' => 'pending',
        ]);

        // Record status history
        $order->statusHistories()->create([
            'user_id' => auth()->id(),
            'status' => 'pending',
            'notes' => 'Order created',
        ]);

        return redirect('/customer/orders/' . $order->id)->with('success', 'Order created successfully');
    }

    // Update Order
    public function editOrder($id)
    {
        $order = Order::findOrFail($id);
        
        if ($order->customer_id !== auth()->user()->customer->id) {
            return redirect('/customer/orders')->with('error', 'Unauthorized');
        }

        if (!$order->canBeUpdated()) {
            return redirect('/customer/orders')->with('error', 'Order cannot be updated');
        }

        $services = LaundryService::where('is_active', true)->get();
        return view('customer.orders.edit', compact('order', 'services'));
    }

    public function updateOrder(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        if ($order->customer_id !== auth()->user()->customer->id) {
            return redirect('/customer/orders')->with('error', 'Unauthorized');
        }

        if (!$order->canBeUpdated()) {
            return redirect('/customer/orders')->with('error', 'Order cannot be updated');
        }

        $validated = $request->validate([
            'quantity' => 'required|numeric|min:0.1',
            'delivery_address' => 'required|string|max:255',
            'special_instructions' => 'nullable|string',
        ]);

        $service = $order->laundryService;
        $validated['total_price'] = $service->price_per_unit * $validated['quantity'];

        $order->update($validated);

        return redirect('/customer/orders/' . $order->id)->with('success', 'Order updated successfully');
    }

    // Cancel Order
    public function cancelOrder($id)
    {
        $order = Order::findOrFail($id);
        
        if ($order->customer_id !== auth()->user()->customer->id) {
            return redirect('/customer/orders')->with('error', 'Unauthorized');
        }

        if (!$order->canBeCancelled()) {
            return redirect('/customer/orders/' . $order->id)->with('error', 'Order cannot be cancelled');
        }

        $order->update(['status' => 'cancelled']);

        $order->statusHistories()->create([
            'user_id' => auth()->id(),
            'status' => 'cancelled',
            'notes' => 'Order cancelled by customer',
        ]);

        return redirect('/customer/orders')->with('success', 'Order cancelled successfully');
    }
}
