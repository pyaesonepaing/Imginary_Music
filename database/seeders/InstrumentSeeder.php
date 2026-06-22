<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Instrument;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Database\Seeder;

class InstrumentSeeder extends Seeder
{
    public function run(): void
    {
        $vendorUser = User::where('email', 'vendor@imaginarymusic.com')->first();
        $vendorProfile = VendorProfile::where('user_id', optional($vendorUser)->id)->first();

        $acoustic = Category::where('name', 'Acoustic')->first();
        $electric = Category::where('name', 'Electric')->first();
        $digitalPiano = Category::where('name', 'Digital Piano')->first();
        $studentViolin = Category::where('name', 'Student Violin')->first();

        $items = [
            [
                'category_id' => optional($acoustic)->id,
                'vendor_id' => optional($vendorProfile)->id,
                'name' => 'Yamaha F310',
                'brand' => 'Yamaha',
                'model' => 'F310',
                'description' => 'Popular beginner acoustic guitar.',
                'is_for_sale' => true,
                'is_for_rent' => true,
                'sale_price' => 180,
                'rental_price_per_day' => 8,
                'status' => 'available',
            ],
            [
                'category_id' => optional($electric)->id,
                'vendor_id' => optional($vendorProfile)->id,
                'name' => 'Fender Stratocaster',
                'brand' => 'Fender',
                'model' => 'Stratocaster',
                'description' => 'Classic electric guitar for stage and studio.',
                'is_for_sale' => true,
                'is_for_rent' => false,
                'sale_price' => 850,
                'rental_price_per_day' => null,
                'status' => 'available',
            ],
            [
                'category_id' => optional($digitalPiano)->id,
                'vendor_id' => optional($vendorProfile)->id,
                'name' => 'Casio PX-160',
                'brand' => 'Casio',
                'model' => 'PX-160',
                'description' => 'Compact digital piano with weighted keys.',
                'is_for_sale' => true,
                'is_for_rent' => true,
                'sale_price' => 620,
                'rental_price_per_day' => 15,
                'status' => 'available',
            ],
            [
                'category_id' => optional($studentViolin)->id,
                'vendor_id' => null,
                'name' => 'Beginner Violin Set',
                'brand' => 'Suzuki',
                'model' => 'SV100',
                'description' => 'Entry-level violin set for students.',
                'is_for_sale' => false,
                'is_for_rent' => true,
                'sale_price' => null,
                'rental_price_per_day' => 6,
                'status' => 'available',
            ],
        ];

        foreach ($items as $item) {
            Instrument::firstOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }
}