<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class ReviewFactory extends Factory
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
            'product_id' => rand(1, 50),
            'rating' => $this->faker->numberBetween(1, 5),
            'comment' => $this->faker->paragraph(2),
            'is_approved' => $this->faker->boolean(80),
            'admin_response' => $this->faker->optional(0.3)->sentence(6),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
