<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => rand(1, 30),
            'product_id' => rand(1, 50),
            'quantity' => $this->faker->numberBetween(1, 3),
            'price' => $this->faker->numberBetween(1000, 20000),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
