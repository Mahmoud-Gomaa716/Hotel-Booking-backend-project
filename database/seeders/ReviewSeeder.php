<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\User;
use App\Models\Hotel;

class ReviewSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();
        $hotels = Hotel::all();

        foreach ($users as $user) {
            foreach ($hotels as $hotel) {
                Review::create([
                    'user_id' => $user->id,
                    'hotel_id' => $hotel->id,
                    'rating' => rand(3, 5),
                    'comment' => 'This is a review for ' . $hotel->name,
                ]);
            }
        }
    }
}
