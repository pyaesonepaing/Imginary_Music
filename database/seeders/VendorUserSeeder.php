<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class VendorUserSeeder extends Seeder
{
    public function run(): void
    {
        $vendor = User::firstOrCreate(
            ['email' => 'vendor@imaginarymusic.com'],
            [
                'first_name' => 'Vendor',
                'last_name' => 'User',
                'username' => 'vendor',
                'phone' => '09222222222',
                'region' => 'Mandalay',
                'address' => 'Vendor Shop',
                'password' => Hash::make('password123'),
            ]
        );

        if (method_exists($vendor, 'assignRole')) {
            $vendor->assignRole('vendor');
        }

        VendorProfile::firstOrCreate(
            ['user_id' => $vendor->id],
            [
                'shop_name' => 'Golden Strings',
                'status' => 'approved',
            ]
        );
    }
}