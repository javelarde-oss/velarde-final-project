# Laundry Staff CRUD Operations Guide

## Complete Staff Order Management System

This guide provides comprehensive documentation on all CRUD (Create, Read, Update, Delete) operations available for laundry staff in the Laundry Pick-up and Delivery Tracker System.

---

## 📋 TABLE OF CONTENTS

1. [Staff Dashboard Overview](#staff-dashboard-overview)
2. [Read Operations](#read-operations)
3. [Update Operations](#update-operations)
4. [Status Workflow](#status-workflow)
5. [Delivery Logging](#delivery-logging)
6. [Business Rules](#business-rules)
7. [Step-by-Step Tutorials](#step-by-step-tutorials)

---

## STAFF DASHBOARD OVERVIEW

**Route:** `GET /staff/dashboard`  
**View:** `/staff/dashboard`  
**Controller Method:** `StaffController@dashboard()`

### Dashboard Statistics

The staff dashboard displays key metrics for order management:

| Metric | Description | Status Count |
|--------|-------------|--------------|
| **Pending Orders** | Orders awaiting pickup | All pending orders |
| **In Process Orders** | Orders being cleaned | All in_process orders |
| **Ready for Delivery** | Orders ready to ship | All ready_for_delivery orders |
| **Total Active Orders** | Sum of all above | pending + in_process + ready_for_delivery |

### Dashboard Features

✅ **Real-time statistics** - Updated on each page load
✅ **Quick navigation** - Direct links to order lists
✅ **Visual overview** - Status counts at a glance
✅ **Action buttons** - Quick access to order management

#### Example Dashboard Display
```
Pending Orders: 5
In Process Orders: 3
Ready for Delivery: 2
```

---

## READ OPERATIONS

### View All Active Orders

**Route:** `GET /staff/orders`  
**View:** `/staff/orders/index`  
**Controller Method:** `StaffController@orders()`

#### Display Information

Each order in the list shows:

| Field | Description |
|-------|-------------|
| **Order ID** | Unique order identifier |
| **Customer Name** | Full name of customer |
| **Service** | Type of laundry service |
| **Quantity** | Amount and unit (kg, pieces) |
| **Status** | Current order status (color-coded badge) |
| **Pickup Date** | When order should be picked up |
| **Total Price** | Order total amount |
| **Actions** | View, Update Status, Log Delivery buttons |

#### Filtering

Orders displayed are filtered by status:
- ✅ Pending orders
- ✅ In Process orders
- ✅ Ready for Delivery orders
- ❌ Completed orders (excluded)
- ❌ Cancelled orders (excluded)

#### Pagination

- **Items per page:** 10 orders
- **Navigation:** Previous/Next buttons
- **Display:** Shows current page and total pages

#### Example URL
```
GET /staff/orders
GET /staff/orders?page=2
```

---

### View Single Order Details

**Route:** `GET /staff/orders/{id}`  
**View:** `/staff/orders/show`  
**Controller Method:** `StaffController@viewOrder($id)`

#### Detailed Information Displayed

**Order Information Section**
- Order ID
- Service Name & Unit
- Quantity
- Total Price
- Current Status
- Payment Status

**Customer Information Section**
- Customer Name
- Customer Email
- Customer Phone
- Delivery Address
- Special Instructions

**Status History Section**
- Complete timeline of all changes
- Who made each change (staff member name)
- Timestamp of each change
- Notes associated with each change

**Action Buttons**
- Update Status (if applicable)
- Log Delivery (if ready_for_delivery)
- Back to Orders List

#### Security Features

✅ **Order access** - Staff can view all orders
✅ **Related data loading** - Customer, service, and payment info included
✅ **404 handling** - Non-existent orders show 404 error

#### Example URL
```
GET /staff/orders/5
```

---

## UPDATE OPERATIONS

### Update Order Status (State Machine)

**Route:** `POST /staff/orders/{id}/status`  
**Controller Method:** `StaffController@updateOrderStatus($id)`

#### Status Update Form

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| **Status** | Select | ✅ Yes | Next status in workflow |
| **Notes** | Text | ❌ No | Why status is changing |

#### Valid Status Transitions

```
PENDING ──→ IN_PROCESS
   ↓ (Staff picks up order)
   
IN_PROCESS ──→ READY_FOR_DELIVERY
   ↓ (Staff finishes cleaning)
   
READY_FOR_DELIVERY ──→ COMPLETED
   ↓ (Staff delivers order)
   
(No other transitions allowed)
```

#### Business Rules for Status Updates

✅ **No skipping steps** - Must follow workflow order
✅ **Valid transitions only** - Invalid transitions rejected
✅ **Status history logging** - All changes recorded
✅ **User attribution** - Staff member ID tracked
✅ **Timestamps** - Automatic timestamps on all changes
✅ **Notes optional** - Can add context notes
✅ **Immutable history** - Cannot delete historical records

#### Validation Rules

```php
'status' => 'required|in:pending,in_process,ready_for_delivery,completed'
'notes' => 'nullable|string'
```

#### Update Request Example

```bash
POST /staff/orders/5/status
Content-Type: application/x-www-form-urlencoded

status=in_process&
notes=Order picked up at 9:30 AM, brought to facility
```

#### Response on Success

- **Status Code:** 302 (Redirect)
- **Redirect Location:** `/staff/orders/{id}`
- **Session Message:** "Order marked as [status]"
- **Order Status:** Updated immediately
- **Status History:** New entry created with timestamp

#### Status Update Messages

| Status | Message |
|--------|---------|
| in_process | "Order marked as in process" |
| ready_for_delivery | "Order marked as ready for delivery" |
| completed | "Order marked as completed" |

#### Error Cases

```
400 Bad Request - Invalid status transition
404 Not Found - Order doesn't exist
409 Conflict - Cannot transition from current status
```

#### Workflow Example

**Order #7 Progress:**

```
2025-12-14 10:00 AM
Status: PENDING
Notes: Order created by customer

↓ (Staff picks up)

2025-12-14 10:30 AM
Status: IN_PROCESS
Notes: Order picked up at 10:30 AM, brought to facility
Changed by: Maria Santos

↓ (Staff finishes cleaning)

2025-12-15 2:00 PM
Status: READY_FOR_DELIVERY
Notes: Cleaning complete, ready for delivery
Changed by: Maria Santos

↓ (Staff delivers)

2025-12-15 4:30 PM
Status: COMPLETED
Notes: Delivery completed. Order delivered to customer
Changed by: Maria Santos
```

---

## DELIVERY LOGGING

### Log Delivery Completion

**Route:** `GET /staff/orders/{id}/delivery-completion`  
**View:** `/staff/orders/delivery-completion`  
**Controller Method:** `StaffController@deliveryCompletion($id)`

#### Requirements

✅ Order must be in **"ready_for_delivery"** status
✅ Cannot log delivery for other statuses
✅ Automatic timestamp on submission

#### Delivery Form Fields

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| **Delivery Notes** | Text | ❌ No | Additional delivery information |

#### Form Example

```html
<form method="POST" action="/staff/orders/5/delivery-completion">
    <textarea name="delivery_notes" placeholder="Optional delivery notes"></textarea>
    <button type="submit">Complete Delivery</button>
</form>
```

---

### Store Delivery Completion

**Route:** `POST /staff/orders/{id}/delivery-completion`  
**Controller Method:** `StaffController@storeDeliveryCompletion($id)`

#### Automatic Actions on Submission

✅ **Status updated** - Changes to "completed"
✅ **Delivery date set** - Automatic current timestamp
✅ **Status history entry** - Created with delivery note
✅ **User attribution** - Staff member recorded
✅ **Timestamp recorded** - Exact delivery time captured

#### Validation Rules

```php
'delivery_notes' => 'nullable|string'
```

#### Submission Request Example

```bash
POST /staff/orders/5/delivery-completion
Content-Type: application/x-www-form-urlencoded

delivery_notes=Delivered to main entrance, signed by customer
```

#### Response on Success

- **Status Code:** 302 (Redirect)
- **Redirect Location:** `/staff/orders/{id}`
- **Session Message:** "Delivery logged successfully"
- **Order Status:** Changed to "completed"
- **Delivery Date:** Set to current date/time
- **Status History:** Entry created with delivery note

#### Data Captured

```php
[
    'status' => 'completed',
    'delivery_date' => Carbon::now(),  // Automatic timestamp
    'status_history' => [
        'user_id' => staff_id,
        'status' => 'completed',
        'notes' => 'Delivery completed. ' . delivery_notes,
        'created_at' => Carbon::now()
    ]
]
```

#### Error Cases

```
404 Not Found - Order doesn't exist
409 Conflict - Order not ready for delivery
```

#### Delivery Logging Example

**Order #7 Delivery:**

Before Delivery:
```
Status: READY_FOR_DELIVERY
Delivery Date: Not yet delivered
```

Staff logs delivery on 2025-12-15 at 4:30 PM:
```
POST /staff/orders/7/delivery-completion
delivery_notes = "Delivered to main entrance, signed by customer"
```

After Delivery:
```
Status: COMPLETED
Delivery Date: 2025-12-15 4:30 PM
Status History: "Delivery completed. Delivered to main entrance, signed by customer"
Changed by: Maria Santos
Timestamp: 2025-12-15 4:30:15 PM
```

---

## STATUS WORKFLOW

### Complete Order Lifecycle

```
┌──────────────┐
│   PENDING    │  ◄── Customer creates order
└──────┬───────┘     Awaiting staff pickup
       │ (Staff picks up)
       │ updateOrderStatus(in_process)
       ▼
┌──────────────┐
│ IN_PROCESS   │  ◄── Staff cleaning order
└──────┬───────┘     Order at facility
       │ (Staff finishes cleaning)
       │ updateOrderStatus(ready_for_delivery)
       ▼
┌──────────────┐
│READY_FOR_    │  ◄── Order ready for delivery
│DELIVERY      │     Staff ready to deliver
└──────┬───────┘
       │ (Staff delivers)
       │ storeDeliveryCompletion()
       ▼
┌──────────────┐
│  COMPLETED   │  ◄── Delivered to customer
└──────────────┘     Ready for payment
```

### Staff Responsibilities by Status

| Status | Staff Action | Next Status |
|--------|--------------|-------------|
| **Pending** | Pick up laundry | In Process |
| **In Process** | Clean & process laundry | Ready for Delivery |
| **Ready for Delivery** | Log delivery completion | Completed |
| **Completed** | — | (Payment Staff takes over) |

---

## BUSINESS RULES

### Order Status Update Rules

1. ✅ Must follow strict workflow (no skipping steps)
2. ✅ Cannot revert to previous status
3. ✅ Invalid transitions are rejected with error
4. ✅ All changes logged in status history
5. ✅ User attribution required on all changes
6. ✅ Timestamps automatic on all changes
7. ✅ Notes are optional but recommended
8. ✅ Historical records are immutable

### Delivery Logging Rules

1. ✅ Only possible for "ready_for_delivery" orders
2. ✅ Automatically sets status to "completed"
3. ✅ Automatically captures delivery date/time
4. ✅ Optional delivery notes allowed
5. ✅ Staff member recorded as who logged delivery
6. ✅ Delivery cannot be undone
7. ✅ Status history entry created automatically

### Access Rules

1. ✅ Staff can view all active orders
2. ✅ Staff can view order details
3. ✅ Staff can update order status
4. ✅ Staff can log deliveries
5. ✅ Staff cannot delete orders
6. ✅ Staff cannot create orders
7. ✅ Staff cannot modify completed orders

### View Rules

1. ✅ Only active orders shown (not completed/cancelled)
2. ✅ Customer information included
3. ✅ Service details available
4. ✅ Status history visible
5. ✅ Special instructions displayed

---

## STEP-BY-STEP TUTORIALS

### Tutorial 1: Viewing Orders to Process

**Scenario:** You're a laundry staff member starting your shift.

**Steps:**

1. **Log in as Staff**
   - Email: `maria@laundrysystem.com`
   - Password: `password123`
   - URL: `http://localhost:8000/login`

2. **Navigate to Staff Dashboard**
   - Click "Staff Dashboard" link
   - Or visit `/staff/dashboard`

3. **Review Statistics**
   - See pending orders count
   - See in-process orders count
   - See ready-for-delivery orders count

4. **View All Orders to Process**
   - Click "View All Orders" button
   - Or visit `/staff/orders`

5. **Review Order List**
   - See all pending and in-process orders
   - Note customer names
   - Check special instructions
   - Identify pickup dates

---

### Tutorial 2: Picking Up an Order

**Scenario:** You need to mark an order as picked up and in process.

**Prerequisites:** You have pending orders in the system

**Steps:**

1. **Find Pending Order**
   - Navigate to `/staff/orders`
   - Look for orders with status "Pending"
   - Example: Order #3 for customer John Doe

2. **Open Order Details**
   - Click on order ID or "View" button
   - Or visit `/staff/orders/3`

3. **Review Order Information**
   - Service: "Regular Wash"
   - Quantity: "2.5 kg"
   - Total Price: "₱375.00"
   - Current Status: **Pending**

4. **Review Customer Information**
   - Name: John Doe
   - Phone: 09XX-XXX-XXXX
   - Delivery Address: 123 Main Street, Manila
   - Special Instructions: "Please use gentle detergent"

5. **Pick Up Order**
   - Click "Update Status" button
   - Or click the status update section

6. **Change Status to In Process**
   - Select "In Process" from dropdown
   - Enter notes: "Picked up at 10:30 AM, brought to facility"
   - Click "Update Status" button

7. **Confirmation**
   - Redirected to order details
   - See message: "Order marked as in process"
   - Status badge changes to blue (In Process)
   - Status history shows new entry:
     ```
     In Process - 2025-12-14 10:30 AM
     Note: Picked up at 10:30 AM, brought to facility
     ```

---

### Tutorial 3: Processing an Order (Washing)

**Scenario:** You've finished cleaning an order and need to mark it ready for delivery.

**Prerequisites:** You have an order in "In Process" status

**Steps:**

1. **Find In Process Order**
   - Navigate to `/staff/orders`
   - Look for orders with status "In Process"
   - Example: Order #3

2. **Open Order Details**
   - Click on order ID or "View" button
   - Or visit `/staff/orders/3`

3. **Review Order Status**
   - Current Status: **In Process**
   - Shows when it was picked up

4. **Mark Ready for Delivery**
   - Click "Update Status" button
   - Select "Ready for Delivery" from dropdown
   - Enter notes: "Washing and pressing complete, ready for delivery"
   - Click "Update Status" button

5. **Confirmation**
   - See message: "Order marked as ready for delivery"
   - Status badge changes to purple
   - Status history shows:
     ```
     Ready for Delivery - 2025-12-14 2:00 PM
     Note: Washing and pressing complete, ready for delivery
     ```

---

### Tutorial 4: Logging Delivery Completion

**Scenario:** You've delivered the order to the customer and need to log the delivery.

**Prerequisites:** You have an order in "Ready for Delivery" status

**Steps:**

1. **Find Ready Order**
   - Navigate to `/staff/orders`
   - Look for orders with "Ready for Delivery" status
   - Example: Order #3

2. **Open Order Details**
   - Click on order ID
   - Or visit `/staff/orders/3`

3. **Review Delivery Information**
   - Delivery Address: 123 Main Street, Manila
   - Current Status: **Ready for Delivery**

4. **Log Delivery**
   - Click "Log Delivery Completion" button
   - Or visit `/staff/orders/3/delivery-completion`

5. **Enter Delivery Information**
   - Optional: Add delivery notes
   - Example: "Delivered to main entrance, signed by customer"
   - Click "Complete Delivery" button

6. **Automatic Actions**
   - System automatically:
     - Sets status to "Completed"
     - Captures delivery date: 2025-12-15 4:30 PM
     - Creates status history entry
     - Records your staff ID

7. **Confirmation**
   - See message: "Delivery logged successfully"
   - Status changes to green (Completed)
   - Delivery Date now shows: 2025-12-15 4:30 PM
   - Status history updated:
     ```
     Completed - 2025-12-15 4:30 PM
     Note: Delivery completed. Delivered to main entrance, signed by customer
     ```

8. **Payment Ready**
   - Order is now ready for Payment Staff
   - Payment staff can now record payment

---

### Tutorial 5: Complete Order Workflow

**Scenario:** Following an order from pickup to delivery completion.

**Order Timeline:**

**Day 1 - 10:00 AM**
- Customer creates Order #7
- Status: Pending
- Service: Express Service, 2kg
- Delivery Address: 456 Oak Ave, Makati

**Day 1 - 10:30 AM**
- Staff Maria picks up order
- Updates status to: In Process
- Note: "Order picked up, brought to facility"

**Day 2 - 2:00 PM**
- Staff Maria finishes cleaning
- Updates status to: Ready for Delivery
- Note: "Express service complete, ready for delivery"

**Day 2 - 4:30 PM**
- Staff Maria delivers order
- Logs delivery completion
- Note: "Delivered to customer"
- Status automatically: Completed
- Delivery date set: 2025-12-15 4:30 PM

**Day 2 - 5:00 PM**
- Payment Staff Ana sees order ready
- Records payment: ₱400.00
- Payment Method: Cash
- Status history shows complete workflow

---

## QUICK REFERENCE

### Status Update Commands

```bash
# Pick up order
POST /staff/orders/5/status
status=in_process&notes=Picked up at 10:30 AM

# Mark ready
POST /staff/orders/5/status
status=ready_for_delivery&notes=Cleaning complete

# Log delivery
POST /staff/orders/5/delivery-completion
delivery_notes=Delivered to customer
```

### Order Status Meanings

| Status | Meaning | Staff Action | Duration |
|--------|---------|--------------|----------|
| **Pending** | Awaiting pickup | Pick up order | Minutes to hours |
| **In Process** | Being cleaned | Clean laundry | Hours to days |
| **Ready for Delivery** | Waiting for delivery | Deliver to customer | Minutes to hours |
| **Completed** | Delivered | Done (payment staff takes over) | — |

---

## TROUBLESHOOTING

### Problem: Can't update order status

**Solution:** Check these common issues:
- Order must be in valid current status for transition
- Can only transition in correct order (pending→in_process→ready→completed)
- Cannot skip steps

### Problem: "Invalid status transition" error

**Solution:** This means you're trying to change to a status that's not allowed from current status.

Valid paths:
```
Pending ──only to──> In Process
In Process ──only to──> Ready for Delivery
Ready for Delivery ──only to──> Completed
```

### Problem: Can't log delivery completion

**Solution:** Order must be in "Ready for Delivery" status to log delivery. Go back and update status first.

### Problem: Delivery date not showing

**Solution:** Delivery date is only set when you log delivery completion. Update status to "Ready for Delivery" first, then log delivery.

---

## BEST PRACTICES

1. ✅ **Pick up promptly** - Minimize time between order placement and pickup
2. ✅ **Process efficiently** - Keep in-process time as short as feasible
3. ✅ **Add detailed notes** - Help track order progress and issues
4. ✅ **Verify customer info** - Double-check delivery address
5. ✅ **Log delivery promptly** - Complete delivery logging same day
6. ✅ **Follow workflow** - Always follow status progression rules
7. ✅ **Record special handling** - Document any special customer requests
8. ✅ **Communicate with customers** - Follow special delivery instructions

---

**Last Updated:** December 14, 2025  
**Version:** 1.0.0  
**Status:** ✅ Complete Staff CRUD Documentation
