<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('activities')->insert([
            [
                'user_id' => 1,
                'title' => 'Community Clean-Up',
                'description' => 'Join us for a clean-up event at the city park.',
                'date' => Carbon::create(2025, 5, 10)->toDateString(),
                'start_time' => Carbon::createFromTime(9, 30)->toTimeString(),
                'end_time' => Carbon::createFromTime(11, 30)->toTimeString(),
                'location' => 'Central Park, Quezon City',
                'what_to_bring' => json_encode(['Gloves', 'Water Bottle', 'Sunblock']),
                'cover_photo' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
