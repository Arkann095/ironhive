<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class PaymentFactory extends Factory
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
            'transaction_id' => $this->faker->uuid(),
            'status' => $this->faker->randomElement(['pending', 'paid', 'failed', 'refunded', 'cancelled']),
            'amount' => $this->faker->numberBetween(1000, 50000),
            'method' => $this->faker->randomElement(['card', 'yookassa', 'stripe']),
            'payload' => json_encode([
                'payment_id' => $this->faker->uuid(),
                'status' => 'succeeded',
                'timestamp' => now()->toIso8601String(),
            ]),
            'paid_at' => $this->faker->optional(0.7)->dateTimeBetween('-1 month', 'now'),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
