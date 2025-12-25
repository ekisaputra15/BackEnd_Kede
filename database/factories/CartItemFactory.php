<?php

namespace Database\Factories;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CartItem>
 */
class CartItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $product = Product::inRandomOrder()->first() ?? Product::factory()->create();
        $quantity = $this->faker->numberBetween(1, 5);

        return [
            'cart_id' => Cart::inRandomOrder()->first()->id ?? Cart::factory(),
            'product_id' => $product->id,
            'quantity' => $quantity,
            'price' => $product->discount_price ?? $product->price,
            'subtotal' => $quantity * ($product->discount_price ?? $product->price),
        ];
    }
}
