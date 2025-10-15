<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Profile;

class ProfilesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Attach a profile to each existing user
        User::all()->each(function ($user) {
            Profile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'address' => fake()->address(),
                    'phone' => fake()->phoneNumber(),
                ]
            );
        });
    }
}
