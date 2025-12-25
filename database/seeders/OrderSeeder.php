<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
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

        // Create 2-5 orders for each user (80% of users)
        foreach ($users->random((int)(count($users) * 0.8)) as $user) {
            $orderCount = rand(2, 5);

            for ($i = 0; $i < $orderCount; $i++) {
                $order = Order::factory()->for($user)->create();

                // Add 1-3 items to each order
                OrderItem::factory(rand(1, 3))->for($order)->create();
            }
        }
    }
}
