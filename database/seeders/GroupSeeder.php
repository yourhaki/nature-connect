<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userIds = User::pluck('id');

        foreach ($userIds as $userId) {
            Group::create([
                'user_id' => $userId,
                'name' => fake()->company,
                'description' => fake()->paragraph,
                'cover_image' => fake()->imageUrl(640, 480, 'group', true),
            ]);
        }
    }
}
