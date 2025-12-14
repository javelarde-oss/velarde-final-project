# Customer CRUD Operations Guide

## Complete Customer Order Management System

This guide provides comprehensive documentation on all CRUD (Create, Read, Update, Delete) operations available for customers in the Laundry Pick-up and Delivery Tracker System.

---

## 📋 TABLE OF CONTENTS

1. [Create Operations](#create-operations)
2. [Read Operations](#read-operations)
3. [Update Operations](#update-operations)
4. [Delete Operations](#delete-operations)
5. [Order Status Workflow](#order-status-workflow)
6. [Business Rules](#business-rules)
7. [Step-by-Step Tutorials](#step-by-step-tutorials)

---

## CREATE OPERATIONS

### Create a New Laundry Order

**Route:** `POST /customer/orders`  
**View:** `/customer/orders/create`  
**Controller Method:** `CustomerController@storeOrder()`

#### Order Creation Form Fields

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| **Service** | Select | ✅ Yes | Choose from available laundry services |
| **Quantity** | Number | ✅ Yes | Amount in service unit (kg, pieces, etc.) |
| **Pickup Date** | Date & Time | ✅ Yes | When the laundry should be picked up |
| **Delivery Address** | Text | ✅ Yes | Where the cleaned laundry should be delivered |
| **Special Instructions** | Text | ❌ No | Additional notes for the laundry staff |

#### Business Rules for Creation

✅ **Customer must be authenticated** - Only logged-in customers can create orders
✅ **Valid service selection** - Service must exist and be marked as active
✅ **Quantity validation** - Must be greater than 0.1 units
✅ **Future pickup date** - Cannot schedule pickup before today
✅ **Automatic calculations** - Total price calculated automatically
✅ **Default status** - Order created with "pending" status
✅ **Automatic history entry** - Status history logged automatically

#### Validation Rules

```php
'laundry_service_id' => 'required|exists:laundry_services,id'
'quantity' => 'required|numeric|min:0.1'
'pickup_date' => 'required|date|after_or_equal:today'
'delivery_address' => 'required|string|max:255'
'special_instructions' => 'nullable|string'
```

#### Example Request

```bash
POST /customer/orders
Content-Type: application/x-www-form-urlencoded

laundry_service_id=1&
quantity=2.5&
pickup_date=2025-12-15&
delivery_address=123 Main Street, Manila&
special_instructions=Handle delicate items with care
```

#### Response on Success
- **Status Code:** 302 (Redirect)
- **Redirect Location:** `/customer/orders/{id}`
- **Session Message:** "Order created successfully"
- **Order ID:** Available immediately for tracking

---

## READ OPERATIONS

### View All Customer Orders

**Route:** `GET /customer/orders`  
**View:** `/customer/orders/index`  
**Controller Method:** `CustomerController@orders()`

#### Display Information

- Order ID
- Service Name
- Quantity and Unit
- Total Price
- Current Status (with color badge)
- Pickup Date
- Payment Status
- Action Buttons

#### Features

✅ **Pagination** - 10 orders per page  
✅ **Chronological order** - Latest orders first  
✅ **Service details** - Service name and quantity displayed  
✅ **Status badges** - Color-coded status indicators  
✅ **Quick actions** - View, edit, cancel buttons  

#### Example URL
```
GET /customer/orders
```

---

### View Single Order Details

**Route:** `GET /customer/orders/{id}`  
**View:** `/customer/orders/show`  
**Controller Method:** `CustomerController@viewOrder($id)`

#### Detailed Information Displayed

**Order Information Section**
- Order ID
- Service Name & Unit
- Quantity
- Total Price
- Current Status
- Payment Status (Paid/Unpaid)

**Delivery Information Section**
- Pickup Date & Time
- Delivery Date & Time (if completed)
- Delivery Address
- Special Instructions

**Status History Section**
- Complete timeline of all status changes
- Who made each change (user attribution)
- Timestamp for each change
- Associated notes/comments

**Action Buttons**
- Edit Order (if pending)
- Cancel Order (if pending)
- Back to Orders List

#### Security Features

✅ **Authorization check** - Customer can only view their own orders  
✅ **404 error** - Non-existent orders show 404  
✅ **Unauthorized redirect** - Other customers' orders show error message  

#### Example URL
```
GET /customer/orders/5
```

---

### View Customer Dashboard

**Route:** `GET /customer/dashboard`  
**View:** `/customer/dashboard`  
**Controller Method:** `CustomerController@dashboard()`

#### Dashboard Statistics

- **Recent Orders** - Last 10 orders with summary
- **Pending Orders Count** - Number of orders awaiting processing
- **Completed Orders Count** - Number of finished orders
- **Quick Stats** - Overview of order summary

#### Example URL
```
GET /customer/dashboard
```

---

## UPDATE OPERATIONS

### Edit Order Details

**Route:** `GET /customer/orders/{id}/edit`  
**View:** `/customer/orders/edit`  
**Controller Method:** `CustomerController@editOrder($id)`

#### Edit Form Fields

| Field | Type | Editable | Description |
|-------|------|----------|-------------|
| **Service** | Select | ❌ No | Service is locked (can't change) |
| **Quantity** | Number | ✅ Yes | Can adjust quantity |
| **Pickup Date** | Date | ❌ No | Pickup date is locked |
| **Delivery Address** | Text | ✅ Yes | Can update delivery location |
| **Special Instructions** | Text | ✅ Yes | Can add/modify instructions |

#### Business Rules for Updates

✅ **Only pending orders** - Can only edit orders with "pending" status
✅ **Customer ownership** - Can only edit own orders
✅ **Quantity change allowed** - Adjusts total price automatically
✅ **Delivery address editable** - Update location before processing
✅ **Special instructions editable** - Add notes to help staff
✅ **Auto price recalculation** - Total price updates when quantity changes
✅ **No status change** - Edit doesn't change order status

#### Validation Rules

```php
'quantity' => 'required|numeric|min:0.1'
'delivery_address' => 'required|string|max:255'
'special_instructions' => 'nullable|string'
```

#### Update Request Example

```bash
PUT /customer/orders/5
Content-Type: application/x-www-form-urlencoded

quantity=3.0&
delivery_address=456 Oak Ave, Makati&
special_instructions=Use gentle wash cycle
```

#### Response on Success
- **Status Code:** 302 (Redirect)
- **Redirect Location:** `/customer/orders/{id}`
- **Session Message:** "Order updated successfully"

#### Error Cases

```
400 Bad Request - Validation failed
404 Not Found - Order doesn't exist
403 Unauthorized - Not your order
409 Conflict - Order is not pending (can't edit)
```

---

### Update Order Status (Automatic)

Order status updates are automatically managed by the system:

- **Created** → **Pending** (by customer on creation)
- **Pending** → **In Process** (by staff when picked up)
- **In Process** → **Ready for Delivery** (by staff when cleaned)
- **Ready for Delivery** → **Completed** (by staff when delivered)
- **Pending** → **Cancelled** (by customer or admin)

---

## DELETE OPERATIONS

### Cancel an Order

**Route:** `DELETE /customer/orders/{id}`  
**Controller Method:** `CustomerController@cancelOrder($id)`

#### Cancel Requirements

✅ **Order must be pending** - Only pending orders can be cancelled
✅ **Customer ownership** - Customer can only cancel own orders
✅ **Confirmation required** - JavaScript confirmation before deletion
✅ **Historical record** - Cancellation logged in status history
✅ **Immediate effect** - Status changes to "cancelled" immediately

#### Business Rules

- Cannot cancel orders already picked up
- Cannot cancel orders being processed
- Cannot cancel completed orders
- Cancellation is permanent but documented

#### Cancel Request Example

```bash
DELETE /customer/orders/5
Content-Type: application/x-www-form-urlencoded

_token=csrf_token_value
```

#### Response on Success
- **Status Code:** 302 (Redirect)
- **Redirect Location:** `/customer/orders`
- **Session Message:** "Order cancelled successfully"
- **Order Status:** Changed to "cancelled"
- **Status History:** Logged with "Order cancelled by customer"

#### Error Cases

```
404 Not Found - Order doesn't exist
403 Unauthorized - Not your order
409 Conflict - Order cannot be cancelled (not pending)
```

#### Cancellation Example

A customer created order #7 on Dec 14, 2025:
- Service: Express Service
- Quantity: 2kg
- Total Price: ₱400

On Dec 14 before pickup, customer decides to cancel:
1. Navigate to order details
2. Click "Cancel Order" button
3. Confirm cancellation in popup
4. Order status changes to "cancelled"
5. Status history shows: "Cancelled by customer - 2025-12-14 15:30"

---

## ORDER STATUS WORKFLOW

### Order Lifecycle

```
┌─────────────┐
│   PENDING   │  ◄── Customer creates order
└──────┬──────┘
       │ (Staff picks up)
       ▼
┌──────────────────┐
│   IN_PROCESS     │  ◄── Staff marks as being cleaned
└──────┬───────────┘
       │ (Staff finishes cleaning)
       ▼
┌──────────────────┐
│ READY_FOR_DELIVERY│  ◄── Staff marks as ready
└──────┬───────────┘
       │ (Staff delivers)
       ▼
┌──────────────────┐
│   COMPLETED      │  ◄── Customer receives order
└──────────────────┘

Alternative path:
PENDING ──(customer or admin)──► CANCELLED
```

### Status Descriptions

| Status | Meaning | Who Controls | Next Status |
|--------|---------|--------------|-------------|
| **Pending** | Order created, awaiting pickup | Customer (can edit/cancel) | In Process |
| **In Process** | Laundry is being cleaned | Staff | Ready for Delivery |
| **Ready for Delivery** | Cleaned, waiting for delivery | Staff | Completed |
| **Completed** | Delivered to customer | System (automatic) | — |
| **Cancelled** | Order cancelled before pickup | Customer/Admin | — |

---

## BUSINESS RULES

### Creation Rules

1. ✅ Customers must authenticate before creating orders
2. ✅ Service must exist and be marked active
3. ✅ Quantity must be greater than 0.1 units
4. ✅ Pickup date must be today or later
5. ✅ Delivery address is required
6. ✅ Total price auto-calculated from service price × quantity
7. ✅ New orders automatically get "pending" status
8. ✅ Status history entry created automatically

### Update Rules

1. ✅ Only orders with "pending" status can be edited
2. ✅ Customers can only edit their own orders
3. ✅ Quantity can be changed (price recalculates)
4. ✅ Delivery address can be updated
5. ✅ Special instructions can be added/modified
6. ✅ Service cannot be changed
7. ✅ Pickup date cannot be changed
8. ✅ Status doesn't change during edit
9. ✅ Edit doesn't affect status history

### Cancellation Rules

1. ✅ Only "pending" orders can be cancelled
2. ✅ Customers can only cancel their own orders
3. ✅ Cancellation is logged in status history
4. ✅ Status immediately changes to "cancelled"
5. ✅ Order remains in database (for history)
6. ✅ Cannot reopen cancelled orders
7. ✅ Cancellation note includes user ID

### Security Rules

1. ✅ Customers can only view/edit their own orders
2. ✅ Authorization checked on all operations
3. ✅ CSRF token required on all forms
4. ✅ SQL injection prevented by ORM
5. ✅ XSS protected by template escaping
6. ✅ Session validation on all protected routes

---

## STEP-BY-STEP TUTORIALS

### Tutorial 1: Creating Your First Order

**Scenario:** You want to get your clothes cleaned tomorrow.

**Steps:**

1. **Log in as Customer**
   - Email: `john@example.com`
   - Password: `password123`
   - URL: `http://localhost:8000/login`

2. **Navigate to Create Order**
   - Click "Create Order" button on dashboard
   - Or visit `/customer/orders/create`

3. **Fill Order Form**
   - Service: Select "Regular Wash" (₱150/kg)
   - Quantity: Enter `2.5` kg
   - Pickup Date: Select tomorrow's date at 9:00 AM
   - Delivery Address: Enter `123 Main Street, Manila 1000`
   - Special Instructions: `Please use gentle detergent`

4. **Submit Form**
   - Click "Create Order" button
   - System validates all fields
   - Order created with ID (e.g., #5)

5. **Confirmation**
   - Redirected to order details page
   - See message: "Order created successfully"
   - Order status: **Pending**
   - Total Price: **₱375.00** (2.5 kg × ₱150/kg)

---

### Tutorial 2: Modifying an Order

**Scenario:** You want to change the quantity before the staff picks up your order.

**Prerequisites:** You have a pending order #5

**Steps:**

1. **Navigate to Orders List**
   - Click "My Orders" in navigation
   - Or visit `/customer/orders`

2. **Find Your Order**
   - Locate Order #5 in the list
   - Status shows "Pending"
   - Click "View" or order ID to see details

3. **Edit Order**
   - Click "Edit Order" button
   - (Only shows if order is pending)

4. **Modify Details**
   - Change Quantity: `2.5` → `3.0` kg
   - Update Delivery Address: Add apartment number if needed
   - Update Special Instructions: `Use extra-gentle wash`

5. **Save Changes**
   - Click "Update Order" button
   - Form validates all fields

6. **Confirmation**
   - Redirected to order details page
   - See message: "Order updated successfully"
   - New Total Price: **₱450.00** (3.0 kg × ₱150/kg)
   - Status remains: **Pending**
   - Delivery address updated

---

### Tutorial 3: Cancelling an Order

**Scenario:** You need to cancel your order before the staff picks it up.

**Prerequisites:** You have a pending order #5

**Steps:**

1. **View Order Details**
   - Navigate to `/customer/orders/5`
   - Or find order in list and click "View"

2. **Locate Cancel Button**
   - Scroll to "Cancel Order" section
   - (Only shows if order is pending)
   - Red "Cancel Order" button visible

3. **Confirm Cancellation**
   - Click "Cancel Order" button
   - JavaScript popup appears
   - Click "OK" to confirm

4. **Process Confirmation**
   - Order status immediately changes to "Cancelled"
   - Status history updated with cancellation note
   - Timestamp: Current date and time

5. **Verification**
   - Order still visible in order list
   - Status badge shows: **Cancelled** (red)
   - Cannot edit or re-open cancelled orders
   - Cancellation logged in status history

---

### Tutorial 4: Tracking Order Progress

**Scenario:** You want to check the status of your order after it's been created.

**Prerequisites:** You have orders in the system

**Steps:**

1. **View All Orders**
   - Click "My Orders" link
   - Or visit `/customer/orders`
   - See all your orders with current status

2. **Check Order Status**
   - Each order shows:
     - Order ID
     - Service name
     - Quantity
     - Status badge (color-coded)
     - Pickup date

3. **View Detailed Status**
   - Click on an order to see details
   - View complete status timeline
   - See all status changes with timestamps

4. **Status Timeline**
   - "Pending" → You submitted the order
   - "In Process" → Staff picked up and cleaning started
   - "Ready for Delivery" → Cleaning complete, waiting for delivery
   - "Completed" → Staff delivered the order

5. **Access Status History**
   - In order details, scroll to "Status History"
   - See every status change
   - View who made each change
   - See exact timestamp for each change
   - Read notes attached to each change

---

### Tutorial 5: Viewing Order Details

**Scenario:** You want complete information about one of your orders.

**Prerequisites:** You have a specific order ID (e.g., #3)

**Steps:**

1. **Navigate to Order Details**
   - Visit `/customer/orders/3`
   - Or find order in list and click order ID

2. **Review Order Information**
   - Service name: "Express Service"
   - Quantity: "2 kg"
   - Unit: "kg"
   - Total Price: "₱400.00"
   - Current Status: "In Process" (blue badge)

3. **Check Delivery Information**
   - Pickup Date: "Dec 15, 2025 10:00 AM"
   - Delivery Date: "Not yet delivered"
   - Delivery Address: "456 Oak Ave, Makati"
   - Special Instructions: "(None)"

4. **View Payment Status**
   - Payment Status: "Unpaid" (red badge)
   - Will be marked "Paid" once payment staff records payment

5. **Review Status History**
   - 2025-12-14 14:30 → "Pending" (You submitted order)
   - 2025-12-15 10:15 → "In Process" (Staff picked up)
   - View notes: "Order picked up and brought to facility"

---

## COMMON OPERATIONS SUMMARY

### Quick Reference Table

| Operation | Route | Method | Status Required | Can Undo? |
|-----------|-------|--------|-----------------|-----------|
| Create Order | POST /customer/orders | POST | — | ❌ |
| List Orders | GET /customer/orders | GET | — | — |
| View Order | GET /customer/orders/{id} | GET | Any | — |
| Edit Order | PUT /customer/orders/{id} | PUT | Pending | ❌ |
| Cancel Order | DELETE /customer/orders/{id} | DELETE | Pending | ❌ |

---

## TROUBLESHOOTING

### Problem: Can't find "Edit Order" button

**Solution:** The "Edit Order" button only appears for **pending** orders. Once staff has picked up the order, editing is disabled.

### Problem: Getting "Unauthorized" error

**Solution:** You're trying to access/edit another customer's order. You can only manage your own orders.

### Problem: Validation error on order creation

**Solution:** Check these common issues:
- Service must be selected from active services
- Quantity must be 0.1 or higher
- Pickup date must be today or in the future
- Delivery address is required (max 255 characters)

### Problem: Can't cancel order

**Solution:** Orders can only be cancelled if they're in "pending" status. Once staff picks up the order, it cannot be cancelled.

### Problem: Total price not updating when I change quantity

**Solution:** 
- Check that quantity is a valid number
- Check that it's greater than 0.1
- Click "Update Order" button to recalculate
- Refresh page if it still doesn't update

---

## BEST PRACTICES

1. ✅ **Create orders early** - Submit orders well before needed to ensure timely pickup
2. ✅ **Update instructions** - Add special care instructions for delicate items
3. ✅ **Verify details** - Double-check delivery address before submitting
4. ✅ **Track progress** - Check order status regularly to monitor progress
5. ✅ **Plan ahead** - Schedule pickups for convenient times
6. ✅ **Add notes** - Use special instructions for delivery preferences

---

## RELATED RESOURCES

- [SETUP_GUIDE.md](SETUP_GUIDE.md) - System installation and configuration
- [TESTING_GUIDE.md](TESTING_GUIDE.md) - Complete testing procedures
- [IMPLEMENTATION_SUMMARY.md](IMPLEMENTATION_SUMMARY.md) - Full system overview

---

**Last Updated:** December 14, 2025  
**Version:** 1.0.0  
**Status:** ✅ Complete Customer CRUD Documentation
