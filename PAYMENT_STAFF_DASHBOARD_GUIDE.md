# Payment Staff Dashboard Access & CRUD Guide

## Complete Payment Processing System with Dashboard Access

This guide explains how to access and use the Payment Staff Dashboard for recording and managing payments.

---

## 📋 TABLE OF CONTENTS

1. [Quick Start - Dashboard Access](#quick-start---dashboard-access)
2. [Login Credentials](#login-credentials)
3. [Payment Dashboard Overview](#payment-dashboard-overview)
4. [Create Payment Records](#create-payment-records)
5. [Update Payment Records](#update-payment-records)
6. [View Payment History](#view-payment-history)
7. [Step-by-Step Tutorials](#step-by-step-tutorials)
8. [Troubleshooting](#troubleshooting)

---

## QUICK START - DASHBOARD ACCESS

### Access Payment Dashboard in 3 Steps

**Step 1: Go to Login Page**
```
http://localhost:8000/login
```

**Step 2: Enter Payment Staff Credentials**
```
Email: ana@laundrysystem.com
Password: password123
```

**Step 3: Click "Sign In"**
```
System automatically redirects to: /payment/dashboard
```

✅ **You're now on the Payment Dashboard!**

---

## LOGIN CREDENTIALS

### Payment Staff Account

| Field | Value |
|-------|-------|
| **Email** | ana@laundrysystem.com |
| **Password** | password123 |
| **Role** | payment_staff |
| **Dashboard URL** | /payment/dashboard |

### Finding Credentials on Login Page

When you visit the login page (`http://localhost:8000/login`), you'll see:

#### 📋 Test Credentials Section
A gray box displaying all test accounts including:
- Payment Staff: **ana@laundrysystem.com**
- All passwords: **password123**

#### 💡 Staff Dashboard Info Box
A blue box explaining automatic dashboard redirect for staff members.

---

## PAYMENT DASHBOARD OVERVIEW

**Route:** `GET /payment/dashboard`  
**View:** `/payment/dashboard`  
**Controller:** `PaymentController@dashboard()`

### Dashboard Statistics Cards

The Payment Dashboard displays three key metrics:

#### 💰 Card 1: Total Payments
```
Amount: ₱15,250.00
Label: Total Payments
Shows: Sum of all recorded payments
```

#### ⏳ Card 2: Pending Payments
```
Count: 3
Label: Pending Payments
Shows: Number of unpaid completed orders
```

#### ✅ Card 3: Completed Payments
```
Count: 12
Label: Completed Payments
Shows: Number of recorded payments
```

### Dashboard Action Cards

#### 1. Process Payments Card
```
Title: Process Payments
Description: Record payment for completed orders
Button: "View Pending Orders"
Link: /payment/orders
```

Click this to see all orders awaiting payment.

#### 2. Payment History Card
```
Title: Payment History
Description: View and manage payment records
Button: "View Payments"
Link: /payment/payments
```

Click this to see all recorded payments.

---

## CREATE PAYMENT RECORDS

### Recording Payment for Completed Order

**Route:** `POST /payment/orders/{id}/record-payment`  
**View:** `/payment/payments/create`  
**Controller Method:** `PaymentController@storePayment($id)`

### Step 1: View Pending Orders

Navigate to pending orders:
```
URL: /payment/orders
```

You'll see a list of all completed orders awaiting payment:

| Column | Content |
|--------|---------|
| Order ID | #5 |
| Customer | John Doe |
| Service | Regular Wash |
| Quantity | 2.5 kg |
| Status | Completed |
| Total Price | ₱375.00 |
| Payment Status | Unpaid |
| Action | "Record Payment" button |

### Step 2: Click Record Payment

From the pending orders list, click the **"Record Payment"** button next to the order.

Or navigate directly:
```
GET /payment/orders/{id}/record-payment
```

### Step 3: View Payment Form

The payment recording form displays:

#### Read-Only Information (Auto-Filled)
```
Order #5
Customer: John Doe
Service: Regular Wash, 2.5 kg
Amount Due: ₱375.00
```

#### Form Fields to Complete

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| **Payment Amount** | Number | ✅ Yes | Must match amount due exactly |
| **Payment Method** | Select | ✅ Yes | Cash, Card, Check, or Transfer |
| **Transaction Reference** | Text | ❌ No | Receipt/Reference number |
| **Notes** | Text Area | ❌ No | Additional payment information |

### Step 4: Select Payment Method

Choose from four options:

```
☐ Cash
☐ Card
☐ Check
☐ Bank Transfer
```

**Examples:**
- **Cash:** No reference number needed
- **Card:** Enter last 4 digits (e.g., "CARD-4567")
- **Check:** Enter check number (e.g., "CHK-123456")
- **Transfer:** Enter bank reference (e.g., "TRANSFER-001")

### Step 5: Enter Optional Details

#### Transaction Reference (Optional)
```
Examples:
- MANUAL-001
- CHK-12345
- CARD-4567
- TRANSFER-2025-001
```

#### Payment Notes (Optional)
```
Examples:
- Customer paid in cash at facility
- Cheque received, awaiting bank clearance
- Card transaction authorized
- Bank transfer confirmed
```

### Step 6: Submit Payment

Click the **"Record Payment"** button.

### Automatic Actions

The system automatically:
✅ Validates amount matches order total
✅ Creates payment record with ID (e.g., #42)
✅ Sets payment status to "completed"
✅ Updates order's is_paid flag to true
✅ Records staff member (payment staff) attribution
✅ Captures timestamp automatically
✅ Creates status history entry

### Response on Success

- **Redirect:** Back to `/payment/orders`
- **Message:** "Payment recorded successfully"
- **Result:** Order removed from pending list
- **Payment ID:** New payment record created

### Payment Record Created

```
Payment ID: #42
Order ID: #5
Customer: John Doe
Amount: ₱375.00
Method: Cash
Reference: MANUAL-001
Status: Completed
Recorded by: Ana Garcia (payment staff)
Timestamp: 2025-12-14 5:00 PM
```

### Example: Complete Payment Recording

**Scenario:** Order #5 is completed and ready for payment.

**Step-by-Step:**

1. **Login as Payment Staff**
   - Email: ana@laundrysystem.com
   - Password: password123

2. **View Dashboard**
   - See 3 pending payments

3. **Click "View Pending Orders"**
   - See Order #5 (John Doe, ₱375.00, Unpaid)

4. **Click "Record Payment"**
   - Form shows order details

5. **Fill Payment Form**
   ```
   Amount Due: ₱375.00 (auto-filled)
   Payment Method: Cash (selected)
   Transaction Reference: MANUAL-001
   Notes: Customer paid in cash at facility
   ```

6. **Click "Record Payment"**
   - Form validates all fields
   - Amount matches ✓

7. **Confirmation**
   - Message: "Payment recorded successfully"
   - Redirected to pending orders list
   - Order #5 no longer in list
   - Payment #42 created in database

---

## UPDATE PAYMENT RECORDS

### Correcting or Adjusting Payment Information

**Route:** `PUT /payment/payments/{id}`  
**View:** `/payment/payments/edit`  
**Controller Method:** `PaymentController@updatePayment($id)`

### Step 1: Access Payment History

Navigate to all payments:
```
URL: /payment/payments
```

You'll see a list of all recorded payments:

| Column | Content |
|--------|---------|
| Payment ID | #42 |
| Order ID | #5 |
| Customer | John Doe |
| Amount | ₱375.00 |
| Method | Cash |
| Status | Completed |
| Recorded By | Ana Garcia |
| Date | 2025-12-14 5:00 PM |
| Action | "View" / "Edit" buttons |

### Step 2: Find Payment to Edit

You can:
- **Option 1:** Click "Edit" button from payment list
- **Option 2:** Click payment ID to view details, then click "Edit Payment"
- **Option 3:** Navigate directly: `/payment/payments/{id}/edit`

### Step 3: View Edit Form

The payment edit form displays:

#### Read-Only Fields (Cannot Change)
```
Payment ID: #42
Order ID: #5
Customer: John Doe
Amount: ₱375.00
Status: Completed
```

**These fields are locked** to maintain payment amount accuracy.

#### Editable Fields

| Field | Type | Can Edit |
|-------|------|----------|
| **Payment Method** | Select | ✅ Yes |
| **Transaction Reference** | Text | ✅ Yes |
| **Notes** | Text Area | ✅ Yes |

### Step 4: Make Corrections

#### Update Payment Method
If recorded incorrectly:
```
Before: Cash
After: Check
```

Select new method from dropdown:
- Cash
- Card
- Check
- Bank Transfer

#### Update Transaction Reference
Add or update reference number:
```
Before: (empty)
After: CHK-123456
```

#### Update Notes
Add clarification or correction:
```
Before: (empty)
After: Corrected from cash to check, cheque #123456 received
```

### Step 5: Submit Changes

Click **"Update Payment"** button.

### Automatic Actions

The system:
✅ Validates editable fields
✅ Updates payment method
✅ Updates transaction reference
✅ Updates notes
✅ Preserves amount (cannot change)
✅ Preserves order relationship
✅ Records update timestamp

### Response on Success

- **Redirect:** `/payment/payments` (history list)
- **Message:** "Payment updated successfully"
- **Result:** Payment reflects updated information

### Example: Correct Payment Information

**Scenario:** Payment was recorded as Cash but should be Check.

**Step-by-Step:**

1. **Go to Payment History**
   - URL: /payment/payments

2. **Find Payment #42**
   - Shows: Cash payment

3. **Click "Edit"**
   - Edit form loads

4. **Correct Information**
   ```
   Payment Method: Cash → Check
   Transaction Reference: (empty) → CHK-123456
   Notes: (empty) → Corrected from cash to check
   ```

5. **Click "Update Payment"**
   - Form validates

6. **Confirmation**
   - Message: "Payment updated successfully"
   - Redirected to payment history
   - Payment #42 now shows:
     ```
     Method: Check
     Reference: CHK-123456
     Notes: Corrected from cash to check
     ```

---

## VIEW PAYMENT HISTORY

### Accessing Payment Records

**Route:** `GET /payment/payments`  
**View:** `/payment/payments/history`  
**Controller Method:** `PaymentController@paymentHistory()`

### Payment List Display

Navigate to:
```
URL: /payment/payments
```

### Table Columns

| Column | Information |
|--------|-------------|
| **Payment ID** | Unique payment identifier |
| **Order ID** | Related order number |
| **Customer** | Customer name |
| **Amount** | Payment amount |
| **Method** | Payment method (Cash, Card, Check, Transfer) |
| **Status** | Payment status (Completed, Pending, Failed) |
| **Date** | When payment was recorded |
| **Actions** | View and Edit buttons |

### Pagination

- **Items per page:** 10 payments
- **Navigation:** Previous/Next buttons
- **Display:** Current page and total pages

### Example Payment List

```
Payment ID | Order | Customer   | Amount   | Method | Status    | Date
-----------+-------+------------+----------+--------+-----------+------------------
#42        | #5    | John Doe   | ₱375.00  | Cash   | Completed | 2025-12-14 5:00
#41        | #3    | Jane Smith | ₱500.00  | Check  | Completed | 2025-12-14 4:30
#40        | #1    | Maria S.   | ₱400.00  | Card   | Completed | 2025-12-14 3:15
```

### View Individual Payment

Click on any payment ID or "View" button to see full details:

```
URL: /payment/payments/{id}
```

**Displays:**
- Payment ID
- Order details
- Customer information
- Amount paid
- Payment method
- Transaction reference
- Payment notes
- Recorded by (staff member)
- Timestamp
- Edit button

---

## STEP-BY-STEP TUTORIALS

### Tutorial 1: Complete Payment Workflow

**Scenario:** You're a payment staff member processing payments for the day.

**Time: 9:00 AM**

1. **Login to System**
   ```
   Email: ana@laundrysystem.com
   Password: password123
   URL: http://localhost:8000/login
   ```

2. **Auto-Redirect to Dashboard**
   - System detects role: payment_staff
   - Redirects to: /payment/dashboard

3. **Review Statistics**
   ```
   Total Payments: ₱15,250.00
   Pending Payments: 3 orders
   Completed Payments: 12
   ```

4. **Click "View Pending Orders"**
   - See orders awaiting payment:
     - Order #5: ₱375.00
     - Order #7: ₱400.00
     - Order #9: ₱500.00

**Time: 9:15 AM**

5. **Process First Order (#5)**
   - Click "Record Payment"
   - Fill form:
     ```
     Amount: ₱375.00 (auto)
     Method: Cash
     Reference: MANUAL-001
     Notes: Customer paid at counter
     ```
   - Click "Record Payment"
   - Confirmation: "Payment recorded successfully"

6. **Process Second Order (#7)**
   - Repeat for order #7 (₱400.00)
   - Method: Check
   - Reference: CHK-12345

7. **Process Third Order (#9)**
   - Repeat for order #9 (₱500.00)
   - Method: Transfer
   - Reference: TRANSFER-001

**Time: 10:00 AM**

8. **Check Payment History**
   - Click "View Payments"
   - See all 3 new payments recorded
   - Dashboard now shows:
     ```
     Total Payments: ₱16,650.00 (increased)
     Pending Payments: 0 (cleared)
     Completed Payments: 15 (increased)
     ```

---

### Tutorial 2: Recording a Single Payment

**Scenario:** Order #5 is completed and customer paid ₱375.00 in cash.

**Steps:**

1. **Navigate to Pending Orders**
   ```
   URL: /payment/orders
   ```

2. **Find Order #5**
   - Customer: John Doe
   - Service: Regular Wash, 2.5 kg
   - Amount: ₱375.00
   - Status: Completed (green badge)
   - Payment: Unpaid (red badge)

3. **Click "Record Payment" Button**

4. **Review Auto-Filled Information**
   ```
   Order #5
   Customer: John Doe
   Service: Regular Wash
   Amount Due: ₱375.00
   ```

5. **Fill Payment Details**
   ```
   Payment Amount: 375.00 (already filled)
   Payment Method: Cash (select dropdown)
   Transaction Reference: MANUAL-001
   Notes: Customer paid in cash at facility
   ```

6. **Click "Record Payment"**

7. **View Confirmation**
   - Message: "Payment recorded successfully"
   - Redirected to pending orders
   - Order #5 no longer in list

8. **Verify in Payment History**
   - Go to: /payment/payments
   - Find Payment #42
   - Confirms:
     ```
     Amount: ₱375.00
     Method: Cash
     Reference: MANUAL-001
     ```

---

### Tutorial 3: Correcting Payment Method

**Scenario:** Payment #42 was recorded as Cash but should be Check.

**Steps:**

1. **Go to Payment History**
   ```
   URL: /payment/payments
   ```

2. **Find Payment #42**
   - Shows: Cash payment

3. **Click "Edit" Button**

4. **Review Read-Only Fields**
   ```
   Payment ID: #42 (locked)
   Order ID: #5 (locked)
   Customer: John Doe (locked)
   Amount: ₱375.00 (locked)
   ```

5. **Update Editable Fields**
   ```
   Payment Method: Cash → Check (select dropdown)
   Reference: (empty) → CHK-123456
   Notes: (empty) → Corrected from cash to check
   ```

6. **Click "Update Payment"**

7. **View Confirmation**
   - Message: "Payment updated successfully"
   - Back to payment history

8. **Verify Update**
   - Payment #42 now shows:
     ```
     Method: Check
     Reference: CHK-123456
     Notes: Corrected from cash to check
     ```

---

## BUSINESS RULES

### Payment Creation Rules

1. ✅ Order must be in "completed" status
2. ✅ Order must not already be paid (is_paid = false)
3. ✅ Payment amount must exactly match order total
4. ✅ Payment method required (cash, card, check, transfer)
5. ✅ Payment auto-marked as "completed"
6. ✅ Staff member (payment staff) automatically recorded
7. ✅ Timestamp automatically captured
8. ✅ Order marked as paid (is_paid = true)
9. ✅ Transaction reference optional but recommended
10. ✅ Payment notes optional

### Payment Update Rules

1. ✅ Only payment method can be changed
2. ✅ Transaction reference can be added/updated
3. ✅ Notes can be added/modified
4. ✅ Amount CANNOT be changed (locked)
5. ✅ Order CANNOT be reassigned
6. ✅ Status remains "completed"
7. ✅ Original timestamp preserved
8. ✅ Update recorded in system

### Access Rules

1. ✅ Only payment_staff role can access payment dashboard
2. ✅ Can view all pending payment orders
3. ✅ Can record payments for completed orders
4. ✅ Can view complete payment history
5. ✅ Can edit payment details
6. ✅ Cannot delete payments (audit trail)
7. ✅ Cannot create/delete orders

### Amount Validation Rules

1. ✅ Payment amount must exactly match order total
2. ✅ System rejects mismatched amounts
3. ✅ Error message if amount doesn't match
4. ✅ Customers cannot partially pay
5. ✅ One payment per order only

---

## TROUBLESHOOTING

### Problem: Login Redirects to Wrong Dashboard

**Solution:** Make sure you're using the correct payment staff email:
- ✓ Correct: ana@laundrysystem.com
- ✗ Wrong: admin@laundrysystem.com
- ✗ Wrong: john@example.com

### Problem: Can't Find Payment to Edit

**Solution:** Payment must exist in database. Check:
1. Go to /payment/payments (payment history)
2. Look for payment ID in the list
3. If not found, payment may not be recorded yet

### Problem: Amount Doesn't Match Error

**Solution:** Payment amount must exactly equal order total:
- Order total: ₱375.00
- Enter exactly: 375.00
- Not: 375 (without decimals)
- Not: 400 (different amount)

### Problem: Can't Update Amount

**Solution:** Amount field is intentionally locked for data integrity:
- To correct amount, create a new payment record
- Contact system administrator if correction needed

### Problem: Can't Record Payment for Order

**Solution:** Order must meet requirements:
1. Order status must be "Completed" (not Pending or In Process)
2. Order must not already be marked as paid
3. Order must exist in database

### Problem: Transaction Reference Not Showing

**Solution:** Transaction reference is optional:
- You can leave it blank
- Or add it later when editing payment
- Later you can edit payment to add reference

---

## PAYMENT METHODS GUIDE

### Cash Payment
```
Code: cash
When: Over-the-counter payment
Reference: Optional receipt number
Example: MANUAL-001, RECEIPT-5678
```

### Card Payment
```
Code: card
When: Credit or debit card
Reference: Last 4 digits of card
Example: CARD-4567, CARD-8901
```

### Check Payment
```
Code: check
When: Cheque received
Reference: Check number
Example: CHK-123456, CHK-789012
```

### Bank Transfer
```
Code: transfer
When: Bank transfer received
Reference: Bank reference code
Example: TRANSFER-2025-001, REF-XYZ789
```

---

## QUICK REFERENCE

### Payment Staff Credentials
```
Email: ana@laundrysystem.com
Password: password123
Dashboard: /payment/dashboard
```

### Key URLs
```
Dashboard:         /payment/dashboard
Pending Orders:    /payment/orders
Record Payment:    /payment/orders/{id}/record-payment
Payment History:   /payment/payments
View Payment:      /payment/payments/{id}
Edit Payment:      /payment/payments/{id}/edit
```

### Payment Creation Flow
```
1. Login as ana@laundrysystem.com
2. View pending orders (/payment/orders)
3. Click "Record Payment" on order
4. Fill payment form
5. Click "Record Payment"
6. Payment recorded successfully
```

### Payment Update Flow
```
1. Go to payment history (/payment/payments)
2. Find payment to edit
3. Click "Edit" button
4. Update method/reference/notes
5. Click "Update Payment"
6. Changes saved successfully
```

---

## NEXT STEPS

After successfully logging into Payment Dashboard:

1. **View Dashboard** - See payment statistics
2. **View Pending Orders** - See unpaid completed orders
3. **Record Payment** - Process a payment for an order
4. **View Payment History** - See all recorded payments
5. **Edit Payment** - Correct payment information
6. **Review Guides** - Read PAYMENT_CRUD_GUIDE.md for details

---

## RELATED RESOURCES

- [PAYMENT_CRUD_GUIDE.md](PAYMENT_CRUD_GUIDE.md) - Complete payment operations
- [STAFF_CRUD_GUIDE.md](STAFF_CRUD_GUIDE.md) - Staff operations
- [CUSTOMER_CRUD_GUIDE.md](CUSTOMER_CRUD_GUIDE.md) - Customer operations
- [STAFF_DASHBOARD_ACCESS.md](STAFF_DASHBOARD_ACCESS.md) - Staff dashboard access
- [SETUP_GUIDE.md](SETUP_GUIDE.md) - System setup
- [TESTING_GUIDE.md](TESTING_GUIDE.md) - Testing procedures

---

**Last Updated:** December 14, 2025  
**Version:** 1.0.0  
**Status:** ✅ Payment Staff Dashboard Complete with Full CRUD Operations
