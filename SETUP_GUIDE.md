# Laundry Pick-up and Delivery Tracker System

A complete Laravel-based laundry management system with role-based dashboards, order tracking, payment management, and delivery scheduling.

## System Overview

The Laundry Pick-up and Delivery Tracker is a web-based application designed to manage laundry operations efficiently. It provides separate dashboards and functionalities for four user roles: **Customers**, **Staff**, **Payment Staff**, and **Administrators**.

## Features

### For Customers
- **Create Orders**: Submit laundry orders with service selection, quantity, and delivery details
- **Track Orders**: View real-time order status (Pending → In Process → Ready for Delivery → Completed)
- **Update Orders**: Modify order details before processing begins
- **Cancel Orders**: Cancel orders in pending status
- **View History**: Access complete order history and delivery information

### For Laundry Staff
- **Dashboard**: View pending, in-process, and ready-for-delivery orders
- **Order Management**: Process orders through various stages
- **Status Updates**: Update orders from pending to completed
- **Delivery Logging**: Record delivery completion with timestamp
- **Status History**: Track all status changes with timestamps and notes

### For Payment Staff
- **Dashboard**: Monitor payment metrics and pending payments
- **Process Payments**: Record payments for completed orders
- **Payment Methods**: Support multiple payment methods (Cash, Card, Check, Transfer)
- **Payment History**: View and manage all payment records
- **Payment Adjustments**: Edit payment details when needed

### For Administrators
- **User Management**: Create and manage customers, staff, and payment personnel
- **Service Management**: Create and maintain laundry services with pricing
- **Order Oversight**: View and manage all orders in the system
- **Statistics**: Monitor system metrics (total users, orders, revenue)

## User Roles & Credentials

### Test Accounts (Pre-seeded)

```
ADMIN
Email: admin@laundrysystem.com
Password: password123

CUSTOMER
Email: john@example.com
Password: password123

Email: jane@example.com
Password: password123

STAFF
Email: maria@laundrysystem.com
Password: password123

Email: juan@laundrysystem.com
Password: password123

PAYMENT STAFF
Email: ana@laundrysystem.com
Password: password123
```

## Installation & Setup

### Prerequisites
- PHP 8.2+
- MySQL 5.7+
- Composer
- Node.js (for frontend assets)
- XAMPP or similar local server

### Installation Steps

1. **Navigate to project directory**
   ```bash
   cd c:\xampp\htdocs\velarde_laundrysystem
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies**
   ```bash
   npm install
   ```

4. **Set up environment file**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database in .env**
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=velarde_laundry
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Create database**
   ```bash
   mysql -u root -e "CREATE DATABASE velarde_laundry;"
   ```

7. **Run migrations**
   ```bash
   php artisan migrate
   ```

8. **Seed sample data**
   ```bash
   php artisan db:seed
   ```

9. **Build assets**
   ```bash
   npm run build
   ```

10. **Start the application**
    ```bash
    php artisan serve
    ```

11. **Access the application**
    ```
    http://localhost:8000
    ```

## Application Structure

### Database Tables

- **users**: User accounts with role-based access
- **customers**: Customer profiles linked to users
- **orders**: Laundry orders with status tracking
- **order_status_histories**: Timeline of order status changes
- **laundry_services**: Service catalog with pricing
- **staff**: Staff member profiles
- **payments**: Payment records for completed orders

### Directory Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AdminController.php
│   │   ├── CustomerController.php
│   │   ├── StaffController.php
│   │   ├── PaymentController.php
│   │   ├── DashboardController.php
│   │   └── Auth/
│   ├── Middleware/
│   │   └── CheckRole.php
├── Models/
│   ├── User.php
│   ├── Customer.php
│   ├── Order.php
│   ├── LaundryService.php
│   ├── Staff.php
│   ├── Payment.php
│   └── OrderStatusHistory.php

routes/
├── web.php        (Main application routes)
└── auth.php       (Authentication routes)

resources/views/
├── layouts/
│   └── app.blade.php      (Main layout with sidebar navigation)
├── admin/
│   ├── dashboard.blade.php
│   ├── users/             (User management views)
│   ├── services/          (Service management views)
│   └── orders/            (Order management views)
├── customer/
│   ├── dashboard.blade.php
│   └── orders/            (Order CRUD views)
├── staff/
│   ├── dashboard.blade.php
│   └── orders/            (Order processing views)
├── payment/
│   ├── dashboard.blade.php
│   ├── orders/            (Payment processing views)
│   └── payments/          (Payment management views)
└── auth/
    ├── login.blade.php
    └── register.blade.php

database/
├── migrations/    (Database schema)
└── seeders/       (Sample data)
```

## Order Status Flow

```
PENDING 
  ↓
IN_PROCESS (Staff updates after pickup)
  ↓
READY_FOR_DELIVERY (Staff updates after washing)
  ↓
COMPLETED (Logged during delivery)
```

Orders can be **CANCELLED** only when in **PENDING** status.

## Key Features Explained

### 1. Role-Based Access Control
- Middleware checks user role before accessing role-specific routes
- Sidebar navigation adjusts based on logged-in user's role
- Dashboard redirects to appropriate role dashboard

### 2. Order Lifecycle Management
- Customers create orders with pickup and delivery details
- Staff processes orders through predefined status stages
- Order status changes are logged with timestamps and user information
- Completed orders are automatically available for payment processing

### 3. Payment Processing
- Payment staff can only process completed orders
- Payment method and transaction reference tracking
- Payment records are linked to orders for audit trail
- Amount validation ensures correct payment processing

### 4. Service Management
- Admin can create, update, and deactivate services
- Dynamic pricing per unit (kg, piece, etc.)
- Real-time price calculation for orders

### 5. Audit Trail
- Every order status change is recorded in order_status_histories
- User responsible for each change is tracked
- Additional notes can be added to status updates
- Complete timeline visible to all relevant users

## API Endpoints

### Authentication
- `POST /login` - User login
- `POST /register` - New user registration
- `POST /logout` - User logout

### Admin Routes
- `GET /admin/dashboard` - Dashboard
- `GET/POST /admin/users*` - User management (CRUD)
- `GET/POST /admin/services*` - Service management (CRUD)
- `GET /admin/orders` - View all orders

### Customer Routes
- `GET /customer/dashboard` - Customer dashboard
- `GET /customer/orders` - View my orders
- `POST /customer/orders` - Create new order
- `PUT /customer/orders/{id}` - Update order
- `DELETE /customer/orders/{id}` - Cancel order

### Staff Routes
- `GET /staff/dashboard` - Staff dashboard
- `GET /staff/orders` - View assigned orders
- `POST /staff/orders/{id}/status` - Update order status
- `POST /staff/orders/{id}/delivery-completion` - Log delivery

### Payment Routes
- `GET /payment/dashboard` - Payment dashboard
- `GET /payment/orders` - View pending payments
- `POST /payment/orders/{id}/record-payment` - Record payment
- `GET /payment/payments` - View payment history

## Business Rules Implemented

✅ Customers can create orders with service, quantity, delivery details
✅ Customers can view order status updates in real-time
✅ Customers can update pending orders
✅ Customers can cancel pending orders only
✅ Staff can view assigned orders by status
✅ Staff can update order status through workflow
✅ Staff can log delivery completion with timestamp
✅ Payment staff can record payments for completed orders
✅ Payment staff can view and edit payment records
✅ Admins can manage users, services, and orders
✅ All order status changes are timestamped and tracked
✅ Completed orders retained for historical reference
✅ Payment records linked to corresponding orders
✅ Role-based access control enforced on all routes

## Styling & UI

- **Bootstrap 5.3** for responsive design
- **Custom CSS** with consistent color scheme
- **Sidebar navigation** with active route highlighting
- **Responsive layouts** that work on mobile, tablet, and desktop
- **Form validation** with user-friendly error messages
- **Status badges** with color-coded information

## Customization Guide

### Add New Service Type
1. Go to Admin → Services
2. Click "+ Add Service"
3. Fill in name, description, price per unit, and unit type
4. Click "Create Service"

### Create New User Account
1. Go to Admin → Users
2. Click "+ Add New User"
3. Select role (Customer, Staff, Payment Staff, Admin)
4. Set password and click "Create User"

### Modify Order Status Workflow
Edit the `updateOrderStatus` method in `StaffController.php` to change allowed status transitions.

## Security Features

- Password hashing using bcrypt
- CSRF token protection on all forms
- Role-based middleware for protected routes
- SQL injection prevention through Eloquent ORM
- Email verification ready (configure SMTP in .env)
- Session management with secure cookies

## Troubleshooting

### Database Connection Error
```bash
# Check .env file settings
# Ensure MySQL is running
# Verify database exists
php artisan migrate --force
```

### Permission Issues
```bash
# Set proper permissions
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### Assets Not Loading
```bash
npm run build
php artisan optimize:clear
```

### Clear Cache
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

## Support & Contact

For issues or feature requests, please contact the development team or check the system logs at `storage/logs/`.

## License

This project is built for the Velarde Laundry System.

---

**Version**: 1.0.0
**Last Updated**: December 14, 2025
**Built with**: Laravel 11, Bootstrap 5.3, MySQL
