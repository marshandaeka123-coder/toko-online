<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'        => ucwords(fake()->unique()->words(3, true)),
            'description' => fake()->paragraph(),
            'price'       => fake()->numberBetween(10, 500) * 1000,
            'stock'       => fake()->numberBetween(0, 100),
            'category_id' => Category::inRandomOrder()->value('id'),
        ];
    }
}
