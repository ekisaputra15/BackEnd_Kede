<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $products = Product::all();

        if ($users->isEmpty() || $products->isEmpty()) {
            return;
        }

        // Create cart for 50% of users
        foreach ($users->random((int)(count($users) * 0.5)) as $user) {
            $cart = Cart::factory()->for($user)->create();

            // Add 2-5 items to each cart
            CartItem::factory(rand(2, 5))->for($cart)->create();
        }
    }
}
