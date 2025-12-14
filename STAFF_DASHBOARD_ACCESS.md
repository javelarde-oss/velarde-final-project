# Staff Dashboard Access Guide

## How to Access the Laundry Staff Dashboard

This guide explains how to log in and access the Staff Dashboard from the login and registration pages.

---

## 📋 TABLE OF CONTENTS

1. [Quick Start](#quick-start)
2. [Login Page Access](#login-page-access)
3. [Test Credentials](#test-credentials)
4. [First Time Access](#first-time-access)
5. [Dashboard Navigation](#dashboard-navigation)
6. [Troubleshooting](#troubleshooting)

---

## QUICK START

### Fastest Way to Access Staff Dashboard

**1. Visit Login Page**
```
http://localhost:8000/login
```

**2. Use Staff Credentials**
```
Email: maria@laundrysystem.com
Password: password123
```

**3. Click "Sign In"**
- System automatically redirects you to: `/staff/dashboard`

**That's it!** You're now on the Staff Dashboard.

---

## LOGIN PAGE ACCESS

### Location of Staff Login

**URL:** `http://localhost:8000/login`

### What You'll See

The login page now displays:

#### ✅ Test Credentials Section
A light gray box showing all available test accounts including:
- **Admin** account
- **Staff Members** (Maria, Juan)
- **Payment Staff** (Ana)
- **Customers** (John, Jane)

#### ✅ Password Information
All test accounts use the same password for easy access:
```
Password: password123
```

#### ✅ Quick Access Links
- Back button to login page
- Register link for new accounts

#### ✅ Staff Dashboard Info Box
A blue information box explaining:
- "Staff Dashboard: After logging in as a staff member, you'll be redirected to the Staff Dashboard where you can view and process orders."

---

## TEST CREDENTIALS

### Complete List of Test Accounts

All passwords are: **`password123`**

#### Staff Accounts (Can Access Staff Dashboard)

| Role | Email | Password | Access |
|------|-------|----------|--------|
| Staff Member | maria@laundrysystem.com | password123 | Staff Dashboard |
| Staff Member | juan@laundrysystem.com | password123 | Staff Dashboard |

#### Other Roles

| Role | Email | Password | Access |
|------|-------|----------|--------|
| Admin | admin@laundrysystem.com | password123 | Admin Dashboard |
| Payment Staff | ana@laundrysystem.com | password123 | Payment Dashboard |
| Customer | john@example.com | password123 | Customer Dashboard |
| Customer | jane@example.com | password123 | Customer Dashboard |

---

## FIRST TIME ACCESS

### Step-by-Step Instructions

#### Step 1: Open Browser
Navigate to your local development server:
```
http://localhost:8000
```

#### Step 2: Click "Log in" Link
From the home page, click the **"Log in"** button in the top navigation.

#### Step 3: Review Test Credentials Box
On the login page, you'll see a box with all test accounts. Look for staff accounts:
```
Staff Members:
maria@laundrysystem.com
juan@laundrysystem.com
```

#### Step 4: Enter Staff Email
Click on the email field and enter:
```
maria@laundrysystem.com
```

#### Step 5: Enter Password
Enter the password shown in the credentials box:
```
password123
```

#### Step 6: Click "Sign In"
Click the blue **"Sign In"** button.

#### Step 7: Automatic Redirect
The system automatically detects your role as "staff" and redirects you to:
```
/staff/dashboard
```

#### Step 8: Staff Dashboard Appears
You're now logged in and viewing:
- Staff Dashboard with statistics
- Pending orders count
- In-process orders count
- Ready for delivery orders count

---

## DASHBOARD NAVIGATION

### After Logging In

Once you're on the Staff Dashboard, you can:

**Navigate to Order Management:**
- Click "View All Orders" button
- Or use sidebar navigation: Orders → View All

**Quick Actions:**
- View Pending Orders
- View In-Process Orders
- View Ready for Delivery Orders

**Common Routes After Login:**

| Page | URL | Purpose |
|------|-----|---------|
| Dashboard | `/staff/dashboard` | Overview & statistics |
| All Orders | `/staff/orders` | List of active orders |
| Order Details | `/staff/orders/{id}` | View specific order |
| Update Status | `/staff/orders/{id}/status` | Change order status |
| Log Delivery | `/staff/orders/{id}/delivery-completion` | Complete delivery |

---

## REGISTRATION PAGE ACCESS

### Creating New Staff Accounts

If you want to create a new staff account:

**1. Go to Registration Page**
```
http://localhost:8000/register
```

**2. Fill Registration Form**
- Full Name: (your name)
- Email: (your email)
- Phone: (optional)
- Address: (optional)
- City: (optional)
- Postal Code: (optional)
- Password: (at least 8 characters)
- Confirm Password: (match above)

**3. Submit**
- Click "Create Account"

**4. Login Redirect**
- You're redirected to login page
- Login with your new credentials
- System automatically redirects to Customer Dashboard (new users are created as customers)

**Note:** To make a new user a staff member, an admin must manually update their role in the database or admin panel.

### Test Account Instructions on Registration Page

The registration page also displays:
- ✅ List of all test credentials for demo purposes
- ✅ Staff account emails (maria@, juan@, ana@)
- ✅ Password format (password123)
- ✅ Information about staff dashboard access
- ✅ Links back to login and home pages

---

## AUTO-REDIRECT LOGIC

### How The System Routes You

When you log in, the system checks your user role and automatically redirects:

```
Login → Check Role → Redirect to Dashboard
   ↓
   Admin → /admin/dashboard
   Staff → /staff/dashboard
   Customer → /customer/dashboard
   Payment Staff → /payment/dashboard
```

### For Staff Users Specifically

```
Staff Login (maria@laundrysystem.com)
   ↓
Role Check: staff = ✓
   ↓
Redirect to: /staff/dashboard
   ↓
Staff Dashboard Loads
```

This happens automatically - no extra clicks needed!

---

## COMMON TASKS FROM LOGIN PAGE

### I Want to Test as Staff

1. Go to `/login`
2. Enter: `maria@laundrysystem.com`
3. Enter password: `password123`
4. Click "Sign In"
5. ✅ You're on `/staff/dashboard`

### I Want to Test as Admin

1. Go to `/login`
2. Enter: `admin@laundrysystem.com`
3. Enter password: `password123`
4. Click "Sign In"
5. ✅ You're on `/admin/dashboard`

### I Want to Test as Payment Staff

1. Go to `/login`
2. Enter: `ana@laundrysystem.com`
3. Enter password: `password123`
4. Click "Sign In"
5. ✅ You're on `/payment/dashboard`

### I Want to Test as Customer

1. Go to `/login`
2. Enter: `john@example.com` or `jane@example.com`
3. Enter password: `password123`
4. Click "Sign In"
5. ✅ You're on `/customer/dashboard`

---

## TROUBLESHOOTING

### Problem: Login Page Not Showing Test Credentials

**Solution:** The credentials are displayed in a gray box below the login form. If you don't see it:
1. Scroll down on the login page
2. Check browser zoom (try Ctrl+0 to reset)
3. Refresh the page (Ctrl+R)

### Problem: Can't Find Staff Accounts

**Solution:** Look for emails ending with `@laundrysystem.com`:
- `maria@laundrysystem.com`
- `juan@laundrysystem.com`

These are the staff member accounts (not customers).

### Problem: Getting "Invalid Credentials" Error

**Solution:** Make sure you're entering:
1. **Exact email** - Case sensitive for some systems
2. **Correct password** - All test accounts use: `password123`
3. **No extra spaces** - Copy-paste is recommended

### Problem: Redirecting to Wrong Dashboard

**Solution:** This means your user role is not set to "staff". Check:
1. Did you log in with a staff email?
   - maria@laundrysystem.com ✓
   - juan@laundrysystem.com ✓
   - Other emails will redirect to their role's dashboard
2. If creating new user, admin must set role to "staff"

### Problem: "Access Denied" or 403 Error

**Solution:** The middleware is protecting the staff routes. Make sure:
1. You're logged in (you should be auto-redirected to login)
2. Your user role is "staff"
3. You're accessing through the proper login flow

### Problem: Password Reset Not Working

**Solution:** For test accounts, you can:
1. Use the reset flow (email not configured for testing)
2. Or simply log in with password: `password123`
3. If you need to reset, contact system admin

---

## FEATURES ON STAFF DASHBOARD

Once logged in as a staff member, you can:

### Dashboard Statistics
- View count of pending orders
- View count of in-process orders
- View count of ready for delivery orders
- See total active orders

### Order Management
- View all active orders (pending, in-process, ready)
- Click on order to see full details
- Update order status with notes
- Log delivery completion
- View customer information
- View special instructions

### Status Updates
- Pick up order (Pending → In Process)
- Mark cleaning complete (In Process → Ready for Delivery)
- Log delivery (Ready for Delivery → Completed)

### Documentation Access
- Links to STAFF_CRUD_GUIDE.md
- Access complete operational procedures
- View business rules and workflows

---

## SECURITY NOTES

### About Test Credentials

⚠️ **Important for Production:**
- Test credentials are ONLY for development/testing
- Change all passwords before deploying to production
- Use strong passwords in production
- Implement proper authentication mechanisms
- Consider two-factor authentication for staff

### During Testing

✓ It's safe to use test credentials while:
- Developing the system
- Testing features
- Learning the workflow
- Demonstrating functionality

---

## QUICK REFERENCE

### Login Page URL
```
http://localhost:8000/login
```

### Staff Account Emails
```
maria@laundrysystem.com
juan@laundrysystem.com
```

### Staff Dashboard URL (After Login)
```
/staff/dashboard
```

### All Test Password
```
password123
```

### Quick Login Command (if using API testing)
```
POST /login
Email: maria@laundrysystem.com
Password: password123
```

---

## NEXT STEPS

After successfully logging into the Staff Dashboard:

1. **View Dashboard Statistics** - See order counts
2. **Click "View All Orders"** - See list of active orders
3. **Click on an Order** - View order details
4. **Update Status** - Practice changing order status
5. **Log Delivery** - Complete an order delivery
6. **Review Guides** - Read STAFF_CRUD_GUIDE.md for detailed operations

---

## RELATED RESOURCES

- [STAFF_CRUD_GUIDE.md](STAFF_CRUD_GUIDE.md) - Complete staff operations documentation
- [PAYMENT_CRUD_GUIDE.md](PAYMENT_CRUD_GUIDE.md) - Payment staff operations
- [CUSTOMER_CRUD_GUIDE.md](CUSTOMER_CRUD_GUIDE.md) - Customer operations
- [SETUP_GUIDE.md](SETUP_GUIDE.md) - System setup and installation
- [TESTING_GUIDE.md](TESTING_GUIDE.md) - Complete testing procedures

---

**Last Updated:** December 14, 2025  
**Version:** 1.0.0  
**Status:** ✅ Staff Dashboard Access Complete
