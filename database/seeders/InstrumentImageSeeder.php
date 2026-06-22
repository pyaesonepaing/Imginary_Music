<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Instrument;

class InstrumentImageSeeder extends Seeder
{
    public function run(): void
    {
        $instruments = Instrument::all();

        $data = [];

        foreach ($instruments as $instrument) {
            // Generate 3 images per instrument
            for ($i = 1; $i <= 3; $i++) {
                $data[] = [
                    'instrument_id' => $instrument->id,
                    'path' => "instrument_images/{$instrument->id}_{$i}.jpg",
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::table('instrument_images')->insert($data);
    }
}