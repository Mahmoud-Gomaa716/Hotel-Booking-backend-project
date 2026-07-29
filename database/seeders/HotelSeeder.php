<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Hotel;
use Illuminate\Database\Seeder;

class HotelSeeder extends Seeder
{
    public function run()
    {
        Hotel::create([
            'name' => 'Hotel Cairo',
            'address' => 'Cairo',
        ]);

        Hotel::create([
            'name' => 'Hotel Alexandria',
            'address' => 'Alexandria',
        ]);
    }
}
