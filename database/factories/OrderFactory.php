<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Address;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $user = User::inRandomOrder()->first() ?? User::factory()->create();
        $address = Address::where('user_id', $user->id)->first() ?? Address::factory()->for($user)->create();

        $subtotal = $this->faker->randomFloat(2, 50, 5000);
        $delivery_fee = $this->faker->randomElement([0, 10000, 25000, 50000]);
        $discount = $this->faker->randomFloat(2, 0, 500);
        $total_amount = max($subtotal + $delivery_fee - $discount, 0);

        return [
            'user_id' => $user->id,
            'address_id' => $address->id,
            'order_number' => 'ORD-' . strtoupper(Str::random(10)),
            'subtotal' => $subtotal,
            'delivery_fee' => $delivery_fee,
            'discount' => $discount,
            'total_amount' => $total_amount,
            'payment_status' => $this->faker->randomElement(['pending', 'paid', 'failed']),
            'order_status' => $this->faker->randomElement(['pending', 'processing', 'shipped', 'delivered', 'cancelled']),
            'payment_method' => $this->faker->randomElement(['COD', 'Bank Transfer', 'E-wallet']),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
