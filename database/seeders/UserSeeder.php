<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@renthub.com',
            'phone' => '+8801234567890',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'subscription_status' => 'pro',
            'is_verified' => true,
        ]);

        // Create sample owners
        $owners = [
            [
                'name' => 'Rahim Ahmed',
                'email' => 'rahim@example.com',
                'phone' => '+8801234567891',
                'role' => 'owner',
                'subscription_status' => 'pro',
                'bio' => 'Experienced property owner in Sylhet with 10+ years of experience.',
            ],
            [
                'name' => 'Fatima Begum',
                'email' => 'fatima@example.com',
                'phone' => '+8801234567892',
                'role' => 'owner',
                'subscription_status' => 'free',
                'bio' => 'Local property owner specializing in family-friendly apartments.',
            ],
            [
                'name' => 'Karim Uddin',
                'email' => 'karim@example.com',
                'phone' => '+8801234567893',
                'role' => 'owner',
                'subscription_status' => 'pro',
                'bio' => 'Real estate agent with premium properties in prime locations.',
            ],
            [
                'name' => 'Nasir Khan',
                'email' => 'nasir@example.com',
                'phone' => '+8801234567894',
                'role' => 'owner',
                'subscription_status' => 'free',
                'bio' => 'Property developer focusing on modern apartments.',
            ],
            [
                'name' => 'Salma Khatun',
                'email' => 'salma@example.com',
                'phone' => '+8801234567895',
                'role' => 'owner',
                'subscription_status' => 'pro',
                'bio' => 'Luxury property specialist with high-end rentals.',
            ],
        ];

        foreach ($owners as $ownerData) {
            User::create(array_merge($ownerData, [
                'password' => Hash::make('password'),
                'is_verified' => true,
            ]));
        }

        // Create sample tenants
        $tenants = [
            [
                'name' => 'Aminul Islam',
                'email' => 'aminul@example.com',
                'phone' => '+8801234567896',
                'role' => 'tenant',
                'subscription_status' => 'pro',
                'bio' => 'Software engineer looking for a comfortable home.',
            ],
            [
                'name' => 'Rashida Akter',
                'email' => 'rashida@example.com',
                'phone' => '+8801234567897',
                'role' => 'tenant',
                'subscription_status' => 'free',
                'bio' => 'Teacher seeking a peaceful environment.',
            ],
            [
                'name' => 'Mohammad Ali',
                'email' => 'ali@example.com',
                'phone' => '+8801234567898',
                'role' => 'tenant',
                'subscription_status' => 'free',
                'bio' => 'Student looking for affordable accommodation.',
            ],
            [
                'name' => 'Nusrat Jahan',
                'email' => 'nusrat@example.com',
                'phone' => '+8801234567899',
                'role' => 'tenant',
                'subscription_status' => 'pro',
                'bio' => 'Business professional seeking modern living space.',
            ],
            [
                'name' => 'Sakib Hasan',
                'email' => 'sakib@example.com',
                'phone' => '+8801234567800',
                'role' => 'tenant',
                'subscription_status' => 'free',
                'bio' => 'Young professional starting career in Sylhet.',
            ],
        ];

        foreach ($tenants as $tenantData) {
            User::create(array_merge($tenantData, [
                'password' => Hash::make('password'),
                'is_verified' => true,
            ]));
        }
    }
}