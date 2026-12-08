<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = config('inventory.categories', []);

        foreach ($categories as $key => $name) {
            Category::firstOrCreate(
                ['name' => $name],
                ['name' => $name]
            );
        }
    }
}
