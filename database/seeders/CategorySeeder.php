<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $guitar = Category::firstOrCreate(['name' => 'Guitar', 'parent_id' => null]);
        Category::firstOrCreate(['name' => 'Acoustic', 'parent_id' => $guitar->id]);
        Category::firstOrCreate(['name' => 'Electric', 'parent_id' => $guitar->id]);

        $piano = Category::firstOrCreate(['name' => 'Piano', 'parent_id' => null]);
        Category::firstOrCreate(['name' => 'Digital Piano', 'parent_id' => $piano->id]);
        Category::firstOrCreate(['name' => 'Grand Piano', 'parent_id' => $piano->id]);

        $drum = Category::firstOrCreate(['name' => 'Drums', 'parent_id' => null]);
        Category::firstOrCreate(['name' => 'Acoustic Drum', 'parent_id' => $drum->id]);
        Category::firstOrCreate(['name' => 'Electronic Drum', 'parent_id' => $drum->id]);

        $violin = Category::firstOrCreate(['name' => 'Violin', 'parent_id' => null]);
        Category::firstOrCreate(['name' => 'Student Violin', 'parent_id' => $violin->id]);
        Category::firstOrCreate(['name' => 'Professional Violin', 'parent_id' => $violin->id]);
    }
}