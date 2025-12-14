<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use App\Models\Staff;
use App\Models\LaundryService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@laundrysystem.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        // Create Customers
        $customer1User = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password123'),
            'role' => 'customer',
        ]);

        Customer::create([
            'user_id' => $customer1User->id,
            'phone' => '09171234567',
            'address' => '123 Main Street',
            'city' => 'Manila',
            'postal_code' => '1000',
        ]);

        $customer2User = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => bcrypt('password123'),
            'role' => 'customer',
        ]);

        Customer::create([
            'user_id' => $customer2User->id,
            'phone' => '09187654321',
            'address' => '456 Oak Avenue',
            'city' => 'Quezon City',
            'postal_code' => '1100',
        ]);

        // Create Staff Users
        $staff1User = User::create([
            'name' => 'Maria Santos',
            'email' => 'maria@laundrysystem.com',
            'password' => bcrypt('password123'),
            'role' => 'staff',
        ]);

        Staff::create([
            'user_id' => $staff1User->id,
            'position' => 'Pickup & Delivery Staff',
            'is_active' => true,
        ]);

        $staff2User = User::create([
            'name' => 'Juan dela Cruz',
            'email' => 'juan@laundrysystem.com',
            'password' => bcrypt('password123'),
            'role' => 'staff',
        ]);

        Staff::create([
            'user_id' => $staff2User->id,
            'position' => 'Washer',
            'is_active' => true,
        ]);

        // Create Payment Staff User
        $paymentStaffUser = User::create([
            'name' => 'Ana Garcia',
            'email' => 'ana@laundrysystem.com',
            'password' => bcrypt('password123'),
            'role' => 'payment_staff',
        ]);

        // Create Laundry Services
        LaundryService::create([
            'name' => 'Regular Wash',
            'description' => 'Standard laundry washing service',
            'price_per_unit' => 150.00,
            'unit' => 'kg',
            'is_active' => true,
        ]);

        LaundryService::create([
            'name' => 'Dry Cleaning',
            'description' => 'Delicate fabric dry cleaning',
            'price_per_unit' => 250.00,
            'unit' => 'kg',
            'is_active' => true,
        ]);

        LaundryService::create([
            'name' => 'Express Service',
            'description' => 'Fast turnaround laundry service (24 hours)',
            'price_per_unit' => 200.00,
            'unit' => 'kg',
            'is_active' => true,
        ]);

        LaundryService::create([
            'name' => 'Ironing Service',
            'description' => 'Professional ironing and pressing',
            'price_per_unit' => 80.00,
            'unit' => 'piece',
            'is_active' => true,
        ]);

        LaundryService::create([
            'name' => 'Leather Cleaning',
            'description' => 'Specialized leather garment cleaning',
            'price_per_unit' => 300.00,
            'unit' => 'piece',
            'is_active' => true,
        ]);
    }
}
