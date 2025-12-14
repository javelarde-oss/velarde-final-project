# Customer Order to Payment Module Integration Guide

## Complete Order Lifecycle with Automatic Payment Integration

This guide explains how customer orders automatically integrate with the Payment Module for payment tracking and recording.

---

## 📋 TABLE OF CONTENTS

1. [Order to Payment Flow](#order-to-payment-flow)
2. [Customer Order Creation](#customer-order-creation)
3. [Order Status Progression](#order-status-progression)
4. [Payment Module Integration](#payment-module-integration)
5. [Payment Recording](#payment-recording)
6. [Complete Workflow Example](#complete-workflow-example)
7. [Database Relationships](#database-relationships)
8. [Status Tracking](#status-tracking)

---

## ORDER TO PAYMENT FLOW

### Complete System Workflow

```
┌─────────────────────────────────────────────────────────────┐
│                  CUSTOMER MODULE                            │
├─────────────────────────────────────────────────────────────┤
│                                                               │
│  1. Customer Creates Order                                   │
│     ├─ Select Service                                        │
│     ├─ Enter Quantity                                        │
│     ├─ Set Pickup Date                                       │
│     └─ Set Delivery Address                                  │
│                                                               │
│  2. Order Status: PENDING                                    │
│     ├─ is_paid: false                                        │
│     ├─ Order ID: #5                                          │
│     └─ Total Price: ₱375.00                                  │
│                                                               │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│                   STAFF MODULE                              │
├─────────────────────────────────────────────────────────────┤
│                                                               │
│  3. Staff Picks Up Order                                     │
│     └─ Status: PENDING → IN_PROCESS                          │
│                                                               │
│  4. Staff Processes Order                                    │
│     └─ Status: IN_PROCESS → READY_FOR_DELIVERY              │
│                                                               │
│  5. Staff Logs Delivery                                      │
│     └─ Status: READY_FOR_DELIVERY → COMPLETED               │
│     ├─ Delivery Date: Set                                    │
│     └─ is_paid: Still FALSE                                  │
│                                                               │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│                 PAYMENT MODULE                              │
├─────────────────────────────────────────────────────────────┤
│                                                               │
│  6. Payment Staff Views Dashboard                            │
│     └─ Sees Pending Payments Count                           │
│        (Orders with status=COMPLETED & is_paid=false)        │
│                                                               │
│  7. Payment Staff Records Payment                            │
│     ├─ Order ID: #5                                          │
│     ├─ Amount: ₱375.00 (must match exactly)                  │
│     ├─ Method: Cash/Card/Check/Transfer                      │
│     ├─ Reference: Optional transaction reference             │
│     └─ Notes: Optional additional info                       │
│                                                               │
│  8. Payment Created in Database                              │
│     ├─ Payment ID: #42                                       │
│     ├─ Order ID: #5                                          │
│     ├─ Amount: ₱375.00                                       │
│     ├─ Status: COMPLETED                                     │
│     ├─ Recorded By: Ana Garcia (payment staff)               │
│     └─ Timestamp: 2025-12-14 5:00 PM                         │
│                                                               │
│  9. Order Updated Automatically                              │
│     └─ is_paid: true                                         │
│     └─ Order marked as PAID                                  │
│                                                               │
│  10. Payment Removed from Pending List                       │
│      └─ No longer appears in pending payments                │
│                                                               │
│  11. Payment Available in History                            │
│      ├─ Payment History List                                 │
│      ├─ Payment Details View                                 │
│      └─ Payment Edit for Corrections                         │
│                                                               │
└─────────────────────────────────────────────────────────────┘
```

---

## CUSTOMER ORDER CREATION

### Customer Creates Order (Step 1)

**Route:** `POST /customer/orders`  
**View:** `/customer/orders/create`  
**Controller:** `CustomerController@storeOrder()`

### Order Form

| Field | Type | Required | Value |
|-------|------|----------|-------|
| Service | Select | ✅ | laundry_service_id |
| Quantity | Number | ✅ | quantity (kg/pieces) |
| Pickup Date | Date | ✅ | pickup_date |
| Delivery Address | Text | ✅ | delivery_address |
| Special Instructions | Text | ❌ | special_instructions |

### Order Created with Defaults

```php
[
    'customer_id' => 2,              // Logged-in customer
    'laundry_service_id' => 1,       // Selected service
    'quantity' => 2.5,               // User entered
    'total_price' => 375.00,         // Auto-calculated (2.5 × 150)
    'pickup_date' => '2025-12-15',   // User selected
    'delivery_date' => null,         // Set later by staff
    'delivery_address' => '123 Main St', // User entered
    'special_instructions' => 'Gentle wash', // User entered
    'status' => 'pending',           // DEFAULT STATUS
    'is_paid' => false,              // DEFAULT - NOT PAID YET
    'created_at' => '2025-12-14 10:00 AM',
    'updated_at' => '2025-12-14 10:00 AM'
]
```

### Key Field for Payment Integration

```
is_paid: false
↓
This field indicates order is UNPAID
↓
Payment Module watches for:
  - status = 'completed'
  - is_paid = false
↓
These orders appear in pending payments
```

---

## ORDER STATUS PROGRESSION

### Order Lifecycle States

```
PENDING (Customer Created)
  ├─ is_paid: false
  ├─ Order awaiting staff pickup
  └─ Duration: Minutes to hours

    ↓ (Staff picks up)
    
IN_PROCESS (Being Cleaned)
  ├─ is_paid: false (STILL UNPAID)
  ├─ Order at laundry facility
  └─ Duration: Hours to days

    ↓ (Staff finishes cleaning)
    
READY_FOR_DELIVERY (Awaiting Delivery)
  ├─ is_paid: false (STILL UNPAID)
  ├─ Order ready to ship
  └─ Duration: Minutes to hours

    ↓ (Staff delivers)
    
COMPLETED (Delivered)
  ├─ is_paid: false (NOW READY FOR PAYMENT)
  ├─ Delivery Date: Set automatically
  └─ Order delivered to customer
  
    ↓ (Payment Staff Records Payment)
    
PAID (Payment Recorded)
  ├─ is_paid: true ✅
  ├─ Payment ID: #42
  └─ Payment Module has record
```

### Payment Readiness Conditions

Order is ready for payment when:

```
✅ status = 'completed'        (Order delivered)
✅ is_paid = false            (Payment not recorded yet)
✅ total_price > 0            (Has amount to pay)
```

When both conditions met:
```
Order appears in: /payment/orders
Label: "Pending Payments"
Button: "Record Payment"
```

---

## PAYMENT MODULE INTEGRATION

### How Payment Module Accesses Customer Orders

**Database Query:**
```sql
SELECT * FROM orders
WHERE status = 'completed'
AND is_paid = false
ORDER BY updated_at DESC;
```

**Eloquent Query:**
```php
$pendingOrders = Order::where('is_paid', false)
    ->where('status', 'completed')
    ->with('customer.user', 'laundryService')
    ->paginate(10);
```

### Payment Module Views Customer Data

**From Order Record:**
```
Order ID:      #5
Customer ID:   2
Service ID:    1
Quantity:      2.5 kg
Total Price:   ₱375.00
Delivery Date: 2025-12-14 4:30 PM
```

**From Related Customer Record:**
```
Customer Name: John Doe
Email:         john@example.com
Phone:         09XX-XXX-XXXX
Address:       123 Main Street
City:          Manila
```

**From Related Service Record:**
```
Service Name:  Regular Wash
Unit:          kg
Price/Unit:    ₱150.00
```

### Payment Data Structure

When payment recorded:

```php
Payment::create([
    'order_id' => $order->id,              // Link to customer's order
    'recorded_by' => auth()->id(),         // Which staff member
    'amount' => $order->total_price,       // From customer's order (₱375.00)
    'payment_method' => 'cash',            // How customer paid
    'transaction_reference' => 'MANUAL-001', // Receipt/reference
    'notes' => 'Customer paid at facility', // Payment notes
    'status' => 'completed',               // Payment status
    'created_at' => now(),                 // When recorded
    'updated_at' => now()
])
```

### Order Updated Automatically

```php
$order->update(['is_paid' => true]);

Result:
├─ Order.is_paid: false → true
├─ Order removed from pending list
└─ Payment appears in payment history
```

---

## PAYMENT RECORDING

### Payment Staff Records Payment (Step 8-11)

**Route:** `POST /payment/orders/{id}/record-payment`

### Form Fields

| Field | Source | Type | Value |
|-------|--------|------|-------|
| Order ID | Auto | Display | #5 |
| Customer | Auto | Display | John Doe |
| Service | Auto | Display | Regular Wash |
| Amount Due | Auto | Display | ₱375.00 (from order) |
| Payment Amount | Manual | Number | Must = ₱375.00 |
| Method | Manual | Select | cash/card/check/transfer |
| Reference | Manual | Text | Optional |
| Notes | Manual | Text | Optional |

### Validation Rules

```php
[
    'amount' => 'required|numeric|min:0.01',
    'payment_method' => 'required|in:cash,card,check,transfer',
    'transaction_reference' => 'nullable|string|max:255',
    'notes' => 'nullable|string',
]

// Additional validation:
if ($amount != $order->total_price) {
    error: 'Payment amount does not match order total'
}
```

### Success Actions

When payment recorded successfully:

1. **Payment Created**
   ```
   Payment ID: #42
   Order ID: #5
   Amount: ₱375.00
   Status: completed
   ```

2. **Order Updated**
   ```
   Order ID: #5
   is_paid: false → true
   ```

3. **User Redirected**
   ```
   Redirect to: /payment/orders
   Message: "Payment recorded successfully"
   Order #5 removed from pending list
   ```

4. **Payment Available**
   ```
   View in: /payment/payments
   Edit in: /payment/payments/{id}/edit
   ```

---

## COMPLETE WORKFLOW EXAMPLE

### Real-World Scenario: Order #5

**Day 1 - 10:00 AM**
```
CUSTOMER ACTION:
├─ Log in: john@example.com
├─ Create Order
│  ├─ Service: Regular Wash (₱150/kg)
│  ├─ Quantity: 2.5 kg
│  ├─ Total Price: ₱375.00 (auto-calculated)
│  ├─ Pickup Date: Tomorrow, 10:00 AM
│  └─ Delivery Address: 123 Main Street, Manila
│
└─ Order Created:
   ├─ Order ID: #5
   ├─ Status: PENDING
   ├─ is_paid: false
   └─ Visible in: /customer/orders

DATABASE:
└─ orders table:
   ├─ id: 5
   ├─ customer_id: 2 (John Doe)
   ├─ laundry_service_id: 1
   ├─ quantity: 2.5
   ├─ total_price: 375.00
   ├─ status: pending
   ├─ is_paid: false ← PAYMENT NOT YET RECORDED
   └─ created_at: 2025-12-14 10:00 AM
```

**Day 2 - 10:30 AM**
```
STAFF ACTION:
├─ Log in: maria@laundrysystem.com
├─ Pick up Order #5
└─ Update Status: PENDING → IN_PROCESS

DATABASE UPDATE:
├─ orders.status: pending → in_process
└─ orders.is_paid: STILL false (no change)
```

**Day 2 - 2:00 PM**
```
STAFF ACTION:
├─ Finish cleaning Order #5
└─ Update Status: IN_PROCESS → READY_FOR_DELIVERY

DATABASE UPDATE:
├─ orders.status: in_process → ready_for_delivery
└─ orders.is_paid: STILL false (no change)
```

**Day 2 - 4:30 PM**
```
STAFF ACTION:
├─ Log in: maria@laundrysystem.com
├─ Deliver Order #5
├─ Log Delivery Completion
└─ Update Status: READY_FOR_DELIVERY → COMPLETED

DATABASE UPDATE:
├─ orders.status: ready_for_delivery → completed
├─ orders.delivery_date: 2025-12-14 4:30 PM
└─ orders.is_paid: STILL false ← PAYMENT STAFF NOW SEES THIS

PAYMENT MODULE NOW SEES:
└─ /payment/orders shows Order #5
   ├─ Status: COMPLETED ✓
   ├─ is_paid: false ✓
   ├─ Customer: John Doe
   ├─ Amount: ₱375.00
   └─ Button: "Record Payment"
```

**Day 2 - 5:00 PM**
```
PAYMENT STAFF ACTION:
├─ Log in: ana@laundrysystem.com
├─ View Payment Dashboard
│  └─ Pending Payments: 1 ← Shows Order #5
├─ Click "View Pending Orders"
│  └─ See Order #5 in list
├─ Click "Record Payment" on Order #5
│
└─ Payment Form Opens:
   ├─ Order #5 (auto-filled)
   ├─ Customer: John Doe (auto-filled)
   ├─ Amount Due: ₱375.00 (auto-filled from order.total_price)
   ├─ Select Method: Cash
   ├─ Reference: MANUAL-001
   ├─ Notes: Customer paid at facility
   └─ Click "Record Payment"

DATABASE ACTIONS:
├─ Create Payment Record:
│  ├─ id: 42
│  ├─ order_id: 5 ← Links back to customer's order
│  ├─ amount: 375.00 (from order.total_price)
│  ├─ payment_method: cash
│  ├─ transaction_reference: MANUAL-001
│  ├─ status: completed
│  ├─ recorded_by: 6 (Ana Garcia - payment staff)
│  └─ created_at: 2025-12-14 5:00 PM
│
└─ Update Order Record:
   ├─ orders.id: 5
   ├─ orders.is_paid: false → true ✅
   └─ updated_at: 2025-12-14 5:00 PM

USER FEEDBACK:
├─ Message: "Payment recorded successfully"
├─ Redirect: /payment/orders
└─ Order #5 REMOVED from pending list
```

**Day 2 - 5:15 PM**
```
PAYMENT STAFF ACTIONS:
├─ View Payment History: /payment/payments
│  └─ Payment #42 appears with:
│     ├─ Order #5
│     ├─ John Doe
│     ├─ ₱375.00
│     ├─ Method: Cash
│     └─ Reference: MANUAL-001
│
└─ Can Edit Payment Details:
   ├─ Click "Edit" on Payment #42
   ├─ Update method/reference/notes
   └─ Amount LOCKED (cannot change)

DASHBOARD UPDATED:
├─ Pending Payments: 1 → 0 (decreased)
├─ Completed Payments: 12 → 13 (increased)
└─ Total Payments: ₱15,250.00 → ₱15,625.00 (increased)
```

**WORKFLOW COMPLETE ✅**

```
Customer Order #5: PAID
Payment Record #42: CREATED
Order Status: COMPLETED
Payment Status: COMPLETED
is_paid Flag: true
Ready for: Report/Analysis
```

---

## DATABASE RELATIONSHIPS

### Table Structure

**orders table**
```
id            | customer_id | laundry_service_id | total_price | status    | is_paid | ...
5             | 2           | 1                  | 375.00      | completed | false   | ...
              ↓                                                             ↓
              (linked to)                                          (checked by payment)
```

**payments table**
```
id | order_id | amount  | status    | recorded_by | ...
42 | 5        | 375.00  | completed | 6           | ...
     ↑                                              
     (links back to order)
```

### Eloquent Relationships

**Order Model**
```php
public function payment()
{
    return $this->hasOne(Payment::class);
}
```

**Payment Model**
```php
public function order()
{
    return $this->belongsTo(Order::class);
}
```

### Access Patterns

```
From Customer Order:
├─ Get Payment: $order->payment
└─ Get Payment Amount: $order->payment->amount

From Payment Record:
├─ Get Order: $payment->order
├─ Get Customer: $payment->order->customer
└─ Get Amount from Order: $payment->order->total_price
```

---

## STATUS TRACKING

### Key Statuses for Payment Integration

| Status | Module | is_paid | Payment Ready | Action |
|--------|--------|---------|---------------|--------|
| pending | Customer | false | ❌ No | Customer creates |
| in_process | Staff | false | ❌ No | Staff processing |
| ready_for_delivery | Staff | false | ❌ No | Staff delivering |
| completed | Staff | false | ✅ Yes | Payment staff processes |
| completed | Staff | true | ❌ No | Payment recorded |

### Payment Module Filters

```php
// Pending Payments Query
Order::where('is_paid', false)     // NOT YET PAID
     ->where('status', 'completed') // BUT DELIVERED
     ->get()

// This shows orders:
// 1. Completed delivery (status = 'completed')
// 2. Not yet paid (is_paid = false)
// 3. Ready for payment processing
```

### Status History

**Order Status History** (tracked by StatusHistory records)
```
2025-12-14 10:00: pending → Customer creates
2025-12-14 10:30: in_process → Staff picks up
2025-12-14 2:00: ready_for_delivery → Staff finishes
2025-12-14 4:30: completed → Staff delivers
```

**Payment Information**
```
2025-12-14 5:00: Payment Created → Ana Garcia records
Payment Status: completed
is_paid flag: true
```

---

## INTEGRATION SUMMARY

### Automatic Flow

```
Customer Creates Order
       ↓
is_paid = false (automatic)
       ↓
Staff processes order
       ↓
Status → completed (automatic)
       ↓
Order appears in Payment Module
       ↓
Payment Staff Records Payment
       ↓
Payment Record Created (links to Order)
       ↓
is_paid = true (automatic)
       ↓
Order removed from pending
       ↓
Payment in history
```

### Key Integration Points

1. **Order Creation**
   - is_paid defaults to false
   - Amount set as total_price

2. **Order Completion**
   - Status set to completed
   - Payment Module queries: status = completed & is_paid = false

3. **Payment Recording**
   - Amount validates against order.total_price
   - Payment.order_id links to Order
   - Order.is_paid set to true

4. **Payment History**
   - Shows all recorded payments
   - Links back to customer orders
   - Can edit details

---

## VERIFICATION CHECKLIST

- ✅ Order model has is_paid field (boolean, default false)
- ✅ Order model has payment relationship (hasOne)
- ✅ Order model tracks total_price
- ✅ Payment model links to Order (belongsTo)
- ✅ Payment recording validates amount matches order total
- ✅ Payment recording creates record and updates is_paid
- ✅ Payment Module queries for is_paid = false & status = completed
- ✅ Payment history accessible after recording
- ✅ Payment details editable (method, reference, notes)
- ✅ Order removed from pending after payment

---

## RELATED DOCUMENTATION

- [CUSTOMER_CRUD_GUIDE.md](CUSTOMER_CRUD_GUIDE.md) - Customer order operations
- [PAYMENT_CRUD_GUIDE.md](PAYMENT_CRUD_GUIDE.md) - Payment operations
- [STAFF_CRUD_GUIDE.md](STAFF_CRUD_GUIDE.md) - Staff order processing
- [PAYMENT_STAFF_DASHBOARD_GUIDE.md](PAYMENT_STAFF_DASHBOARD_GUIDE.md) - Payment dashboard
- [PAYMENT_QUICK_REFERENCE.md](PAYMENT_QUICK_REFERENCE.md) - Payment quick ref

---

**Integration Status: ✅ COMPLETE**

**Every customer order automatically integrates with the Payment Module:**
- Orders tracked with is_paid flag
- Payment Module queries unpaid completed orders
- Payment recording creates permanent record
- Order-Payment relationship maintained
- Full audit trail and history preserved

---

*Last Updated: December 14, 2025*  
*Version: 1.0.0*  
*Status: ✅ FULLY INTEGRATED*
