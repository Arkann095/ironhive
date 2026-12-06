<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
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
            'title' => $this->faker->words(3, true),
            'slug' => $this->faker->slug(3),
            'description' => $this->faker->paragraph(2),
            'price' => $this->faker->numberBetween(1000, 50000),
            'category_id' => rand(1, 5),
            'image' => 'products/drills-main.webp',
            'brand' => $this->faker->randomElement(['Bosch', 'Makita', 'DeWalt', 'Hitachi', 'Interskol']),
            'model' => $this->faker->bothify('??####'),
            'power' => $this->faker->numberBetween(500, 3000),
            'stock' => $this->faker->numberBetween(0, 50),
            'is_active' => $this->faker->boolean(90),
            'attributes' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
