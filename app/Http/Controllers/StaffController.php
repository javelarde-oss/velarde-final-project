<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $pendingOrders = Order::where('status', 'pending')->count();
        $inProcessOrders = Order::where('status', 'in_process')->count();
        $readyForDeliveryOrders = Order::where('status', 'ready_for_delivery')->count();

        return view('staff.dashboard', compact('pendingOrders', 'inProcessOrders', 'readyForDeliveryOrders'));
    }

    // View All Orders
    public function orders()
    {
        $orders = Order::with('customer.user', 'laundryService')
            ->whereIn('status', ['pending', 'in_process', 'ready_for_delivery'])
            ->paginate(10);

        return view('staff.orders.index', compact('orders'));
    }

    // View Single Order
    public function viewOrder($id)
    {
        $order = Order::with('customer.user', 'laundryService', 'statusHistories.user', 'payment')->findOrFail($id);
        return view('staff.orders.show', compact('order'));
    }

    // Update Order Status
    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,in_process,ready_for_delivery,completed',
            'notes' => 'nullable|string',
        ]);

        // Ensure status flow is correct
        $validTransitions = [
            'pending' => ['in_process'],
            'in_process' => ['ready_for_delivery'],
            'ready_for_delivery' => ['completed'],
        ];

        if (!isset($validTransitions[$order->status]) || !in_array($validated['status'], $validTransitions[$order->status])) {
            return redirect()->back()->with('error', 'Invalid status transition');
        }

        $order->update(['status' => $validated['status']]);

        // Record status history
        $order->statusHistories()->create([
            'user_id' => auth()->id(),
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? '',
        ]);

        $message = match($validated['status']) {
            'in_process' => 'Order marked as in process',
            'ready_for_delivery' => 'Order marked as ready for delivery',
            'completed' => 'Order marked as completed',
        };

        return redirect('/staff/orders/' . $id)->with('success', $message);
    }

    // Log Delivery Completion
    public function deliveryCompletion($id)
    {
        $order = Order::findOrFail($id);
        
        if ($order->status !== 'ready_for_delivery') {
            return redirect()->back()->with('error', 'Order is not ready for delivery');
        }

        return view('staff.orders.delivery-completion', compact('order'));
    }

    public function storeDeliveryCompletion(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if ($order->status !== 'ready_for_delivery') {
            return redirect()->back()->with('error', 'Order is not ready for delivery');
        }

        $validated = $request->validate([
            'delivery_notes' => 'nullable|string',
        ]);

        $order->update([
            'status' => 'completed',
            'delivery_date' => now(),
        ]);

        $order->statusHistories()->create([
            'user_id' => auth()->id(),
            'status' => 'completed',
            'notes' => 'Delivery completed. ' . ($validated['delivery_notes'] ?? ''),
        ]);

        return redirect('/staff/orders/' . $id)->with('success', 'Delivery logged successfully');
    }
}
