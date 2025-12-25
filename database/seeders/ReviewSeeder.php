<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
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

        // Create 100-150 reviews
        Review::factory(rand(100, 150))->create();

        // Update product ratings based on reviews
        foreach ($products as $product) {
            $reviews = Review::where('product_id', $product->id)->get();

            if ($reviews->isNotEmpty()) {
                $avgRating = $reviews->avg('rating');
                $reviewCount = $reviews->count();

                $product->update([
                    'rating' => round($avgRating, 2),
                    'review_count' => $reviewCount,
                ]);
            }
        }
    }
}
