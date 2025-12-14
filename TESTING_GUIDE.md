# Quick Start Testing Guide

## System is Ready to Use!

The complete **Laundry Pick-up and Delivery Tracker System** has been successfully built and deployed. Here's how to test all features:

## Starting the Application

```bash
cd c:\xampp\htdocs\velarde_laundrysystem
php artisan serve
```

Then open: **http://localhost:8000**

---

## Testing Each Role

### 1. CUSTOMER LOGIN TEST
**Email:** john@example.com  
**Password:** password123

#### Test Customer Features:
- ✅ Click "My Orders" to view existing orders
- ✅ Click "+ Create New Order" button
- ✅ Select a service (Regular Wash, Dry Cleaning, Express Service, etc.)
- ✅ Enter quantity and select pickup date
- ✅ Provide delivery address
- ✅ Click "Create Order" to submit
- ✅ View order status on dashboard
- ✅ Click on order to see details
- ✅ If pending: Click "Edit Order" to update details
- ✅ If pending: Click "Cancel Order" to cancel

**Expected Result**: Order appears with "Pending" status, can be modified or cancelled

---

### 2. STAFF LOGIN TEST
**Email:** maria@laundrysystem.com  
**Password:** password123

#### Test Staff Features:
- ✅ View "Dashboard" with order counts
- ✅ Click "Orders" to see all pending/in-process orders
- ✅ Click on an order to view details
- ✅ Update order status:
  - **Pending** → Change to "Mark as In Process"
  - **In Process** → Change to "Mark as Ready for Delivery"
  - **Ready for Delivery** → Click "Log Delivery Completion"
- ✅ Add notes when updating status
- ✅ Confirm delivery (sets delivery_date to now)

**Expected Result**: Order status progresses through workflow, status history updated with timestamp and user name

---

### 3. PAYMENT STAFF LOGIN TEST
**Email:** ana@laundrysystem.com  
**Password:** password123

#### Test Payment Features:
- ✅ View "Dashboard" with payment statistics
- ✅ Click "Pending Payments" to see completed orders awaiting payment
- ✅ Click "Record Payment" on an order
- ✅ Enter payment amount (must match order total)
- ✅ Select payment method (Cash/Card/Check/Transfer)
- ✅ Add transaction reference (optional)
- ✅ Click "Record Payment"
- ✅ View "Payment History" to see recorded payments
- ✅ Click on a payment to edit details

**Expected Result**: Payment recorded, order marked as paid, payment appears in history

---

### 4. ADMIN LOGIN TEST
**Email:** admin@laundrysystem.com  
**Password:** password123

#### Test Admin Features:

##### User Management:
- ✅ Click "Users" menu
- ✅ View all system users
- ✅ Click "+ Add New User"
- ✅ Create new customer/staff/payment staff/admin
- ✅ Edit existing user role
- ✅ Delete users

##### Service Management:
- ✅ Click "Services" menu
- ✅ View all laundry services with pricing
- ✅ Click "+ Add Service"
- ✅ Create new service (e.g., "Stain Removal" - 120/kg)
- ✅ Edit service details and pricing
- ✅ Deactivate services

##### Order Management:
- ✅ Click "Orders" menu
- ✅ View ALL orders from all customers
- ✅ Click on order to view complete details
- ✅ View order status history
- ✅ View payment information
- ✅ Delete only pending/cancelled orders

**Expected Result**: Full control over users, services, and order data

---

## Complete Order Workflow Test

### Steps to Test Full Workflow:

1. **Customer Creates Order**
   - Login as john@example.com
   - Create new order for "Regular Wash" - 5kg
   - Set pickup for tomorrow
   - Submit order

2. **Staff Processes Order**
   - Logout
   - Login as maria@laundrysystem.com
   - Find the order
   - Update to "In Process"
   - Update to "Ready for Delivery"
   - Log delivery completion (auto-fills delivery_date)

3. **Payment Staff Records Payment**
   - Logout
   - Login as ana@laundrysystem.com
   - View pending payments
   - Record payment for the order
   - Verify in payment history

4. **Admin Reviews Everything**
   - Logout
   - Login as admin@laundrysystem.com
   - View all orders
   - See complete status history
   - Verify payment recorded

**Expected Result**: Order successfully completed through entire workflow with all data properly tracked

---

## Database & Seed Data

### Pre-seeded Sample Data:

**Users Created:**
- 1 Admin
- 2 Customers (John Doe, Jane Smith)
- 2 Staff Members (Maria Santos, Juan dela Cruz)
- 1 Payment Staff (Ana Garcia)

**Services Created:**
- Regular Wash: 150/kg
- Dry Cleaning: 250/kg
- Express Service: 200/kg
- Ironing Service: 80/piece
- Leather Cleaning: 300/piece

---

## Common Test Scenarios

### Scenario 1: Create and Track Order
```
1. Customer creates order
2. Staff marks as in-process
3. Staff marks as ready for delivery
4. Staff logs delivery
5. Payment staff records payment
```

### Scenario 2: Update Order Before Processing
```
1. Customer creates order
2. Customer edits order (change quantity/address)
3. Staff processes order
```

### Scenario 3: Cancel Order
```
1. Customer creates order
2. Customer cancels order (only when pending)
3. Order status becomes "cancelled"
```

### Scenario 4: Admin Creates New Service
```
1. Admin creates new service
2. Customer can select it for new orders
3. Price automatically calculated
```

---

## Key Features to Verify

✅ **Role-Based Access**: Each role can only access their designated pages  
✅ **Order Status Workflow**: Can't jump statuses (must go pending→in-process→ready→completed)  
✅ **Status History**: Every status change logged with date/time/user  
✅ **Payment Validation**: Amount must match order total  
✅ **Order Cancellation**: Only allowed for pending orders  
✅ **Date/Time Tracking**: Pickup and delivery dates recorded automatically  
✅ **Sidebar Navigation**: Updates based on user role  
✅ **Dashboard Stats**: Shows relevant metrics for each role  
✅ **CRUD Operations**: Full create/read/update/delete for applicable resources  

---

## Notes

- All passwords are: **password123**
- System uses MySQL for database
- Bootstrap 5.3 for responsive design
- Laravel 11 framework
- All routes are protected with authentication
- Role-based middleware enforces access control

---

**System Status**: ✅ FULLY FUNCTIONAL AND READY FOR USE!

For detailed setup instructions, see `SETUP_GUIDE.md`
