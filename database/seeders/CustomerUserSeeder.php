<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\LoyaltyAccount;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CustomerUserSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::firstOrCreate(
            ['email' => 'customer@imaginarymusic.com'],
            [
                'first_name' => 'Customer',
                'last_name' => 'User',
                'username' => 'customer',
                'phone' => '09333333333',
                'region' => 'Naypyidaw',
                'address' => 'Customer Home',
                'password' => Hash::make('password123'),
            ]
        );

        if (method_exists($customer, 'assignRole')) {
            $customer->assignRole('customer');
        }

        LoyaltyAccount::firstOrCreate(
            ['user_id' => $customer->id],
            ['balance_points' => 0]
        );
    }
}