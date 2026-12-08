<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'name' => fake()->word().' '.fake()->word(),
            'code' => 'INV-'.fake()->unique()->numberBetween(1, 1000000),
            'year' => fake()->numberBetween(2020, 2026),
            'quantity' => fake()->numberBetween(1, 50),
            'unit' => fake()->randomElement(['unit', 'pak', 'set']),
            'condition' => fake()->randomElement(['Baik', 'Kurang Baik', 'Rusak', 'Perlu Perbaikan']),
            'location' => fake()->randomElement(['Ruang Tamu', 'Ruang Kelas', 'Gudang', 'Halaman', 'Kantor']),
            'description' => fake()->sentence(),
            'photo_path' => fake()->optional(0.7)->imageUrl(640, 480),
        ];
    }

    /**
     * Indicate that the item is active (not soft deleted).
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'deleted_at' => null,
        ]);
    }

    /**
     * Indicate that the item is trashed (soft deleted).
     */
    public function trashed(): static
    {
        return $this->state(fn (array $attributes) => [
            'deleted_at' => now(),
        ]);
    }

    /**
     * Indicate that the item has no photo.
     */
    public function withoutPhoto(): static
    {
        return $this->state(fn (array $attributes) => [
            'photo_path' => null,
        ]);
    }
}
