<?php

namespace Database\Seeders;

use App\Models\Favorite;
use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;

class FavoriteSeeder extends Seeder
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

        // Create favorites without duplicates - each user gets 5-15 unique products
        foreach ($users as $user) {
            $favoriteCount = rand(5, min(15, $products->count()));
            $randomProducts = $products->random($favoriteCount);

            foreach ($randomProducts as $product) {
                Favorite::firstOrCreate([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                ]);
            }
        }
    }
}
