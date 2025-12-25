<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Banner>
 */
class BannerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'image' => 'banners/banner' . $this->faker->numberBetween(1, 3) . '.jpg',
            'link' => $this->faker->optional()->url(),
            'is_active' => $this->faker->boolean(80),
            'order' => $this->faker->numberBetween(0, 10),
        ];
    }
}
