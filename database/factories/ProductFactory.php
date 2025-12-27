<?php

namespace Database\Factories;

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
        // Use picsum images for seeding demo data (will be overwritten by real uploads later)
        $id = $this->faker->numberBetween(1, 1000);
        $img = "https://picsum.photos/seed/{$id}/800/600";

        return [
            'category_id' => null, // set by seeder when needed
            'name' => ucfirst($this->faker->words(3, true)),
            'description' => $this->faker->sentence(12),
            'price' => $this->faker->randomFloat(2, 70, 1500),
            'image' => $img,
            'is_active' => $this->faker->boolean(90),
        ];
    }
}
