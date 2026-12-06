<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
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
        return [
            'user_id' => rand(1, 20),
            'status' => $this->faker->randomElement(['pending', 'paid', 'shipped', 'delivered']),
            'total' => $this->faker->numberBetween(1000, 50000),
            'delivery_price' => $this->faker->numberBetween(200, 500),
            'phone' => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            'comment' => $this->faker->sentence(5),
            'tracking_number' => $this->faker->bothify('???-#######'),
            'shipped_at' => $this->faker->optional()->dateTimeBetween('-1 month', 'now'),
            'delivered_at' => $this->faker->optional()->dateTimeBetween('-1 month', 'now'),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
