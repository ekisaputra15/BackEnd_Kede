<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Address;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 20 users
        User::factory(20)->create()->each(function ($user) {
            // Create 2-4 addresses for each user
            Address::factory(rand(2, 4))->for($user)->create();
        });
    }
}
