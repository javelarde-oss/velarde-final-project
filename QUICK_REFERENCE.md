# Quick Reference: Customer Order to Payment Integration

## 🎯 What Changed

### Customer Side
- When creating an order, you now **select a payment method** (cash, card, check, or transfer)
- This preference is **stored with your order** and visible in your order details
- Payment staff will use your selected method when recording payment

### Payment Staff Side
- When recording a payment, the **payment method is pre-filled** from the customer's order
- You can **confirm or change** the method if needed
- You can record payment as **Pending** (not yet verified) or **Completed** (fully verified)
- Only **Completed** payments are counted in total payments
- You can **edit payments later** to change status or details

### Data Connection
```
Customer Order
  ├─ payment_method: 'cash' [selected by customer]
  └─ total_price: 375.00
           ↓
  Payment Form Pre-fills:
  ├─ amount: 375.00 [from order]
  └─ payment_method: 'cash' [from order]
           ↓
  Payment Recorded:
  ├─ order_id: 5 [links back to order]
  ├─ payment_method: 'cash' [staff confirmed/changed]
  ├─ status: 'completed' [staff selected]
  └─ amount: 375.00 [validated against order]
           ↓
  Order Updated:
  └─ is_paid: true [if status = completed]
           ↓
  Payment History Shows:
  ├─ Customer Method: Cash [from order]
  └─ Actual Method: Cash [from payment]
```

---

## 📝 Step-by-Step Example

### Customer Creates Order
```
1. Go to: /customer/orders/create
2. Select Service: "Regular Wash"
3. Enter Quantity: "2.5 kg"
4. See Total: "₱375.00" (auto-calculated)
5. Select Payment Method: [CASH ▼] ← NEW
6. Click "Create Order"
7. Order saved with payment_method = 'cash'
```

### Order Delivered
```
1. Staff picks up, processes, and delivers
2. Order status changes to: 'completed'
3. Order awaits payment (is_paid = false)
4. Payment method still shows: 'cash'
```

### Payment Recorded
```
1. Payment staff goes to: /payment/orders
2. Sees unpaid order #5 for ₱375.00
3. Clicks "Record Payment"
4. Form shows:
   ├─ Order #: 5
   ├─ Customer: John Doe
   ├─ Amount: ₱375.00
   ├─ Customer's Method: [Cash] ← From order
   ├─ Payment Method: [Cash ▼] ← PRE-SELECTED
   ├─ Reference: (staff enters)
   └─ Status: [Completed ▼] ← Staff selects
5. Clicks "Record Payment"
6. Redirected to: /payment/payments
7. Payment appears in history with status badge
```

### Payment History Shows Both Methods
```
Payment List:
Order │ Customer  │ Amount  │ Cust Method │ Actual Method │ Status
───────────────────────────────────────────────────────────────────
#5    │ John Doe  │ ₱375.00 │ Cash        │ Cash          │ ✓ Compl

Explanation:
- Customer Method: What customer selected (from order.payment_method)
- Actual Method: What staff recorded (from payment.payment_method)
```

---

## 💰 Total Payments Calculation

### Dashboard Shows
```
Total Completed Payments: ₱375.00 ✓ (counted)
Pending Payments Count: 0

Rule:
- Only payments with status = 'completed' are counted
- Payments with status = 'pending' are excluded
- Total = SUM of completed payments only
```

### When Payment Status Changes
```
Change to Completed:
├─ Amount ADDED to total
└─ Order.is_paid = true

Change to Pending:
├─ Amount REMOVED from total
└─ Order.is_paid = false
```

---

## 🔄 Payment Status Lifecycle

```
ORDER CREATED
└─ payment_method: 'cash'
└─ is_paid: false

ORDER DELIVERED
└─ status: 'completed'
└─ payment_method: 'cash' (unchanged)
└─ is_paid: false (awaiting payment)

PAYMENT RECORDED AS PENDING
├─ status: 'pending'
├─ NOT in total
└─ is_paid: false (order still unpaid)

PAYMENT CHANGED TO COMPLETED
├─ status: 'completed'
├─ NOW in total
└─ is_paid: true (order marked paid)

PAYMENT CHANGED BACK TO PENDING
├─ status: 'pending'
├─ REMOVED from total
└─ is_paid: false (order unpaid again)
```

---

## 📊 Payment Methods Available

| Method | Code | Use Case |
|--------|------|----------|
| Cash | cash | Immediate payment, hand-delivered |
| Credit/Debit Card | card | Card payment, online or terminal |
| Check | check | Post-dated or delivered check |
| Bank Transfer | transfer | Online transfer, verification pending |

---

## 🔧 Key Fields & Their Purpose

### Order Table
```
payment_method → Customer's selected method
total_price → Amount due
is_paid → false when created, true when completed payment recorded
status → 'pending', 'in_process', 'ready_for_delivery', 'completed'
```

### Payment Table
```
order_id → Links to which order this payment is for
payment_method → Actual method used (may differ from order's preference)
amount → Must equal order.total_price exactly
status → 'pending' or 'completed' controls if counted in total
recorded_by → Which staff member recorded this payment
```

---

## ⚙️ How Data Flows

### 1. Pre-filling
```
When payment form loads:
Order.payment_method = 'cash'
  ↓
Payment form dropdown pre-selects: 'cash'
  ↓
Staff sees customer's preference
```

### 2. Validation
```
When payment recorded:
Payment.amount must = Order.total_price
  ↓ Validation
If not equal → Error: "Amount does not match order total"
```

### 3. Updating Order
```
When payment status set:
If status = 'completed' → Order.is_paid = true
If status = 'pending' → Order.is_paid = false
```

### 4. Total Calculation
```
Dashboard queries:
Payment::where('status', 'completed')->sum('amount')
  ↓
Only payments with status='completed' included
Payments with status='pending' excluded
```

---

## 🔍 What You See Where

### Customer Order View
```
Shows:
├─ Service: Regular Wash
├─ Total Price: ₱375.00
├─ Status: Pending/Completed
├─ Payment Status: Paid/Unpaid
└─ Selected Payment Method: [Cash] ← NEW
```

### Payment Recording Form
```
Auto-filled from Order:
├─ Order #: 5
├─ Customer: John Doe
├─ Amount: ₱375.00
└─ Customer's Method: Cash ← Shows customer's choice

Staff Enters:
├─ Payment Method: [Cash] ← Pre-selected, can change
├─ Reference: ____________
└─ Status: [Completed ▼] ← Critical choice

Staff selects: Pending or Completed
```

### Payment History List
```
Order # │ Customer │ Amount │ Cust Method │ Actual Method │ Status
─────────────────────────────────────────────────────────────────
#5      │ John D.  │ ₱375   │ Cash        │ Cash          │ ✓Compl
                             └─ customer's preference
                                          └─ what staff recorded
```

### Payment Details View
```
Shows:
├─ Order #5
├─ Customer: John Doe
├─ Customer Preferred Method: Cash [gray]
├─ Actual Payment Method Used: Cash
├─ Amount: ₱375.00
├─ Status: Completed ✓
├─ Date: Dec 14, 2025 5:00 PM
└─ Actions: [Edit] [Back]

Edit allows changing: method, reference, notes, status
```

---

## 🎓 Training Summary

### Customers Need to Know
- Select payment method when creating order
- Method is visible in order details
- Payment staff will use this method unless circumstances change

### Payment Staff Need to Know
1. Payment method pre-fills from customer's order
2. Confirm method or change if needed
3. Amount is locked (must match order total)
4. Status determines if payment counted:
   - **Completed** = Added to total payments ✓
   - **Pending** = Excluded from total ✗
5. Can edit payments later to change status
6. Both customer preference and actual method visible in history

### Dashboard Users Need to Know
- Total Completed Payments = sum of 'completed' status only
- Pending Payments Count = orders with status='completed' AND is_paid=false
- Edit menu allows changing payment status to update totals
- Both customer method and actual method visible in records

---

## 🚀 Common Workflows

### Scenario 1: Cash Payment Received Immediately
```
Customer selects: Cash
Payment staff receives: Cash
Recorded as: Completed ✓
Result: Amount added to total
```

### Scenario 2: Check Payment Not Yet Verified
```
Customer selects: Check
Payment staff receives: Check
Recorded as: Pending ⏱️
Later, when check clears: Edit → Change to Completed
Result: Amount added to total at that time
```

### Scenario 3: Customer Pays Different Method
```
Customer selected: Check
Customer actually pays: Cash
Staff changes: Check → Cash in form
Recorded as: Completed ✓
History shows: Customer wanted check, actual was cash
```

### Scenario 4: Pending Payment Gets Completed
```
Initial: Recorded as Pending
Later: Payment staff confirms payment cleared
Action: Edit payment → Change Status: Pending → Completed
Result: Amount moved from pending to completed
```

---

## ❓ FAQ

**Q: What if customer and actual payment methods differ?**  
A: This is fine. History shows both. Use notes field to explain.

**Q: How is total calculated?**  
A: Only payments with status='completed' are summed.

**Q: Can I change payment amount?**  
A: No, amount is locked after creation. Create new payment if needed.

**Q: What happens if I record as Pending?**  
A: Amount not counted in total, can edit later to change to Completed.

**Q: Does order show as paid if payment is Pending?**  
A: No, order shows as unpaid. Only Completed changes order to paid.

**Q: Can I delete a payment?**  
A: No, for audit trail. Edit to change status or notes instead.

**Q: When should I use Pending status?**  
A: For payments that need verification (checks, transfers awaiting confirmation).

**Q: Does Pending status show in history?**  
A: Yes, marked with "Pending" badge (orange), vs "Completed" (green).

---

## 📱 Quick Navigation

**Customer Order URLs:**
- Create: `/customer/orders/create`
- List: `/customer/orders`
- View: `/customer/orders/{id}`

**Payment Staff URLs:**
- Dashboard: `/payment/dashboard`
- Pending Orders: `/payment/orders`
- Record Payment: `/payment/orders/{id}/record-payment`
- Payment History: `/payment/payments`
- View Payment: `/payment/payments/{id}`
- Edit Payment: `/payment/payments/{id}/edit`

---

## ✅ Quick Checklist

### Setting Up Payment
- [ ] Customer selected payment method when creating order
- [ ] Order delivered (status = 'completed')
- [ ] Order shows is_paid = false
- [ ] Order shows payment_method in details

### Recording Payment
- [ ] Go to /payment/orders (pending payments)
- [ ] Click "Record Payment"
- [ ] Verify pre-filled method matches customer choice
- [ ] Enter reference and notes
- [ ] Select Status: Completed or Pending
- [ ] Click "Record Payment"
- [ ] Redirected to /payment/payments

### Verifying Payment
- [ ] Payment appears in history
- [ ] Status badge shows correctly
- [ ] Customer method visible
- [ ] Actual method visible
- [ ] Amount correct

---

**Keep This Handy!**

Print this guide for quick reference during daily operations.

---

*Version: 2.1.0*  
*Last Updated: December 14, 2025*  
*Status: ✅ Ready for Use*
