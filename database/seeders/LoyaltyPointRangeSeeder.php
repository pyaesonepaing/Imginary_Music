<?php

namespace Database\Seeders;

use App\Models\LoyaltyPointRange;
use Illuminate\Database\Seeder;

class LoyaltyPointRangeSeeder extends Seeder
{
    public function run(): void
    {
        LoyaltyPointRange::firstOrCreate(
            ['min_amount' => 0, 'max_amount' => 99.99],
            ['points_awarded' => 2]
        );

        LoyaltyPointRange::firstOrCreate(
            ['min_amount' => 100, 'max_amount' => 499.99],
            ['points_awarded' => 5]
        );

        LoyaltyPointRange::firstOrCreate(
            ['min_amount' => 500, 'max_amount' => 999.99],
            ['points_awarded' => 10]
        );

        LoyaltyPointRange::firstOrCreate(
            ['min_amount' => 1000, 'max_amount' => null],
            ['points_awarded' => 20]
        );
    }
}   