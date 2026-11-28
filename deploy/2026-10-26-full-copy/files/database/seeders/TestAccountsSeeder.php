<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use App\Models\Supplier;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class TestAccountsSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure roles exist
        Role::findOrCreate('customer');
        Role::findOrCreate('vendor');
        Role::findOrCreate('technician');
        Role::findOrCreate('super-admin');

        // ═══════════════════════════════════════════════════════════════
        // 1. CUSTOMER ACCOUNT
        // ═══════════════════════════════════════════════════════════════
        $customerEmail = 'customer@azaluminium.com';
        $customerUser = User::firstOrCreate(
            ['email' => $customerEmail],
            [
                'name' => 'Test Customer',
                'password' => bcrypt('password'),
                'phone' => '+31 6 11223344',
                'is_active' => true,
            ]
        );
        $customerUser->assignRole('customer');

        Customer::firstOrCreate(
            ['email' => $customerEmail],
            [
                'company_name' => 'Test Customer BV',
                'contact_name' => 'Test Customer',
                'phone' => '+31 6 11223344',
                'mobile' => '+31 6 11223344',
                'address' => 'Keizersgracht 100',
                'city' => 'Amsterdam',
                'country' => 'Netherlands',
                'postal_code' => '1015 CW',
                'vat_number' => 'NL001234567B01',
                'currency' => 'EUR',
                'language' => 'en',
                'status' => 'active',
            ]
        );

        // ═══════════════════════════════════════════════════════════════
        // 2. VENDOR / SUPPLIER ACCOUNT
        // ═══════════════════════════════════════════════════════════════
        $vendorEmail = 'vendor@azaluminium.com';
        $vendorUser = User::firstOrCreate(
            ['email' => $vendorEmail],
            [
                'name' => 'Test Vendor',
                'password' => bcrypt('password'),
                'phone' => '+31 6 55667788',
                'is_active' => true,
            ]
        );
        $vendorUser->assignRole('vendor');

        Supplier::firstOrCreate(
            ['email' => $vendorEmail],
            [
                'company_name' => 'Test Supplier BV',
                'contact_name' => 'Test Vendor',
                'phone' => '+31 6 55667788',
                'mobile' => '+31 6 55667788',
                'address' => 'Industrieweg 42',
                'city' => 'Rotterdam',
                'country' => 'Netherlands',
                'vat_number' => 'NL009876543B01',
                'currency' => 'EUR',
                'payment_terms' => '30 days',
                'is_active' => true,
            ]
        );

        // ═══════════════════════════════════════════════════════════════
        // 3. TECHNICIAN ACCOUNT (already exists in DatabaseSeeder)
        // ═══════════════════════════════════════════════════════════════
        $techEmail = 'marco.vandijk@azaluminium.com';
        if (!User::where('email', $techEmail)->exists()) {
            $techUser = User::create([
                'name' => 'Marco van Dijk',
                'email' => $techEmail,
                'password' => bcrypt('password'),
                'phone' => '+31 6 11998877',
                'is_active' => true,
            ]);
            $techUser->assignRole('technician');
        }

        // ═══════════════════════════════════════════════════════════════
        // 4. ADMIN ACCOUNT (already exists in DatabaseSeeder)
        // ═══════════════════════════════════════════════════════════════
        $adminEmail = 'admin@azaluminium.com';
        if (!User::where('email', $adminEmail)->exists()) {
            $adminUser = User::create([
                'name' => 'Ahmed Hassan',
                'email' => $adminEmail,
                'password' => bcrypt('password'),
                'phone' => '+31 6 12345678',
                'is_active' => true,
            ]);
            $adminUser->assignRole('super-admin');
        }

        $this->command->info('Test accounts created successfully!');
        $this->command->table(
            ['Type', 'Email', 'Password', 'URL'],
            [
                ['Admin', 'admin@azaluminium.com', 'password', '/admin'],
                ['Customer', 'customer@azaluminium.com', 'password', '/customer/dashboard'],
                ['Vendor', 'vendor@azaluminium.com', 'password', '/vendor/dashboard'],
                ['Technician', 'marco.vandijk@azaluminium.com', 'password', '/technician/dashboard'],
            ]
        );
    }
}
