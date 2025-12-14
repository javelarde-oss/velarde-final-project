# Payment Staff CRUD Operations Guide

## Complete Payment Processing System

This guide provides comprehensive documentation on all CRUD (Create, Read, Update, Delete) operations available for payment staff in the Laundry Pick-up and Delivery Tracker System.

---

## 📋 TABLE OF CONTENTS

1. [Payment Dashboard Overview](#payment-dashboard-overview)
2. [Read Operations](#read-operations)
3. [Create Operations](#create-operations)
4. [Update Operations](#update-operations)
5. [Payment Methods](#payment-methods)
6. [Business Rules](#business-rules)
7. [Step-by-Step Tutorials](#step-by-step-tutorials)
8. [Troubleshooting](#troubleshooting)

---

## PAYMENT DASHBOARD OVERVIEW

**Route:** `GET /payment/dashboard`  
**View:** `/payment/dashboard`  
**Controller Method:** `PaymentController@dashboard()`

### Dashboard Statistics

The payment dashboard displays key metrics for payment management:

| Metric | Description | Calculation |
|--------|-------------|-------------|
| **Total Payments** | Sum of all recorded payments | SUM(Payment.amount) |
| **Pending Payments** | Completed orders awaiting payment | COUNT(Orders where is_paid=false AND status=completed) |
| **Completed Payments** | Successfully recorded payments | COUNT(Payments where status=completed) |

### Dashboard Features

✅ **Real-time metrics** - Updated on each page load
✅ **Financial overview** - Track total revenue
✅ **Pending count** - See how many orders need payment
✅ **Quick navigation** - Links to pending orders and payment history
✅ **Performance tracking** - Monitor payment processing

#### Example Dashboard Display
```
Total Payments Recorded: ₱15,250.00
Pending Payments: 3 orders
Completed Payments: 12
```

---

## READ OPERATIONS

### View All Pending Payment Orders

**Route:** `GET /payment/orders`  
**View:** `/payment/orders/index`  
**Controller Method:** `PaymentController@pendingOrders()`

#### Display Information

Each order in the pending list shows:

| Field | Description |
|-------|-------------|
| **Order ID** | Unique order identifier |
| **Customer Name** | Full name of customer |
| **Service** | Type of laundry service |
| **Quantity** | Amount and unit |
| **Status** | Order status (always "Completed") |
| **Total Price** | Amount due for payment |
| **Delivery Date** | When order was delivered |
| **Payment Status** | Always shows "Unpaid" |
| **Actions** | Record Payment, View Details buttons |

#### Filtering Criteria

Orders displayed must meet ALL criteria:
- ✅ Status = "completed"
- ✅ is_paid = false (unpaid)
- ✅ Ready for payment processing

#### Exclusions

- ❌ Pending orders (not yet completed)
- ❌ In process orders
- ❌ Ready for delivery orders
- ❌ Already paid orders
- ❌ Cancelled orders

#### Pagination

- **Items per page:** 10 orders
- **Navigation:** Previous/Next buttons
- **Display:** Shows current page and total pages

#### Example URL
```
GET /payment/orders
GET /payment/orders?page=2
```

#### Key Information Shown

- Customer name (from related customer profile)
- Service details (service name, quantity, unit)
- Order total (what needs to be paid)
- Delivery date (when order was completed)
- Quick action buttons

---

### View Order for Payment

**Route:** `GET /payment/orders/{id}`  
**View:** `/payment/orders/show`  
**Controller Method:** `PaymentController@viewOrder($id)`

#### Detailed Order Information

**Order Summary Section**
- Order ID
- Customer Name & Email
- Service Name & Unit
- Quantity
- Total Price (Amount Due)
- Current Status (Completed)
- Payment Status (Unpaid)

**Delivery Information Section**
- Pickup Date & Time
- Delivery Date & Time
- Delivery Address
- Special Instructions

**Payment Section**
- Amount Due (matches order total)
- Payment Status: Unpaid
- "Record Payment" action button

#### Security Features

✅ **Order access validation** - Order must exist
✅ **Related data loading** - Customer, service info loaded
✅ **404 handling** - Non-existent orders show error

#### Example URL
```
GET /payment/orders/5
```

---

### View Payment History

**Route:** `GET /payment/payments`  
**View:** `/payment/payments/history`  
**Controller Method:** `PaymentController@paymentHistory()`

#### Display Information

Each payment record shows:

| Field | Description |
|-------|-------------|
| **Payment ID** | Unique payment identifier |
| **Order ID** | Related order ID |
| **Customer Name** | Who made the payment |
| **Amount** | Payment amount |
| **Payment Method** | How it was paid (cash, card, etc.) |
| **Status** | Payment status (completed/pending/failed) |
| **Recorded By** | Which staff member recorded it |
| **Date** | When payment was recorded |
| **Actions** | View, Edit buttons |

#### Pagination

- **Items per page:** 10 payments
- **Navigation:** Previous/Next buttons
- **Sorting:** Latest payments first

#### Related Data Included

- Order details (order ID, customer)
- Customer information
- Staff member who recorded payment

#### Example URL
```
GET /payment/payments
GET /payment/payments?page=2
```

---

### View Single Payment Details

**Route:** `GET /payment/payments/{id}`  
**View:** `/payment/payments/show`  
**Controller Method:** `PaymentController@viewPayment($id)`

#### Detailed Payment Information

**Payment Information Section**
- Payment ID
- Order ID
- Payment Method (Cash, Card, Check, Transfer)
- Amount Paid
- Payment Status
- Transaction Reference
- Payment Notes

**Related Order Section**
- Order details
- Customer name & email
- Service information
- Order total

**Recorded By Section**
- Staff member name
- Date & Time recorded
- Full timestamp

#### Transaction Details

```
Payment ID: #42
Order ID: #7
Customer: John Doe
Amount: ₱375.00
Method: Cash
Status: Completed
Recorded by: Ana Garcia
Date: 2025-12-15 5:00 PM
```

#### Example URL
```
GET /payment/payments/42
```

---

## CREATE OPERATIONS

### Record Payment for Completed Order

**Route:** `GET /payment/orders/{id}/record-payment`  
**View:** `/payment/payments/create`  
**Controller Method:** `PaymentController@recordPayment($id)`

#### Payment Form Fields

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| **Order ID** | Text | Display | Read-only order identifier |
| **Customer Name** | Text | Display | Read-only customer info |
| **Service** | Text | Display | Read-only service info |
| **Amount Due** | Currency | Display | Read-only order total |
| **Payment Amount** | Currency | ✅ Yes | Must match amount due |
| **Payment Method** | Select | ✅ Yes | How customer paid |
| **Transaction Reference** | Text | ❌ No | Receipt/reference number |
| **Notes** | Text | ❌ No | Additional payment info |

#### Display-Only Fields

These fields are shown but cannot be edited:
- Order ID
- Customer Name
- Service Details
- Amount Due (automatically filled)

#### Business Rules for Creation

✅ **Amount must match** - Payment amount must equal order total
✅ **Order must be complete** - Only completed orders can be paid
✅ **Order must be unpaid** - Cannot pay already paid orders
✅ **Payment method required** - Must select valid method
✅ **Status auto-set** - Payment automatically marked as "completed"
✅ **User attribution** - Recording staff member captured
✅ **Timestamp automatic** - Payment date/time auto-recorded
✅ **Order marked paid** - Order's is_paid flag set to true

#### Payment Methods Supported

| Method | Code | Description |
|--------|------|-------------|
| **Cash** | cash | Cash payment |
| **Card** | card | Credit/Debit card |
| **Check** | check | Cheque payment |
| **Transfer** | transfer | Bank transfer |

#### Validation Rules

```php
'payment_method' => 'required|in:cash,card,check,transfer'
'transaction_reference' => 'nullable|string|max:255'
'notes' => 'nullable|string'
'amount' => 'required|numeric|min:0.01'
// Amount MUST equal order total price
```

#### Payment Request Example

```bash
POST /payment/orders/5/record-payment
Content-Type: application/x-www-form-urlencoded

amount=375.00&
payment_method=cash&
transaction_reference=MANUAL-001&
notes=Customer paid in cash at facility
```

#### Response on Success

- **Status Code:** 302 (Redirect)
- **Redirect Location:** `/payment/orders`
- **Session Message:** "Payment recorded successfully"
- **New Payment Record:** Created with status "completed"
- **Order Updated:** is_paid flag set to true

#### Payment Created With

```php
Payment::create([
    'order_id' => order_id,
    'recorded_by' => auth()->user()->id,  // Staff member
    'amount' => amount,
    'payment_method' => payment_method,
    'transaction_reference' => transaction_reference,
    'notes' => notes,
    'status' => 'completed',
    'created_at' => Carbon::now()  // Automatic timestamp
])
```

#### Error Cases

```
400 Bad Request - Amount doesn't match order total
404 Not Found - Order doesn't exist
409 Conflict - Order already paid
409 Conflict - Order not completed
```

#### Payment Recording Example

**Order #5 Payment Recording:**

1. Order completed with total: ₱375.00
2. Staff Ana navigates to payment recording form
3. Fills in:
   - Amount: 375.00 (auto-filled)
   - Method: Cash
   - Reference: MANUAL-001
   - Notes: Customer paid in cash at facility
4. Clicks "Record Payment"
5. Payment created:
   - Payment ID: #42
   - Order marked as paid (is_paid = true)
   - Status history updated
   - Redirect to pending orders list

---

## UPDATE OPERATIONS

### Edit Payment Details (Adjustments)

**Route:** `GET /payment/payments/{id}/edit`  
**View:** `/payment/payments/edit`  
**Controller Method:** `PaymentController@editPayment($id)`

#### Edit Form Fields

| Field | Type | Editable | Description |
|-------|------|----------|-------------|
| **Payment ID** | Text | ❌ No | Read-only identifier |
| **Order ID** | Text | ❌ No | Read-only reference |
| **Amount** | Currency | ❌ No | Cannot change amount |
| **Payment Method** | Select | ✅ Yes | Can adjust method |
| **Transaction Reference** | Text | ✅ Yes | Can update reference |
| **Notes** | Text | ✅ Yes | Can add/modify notes |

#### Editable Fields

Only these fields can be changed:
- **Payment Method** - Correct if recorded incorrectly
- **Transaction Reference** - Update reference/receipt number
- **Notes** - Add additional notes or corrections

#### Non-Editable Fields

These cannot be modified:
- **Amount** - Payment amount locked
- **Order ID** - Cannot reassign to different order
- **Payment ID** - Cannot change payment ID
- **Status** - Remains "completed"

#### Business Rules for Updates

✅ **Only method/reference/notes editable** - Amount and IDs locked
✅ **Payment must exist** - Invalid IDs show error
✅ **Status unchanged** - Remains "completed"
✅ **Order unchanged** - Cannot reassign payment
✅ **History preserved** - Original amount recorded
✅ **Update timestamp** - Shows when changed

#### Validation Rules

```php
'payment_method' => 'required|in:cash,card,check,transfer'
'transaction_reference' => 'nullable|string|max:255'
'notes' => 'nullable|string'
```

#### Update Request Example

```bash
PUT /payment/payments/42
Content-Type: application/x-www-form-urlencoded

payment_method=check&
transaction_reference=CHK-12345&
notes=Cheque received, awaiting bank clearance
```

#### Response on Success

- **Status Code:** 302 (Redirect)
- **Redirect Location:** `/payment/payments`
- **Session Message:** "Payment updated successfully"
- **Payment Record:** Updated with new details

#### Scenarios for Adjustments

**Scenario 1: Correct Payment Method**
- Payment recorded as cash, should be check
- Edit form: Change method to "check"
- Update with correct check number

**Scenario 2: Add Reference Number**
- Payment had no reference number
- Edit form: Add transaction reference (receipt #)
- Update with reference information

**Scenario 3: Add Correction Notes**
- Payment needs clarification
- Edit form: Add notes explaining adjustment
- Update with corrective information

#### Adjustment Example

**Payment #42 Adjustment:**

Initial recording:
```
Amount: ₱375.00
Method: Cash
Reference: (empty)
Notes: (empty)
```

Correction made:
```
Amount: ₱375.00 (unchanged)
Method: Check (corrected from Cash)
Reference: CHK-12345 (added)
Notes: Cheque received, bank cleared 12/20
```

---

## PAYMENT METHODS

### Supported Payment Methods

#### 1. Cash Payment
- **Code:** cash
- **Description:** Physical cash payment
- **Reference:** Usually manual receipt number
- **Example:** "MANUAL-001" or "RECEIPT-5678"

#### 2. Card Payment
- **Code:** card
- **Description:** Credit or debit card
- **Reference:** Last 4 digits of card or transaction ID
- **Example:** "CARD-4567" or "TXN-ABC123"

#### 3. Check Payment
- **Code:** check
- **Description:** Cheque payment
- **Reference:** Cheque number
- **Example:** "CHK-123456"

#### 4. Bank Transfer
- **Code:** transfer
- **Description:** Bank transfer/wire transfer
- **Reference:** Reference number from bank
- **Example:** "TRANSFER-2025-001" or "REF-XYZ789"

### Payment Method Guidelines

| Method | When to Use | Reference Format | Notes |
|--------|------------|------------------|-------|
| **Cash** | Over-the-counter payment | Receipt # | Immediate processing |
| **Card** | Card payment | Card last 4 digits | Verify authorization |
| **Check** | Cheque received | Cheque number | Add clearance date in notes |
| **Transfer** | Bank transfer received | Bank reference | Add confirmation in notes |

---

## BUSINESS RULES

### Payment Creation Rules

1. ✅ Order must be in "completed" status
2. ✅ Order must not already be paid
3. ✅ Payment amount must exactly match order total
4. ✅ Payment method must be valid (cash, card, check, transfer)
5. ✅ Payment automatically marked as "completed"
6. ✅ Staff member recording payment is captured
7. ✅ Timestamp automatically recorded
8. ✅ Order's is_paid flag automatically set to true
9. ✅ Transaction reference optional but recommended
10. ✅ Payment notes optional

### Payment Update Rules

1. ✅ Only payment method can be changed
2. ✅ Transaction reference can be updated
3. ✅ Notes can be added or modified
4. ✅ Amount cannot be changed (create new payment instead)
5. ✅ Order cannot be reassigned
6. ✅ Status remains "completed"
7. ✅ Original timestamp preserved
8. ✅ Update timestamp shows modification time

### Amount Matching Rules

1. ✅ Payment amount MUST equal order total_price
2. ✅ System rejects mismatched amounts
3. ✅ Error shown if amount doesn't match
4. ✅ Customer cannot partially pay
5. ✅ Multiple payments not supported (one payment per order)

### Access Rules

1. ✅ Only payment staff can record payments
2. ✅ Payment staff can view all payments
3. ✅ Payment staff can edit payment records
4. ✅ Can view orders pending payment
5. ✅ Cannot delete payments (audit trail)
6. ✅ Cannot modify amount

### View Rules

1. ✅ Can view all completed orders
2. ✅ Can view pending payment orders only
3. ✅ Can view complete payment history
4. ✅ Can view individual payment details
5. ✅ Related order info available
6. ✅ Customer info visible
7. ✅ Staff attribution shown

---

## STEP-BY-STEP TUTORIALS

### Tutorial 1: Viewing Pending Payments

**Scenario:** You're starting your shift as payment staff and want to see orders needing payment.

**Steps:**

1. **Log in as Payment Staff**
   - Email: `ana@laundrysystem.com`
   - Password: `password123`
   - URL: `http://localhost:8000/login`

2. **Navigate to Payment Dashboard**
   - Click "Payment Dashboard" link
   - Or visit `/payment/dashboard`

3. **Review Statistics**
   - Total Payments Recorded: ₱XX,XXX.XX
   - Pending Payments: 3 orders
   - Completed Payments: 12

4. **View Pending Orders**
   - Click "View Pending Orders" button
   - Or visit `/payment/orders`

5. **Review Pending List**
   - Order #5: John Doe, Regular Wash, ₱375.00
   - Order #7: Jane Smith, Express Service, ₱400.00
   - Order #9: Maria Santos, Dry Cleaning, ₱500.00

---

### Tutorial 2: Recording a Payment

**Scenario:** Order #5 is completed and customer has paid. You need to record the payment.

**Prerequisites:** Order #5 is completed and unpaid

**Steps:**

1. **Navigate to Pending Orders**
   - Visit `/payment/orders`
   - Find Order #5 (John Doe)

2. **View Order Details**
   - Click order ID or "View" button
   - Or visit `/payment/orders/5`

3. **Review Order Information**
   - Customer: John Doe
   - Service: Regular Wash, 2.5 kg
   - Pickup Date: 2025-12-14 10:00 AM
   - Delivery Date: 2025-12-14 4:30 PM
   - Status: Completed
   - Amount Due: ₱375.00

4. **Record Payment**
   - Click "Record Payment" button
   - Or visit `/payment/orders/5/record-payment`

5. **Fill Payment Form**
   - Amount Due: ₱375.00 (auto-filled, read-only)
   - Payment Method: Select "Cash"
   - Transaction Reference: "MANUAL-001"
   - Notes: "Customer paid in cash at facility"

6. **Submit Payment**
   - Click "Record Payment" button
   - Form validates all required fields

7. **Confirmation**
   - See message: "Payment recorded successfully"
   - Redirected to pending orders list
   - Order #5 removed from pending list
   - Payment recorded with ID (e.g., #42)

8. **Verification**
   - Order #5 now shows is_paid = true
   - Payment created in database:
     - Amount: ₱375.00
     - Method: Cash
     - Reference: MANUAL-001
     - Staff: Ana Garcia
     - Timestamp: 2025-12-14 5:00 PM

---

### Tutorial 3: Viewing Payment History

**Scenario:** You want to review all payments recorded today.

**Steps:**

1. **Navigate to Payment History**
   - Click "Payment History" link in navigation
   - Or visit `/payment/payments`

2. **Review Payment List**
   - See all payments recorded
   - Order ID, Customer, Amount, Method shown
   - Sorted by latest first

3. **Filter by Page**
   - Click "Next" to see more payments
   - Navigate between pages as needed

4. **View Payment Details**
   - Click on payment ID or "View" button
   - Or visit `/payment/payments/42`

5. **Review Full Details**
   - Payment ID: #42
   - Order ID: #5
   - Customer: John Doe
   - Amount: ₱375.00
   - Method: Cash
   - Reference: MANUAL-001
   - Status: Completed
   - Recorded by: Ana Garcia
   - Date: 2025-12-14 5:00 PM

---

### Tutorial 4: Correcting Payment Information

**Scenario:** A payment was recorded with wrong method. Need to correct it.

**Prerequisites:** Payment #42 exists with incorrect method

**Steps:**

1. **Find Payment to Edit**
   - Navigate to `/payment/payments`
   - Find the payment needing correction

2. **View Payment Details**
   - Click on payment ID
   - Or visit `/payment/payments/42`

3. **Review Current Information**
   - Method: Cash (incorrect, should be Check)
   - Reference: (empty)

4. **Edit Payment**
   - Click "Edit Payment" button
   - Or visit `/payment/payments/42/edit`

5. **Correct Information**
   - Change Method: Cash → Check
   - Add Reference: CHK-123456
   - Add Notes: "Corrected from cash to check, received cheque #123456"

6. **Submit Changes**
   - Click "Update Payment" button
   - Form validates required fields

7. **Confirmation**
   - See message: "Payment updated successfully"
   - Redirected to payment history
   - Payment updated with:
     - Method: Check
     - Reference: CHK-123456
     - Notes: Corrected information

---

### Tutorial 5: Complete Payment Workflow

**Scenario:** Following a payment from order completion to final recording.

**Timeline:**

**Day 2 - 4:30 PM**
```
Order #5 Status: Completed (staff logged delivery)
Payment Status: Unpaid
Amount Due: ₱375.00
```

**Day 2 - 5:00 PM (Payment Staff Action)**
```
Ana navigates to /payment/orders
Finds Order #5 pending payment
Clicks "Record Payment"
Fills form:
- Amount: ₱375.00 (auto-filled)
- Method: Cash
- Reference: MANUAL-001
Submits form
```

**Result:**
```
Order #5 Status: Completed
Payment Status: Paid
Payment ID: #42
Amount Paid: ₱375.00
Method: Cash
Reference: MANUAL-001
Recorded by: Ana Garcia
Timestamp: 2025-12-14 5:00 PM
```

**Verification:**
```
Order is_paid flag: true
Payment record created in database
Status history updated
Payment appears in history list
```

---

## QUICK REFERENCE

### Payment Recording Commands

```bash
# View pending payments
GET /payment/orders

# Record payment for order
POST /payment/orders/5/record-payment
amount=375.00&payment_method=cash&transaction_reference=MANUAL-001

# View all payment history
GET /payment/payments

# View specific payment
GET /payment/payments/42

# Edit payment details
PUT /payment/payments/42
payment_method=check&transaction_reference=CHK-12345
```

### Payment Methods Quick Reference

| Method | Code | Use Case | Reference Example |
|--------|------|----------|-------------------|
| Cash | cash | Over-counter | MANUAL-001 |
| Card | card | Credit/Debit | CARD-4567 |
| Check | check | Cheque | CHK-123456 |
| Transfer | transfer | Bank transfer | TRANSFER-001 |

---

## TROUBLESHOOTING

### Problem: "Order already paid" error

**Solution:** The order you're trying to pay is already marked as paid. Check the order's is_paid status. If payment was already recorded, view payment history instead.

### Problem: Amount doesn't match error

**Solution:** The amount you entered doesn't match the order total. Check:
- Order total price
- Enter exact amount (must match to the cent)
- Example: If order is ₱375.00, enter exactly 375.00

### Problem: Can't find order in pending list

**Solution:** Order must be:
1. Completed status (not pending, in_process, or ready_for_delivery)
2. Unpaid (is_paid = false)

Check the order's status before trying to record payment.

### Problem: Missing transaction reference

**Solution:** Transaction reference is optional but recommended. You can:
- Leave blank if not applicable
- Add reference later by editing the payment
- Common references: receipt numbers, check numbers, confirmation codes

### Problem: Can't edit amount

**Solution:** Amount cannot be edited after payment recording. If amount was wrong:
1. Create a new payment record with correct amount, OR
2. Contact system administrator to delete incorrect payment

---

## BEST PRACTICES

1. ✅ **Record promptly** - Record payments same day order is completed
2. ✅ **Verify amounts** - Double-check amount matches order total
3. ✅ **Keep references** - Always record transaction reference
4. ✅ **Add notes** - Document payment method and conditions
5. ✅ **Check orders** - Verify order is completed before recording
6. ✅ **Review history** - Periodically review all payments for accuracy
7. ✅ **Communicate** - Note any special payment conditions
8. ✅ **Follow procedures** - Always follow exact workflow

---

## RELATED RESOURCES

- [STAFF_CRUD_GUIDE.md](STAFF_CRUD_GUIDE.md) - Staff operations guide
- [CUSTOMER_CRUD_GUIDE.md](CUSTOMER_CRUD_GUIDE.md) - Customer operations guide
- [SETUP_GUIDE.md](SETUP_GUIDE.md) - System installation
- [TESTING_GUIDE.md](TESTING_GUIDE.md) - Testing procedures

---

**Last Updated:** December 14, 2025  
**Version:** 1.0.0  
**Status:** ✅ Complete Payment Staff CRUD Documentation
