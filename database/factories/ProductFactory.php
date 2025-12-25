<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::inRandomOrder()->first()->id ?? Category::factory(),
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'discount_price' => $this->faker->randomFloat(2, 5, 800),
            'unit' => $this->faker->randomElement(['pcs', 'box', 'pack', 'meter', 'kg', 'liter']),
            'stock' => $this->faker->numberBetween(10, 500),
            'images' => json_encode([
                'https://via.placeholder.com/300?text=' . urlencode($this->faker->words(2, true)),
            ]),
            'is_available' => true,
            'rating' => $this->faker->randomFloat(1, 3, 5),
            'review_count' => $this->faker->numberBetween(0, 100),
        ];
    }
}
