<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Category '.fake()->unique()->numberBetween(1, 1000000),
        ];
    }

    /**
     * Indicate that the category is furniture.
     */
    public function furniture(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Furniture',
        ]);
    }

    /**
     * Indicate that the category is electronics.
     */
    public function electronics(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Electronics',
        ]);
    }

    /**
     * Indicate that the category is tools.
     */
    public function tools(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Tools',
        ]);
    }

    /**
     * Indicate that the category is supplies.
     */
    public function supplies(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Supplies',
        ]);
    }

    /**
     * Indicate that the category is other.
     */
    public function other(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Other',
        ]);
    }
}
