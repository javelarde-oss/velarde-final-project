<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $totalPayments = Payment::where('status', 'completed')->sum('amount');
        $pendingPayments = Order::where('is_paid', false)->where('status', 'completed')->count();
        $completedPayments = Payment::where('status', 'completed')->count();

        return view('payment.dashboard', compact('totalPayments', 'pendingPayments', 'completedPayments'));
    }

    // View Orders Pending Payment
    public function pendingOrders()
    {
        $orders = Order::where('is_paid', false)
            ->where('status', 'completed')
            ->with('customer.user', 'laundryService')
            ->paginate(10);

        return view('payment.orders.index', compact('orders'));
    }

    // View Single Order
    public function viewOrder($id)
    {
        $order = Order::findOrFail($id);
        $order->load('customer.user', 'laundryService', 'payment');
        return view('payment.orders.show', compact('order'));
    }

    // Record Payment
    public function recordPayment($id)
    {
        $order = Order::findOrFail($id);

        if ($order->is_paid) {
            return redirect('/payment/orders')->with('error', 'Order already paid');
        }

        return view('payment.payments.create', compact('order'));
    }

    public function storePayment(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if ($order->is_paid) {
            return redirect('/payment/orders')->with('error', 'Order already paid');
        }

        $validated = $request->validate([
            'payment_method' => 'required|in:cash,card,check,transfer',
            'transaction_reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'amount' => 'required|numeric|min:0.01',
            'status' => 'required|in:pending,completed',
        ]);

        if ($validated['amount'] != $order->total_price) {
            return redirect()->back()->with('error', 'Payment amount does not match order total');
        }

        $payment = Payment::create([
            'order_id' => $order->id,
            'recorded_by' => auth()->id(),
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'transaction_reference' => $validated['transaction_reference'],
            'notes' => $validated['notes'],
            'status' => $validated['status'],
        ]);

        // Only mark as paid if status is completed
        if ($validated['status'] === 'completed') {
            $order->update(['is_paid' => true]);
        }

        return redirect('/payment/payments')->with('success', 'Payment recorded successfully');
    }

    // View Payment History
    public function paymentHistory()
    {
        $payments = Payment::with('order.customer.user', 'recordedByUser')->paginate(10);
        return view('payment.payments.history', compact('payments'));
    }

    // View Payment Details
    public function viewPayment($id)
    {
        $payment = Payment::with('order.customer.user', 'recordedByUser')->findOrFail($id);
        return view('payment.payments.show', compact('payment'));
    }

    // Edit Payment (Adjustment)
    public function editPayment($id)
    {
        $payment = Payment::findOrFail($id);
        return view('payment.payments.edit', compact('payment'));
    }

    public function updatePayment(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);

        $validated = $request->validate([
            'payment_method' => 'required|in:cash,card,check,transfer',
            'transaction_reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,completed',
        ]);

        $previousStatus = $payment->status;
        $payment->update($validated);

        // Update order.is_paid based on status change
        if ($validated['status'] === 'completed' && $previousStatus !== 'completed') {
            $payment->order->update(['is_paid' => true]);
        } elseif ($validated['status'] === 'pending' && $previousStatus === 'completed') {
            $payment->order->update(['is_paid' => false]);
        }

        return redirect('/payment/payments')->with('success', 'Payment updated successfully');
    }
}
