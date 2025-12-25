<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        if ($users->isEmpty()) {
            return;
        }

        // Create 5-15 notifications for each user
        foreach ($users as $user) {
            Notification::factory(rand(5, 15))->for($user)->create();
        }
    }
}
