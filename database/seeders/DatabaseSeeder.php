<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        // Create users with addresses
        $this->call(UserSeeder::class);

        // Create products
        $this->call(ProductSeeder::class);

        // Create banners
        $this->call(BannerSeeder::class);

        // Create carts and cart items
        $this->call(CartSeeder::class);

        // Create orders and order items
        $this->call(OrderSeeder::class);

        // Create reviews
        $this->call(ReviewSeeder::class);

        // Create favorites
        $this->call(FavoriteSeeder::class);

        // Create notifications
        $this->call(NotificationSeeder::class);
    }
}
