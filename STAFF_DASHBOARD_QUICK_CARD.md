# Staff Dashboard - Quick Reference Card

## Dashboard Layout Overview

```
┌─────────────────────────────────────────────────────────────────────────┐
│                         STAFF DASHBOARD                                 │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                           │
│  ┌──────────────┬──────────────┬──────────────┬──────────────┐          │
│  │   ⏳ PENDING │  🔄 IN PROC  │ 📦 READY     │  ∑ TOTAL     │          │
│  │   PICKUP     │              │ DELIVERY     │              │          │
│  │      3       │      2       │      1       │      6       │          │
│  └──────────────┴──────────────┴──────────────┴──────────────┘          │
│                                                                           │
│  ┌─────────────────────────────────────────────────────────────────┐    │
│  │           📋 UPDATE ORDER STATUS                               │    │
│  ├─────────────────────────────────────────────────────────────────┤    │
│  │                                                                  │    │
│  │ ⏳ PENDING PICKUP                                               │    │
│  │ ┌─────┬──────────┬──────────┬──────────────┬──────────────┐    │    │
│  │ │ ID  │Customer  │Service   │Pickup Time   │Action        │    │    │
│  │ ├─────┼──────────┼──────────┼──────────────┼──────────────┤    │    │
│  │ │ #1  │John Doe  │Regular   │Dec 15,10am   │[Mark In]     │    │    │
│  │ │ #2  │Jane Smith│Express   │Dec 15,2pm    │[Mark In]     │    │    │
│  │ │ #3  │Bob Jones │Regular   │Dec 15,4pm    │[Mark In]     │    │    │
│  │ └─────┴──────────┴──────────┴──────────────┴──────────────┘    │    │
│  │                                                                  │    │
│  │ 🔄 IN PROCESS                                                  │    │
│  │ ┌─────┬──────────┬──────────┬──────────────┬──────────────┐    │    │
│  │ │ ID  │Customer  │Service   │Since         │Action        │    │    │
│  │ ├─────┼──────────┼──────────┼──────────────┼──────────────┤    │    │
│  │ │ #4  │Mike J.   │Premium   │Dec 14,11:30  │[Mark Ready]  │    │    │
│  │ │ #5  │Sarah W.  │Deluxe    │Dec 14,2:15pm │[Mark Ready]  │    │    │
│  │ └─────┴──────────┴──────────┴──────────────┴──────────────┘    │    │
│  │                                                                  │    │
│  │ 📦 READY FOR DELIVERY                                           │    │
│  │ ┌─────┬──────────┬──────────┬──────────────┬──────────────┐    │    │
│  │ │ ID  │Customer  │Service   │Ready Since   │Action        │    │    │
│  │ ├─────┼──────────┼──────────┼──────────────┼──────────────┤    │    │
│  │ │ #6  │Alice B.  │Ironing   │Dec 14,3:00pm │[Log Delivery]│    │    │
│  │ └─────┴──────────┴──────────┴──────────────┴──────────────┘    │    │
│  │                                                                  │    │
│  └─────────────────────────────────────────────────────────────────┘    │
│                                                                           │
│  ┌──────────────┬──────────────┬──────────────┐                         │
│  │  📋 ALL      │ ✅ STATUS    │ 💡 INSTRUCT  │                         │
│  │  ORDERS      │ LEGEND       │ IONS         │                         │
│  │              │              │              │                         │
│  │[View All]    │⏳ Pending     │1. Pick order │                         │
│  │              │🔄 In Process │2. Mark In    │                         │
│  │              │📦 Ready      │3. Mark Ready │                         │
│  │              │✓ Completed   │4. Log Deliv. │                         │
│  └──────────────┴──────────────┴──────────────┘                         │
│                                                                           │
└─────────────────────────────────────────────────────────────────────────┘
```

---

## Status Cards

### Status Overview (Top)
```
┌──────────────────────────────────────────────────────────────┐
│ ⏳ PENDING   🔄 IN PROCESS   📦 READY    ∑ TOTAL           │
│ PICKUP                        FOR DELIVERY                   │
│  (3)          (2)              (1)         (6)               │
│ Awaiting    Being           Ready to      In                │
│ pickup      cleaned         deliver       progress           │
└──────────────────────────────────────────────────────────────┘
```

---

## Order Status Sections

### 1️⃣ Pending Pickup Section
```
⏳ PENDING PICKUP
─────────────────────────────────────────────────────────────
Order │ Customer      │ Service      │ Pickup Time      │ Action
──────┼───────────────┼──────────────┼──────────────────┼─────────
 #1   │ John Doe      │ Regular Wash │ Dec 15, 10:00 AM │[Mark In]
 #2   │ Jane Smith    │ Express Wash │ Dec 15, 2:00 PM  │[Mark In]
 #3   │ Bob Johnson   │ Regular Wash │ Dec 15, 4:00 PM  │[Mark In]
─────────────────────────────────────────────────────────────────
What to do: Click "Mark In Process" when you pick up the order
```

### 2️⃣ In Process Section
```
🔄 IN PROCESS
─────────────────────────────────────────────────────────────
Order │ Customer      │ Service      │ Since            │ Action
──────┼───────────────┼──────────────┼──────────────────┼──────────
 #4   │ Mike Johnson  │ Premium      │ Dec 14, 11:30 AM │[Mark Rdy]
 #5   │ Sarah Wilson  │ Deluxe Wash  │ Dec 14, 2:15 PM  │[Mark Rdy]
─────────────────────────────────────────────────────────────────
What to do: Click "Mark Ready" when cleaning is complete
```

### 3️⃣ Ready for Delivery Section
```
📦 READY FOR DELIVERY
─────────────────────────────────────────────────────────────
Order │ Customer      │ Service      │ Ready Since      │ Action
──────┼───────────────┼──────────────┼──────────────────┼──────────
 #6   │ Alice Brown   │ Ironing      │ Dec 14, 3:00 PM  │[Log Del]
─────────────────────────────────────────────────────────────────
What to do: Click "Log Delivery" when delivering to customer
```

---

## Workflow at a Glance

```
START
  ↓
📲 Login to Dashboard
  ↓
👀 Check Status Cards
  • See how many orders in each status
  • Total count shows overall workload
  ↓
📋 Go to PENDING PICKUP Section
  • Find order that needs pickup
  • Click [Mark In Process]
  ↓
⌛ Order moves to IN PROCESS
  • Do the laundry/cleaning
  • Click [Mark Ready] when done
  ↓
📦 Order moves to READY FOR DELIVERY
  • Prepare for delivery
  • Click [Log Delivery] when delivered
  ↓
✅ Order COMPLETED
  • Removed from dashboard
  • Payment staff can record payment
  ↓
END
```

---

## Color & Button Legend

### Status Colors
```
⏳ Pending Pickup    → 🟨 Yellow (Warning)
🔄 In Process       → 🔵 Blue (Info)
📦 Ready            → 🔷 Dark Blue (Primary)
✓ Completed         → 🟢 Green (Success)
```

### Action Buttons
```
[Mark In Process] → Yellow Button (pending → in_process)
[Mark Ready]      → Blue Button (in_process → ready_for_delivery)
[Log Delivery]    → Green Button (ready_for_delivery → completed)
[View All Orders] → Blue Button (full order list)
```

---

## Key Information Displayed

### For Each Order

| Field | Shows | Why Important |
|-------|-------|---------------|
| Order ID | #1, #2, #3 | Identifies the order |
| Customer | Name | Know who to deliver to |
| Service | Wash type | Know what was ordered |
| Pickup/Status Date | Date & Time | Track how long in status |
| Action Button | Next step | Update status quickly |

---

## Common Tasks

### Task 1: Pick Up an Order
```
1. Look at PENDING PICKUP section
2. Find order by customer name or ID
3. Check pickup date/time
4. Click [Mark In Process]
5. Order moves to IN PROCESS section
6. Start cleaning
```

### Task 2: Mark Order Ready
```
1. Look at IN PROCESS section
2. Find your order
3. When cleaning complete, click [Mark Ready]
4. Order moves to READY FOR DELIVERY section
5. Prepare for shipment
```

### Task 3: Log Delivery
```
1. Look at READY FOR DELIVERY section
2. Find order ready to deliver
3. Deliver to customer
4. Click [Log Delivery]
5. Order marked COMPLETED
6. Disappears from dashboard
```

### Task 4: View Order Details
```
1. Click order ID (#1, #2, etc.)
2. See full order details
3. Add notes if needed
4. See complete status history
5. Return to dashboard
```

---

## Quick Tips

✅ **Do:**
- Check dashboard regularly
- Update status immediately
- Use notes for special instructions
- Keep orders moving through workflow

❌ **Don't:**
- Leave orders stuck in one status
- Skip updating status
- Forget to log delivery
- Mix up order IDs

---

## At a Glance - Status Meanings

```
⏳ PENDING PICKUP
   What it means: Customer hasn't picked up yet
   What staff does: Pick up from customer

🔄 IN PROCESS
   What it means: Currently being cleaned/processed
   What staff does: Do the laundry work

📦 READY FOR DELIVERY
   What it means: Cleaned and packaged, ready to send
   What staff does: Deliver to customer

✅ COMPLETED
   What it means: Delivered to customer
   What staff does: Not shown on dashboard (payment staff handles)
```

---

## Dashboard Access

**URL:** `/staff/dashboard`

**Who Can Access:**
- Staff members (role: staff)
- Admin (can view all)

**When to Check:**
- Start of shift
- Throughout day
- Before leaving

---

## Getting Help

### If You Need To:
- **View all orders** → Click "View All Orders" button
- **See status colors** → Check "Status Legend" card
- **Follow workflow** → Check "Instructions" card
- **Review history** → Click order ID to see full details

---

**Remember:** Keep orders flowing through the workflow!

*Last Updated: December 14, 2025*  
*Status: ✅ FULLY OPERATIONAL*
