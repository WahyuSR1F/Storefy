<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\ItemHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ItemHistory>
 */
class ItemHistoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'item_id' => Item::factory(),
            'field' => fake()->randomElement(['name', 'quantity', 'condition', 'location', 'description']),
            'old_value' => fake()->word(),
            'new_value' => fake()->word(),
            'user_id' => User::factory(),
        ];
    }

    /**
     * Indicate that the change was for the name field.
     */
    public function nameChange(): static
    {
        return $this->state(fn (array $attributes) => [
            'field' => 'name',
            'old_value' => 'Old Name',
            'new_value' => 'New Name',
        ]);
    }

    /**
     * Indicate that the change was for the quantity field.
     */
    public function quantityChange(): static
    {
        return $this->state(fn (array $attributes) => [
            'field' => 'quantity',
            'old_value' => '10',
            'new_value' => '20',
        ]);
    }
}
